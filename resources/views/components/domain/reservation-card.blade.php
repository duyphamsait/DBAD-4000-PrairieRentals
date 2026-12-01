@props(['reservation','page'=>'reservations','openDetails'=>false])
@php
    $name = $reservation['vehicle'] ?? 'Vehicle unavailable';
    $status = (string) ($reservation['client_label'] ?? $reservation['status'] ?? 'Unknown');
    $tone = \App\Support\ClientStatusTone::resolve($status, $reservation['client_tone'] ?? 'neutral');
    $parse = static function($v) { if (!is_string($v)) return null; $d = \DateTimeImmutable::createFromFormat('!Y-m-d',$v); return $d && $d->format('Y-m-d') === $v ? $d : null; };
    $start = $parse($reservation['pickup_date'] ?? null);
    $end = $parse($reservation['return_date'] ?? null);
    $days = $start && $end && $end > $start ? $start->diff($end)->days : null;
    $today = $parse(now()->toDateString());
    $remaining = $page === 'active' && $end && $today ? (int) $today->diff($end)->format('%r%a') : null;
    $deadline = $remaining === null ? 'Return date unavailable' : ($remaining < 0 ? abs($remaining).' '.(abs($remaining) === 1 ? 'day' : 'days').' overdue' : ($remaining === 0 ? 'Due today' : $remaining.' '.($remaining === 1 ? 'day' : 'days').' remaining'));
    $deadlineTone = $remaining === null ? 'neutral' : ($remaining < 0 ? 'error' : ($remaining <= 2 ? 'warning' : 'success'));
    $estimate = $reservation['estimate'] ?? null;
    // Existing demo booking contract stores the estimate before tax.
    $pricing = isset($reservation['pricing']['total']) && is_numeric($reservation['pricing']['total']) ? $reservation['pricing'] : (is_numeric($estimate) ? \App\Services\RentalPricing::estimate(1,$estimate) : null);
