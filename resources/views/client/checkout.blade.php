<x-layouts.client title="Review your trip">
@php
    $pickup = $selection['pickup_date'] ?? '';
    $return = $selection['return_date'] ?? '';
    $start = is_string($pickup) ? \DateTimeImmutable::createFromFormat('!Y-m-d', $pickup) : false;
    $end = is_string($return) ? \DateTimeImmutable::createFromFormat('!Y-m-d', $return) : false;
    $days = $start && $end && $start->format('Y-m-d') === $pickup && $end->format('Y-m-d') === $return && $end > $start ? (int) $start->diff($end)->days : null;
    $rate = $vehicle['rate'] ?? null;
    $pricing = \App\Services\RentalPricing::estimate($days, $rate);
    $subtotal = $pricing['subtotal'] ?? null;
    $tax = $pricing['tax'] ?? null;
    $total = $pricing['total'] ?? null;
    $money = static fn ($value) => '$'.number_format((float) $value, 2);
    $pickupLocation = collect($locations)->firstWhere('id', (int) ($selection['pickup_location'] ?? 0))['name'] ?? 'Location details unavailable';
    $returnLocation = collect($locations)->firstWhere('id', (int) ($selection['return_location'] ?? 0))['name'] ?? 'Location details unavailable';
    $locationOptions = collect($locations)->mapWithKeys(fn ($location) => [$location['id'] => $location['name'] ?? trim(($location['city'] ?? '').', '.($location['province'] ?? ''), ', ')])->all();
    $today = now()->toDateString();
    $editingErrors = $errors->hasAny(['pickup_date','return_date','pickup_location','return_location']);
    $back = route('vehicles.index', collect($selection)->only(['pickup_date','return_date','pickup_location','return_location'])->all());
