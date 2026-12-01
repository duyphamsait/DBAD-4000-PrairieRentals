<x-layouts.app title="Browse vehicles">
@php
    $locationOptions = collect($locations)->mapWithKeys(fn ($location) => [$location['id'] => $location['city'].', '.$location['province']])->all();
    $categoryOptions = array_combine($categories, $categories) ?: [];
    $rentalDays = null;
    $pickup = $filters['pickup_date'] ?? null;
    $return = $filters['return_date'] ?? null;
    if (is_string($pickup) && is_string($return)) {
        $start = \DateTimeImmutable::createFromFormat('!Y-m-d', $pickup);
        $end = \DateTimeImmutable::createFromFormat('!Y-m-d', $return);
        if ($start && $end && $start->format('Y-m-d') === $pickup && $end->format('Y-m-d') === $return && $end > $start) {
            $rentalDays = (int) $start->diff($end)->days;
        }
    }
@endphp
<section class="page-shell page-intro"><p class="eyebrow">Find your fit</p><h1>Vehicles for the way you travel.</h1><p>Compare a few options, choose your dates and find a convenient branch.</p></section>
<section class="page-shell search-panel search-panel--compact"><form method="get" action="{{ route('vehicles.index') }}" class="vehicle-filters" x-data="rentalDateRange" data-today="{{ now()->toDateString() }}">
    <x-forms.input label="Search by vehicle or city" name="q" placeholder="SUV, Toyota, Calgary" :value="$filters['q'] ?? ''" />
    <x-forms.select label="Vehicle class" name="class" :options="$categoryOptions" :value="$filters['class'] ?? ''" placeholder="All classes" />
    <x-forms.select label="Pick-up location" name="pickup_location" :options="$locationOptions" :value="$filters['pickup_location'] ?? ''" placeholder="All locations" />
    <x-forms.select label="Return location" name="return_location" :options="$locationOptions" :value="$filters['return_location'] ?? ''" placeholder="Any location" />
    <x-forms.input label="Pick-up date" name="pickup_date" type="date" x-ref="pickup" min="{{ now()->toDateString() }}" x-on:change="pickupChanged()" :value="$filters['pickup_date'] ?? now()->addDays(7)->toDateString()" />
    <x-forms.input label="Return date" name="return_date" type="date" x-ref="returnDate" x-on:change="syncValidity()" :value="$filters['return_date'] ?? now()->addDays(10)->toDateString()" />
    <x-ui.button type="submit" variant="primary">Update search</x-ui.button>
</form></section>
<section class="page-shell public-section results-section">
    <header class="section-heading"><div><p class="eyebrow">{{ count($vehicles) }} options</p><h2>{{ count($vehicles) ? 'Available for your search' : 'No vehicles found' }}</h2></div></header>
    @if(session('unavailable'))<x-ui.alert variant="warning" title="Booking unavailable">{{ session('unavailable') }}</x-ui.alert>@endif
    @if(str_contains($modeLabel,'UNAVAILABLE'))<x-ui.alert variant="warning" title="Live fleet unavailable">PostgreSQL mode is read-only and does not fall back to demo data.</x-ui.alert>
    @elseif($vehicles)
        <form method="get" action="{{ route('vehicles.compare') }}">
            @foreach(array_intersect_key($filters, array_flip(['q','class','pickup_location','return_location','pickup_date','return_date'])) as $key => $value)
                @if(is_scalar($value) && $key !== 'vehicle')<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endif
            @endforeach
            <div class="compare-toolbar"><div class="results-trip-summary">
                @if($rentalDays)
                    <strong>{{ $start->format('M j, Y') }} – {{ $end->format('M j, Y') }} · {{ $rentalDays }} {{ $rentalDays === 1 ? 'rental day' : 'rental days' }}</strong>
                @endif
                <p>Prices in CAD, excluding applicable taxes and fees.</p>
                <p>Select up to three vehicles to compare.</p>
            </div><x-ui.button type="submit" variant="outline">Compare selected</x-ui.button></div>
            <div class="vehicle-grid">
                @foreach($vehicles as $vehicle)
                    <x-domain.vehicle-card :compact="true" :vehicle-id="$vehicle['id']" :year="$vehicle['year'] ?? null" :name="$vehicle['name']" :category="$vehicle['category']" :rate="$vehicle['rate'] !== null ? '$'.number_format($vehicle['rate'], fmod((float) $vehicle['rate'], 1.0) === 0.0 ? 0 : 2) : null" :capacity="$vehicle['vehicle_kind'] ?? ''" :rental-days="$rentalDays" :rental-total="$rentalDays && $vehicle['rate'] !== null ? '$'.number_format($vehicle['rate'] * $rentalDays, fmod((float) ($vehicle['rate'] * $rentalDays), 1.0) === 0.0 ? 0 : 2) : null">
                        <x-slot:compare><x-forms.checkbox label="Compare" name="vehicle[]" :value="$vehicle['id']" :id="'compare-'.$vehicle['id']" :aria-label="'Compare '.$vehicle['name']" /></x-slot:compare>
                        <a class="text-link" href="{{ route('vehicle.show', [$vehicle['id'], ...$filters]) }}">Details <span aria-hidden="true">→</span></a>
                    </x-domain.vehicle-card>
                @endforeach
            </div>

        </form>
    @else<x-ui.empty-state title="Try another search" description="Change your dates, location or vehicle class to see more options."><a class="text-link" href="{{ route('vehicles.index') }}">Clear filters</a></x-ui.empty-state>@endif
</section>
</x-layouts.app>
