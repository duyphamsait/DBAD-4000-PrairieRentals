<?php

namespace App\Services;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Throwable;

class FleetCatalog
{
    private ?bool $postgresAvailable = null;

    public function isDemo(): bool
    {
        return config('app.data_mode') !== 'postgres';
    }

    public function postgresAvailable(): bool
    {
        if ($this->isDemo()) {
            return true;
        }

        if ($this->postgresAvailable === null) {
            try {
                DB::connection('pgsql')->table('vehicle')->limit(1)->exists();
                $this->postgresAvailable = true;
            } catch (Throwable) {
                $this->postgresAvailable = false;
            }
        }

        return $this->postgresAvailable;
    }

    public function modeLabel(): string
    {
        return $this->isDemo()
            ? 'DEMO DATA · SHARED WORKSPACE'
            : ($this->postgresAvailable() ? 'LIVE FLEET · READ ONLY' : 'LIVE DATABASE UNAVAILABLE');
    }

    /** @return array<int, array<string, mixed>> */
    public function locations(): array
    {
        if ($this->isDemo()) {
            $base = [
                ['id' => 1, 'name' => 'Calgary International Airport', 'city' => 'Calgary', 'province' => 'AB'],
                ['id' => 2, 'name' => 'Edmonton South', 'city' => 'Edmonton', 'province' => 'AB'],
                ['id' => 3, 'name' => 'Vancouver Downtown', 'city' => 'Vancouver', 'province' => 'BC'],
                ['id' => 4, 'name' => 'Banff Town Centre', 'city' => 'Banff', 'province' => 'AB'],
            ];
            return array_values(array_replace(array_column($base, null, 'id'), app(AdminDemoStore::class)->all('location')));
        }

        if (! $this->postgresAvailable()) {
            return [];
        }

        return DB::connection('pgsql')->table('location')
            ->selectRaw('locationid as id, locationname as name, city, province')
            ->orderBy('city')->get()->map(fn ($row) => (array) $row)->all();
    }

    /** @return array<int, string> */
    public function categories(): array
    {
        if ($this->isDemo()) {
            return array_values(array_unique([...array_column($this->demoVehicles(), 'category'), ...array_keys(app(AdminDemoStore::class)->all('category'))]));
        }

        if (! $this->postgresAvailable()) {
            return [];
        }

        return DB::connection('pgsql')->table('vehicle_type')->orderBy('classification')->pluck('classification')->all();
    }