@endphp
<article class="ui-card rp-card rp-card--compact" x-data="{ expanded: @js((bool) $openDetails) }" @if($openDetails) x-init="$nextTick(() => { $el.scrollIntoView({block: 'start'}); })" @endif x-id="['rental-details']">
    <div class="rp-identity">
        <div class="rp-thumb"><x-domain.vehicle-image :vehicle-id="$reservation['vehicle_id'] ?? null" :name="$name" :category="$reservation['category'] ?? null" :year="isset($reservation['vehicle_year']) ? (int) $reservation['vehicle_year'] : null" size="sm" :show-caption="false" /></div>
        <div class="rp-main">
            <p class="rp-reference">{{ $reservation['reference'] ?? 'Reference unavailable' }}</p>
            <h2>{{ $name }}</h2>
            <x-ui.badge :variant="$tone">{{ $status }}</x-ui.badge>
        </div>
    </div>
    <dl class="rp-dates">
        <div><dt>Pick-up</dt><dd>{{ $start?->format('M j, Y') ?? 'Date unavailable' }}</dd><dd class="rp-location">{{ ($reservation['pickup_location'] ?? '') ?: 'Location unavailable' }}</dd></div>
        <div><dt>Return</dt><dd>{{ $end?->format('M j, Y') ?? 'Date unavailable' }}</dd><dd class="rp-location">{{ ($reservation['return_location'] ?? '') ?: 'Location unavailable' }}</dd>@if($page === 'active')<dd class="rp-deadline rp-deadline--{{ $deadlineTone }}">{{ $deadline }}</dd>@endif</div>
    </dl>
    <div class="rp-side">
        @if($days)<span class="rp-duration">{{ $days }} {{ $days === 1 ? 'day' : 'days' }}</span>@endif
        @if($pricing && in_array($page,['reservations','active']))<div class="rp-price"><strong>CAD ${{ number_format($pricing['total'],2) }}</strong><small>Estimated total, including GST</small></div>@elseif(in_array($page,['reservations','active']))<span class="rp-duration">Estimate unavailable</span>@endif
        <button type="button" class="rp-detail-toggle" @click="expanded = !expanded" :aria-expanded="expanded.toString()" :aria-controls="$id('rental-details')">
            <span x-text="expanded ? 'Hide details' : 'View details'">View details</span>
            <span class="rp-toggle-icon" :class="{ 'is-expanded': expanded }" aria-hidden="true"><x-ui.icon name="chevron-down" size="sm" /></span>
        </button>
    </div>
    <div class="rp-expanded" x-show="expanded" x-cloak :id="$id('rental-details')">
        <div class="rp-expanded-grid {{ in_array($page,['reservations','active','history','returns']) ? 'rp-expanded-grid--split' : 'rp-expanded-grid--single' }}">
            <section class="rp-detail-section">
                <h3>{{ $page === 'returns' ? 'Return progress' : ($page === 'history' ? 'Rental progress' : ($page === 'reservations' ? 'Reservation progress' : 'Rental progress')) }}</h3>
                @if($page === 'reservations' && in_array($status, ['Pending','Confirmed'], true))
                    <x-domain.rental-progress :status="$status" :start="$start" />
                @elseif($page === 'active' && in_array($status, ['Active','Due soon','Overdue'], true))
                    <x-domain.rental-progress :status="$status" :start="$start" :end="$end" :deadline="$deadline" :deadline-tone="$deadlineTone" />
                @elseif($page === 'returns' && in_array($status, ['Received','Inspection','Under review'], true))
                    <x-domain.rental-progress :status="$status" :end="$end" />
                @elseif($page === 'history' && in_array($status, ['Completed','Cancelled'], true))
                    <x-domain.rental-progress :status="$status" :start="$start" :end="$end" />
                @else
                <p>{{ match($status) {'Pending'=>'Your reservation is awaiting confirmation.','Confirmed'=>'Your reservation is confirmed. Review your pick-up information before travelling.','Active'=>'Your rental is in progress.','Due soon'=>'Your scheduled return date is approaching.','Overdue'=>'Your scheduled return date has passed. Contact the rental branch.','Received'=>'Your vehicle return has been received.','Inspection'=>'Your vehicle inspection is in progress.','Under review'=>'Your return is being reviewed.','Completed'=>'Your rental is complete.','Cancelled'=>'This reservation was cancelled.',default=>'Further status information is unavailable.'} }}</p>
                @endif
            </section>
            @if($page === 'returns')
                <section class="rp-detail-section">
                    <h3>Return summary</h3>
                    <dl class="rp-breakdown">
                        <div><dt>Scheduled return</dt><dd>{{ $end?->format('M j, Y') ?? 'Date unavailable' }}</dd></div>
                        <div><dt>Return location</dt><dd>{{ ($reservation['return_location'] ?? '') ?: 'Location unavailable' }}</dd></div>
                        <div><dt>Current status</dt><dd><x-domain.status-text :status="$status" :tone="$tone" /></dd></div>
                    </dl>
                    <div class="rp-return-next">
                        <h4>What happens next?</h4>
                        <p>{{ match($status) {'Received'=>'The rental team will process your return and arrange the vehicle inspection.','Inspection'=>'The rental team is checking the vehicle before finalizing your return.','Under review'=>'The rental team is reviewing your return before it can be finalized.',default=>'Check your return status for further updates.'} }}</p>
                    </div>
                </section>
            @elseif($page === 'history')
                <section class="rp-detail-section">
                    <h3>Rental summary</h3>
                    <dl class="rp-breakdown">
                        <div><dt>Scheduled rental duration</dt><dd>{{ $days !== null ? $days.' '.($days === 1 ? 'day' : 'days') : 'Not available' }}</dd></div>
                        <div><dt>Final status</dt><dd><x-domain.status-text :status="$status" :tone="$tone" /></dd></div>
                        <div class="rp-history-cost"><dt>Final rental cost</dt><dd>Not available</dd></div>
                    </dl>
                </section>
            @elseif(in_array($page,['reservations','active']))
                <section class="rp-detail-section">
                    <h3>Price breakdown</h3>
                    @if(isset($pricing['subtotal'],$pricing['tax'],$pricing['total']))
                        <dl class="rp-breakdown">
                            @if($days && is_numeric($pricing['subtotal']))<div><dt>Average daily subtotal</dt><dd>${{ number_format($pricing['subtotal'] / $days,2) }}</dd></div>@endif
                            <div><dt>Subtotal</dt><dd>${{ number_format($pricing['subtotal'],2) }}</dd></div>
                            <div><dt>GST (5%)</dt><dd>${{ number_format($pricing['tax'],2) }}</dd></div>
                            <div class="rp-breakdown-total"><dt>Estimated total (CAD)</dt><dd>${{ number_format($pricing['total'],2) }}</dd></div>
                        </dl>
                    @else<p>Detailed pricing is unavailable.</p>@endif
                </section>
            @endif
        </div>
    </div>
</article>