@endphp
<section class="checkout-premium" aria-label="Reservation review" x-data="{ editing: @js($editingErrors), saving: false }">
    <a class="text-link" href="{{ $back }}">← Back to search</a>
    <p class="checkout-muted">Review your vehicle, rental dates and estimated cost before confirming.</p>
    @php $contact = app(\App\Services\ClientProfileStore::class)->current(); @endphp
    <section class="ui-card profile-checkout-contact"><div><h2>Customer information</h2><p>{{ $contact['name'] ?: $contact['email'] }} · {{ $contact['email'] }}</p>@if($contact['phone'])<p>{{ $contact['phone'] }}</p>@endif @if($contact['address'])<p>{{ $contact['address'] }}</p>@endif</div><a class="text-link" href="{{ route('account.profile') }}">Manage profile</a></section>
    @if($readOnly)
        <x-ui.alert variant="warning" title="Booking unavailable">Reservations cannot be created in read-only mode.</x-ui.alert>
    @endif
    <div class="checkout-layout">
        <div class="checkout-column">
            <section class="ui-card checkout-vehicle" aria-labelledby="checkout-vehicle-heading">
                <x-domain.vehicle-image :vehicle-id="$vehicle['id'] ?? null" :name="$vehicle['name']" :category="$vehicle['category']" :year="$vehicle['year'] ?? null" size="md" loading="eager" :show-caption="false" />
                <div class="checkout-vehicle-body">
                    <p class="eyebrow">{{ $vehicle['category'] }}</p>
                    <h2 id="checkout-vehicle-heading">{{ $vehicle['name'] }}</h2>
                    @if(!empty($vehicle['features']))<p class="checkout-muted">{{ implode(' · ', $vehicle['features']) }}</p>@endif
                </div>
            </section>
            <x-ui.card class="checkout-trip-panel">
                <div class="checkout-section">
                    <div class="checkout-line"><h2>Rental details</h2>@if(!$readOnly)<button type="button" class="text-link checkout-edit-trigger" x-ref="editTrigger" x-show="!editing" x-on:click="editing = true; $nextTick(() => document.getElementById('pickup_date').focus())" aria-controls="checkout-date-editor" x-bind:aria-expanded="editing">Edit</button>@endif</div>
                    <dl class="checkout-dates" x-show="!editing">
                        <div><dt>Pick-up</dt><dd><strong>{{ $start ? $start->format('M j, Y') : 'Date unavailable' }}</strong></dd><dd class="checkout-muted">{{ $pickupLocation }}</dd></div>
                        <div><dt>Return</dt><dd><strong>{{ $end ? $end->format('M j, Y') : 'Date unavailable' }}</strong></dd><dd class="checkout-muted">{{ $returnLocation }}</dd></div>
                    </dl>
                    @if(!$readOnly)
                    <form id="checkout-date-editor" class="checkout-date-editor" method="post" action="{{ route('booking.start') }}" x-show="editing" x-cloak
                        x-on:submit="if (saving) { $event.preventDefault(); } else { saving = true; }" x-on:pageshow.window="saving = false">
                        @csrf
                        <input type="hidden" name="vehicle_id" value="{{ $vehicle['id'] }}">
                        <div class="checkout-dates" x-data="rentalDateRange" data-today="{{ $today }}">
                            <x-forms.input label="Pick-up date" name="pickup_date" type="date" :value="$pickup" :min="$today" x-ref="pickup" x-on:change="pickupChanged()" required />
                            <x-forms.input label="Return date" name="return_date" type="date" :value="$return" :min="$start ? $start->modify('+1 day')->format('Y-m-d') : $today" x-ref="returnDate" x-on:change="syncValidity()" required />
                        </div>
                        <div class="checkout-dates">
                            <x-forms.select label="Pick-up location" name="pickup_location" :options="$locationOptions" :value="$selection['pickup_location'] ?? null" required />
                            <x-forms.select label="Return location" name="return_location" :options="$locationOptions" :value="$selection['return_location'] ?? null" required />
                        </div>
                        <p class="checkout-muted">Update your rental to refresh the price before confirming.</p>
                        <div class="checkout-edit-actions">
                            <x-ui.button type="button" variant="outline" x-bind:disabled="saving" x-on:click="$el.closest('form').reset(); editing = false; $nextTick(() => $refs.editTrigger.focus())">Cancel</x-ui.button>
                            <x-ui.button type="submit" variant="primary" x-bind:disabled="saving">Update rental</x-ui.button>
                        </div>
                    </form>
                    @endif
                </div>
            </x-ui.card>
        </div>
        <x-ui.card class="checkout-summary-panel">
            <h2>Price summary</h2>
            @if($total !== null)
                <div class="checkout-line"><span>Daily rate</span><strong>{{ $money($rate) }}</strong></div>
                <div class="checkout-line"><span>Rental duration</span><strong>{{ $days }} {{ $days === 1 ? 'day' : 'days' }}</strong></div>
                <div class="checkout-line checkout-rule"><span>Rental subtotal</span><strong>{{ $money($subtotal) }}</strong></div>
                <div class="checkout-line"><span>GST (5%)</span><strong>{{ $money($tax) }}</strong></div>
                <div class="checkout-rule checkout-section checkout-total"><span class="checkout-muted">Estimated total</span><strong class="checkout-price">CAD {{ $money($total) }}</strong><p class="checkout-muted">Includes GST. Additional fees may apply.</p></div>
            @else
                <x-ui.alert variant="warning" title="Estimate unavailable">Review the rental dates or contact the branch for pricing.</x-ui.alert>
            @endif
            <div class="checkout-confirm">
                @if(!$readOnly)
                    <form method="post" action="{{ route('booking.confirm') }}" x-data="{ submitting: false }" x-on:submit="if (submitting) { $event.preventDefault(); } else { submitting = true; }" x-on:pageshow.window="submitting = false">
                        @csrf
                        <x-ui.button type="submit" variant="primary" size="lg" x-bind:disabled="submitting || editing || saving || @js($total === null)">Confirm reservation</x-ui.button>
                    </form>
                    <p class="checkout-muted" x-show="editing" x-cloak role="status">Save or cancel your changes before confirming.</p>
                @endif
            </div>
        </x-ui.card>
    </div>
</section>
</x-layouts.client>
