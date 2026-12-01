<?php

namespace App\Services;

use Illuminate\Support\Carbon;

/** One deterministic rule set shared by manual and simulated-AI replacement flows. */
final class OfficeVehicleEligibility
{
    public function candidates(array $reservation, array $vehicles, array $records): array
    {
        $periodValid = $this->validPeriod($reservation);
        $eligible = [];

        foreach ($vehicles as $vehicle) {
            if ((string) ($vehicle['id'] ?? '') === (string) ($reservation['vehicle_id'] ?? '')) continue;
            $related = array_values(array_filter($records, fn (array $record) => (string) ($record['vehicle_id'] ?? '') === (string) $vehicle['id']));
            $readinessSource = null;
            foreach ($related as $record) {
                $status = strtolower((string) ($record['workflow_data']['fleet_status'] ?? ''));
                if ($status === 'ready' || ($record['workflow_data']['readiness_confirmed'] ?? false) === true) {
                    $readinessSource = $record['reference'];
                    break;
                }
            }

            $sameCategory = ($vehicle['category'] ?? null) !== null && $vehicle['category'] === ($reservation['category'] ?? null);
            $sameBranch = ($vehicle['location_name'] ?? null) !== null && $vehicle['location_name'] === ($reservation['pickup_location'] ?? null);
            $overlap = $periodValid ? $this->overlap($reservation, (string) $vehicle['id'], $records) : null;
            $reasons = [];
            if (! $sameCategory) $reasons[] = 'Vehicle category does not match the reservation.';
            if (! $sameBranch) $reasons[] = 'Vehicle is not recorded at the pickup branch.';
            if (! $periodValid) $reasons[] = 'The reservation period is incomplete or invalid.';
            if ($periodValid && $overlap !== null) $reasons[] = 'Another reservation overlaps the full rental period ('.$overlap.').';
            if ($readinessSource === null) $reasons[] = 'Vehicle readiness is not explicitly confirmed.';

            $relatedPlate = collect($related)->pluck('license_plate')->first(fn ($value) => is_string($value) && trim($value) !== '');
            $eligible[] = [
                ...$vehicle,
                'license_plate' => $relatedPlate,
                'ready' => $readinessSource !== null,
                'readiness_source' => $readinessSource,
                'same_category' => $sameCategory,
                'same_branch' => $sameBranch,
                'period_valid' => $periodValid,
                'overlap_reference' => $overlap,
                'eligible' => $reasons === [],
                'reasons' => $reasons,
            ];
        }

        usort($eligible, fn (array $a, array $b) => ($b['eligible'] <=> $a['eligible']) ?: strcmp($a['name'], $b['name']));
        return $eligible;
    }

    private function validPeriod(array $reservation): bool
    {
        $start = $reservation['pickup_date'] ?? null;
        $end = $reservation['return_date'] ?? null;
        if (! is_string($start) || ! is_string($end)) return false;
        try { return Carbon::createFromFormat('!Y-m-d', $start)->format('Y-m-d') === $start && Carbon::createFromFormat('!Y-m-d', $end)->format('Y-m-d') === $end && $start < $end; }
        catch (\Throwable) { return false; }
    }

    private function overlap(array $reservation, string $vehicleId, array $records): ?string
    {
        $start = (string) $reservation['pickup_date'];
        $end = (string) $reservation['return_date'];
        foreach ($records as $other) {
            if ($other['reference'] === $reservation['reference'] || (string) ($other['vehicle_id'] ?? '') !== $vehicleId) continue;
            $activeReservation = $other['record_type'] === 'reservation' && in_array($other['booking_status'], ['Pending', 'Confirmed', 'Active'], true);
            $openReturn = $other['record_type'] === 'return' && ! in_array($other['workflow_state'], ['completed', 'reinspection_completed'], true);
            if (! $activeReservation && ! $openReturn) continue;
            if (empty($other['pickup_date']) || empty($other['return_date'])) continue;
            if ($other['pickup_date'] < $end && $other['return_date'] > $start) return $other['reference'];
        }
        return null;
    }
}