    /** @param array<string, mixed> $filters
     *  @return array<int, array<string, mixed>>
     */
    public function vehicles(array $filters = []): array
    {
        if ($this->isDemo()) {
            return $this->filterDemoVehicles($filters);
        }

        if (! $this->postgresAvailable()) {
            return [];
        }

        $pickup = $filters['pickup_date'] ?? now()->addDays(2)->toDateString();
        $return = $filters['return_date'] ?? now()->addDays(4)->toDateString();
        $rate = DB::connection('pgsql')->table('vehicle_rates as vr')
            ->select('vr.daily')
            ->whereColumn('vr.vehicletypeid', 'v.vehicletypeid')
            ->whereDate('vr.startdate', '<=', $pickup)
            ->whereDate('vr.enddate', '>=', $return)
            ->orderByDesc('vr.startdate')->orderByDesc('vr.rateid')->limit(1);

        $query = DB::connection('pgsql')->table('vehicle as v')
            ->leftJoin('vehicle_type as vt', 'vt.vehicletypeid', '=', 'v.vehicletypeid')
            ->leftJoin('vehicle_profile as vp', 'vp.vehicle_id', '=', 'v.vehicleid')
            ->leftJoin('location as l', 'l.locationid', '=', 'v.locationid')
            ->select([
                'v.vehicleid as id', 'v.manufacturer', 'v.model', 'v.vehicle_year as year',
                'v.vehicle_condition as condition', 'v.mileage', 'v.vehicletypeid as type_id',
                'v.locationid as location_id', 'vt.classification as category', 'vt.description as category_description',
                'vp.vehicle_kind', 'vp.features', 'l.city as city', 'l.province as province', 'l.locationname as location_name',
            ])
            ->selectSub($rate, 'daily_rate')
            ->whereNotExists(function (Builder $subquery) use ($pickup, $return): void {
                $subquery->selectRaw('1')->from('reservation as r')
                    ->whereIn('r.status', ['Confirmed', 'Pending'])
                    ->where('r.pickupdate', '<', $return)
                    ->where('r.returndate', '>', $pickup)
                    ->where(function (Builder $assignment): void {
                        $assignment->whereColumn('r.vehicleid', 'v.vehicleid')
                            ->orWhere(function (Builder $unassigned): void {
                                $unassigned->whereNull('r.vehicleid')
                                    ->whereColumn('r.vehicletypeid', 'v.vehicletypeid');
                            });
                    });
            });

        if (! empty($filters['pickup_location'])) {
            $query->where('v.locationid', $filters['pickup_location']);
        }

        if (! empty($filters['class'])) {
            $query->where('vt.classification', $filters['class']);
        }

        if (! empty($filters['q'])) {
            $needle = '%'.mb_strtolower($filters['q']).'%';
            $query->where(function (Builder $search) use ($needle): void {
                $search->whereRaw('LOWER(v.manufacturer) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(v.model) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(COALESCE(vt.classification, \'\')) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(COALESCE(l.city, \'\')) LIKE ?', [$needle]);
            });
        }

        return $query->orderBy('v.manufacturer')->orderBy('v.model')->limit(60)->get()
            ->map(fn ($row) => $this->normalisePostgresVehicle((array) $row))->all();
    }

    public function vehicle(int|string $id, array $filters = []): ?array
    {
        foreach ($this->vehicles($filters) as $vehicle) {
            if ((string) $vehicle['id'] === (string) $id) {
                return $vehicle;
            }
        }

        return null;
    }

    /** @param array<int, int|string> $ids
     *  @return array<int, array<string, mixed>>
     */
    public function compare(array $ids): array
    {
        $wanted = array_flip(array_map('strval', $ids));

        return array_values(array_filter($this->vehicles(), fn ($vehicle) => isset($wanted[(string) $vehicle['id']])));
    }

    /** @return array<int, array<string, mixed>> */
    private function filterDemoVehicles(array $filters): array
    {
        return array_values(array_filter($this->demoVehicles(), function (array $vehicle) use ($filters): bool {
            if (! empty($filters['pickup_location']) && $vehicle['location_id'] != $filters['pickup_location']) {
                return false;
            }
            if (! empty($filters['class']) && $vehicle['category'] !== $filters['class']) {
                return false;
            }
            if (! empty($filters['q'])) {
                $haystack = mb_strtolower($vehicle['name'].' '.$vehicle['category'].' '.$vehicle['city']);
                if (! str_contains($haystack, mb_strtolower($filters['q']))) {
                    return false;
                }
            }

            return true;
        }));
    }

