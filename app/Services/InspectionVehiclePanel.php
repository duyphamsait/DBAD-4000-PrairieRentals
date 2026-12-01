<?php

namespace App\Services;

/** Typed, escaped-display contract for the Yard inspection context panel. */
final class InspectionVehiclePanel
{
    private const FUEL_LABELS = ['empty'=>'Empty','quarter'=>'¼ full','half'=>'½ full','three_quarter'=>'¾ full','full'=>'Full','electric'=>'Electric charge'];

    public function build(array $record): array
    {
        $data = is_array($record['workflow_data'] ?? null) ? $record['workflow_data'] : [];
        $damageStatus = $this->text($data['known_damage_status'] ?? null);
        $damage = $data['known_damage'] ?? null;
        $damageText = match ($damageStatus) {
            'confirmed_none' => 'No previous damage',
            'recorded' => $this->damageText($damage),
            default => 'Not recorded',
        };
        $energy = $this->text($data['checkout_energy_type'] ?? null);
        $fuelOut = $this->fuel($data['checkout_fuel'] ?? null);
        $fuelIn = $this->fuel($data['fuel_level'] ?? null);
        $checkoutMileage = $this->number($data['checkout_odometer'] ?? null);
        $returnMileage = $this->number($data['odometer'] ?? null);
        $battery = $this->number($data['checkout_battery_percent'] ?? null);

        return [
            'vehicle' => $this->vehicle($data['checkout_vehicle'] ?? $record['vehicle'] ?? null),
            'reference' => $this->text($data['checkout_reference'] ?? $record['reference'] ?? null) ?: 'Reference unavailable',
            'license_plate' => $this->text($record['license_plate'] ?? null) ?: 'Vehicle ID unavailable',
            'checkout_at' => $this->date($data['checkout_at'] ?? null),
            'checkout_location' => $this->location($data['checkout_location'] ?? null) ?: 'Location unavailable',
            'return_location' => $this->location($record['return_location'] ?? null) ?: 'Location unavailable',
            'checkout_mileage' => $checkoutMileage,
            'return_mileage' => $returnMileage,
            'distance' => $checkoutMileage !== null && $returnMileage !== null && $returnMileage >= $checkoutMileage ? $returnMileage - $checkoutMileage : null,
            'energy_type' => $energy === 'battery' ? 'battery' : 'fuel',
            'checkout_level' => $energy === 'battery' && $battery !== null ? $battery.'%' : $fuelOut,
            'checkout_fuel_code' => $this->fuelCode($data['checkout_fuel'] ?? null),
            'return_fuel_code' => $this->fuelCode($data['fuel_level'] ?? null),
            'return_level' => $fuelIn,
            'fuel_status' => $this->fuelStatus($energy, $data['checkout_fuel'] ?? null, $data['fuel_level'] ?? null),
            'known_damage' => $damageText,
            'damage_items' => $damageStatus === 'recorded' ? $this->damageItems($damage) : [],
            'checkout_percent' => $energy === 'battery' ? ($battery !== null && $battery <= 100 ? $battery : null) : $this->fuelPercent($data['checkout_fuel'] ?? null),
            'return_percent' => $energy === 'battery' ? null : $this->fuelPercent($data['fuel_level'] ?? null),
        ];
    }

    public function text(mixed $value): string
    {
        if (is_string($value) || is_numeric($value)) return trim((string) $value);
        if (!is_array($value)) return '';
        foreach (['display_name','label','name','value','text','title','id'] as $key) {
            if (isset($value[$key]) && (is_string($value[$key]) || is_numeric($value[$key]))) return trim((string) $value[$key]);
        }
        return '';
    }

    private function vehicle(mixed $value): string
    {
        if (is_array($value)) {
            $parts = array_filter([$this->text($value['manufacturer'] ?? $value['make'] ?? null), $this->text($value['model'] ?? null), $this->text($value['trim'] ?? null)]);
            return implode(' ', array_unique($parts)) ?: $this->text($value);
        }
        return $this->text($value) ?: 'Vehicle unavailable';
    }

