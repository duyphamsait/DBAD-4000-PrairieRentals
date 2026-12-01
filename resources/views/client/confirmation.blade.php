<x-layouts.client title="Reservation confirmation">
@php
    $status = strtolower(trim((string) ($reservation['status'] ?? '')));
    [$heading, $message, $tone, $icon] = match ($status) {
        'pending' => ['Reservation received!', 'Your request is awaiting confirmation.', 'warning', 'circle-check'],
        'confirmed' => ['Your reservation is confirmed!', 'Review your rental details below.', 'success', 'circle-check'],
        'cancelled', 'canceled' => ['Reservation cancelled', 'This reservation is no longer active.', 'neutral', 'circle-x'],
        'failed' => ['Unable to complete your reservation', 'Please review your reservations before trying again.', 'error', 'circle-alert'],
        default => ['Reservation details', 'Review the current status of your request.', 'neutral', 'info'],
    };
    $parse = static function ($value) {
        if (!is_string($value)) return null;
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date && $date->format('Y-m-d') === $value ? $date : null;
    };
    $start = $parse($reservation['pickup_date'] ?? null);
    $end = $parse($reservation['return_date'] ?? null);
    $days = $start && $end && $end > $start ? $start->diff($end)->days : null;
    // Existing demo reservation contract stores the pre-tax estimate.
    $estimate = $reservation['estimate'] ?? null;
    $pricing = $days && is_numeric($estimate) ? \App\Services\RentalPricing::estimate(1, $estimate) : null;
    $money = static fn ($value) => '$'.number_format($value, 2);
@endphp
<section class="confirmation-panel confirmation-premium" aria-labelledby="reservation-heading">
    <header class="confirmation-premium__header">
        <span class="confirmation-icon confirmation-icon--{{ $tone }}"><x-ui.icon :name="$icon" size="lg" /></span>
        <h2 id="reservation-heading">{{ $heading }}</h2>
        <p>{{ $message }}</p>
        <div class="confirmation-premium__reference"><span>Reservation reference</span><strong>{{ $reservation['reference'] ?? 'Unavailable' }}</strong><x-ui.badge :variant="$tone">{{ $status === 'pending' ? 'Pending confirmation' : ($reservation['status'] ?? 'Unknown') }}</x-ui.badge></div>
    </header>
    <div class="confirmation-premium__grid">
        <section class="confirmation-premium__vehicle" aria-label="Selected vehicle">
            <x-domain.vehicle-image :vehicle-id="$reservation['vehicle_id'] ?? null" :name="$reservation['vehicle'] ?? null" :category="$reservation['category'] ?? null" :year="isset($reservation['vehicle_year']) ? (int) $reservation['vehicle_year'] : null" size="lg" loading="eager" />
            <div class="confirmation-premium__vehicle-body"><p class="eyebrow">Selected vehicle</p><h3>{{ $reservation['vehicle'] ?? 'Vehicle unavailable' }}</h3></div>
        <section class="confirmation-premium__trip" aria-labelledby="confirmation-trip-heading">
            <h3 id="confirmation-trip-heading">Rental details</h3>
            <dl class="confirmation-details">
                <div><dt>Pick-up</dt><dd>{{ $start?->format('M j, Y') ?? 'Date unavailable' }}</dd><dd class="confirmation-location">{{ $reservation['pickup_location'] ?? 'Location unavailable' }}</dd></div>
                <div><dt>Return</dt><dd>{{ $end?->format('M j, Y') ?? 'Date unavailable' }}</dd><dd class="confirmation-location">{{ $reservation['return_location'] ?? 'Location unavailable' }}</dd></div>
                <div><dt>Rental duration</dt><dd>{{ $days ? $days.' '.($days === 1 ? 'day' : 'days') : 'Unavailable' }}</dd></div>
            </dl>
        </section>
        </section>
    <section class="confirmation-premium__price" aria-labelledby="confirmation-price-heading">
        <h3 id="confirmation-price-heading">Price summary</h3>
        @if($pricing)
            <dl><div><dt>Rental subtotal</dt><dd>{{ $money($pricing['subtotal']) }}</dd></div><div><dt>GST (5%)</dt><dd>{{ $money($pricing['tax']) }}</dd></div><div class="confirmation-premium__total"><dt>Estimated total</dt><dd>CAD {{ $money($pricing['total']) }}</dd></div></dl>
            <p>Includes GST. Additional fees may apply.</p>
        @else
            <x-ui.alert variant="warning" title="Estimate unavailable">Pricing details are unavailable for this reservation.</x-ui.alert>
        @endif
    </section>
    </div>
    <div class="confirmation-premium__actions">
        <x-ui.button variant="outline" size="lg" :href="route('vehicles.index')">Continue browsing</x-ui.button>
        <x-ui.button variant="primary" size="lg" :href="route('account.reservations')">View reservations</x-ui.button>
    </div>
</section>
</x-layouts.client>
