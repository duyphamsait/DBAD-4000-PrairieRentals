<x-layouts.app title="{{ $vehicle['name'] }}">
@php
    $pickup = $filters['pickup_date'] ?? now()->addDays(7)->toDateString();
    $return = $filters['return_date'] ?? now()->addDays(10)->toDateString();
    $start = is_string($pickup) ? \DateTimeImmutable::createFromFormat('!Y-m-d', $pickup) : false;
    $end = is_string($return) ? \DateTimeImmutable::createFromFormat('!Y-m-d', $return) : false;
    $days = $start && $end && $start->format('Y-m-d') === $pickup && $end->format('Y-m-d') === $return && $end > $start ? (int) $start->diff($end)->days : null;
    $rate = $vehicle['rate'];
    $money = static fn ($v) => '$'.number_format($v, fmod((float)$v, 1.0) === 0.0 ? 0 : 2);
@endphp
<section class="page-shell vehicle-detail vehicle-detail--premium">
    <a class="text-link back-link" href="{{ route('vehicles.index', $filters) }}">← Browse vehicles</a>
    @if(session('unavailable'))<x-ui.alert variant="warning" title="Read-only booking">{{ session('unavailable') }}</x-ui.alert>@endif
    <div class="vehicle-detail__grid">
        <div class="vehicle-detail__visual">
            <x-domain.vehicle-image :vehicle-id="$vehicle['id']" :name="$vehicle['name']" :category="$vehicle['category']" :year="$vehicle['year'] ?? null" size="lg" loading="eager" :show-caption="false" />
            <section class="detail-highlights" aria-labelledby="highlights-heading">
                <h2 id="highlights-heading">Vehicle highlights</h2>
                <ul class="feature-list">
                    @foreach(($vehicle['features'] ?? []) as $feature)
                        <li><x-ui.icon :name="str_contains(strtolower($feature), 'seat') ? 'user-round' : (str_contains(strtolower($feature), 'drive') ? 'car-front' : 'check')" size="md" />{{ $feature }}</li>
                    @endforeach
                </ul>
                @if(empty($vehicle['features']))
                    <p class="muted-copy">Additional specifications are not on file.</p>
                @endif
            </section>
        </div>
        <div class="vehicle-detail__content">
            <p class="eyebrow">{{ $vehicle['category'] }}</p>
            <h1>{{ $vehicle['name'] }}</h1>
            <p>{{ $vehicle['category_description'] ?? 'Comfortable, dependable travel for the road ahead.' }}</p>
            <p class="detail-location"><x-ui.icon name="map-pin" size="sm" />{{ $vehicle['city'] ?? 'Branch details unavailable' }}{{ !empty($vehicle['province']) ? ', '.$vehicle['province'] : '' }}</p>
        <section class="detail-quote" aria-labelledby="quote-heading">
        <div class="detail-quote-row"><h2 id="quote-heading">Your rental</h2>@if($days)<span>{{ $days }} {{ $days === 1 ? 'day' : 'days' }}</span>@endif</div>
        <dl class="detail-dates"><div><dt>Pick-up</dt><dd>{{ $start ? $start->format('M j, Y') : 'Select date' }}</dd></div><div><dt>Return</dt><dd>{{ $end ? $end->format('M j, Y') : 'Select date' }}</dd></div></dl>
        @if($rate !== null && $days)
            <div class="detail-total"><span>Estimated rental total</span><div class="detail-price-line"><strong>CAD {{ $money($rate * $days) }}</strong><span>{{ $money($rate) }} × {{ $days }} {{ $days === 1 ? 'day' : 'days' }}</span></div></div>
            <p class="detail-image-note">Excludes applicable taxes and fees.</p>
        @elseif($rate !== null)<div class="detail-total"><span>Daily rate</span><strong>CAD {{ $money($rate) }}</strong></div>
        @else<p>Rate unavailable. Ask the branch for a current quote.</p>@endif
        @if(!$days)<p>Choose valid rental dates to continue.</p>@endif
        <form method="post" action="{{ route('booking.start') }}" class="booking-form">@csrf<input type="hidden" name="vehicle_id" value="{{ $vehicle['id'] }}"><input type="hidden" name="pickup_date" value="{{ $filters['pickup_date'] ?? now()->addDays(7)->toDateString() }}"><input type="hidden" name="return_date" value="{{ $filters['return_date'] ?? now()->addDays(10)->toDateString() }}"><input type="hidden" name="pickup_location" value="{{ $filters['pickup_location'] ?? $vehicle['location_id'] }}"><input type="hidden" name="return_location" value="{{ $filters['return_location'] ?? $vehicle['location_id'] }}"><x-ui.button type="submit" variant="primary" size="lg" :disabled="!$days">Continue to booking</x-ui.button>@guest<p>Sign in to complete your reservation.</p>@endguest</form></section>
    </div></div>
</section>
</x-layouts.app>
