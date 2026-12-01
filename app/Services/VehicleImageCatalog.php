<?php

namespace App\Services;

use Illuminate\Support\Facades\File;

/** Single, source-aware resolver for representative vehicle assets. */
final class VehicleImageCatalog
{
    private ?array $images = null;

    private const ALIASES = [
        'fordf150xlt' => 'fordf150',
    ];

    public function find(int|string|null $vehicleId = null, ?string $name = null, ?string $category = null, ?int $year = null): ?array
    {
        if ($vehicleId !== null && config('app.data_mode') === 'demo') {
            $override=app(AdminDemoStore::class)->find('vehicle',(string)$vehicleId)['image_path']??null;
            if ($override === '') return null;
            if (is_string($override) && preg_match('~^images/admin-vehicles/[a-f0-9-]+\.(jpg|jpeg|png|webp)$~i',$override) && File::exists(public_path($override))) return ['path'=>$override,'alt'=>$name?:'Vehicle image','match'=>'uploaded','label'=>$name?:'Vehicle'];
        }
        $identity = $this->key($name ?? '');
        if ($identity === '') return null;
        $identity = self::ALIASES[$identity] ?? $identity;
        $images = $this->images();
        $matches = array_values(array_filter($images, fn ($row) => $this->key(($row['manufacturer'] ?? '').' '.($row['model'] ?? '')) === $identity));
        if ($year !== null) {
            $exact = array_values(array_filter($matches, fn ($row) => (int) ($row['vehicle_year'] ?? 0) === $year));
            if (count($exact) === 1) return $this->result($exact[0]);
            // An explicitly configured trim may use the verified base model in another year.
            if (!isset(self::ALIASES[$this->key($name)]) || count($matches) !== 1) return null;
        }
        if (count($matches) !== 1) return null;
        return $this->result($matches[0]);
    }

    private function result(array $image): ?array
    {
        $path = $image['path'] ?? '';
        if (!preg_match('~^images/vehicles/[a-zA-Z0-9_.-]+\.webp$~', $path) || !File::exists(public_path($path))) return null;
        return ['path' => $path, 'alt' => $image['alt'] ?? 'Representative vehicle image', 'match' => 'model', 'label' => ($image['manufacturer'] ?? '').' '.($image['model'] ?? '')];
    }

    private function images(): array
    {
        if ($this->images === null) {
            $path = public_path('images/vehicle-images.json');
            $rows = File::exists($path) ? json_decode(File::get($path), true) : [];
            $this->images = is_array($rows) ? $rows : [];
        }
        return $this->images;
    }

    private function key(string $value): string
    {
        return preg_replace('/[^a-z0-9]+/', '', mb_strtolower($value)) ?? '';
    }
}
