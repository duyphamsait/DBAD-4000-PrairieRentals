<x-layouts.app title="Compare vehicles">
@php
    $trip = array_filter(request()->only(['q','class','pickup_location','return_location','pickup_date','return_date']), fn ($value) => is_scalar($value) && $value !== '');
    $pickup = $trip['pickup_date'] ?? null;
    $return = $trip['return_date'] ?? null;
    $parseDate = static function ($value) {
        if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value)) return null;
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date && $date->format('Y-m-d') === $value ? $date : null;
    };
    $start = $parseDate($pickup);
    $end = $parseDate($return);
    $days = $start && $end && $end > $start ? (int) $start->diff($end)->days : null;
    $money = static fn ($value) => '$'.number_format($value, fmod((float) $value, 1.0) === 0.0 ? 0 : 2);
    $count = count($vehicles);
@endphp
<section class="page-shell page-intro compare-intro">
    <a class="text-link back-link" href="{{ route('vehicles.index', $trip) }}">← Back to search</a>
    <p class="eyebrow">Side by side</p>
    <h1>Compare vehicles</h1>
    <p>{{ $count }} selected {{ $count === 1 ? 'vehicle' : 'vehicles' }}</p>
    @if($days)
        <p class="compare-trip"><x-ui.icon name="calendar-days" size="sm" /> {{ $start->format('M j, Y') }} – {{ $end->format('M j, Y') }} · {{ $days }} {{ $days === 1 ? 'day' : 'days' }}</p>
        <p class="compare-note">Prices in CAD, excluding applicable taxes and fees.</p>
    @else
        <p class="compare-note">Daily rates in CAD. <a class="text-link" href="{{ route('vehicles.index', $trip) }}">Choose valid rental dates</a> to compare estimated totals.</p>
    @endif
</section>
<section class="page-shell compare-grid compare-grid--premium compare-count-{{ min(3, max(1, $count)) }}" aria-label="Vehicle comparison">
    @forelse($vehicles as $vehicle)
        <article class="compare-premium-card">
            <x-domain.vehicle-image :vehicle-id="$vehicle['id']" :name="$vehicle['name']" :category="$vehicle['category']" :year="$vehicle['year'] ?? null" :show-caption="false" />
            <div class="compare-premium-body">
                <p class="eyebrow">{{ $vehicle['category'] }}</p>
                <h2>{{ $vehicle['name'] }}</h2>
                <div class="compare-price">
                    @if($vehicle['rate'] !== null)
                        @if($days)
                            <div><span>Estimated rental total</span><strong>{{ $money($vehicle['rate'] * $days) }}</strong></div>
                            <span>{{ $money($vehicle['rate']) }} / day</span>
                        @else
                            <div><span>Daily rate</span><strong>{{ $money($vehicle['rate']) }}</strong></div><span>/ day</span>
                        @endif
                    @else <span>Rate unavailable</span> @endif
                </div>
                <p class="compare-branch"><x-ui.icon name="map-pin" size="sm" /> {{ $vehicle['city'] ?? 'Branch unavailable' }}</p>
                <ul class="compare-features" aria-label="Vehicle features">
                    @forelse(($vehicle['features'] ?? []) as $feature)
                        <li><x-ui.icon name="check" size="sm" /> {{ $feature }}</li>
                    @empty <li>Details provided on request</li> @endforelse
                </ul>
                <a class="ui-button ui-button--outline compare-details" href="{{ route('vehicle.show', [$vehicle['id'], ...$trip]) }}">View details <span aria-hidden="true">→</span></a>
            </div>
        </article>
    @empty
        <x-ui.empty-state title="Choose vehicles to compare" description="Return to the fleet and select up to three options."><a class="text-link" href="{{ route('vehicles.index', $trip) }}">Browse vehicles</a></x-ui.empty-state>
    @endforelse
</section>
</x-layouts.app>
