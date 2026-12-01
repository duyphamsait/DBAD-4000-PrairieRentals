<x-layouts.client title="Overview">
@php
    $active = $groups['active'];
    $bookings = $groups['reservations'];
    $returns = $groups['returns'];
    $featured = $active[0] ?? null;
    $parse = static function ($v) { if (!is_string($v)) return null; $d = \DateTimeImmutable::createFromFormat('!Y-m-d', $v); return $d && $d->format('Y-m-d') === $v ? $d : null; };
@endphp
<div class="client-overview reservations-premium overview-v2">
    <header class="rp-toolbar"><div><h2>Welcome back, {{ app(\App\Services\ClientProfileStore::class)->current()['name'] ?: 'customer' }}!</h2><p>Manage your rentals, reservations and returns.</p></div><a class="ui-button ui-button--primary ui-button--md" href="{{ route('vehicles.index') }}"><span aria-hidden="true">+</span> Book a vehicle</a></header>
    <nav class="rp-stats overview-stats" aria-label="Rental summary">
        @foreach([['reservations','Reservations','calendar-days','info'],['active','Active rentals','key-round','success'],['returns','Returns in progress','rotate-ccw','warning']] as [$key,$label,$icon,$tone])
        <a class="overview-stat-link" href="{{ route('account.'.$key) }}"><x-domain.rental-summary-card :label="$label" :count="count($groups[$key])" :icon="$icon" :tone="$tone" /><span class="ov-stat-action">View all <span aria-hidden="true">→</span></span></a>
        @endforeach
    </nav>
    <section class="overview-section" aria-labelledby="ov-current">
        <header class="overview-section-heading"><h2 id="ov-current">Current rental</h2><a class="text-link" href="{{ route('account.active') }}">View all rentals →</a></header>
        @if($featured)
        @php
            $name = $featured['vehicle'] ?? 'Vehicle unavailable';
            $start = $parse($featured['pickup_date'] ?? null); $end = $parse($featured['return_date'] ?? null);
            $remaining = $end ? (int) $parse(now()->toDateString())->diff($end)->format('%r%a') : null;
            $deadline = $remaining === null ? 'Return date unavailable' : ($remaining < 0 ? abs($remaining).' '.(abs($remaining) === 1 ? 'day' : 'days').' overdue' : ($remaining === 0 ? 'Due today' : $remaining.' '.($remaining === 1 ? 'day' : 'days').' remaining'));
            $tone = \App\Support\ClientStatusTone::resolve((string) ($featured['client_label'] ?? 'Status unavailable'), $featured['client_tone'] ?? 'neutral');
            $pricing = isset($featured['pricing']['total']) && is_numeric($featured['pricing']['total']) ? $featured['pricing'] : \App\Services\RentalPricing::estimate(1,$featured['estimate'] ?? null);
        @endphp
        <article class="ui-card ov-feature">
            <div class="ov-feature-image"><x-domain.vehicle-image :vehicle-id="$featured['vehicle_id'] ?? null" :name="$name" :category="$featured['category'] ?? null" :year="isset($featured['vehicle_year']) ? (int) $featured['vehicle_year'] : null" size="lg" loading="eager" :show-caption="false" /></div>
            <div class="ov-feature-body">
                <div class="ov-identity"><span>{{ $featured['reference'] ?? 'Reference unavailable' }}</span><x-ui.badge :variant="$tone">{{ $featured['client_label'] ?? 'Status unavailable' }}</x-ui.badge></div>
                <h3>{{ $name }}</h3>
                <dl class="ov-dates">
                    <div><dt>Pick-up</dt><dd>{{ $start?->format('M j, Y') ?? 'Date unavailable' }}</dd><dd>{{ ($featured['pickup_location'] ?? '') ?: 'Location unavailable' }}</dd></div>
                    <div><dt>Return</dt><dd>{{ $end?->format('M j, Y') ?? 'Date unavailable' }}</dd><dd>{{ ($featured['return_location'] ?? '') ?: 'Location unavailable' }}</dd></div>
                </dl>
                <div class="ov-deadline ov-tone-{{ $tone }}"><x-ui.icon name="clock-3" size="md"/><span>{{ $deadline }}</span></div>
                <div class="ov-feature-footer"><div><span>Estimated total, including GST</span><strong>{{ $pricing ? 'CAD $'.number_format($pricing['total'],2) : 'Estimate unavailable' }}</strong></div><a class="ui-button ui-button--primary ui-button--md" href="{{ route('account.active', ['detail' => $featured['reference'] ?? '']) }}">View rental</a></div>
            </div>
        </article>
        @else
        <x-ui.empty-state title="No active rentals" description="Your current rental will appear here after pick-up." />
        @endif
    </section>
    <section class="overview-section" aria-labelledby="ov-bookings">
        <header class="overview-section-heading"><h2 id="ov-bookings">Reservations</h2><a class="text-link" href="{{ route('account.reservations') }}">View all →</a></header>
        <div class="rp-list">
            @forelse(array_slice($bookings,0,2) as $reservation)
                <x-domain.reservation-card :reservation="$reservation" page="reservations" />
            @empty
                <x-ui.empty-state title="No reservations" description="Browse vehicles to plan your next trip." />
            @endforelse
        </div>
    </section>
    <section class="overview-section" aria-labelledby="ov-returns">
        <header class="overview-section-heading"><h2 id="ov-returns">Returns in progress</h2><a class="text-link" href="{{ route('account.returns') }}">View all →</a></header>
        <div class="ui-card ov-return-list">
            @forelse(array_slice($returns,0,3) as $item)
            <a class="ov-return-row" href="{{ route('account.returns', ['detail' => $item['reference'] ?? '']) }}"><div><strong>{{ $item['vehicle'] ?? 'Vehicle unavailable' }}</strong><span>{{ $item['reference'] ?? 'Reference unavailable' }}</span></div><x-ui.badge :variant="\App\Support\ClientStatusTone::resolve((string) ($item['client_label'] ?? 'Status unavailable'), $item['client_tone'] ?? 'neutral')">{{ $item['client_label'] ?? 'Status unavailable' }}</x-ui.badge><span aria-hidden="true">→</span></a>
            @empty<p class="ov-empty">No returns in progress. Return updates will appear here after you return a vehicle.</p>@endforelse
        </div>
    </section>
    <section class="overview-section" aria-labelledby="ov-activity"><header class="overview-section-heading"><h2 id="ov-activity">Recent activity</h2><a class="text-link" href="{{ route('account.history') }}">Rental history →</a></header>
        <div class="ui-card overview-activity">
            @forelse($activity as $event)
                <div class="activity-item"><x-ui.icon name="clock-3" size="sm"/><div><strong>{{ $event['label'] ?? 'Rental update' }}</strong><span>{{ $event['reference'] ?? '' }} @if(!empty($event['at'])) · {{ \Illuminate\Support\Carbon::parse($event['at'])->format('M j, Y') }} @endif</span></div></div>
            @empty<p class="text-muted">Your rental updates will appear here as your trip progresses.</p>@endforelse
        </div>
    </section>
</div>
</x-layouts.client>