    /** @return array<int, array<string, mixed>> */
    private function demoVehicles(): array
    {
        $base = [
            ['id' => 1, 'name' => 'Toyota RAV4 Hybrid', 'manufacturer' => 'Toyota', 'model' => 'RAV4 Hybrid', 'year' => 2025, 'category' => 'Hybrid SUV', 'category_description' => 'All-weather comfort with hybrid efficiency.', 'city' => 'Calgary', 'province' => 'AB', 'location_name' => 'Calgary International Airport', 'location_id' => 1, 'rate' => 89, 'condition' => 'Like New', 'vehicle_kind' => 'SUV', 'features' => ['All-wheel drive', '5 seats', 'Hybrid efficiency']],
            ['id' => 2, 'name' => 'Subaru Outback', 'manufacturer' => 'Subaru', 'model' => 'Outback', 'year' => 2024, 'category' => 'Mid-Size Crossover', 'category_description' => 'Confident handling for changing prairie weather.', 'city' => 'Calgary', 'province' => 'AB', 'location_name' => 'Calgary International Airport', 'location_id' => 1, 'rate' => 82, 'condition' => 'Excellent', 'vehicle_kind' => 'Crossover', 'features' => ['All-wheel drive', '5 seats', 'Roof rails']],
            ['id' => 3, 'name' => 'Ford F-150 XLT', 'manufacturer' => 'Ford', 'model' => 'F-150 XLT', 'year' => 2024, 'category' => 'Pickup Truck', 'category_description' => 'A capable pickup with room for the whole crew.', 'city' => 'Edmonton', 'province' => 'AB', 'location_name' => 'Edmonton South', 'location_id' => 2, 'rate' => 109, 'condition' => 'Good', 'vehicle_kind' => 'Truck', 'features' => ['Crew cab', '4×4', 'Tow package']],
            ['id' => 4, 'name' => 'Hyundai IONIQ 5', 'manufacturer' => 'Hyundai', 'model' => 'IONIQ 5', 'year' => 2025, 'category' => 'Electric Crossover', 'category_description' => 'Quiet all-electric driving for city and mountain trips.', 'city' => 'Vancouver', 'province' => 'BC', 'location_name' => 'Vancouver Downtown', 'location_id' => 3, 'rate' => 98, 'condition' => 'Like New', 'vehicle_kind' => 'Electric crossover', 'features' => ['Electric', '5 seats', 'Fast charging']],
            ['id' => 5, 'name' => 'Honda Odyssey', 'manufacturer' => 'Honda', 'model' => 'Odyssey', 'year' => 2024, 'category' => 'Minivan', 'category_description' => 'Flexible space for family trips and group travel.', 'city' => 'Banff', 'province' => 'AB', 'location_name' => 'Banff Town Centre', 'location_id' => 4, 'rate' => 104, 'condition' => 'Excellent', 'vehicle_kind' => 'Minivan', 'features' => ['8 seats', 'Sliding doors', 'Flexible cargo']],
            ['id' => 6, 'name' => 'Toyota Corolla', 'manufacturer' => 'Toyota', 'model' => 'Corolla', 'year' => 2025, 'category' => 'Compact Sedan', 'category_description' => 'An easy, efficient choice for everyday travel.', 'city' => 'Edmonton', 'province' => 'AB', 'location_name' => 'Edmonton South', 'location_id' => 2, 'rate' => 64, 'condition' => 'Like New', 'vehicle_kind' => 'Sedan', 'features' => ['5 seats', 'Fuel efficient', 'Apple CarPlay']],
        ];
        $store = app(AdminDemoStore::class);
        $vehicles = array_replace(array_column($base, null, 'id'), $store->all('vehicle'));
        $rates = $store->all('rate');
        $locations = array_column($this->locations(), null, 'id');
        foreach ($vehicles as &$vehicle) {
            if (isset($rates[$vehicle['category']]['daily'])) $vehicle['rate'] = (float) $rates[$vehicle['category']]['daily'];
            $location = $locations[$vehicle['location_id']] ?? null;
            if ($location) {
                $vehicle['location_name'] = $location['name'];
                $vehicle['city'] = $location['city'];
                $vehicle['province'] = $location['province'];
            }
        }
        unset($vehicle);
        return array_values($vehicles);
    }

    /** @param array<string, mixed> $row
     *  @return array<string, mixed>
     */
    private function normalisePostgresVehicle(array $row): array
    {
        $features = $row['features'] ?? null;
        if (is_string($features)) {
            $features = json_decode($features, true);
        }
        if (! is_array($features)) {
            $features = [];
        }

        return [
            ...$row,
            'name' => trim(($row['manufacturer'] ?? '').' '.($row['model'] ?? '')) ?: 'Vehicle details on request',
            'category' => $row['category'] ?: 'Vehicle class unavailable',
            'features' => array_values(array_filter($features, fn ($item) => is_string($item) || is_numeric($item))),
            'rate' => $row['daily_rate'] !== null ? (float) $row['daily_rate'] : null,
        ];
    }
}