    private function location(mixed $value): string
    {
        if (is_array($value)) {
            foreach (['display_name','name','label','location_name'] as $key) if ($this->text($value[$key] ?? null) !== '') return $this->text($value[$key]);
            $parts = array_filter([$this->text($value['branch'] ?? null), $this->text($value['city'] ?? null), $this->text($value['province'] ?? null)]);
            return implode(', ', array_unique($parts));
        }
        return $this->text($value);
    }

    private function date(mixed $value): string
    {
        if (is_array($value)) $value = $value['iso'] ?? $value['datetime'] ?? $value['value'] ?? null;
        if (!is_string($value) || trim($value) === '') return 'Not recorded';
        try { return \Illuminate\Support\Carbon::parse($value)->format('M j, Y g:i A'); } catch (\Throwable) { return 'Not recorded'; }
    }

    private function number(mixed $value): ?int
    {
        if (is_array($value)) $value = $value['value'] ?? $value['odometer'] ?? null;
        return is_numeric($value) && (int) $value >= 0 ? (int) $value : null;
    }

    private function fuel(mixed $value): string
    {
        if (is_array($value)) $value = $value['level'] ?? $value['label'] ?? $value['value'] ?? null;
        if (!is_string($value)) return 'Not recorded';
        return self::FUEL_LABELS[$value] ?? (trim($value) !== '' ? trim($value) : 'Not recorded');
    }

    private function fuelCode(mixed $value): ?string
    {
        if (is_array($value)) $value = $value['level'] ?? $value['value'] ?? null;
        if (!is_string($value)) return null;
        $aliases = ['¼ full'=>'quarter','1/4'=>'quarter','½ full'=>'half','1/2'=>'half','¾ full'=>'three_quarter','3/4'=>'three_quarter'];
        $value = $aliases[$value] ?? $value;
        return array_key_exists($value, self::FUEL_LABELS) ? $value : null;
    }

    private function fuelPercent(mixed $value): ?int
    {
        return ['empty'=>0,'quarter'=>25,'half'=>50,'three_quarter'=>75,'full'=>100][$this->fuelCode($value) ?? ''] ?? null;
    }

    private function damageItems(mixed $damage): array
    {
        if (!is_array($damage)) return [];
        $items = [];
        foreach ($damage as $entry) {
            if (is_string($entry) && trim($entry) !== '') {
                $items[] = ['location'=>'Vehicle','description'=>$entry,'severity'=>''];
            } elseif (is_array($entry)) {
                $items[] = ['location'=>$this->text($entry['location'] ?? $entry['area'] ?? null) ?: 'Vehicle', 'description'=>$this->text($entry['description'] ?? $entry['label'] ?? null) ?: 'Details unavailable', 'severity'=>$this->text($entry['severity'] ?? null)];
            }
        }
        return $items;
    }

    private function damageText(mixed $damage): string
    {
        if (!is_array($damage)) return 'Not recorded';
        if ($damage === []) return 'Previously recorded damage (details unavailable)';
        $items = [];
        foreach ($damage as $entry) {
            if (is_string($entry)) { $items[] = $entry; continue; }
            if (!is_array($entry)) continue;
            $location = $this->text($entry['location'] ?? $entry['area'] ?? null);
            $description = $this->text($entry['description'] ?? $entry['label'] ?? null);
            $items[] = trim(($location ? $location.' — ' : '').$description);
        }
        $items = array_filter($items);
        return $items ? 'Previously recorded: '.implode('; ', $items) : 'Previously recorded damage (details unavailable)';
    }

    private function fuelStatus(string $energy, mixed $out, mixed $in): string
    {
        if ($energy === 'battery') return 'Compare battery charge';
        $rank = ['empty'=>0,'quarter'=>1,'half'=>2,'three_quarter'=>3,'full'=>4];
        $out = $this->fuelCode($out) ?? '';
        $in = $this->fuelCode($in) ?? '';
        if (!isset($rank[$out], $rank[$in])) return 'Not recorded';
        return $rank[$in] < $rank[$out] ? 'Below checkout level' : 'At or above checkout level';
    }
}
