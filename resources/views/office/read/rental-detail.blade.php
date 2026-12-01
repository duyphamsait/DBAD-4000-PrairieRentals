<x-layouts.staff :title="$title" role="office" :navigation="$navigation">
@php
    $state = $record['workflow_state'];
    $status = match ($state) { 'completed' => 'Completed', 'sent_to_office' => 'Under review', 'reinspection_completed' => 'Reinspection completed', default => 'Unknown' };
    $tone = $state === 'completed' ? 'success' : 'warning';
    $dateLabel = fn ($value) => $value ? \Illuminate\Support\Carbon::parse($value)->format('M j, Y') : 'Not recorded';
    $workflow = $record['workflow_data'];
    $events = is_array($workflow['events'] ?? null) ? array_filter($workflow['events'], 'is_array') : [];
    $damages = is_array($workflow['damages'] ?? null) ? $workflow['damages'] : [];
    $photos = is_array($workflow['photos'] ?? null) ? $workflow['photos'] : [];
@endphp
<div class="office-pages office-reservation-detail">
    <div class="office-detail-heading">
        <a href="{{ route('office.history') }}">← Back to rental history</a>
        <strong>{{ $record['reference'] }}</strong>
        <x-ui.badge :variant="$tone">{{ $status }}</x-ui.badge>
    </div>
    <div class="office-detail-layout">
        <x-ui.card size="sm" class="office-detail-panel office-detail-summary">
            <h2>Vehicle information</h2>
            <div class="office-detail-vehicle">
                <x-domain.vehicle-image :vehicle-id="$record['vehicle_id']" :name="$record['vehicle']" :category="$record['category']" size="md" :show-caption="false"/>
                <div><h3>{{ $record['vehicle'] ?: 'Not recorded' }}</h3><p>{{ $record['category'] ?: 'Not recorded' }}</p><dl><dt>License plate</dt><dd>{{ $record['license_plate'] ?: 'Not recorded' }}</dd></dl></div>
                <div class="office-detail-estimate"><h2><x-ui.icon name="receipt"/> Rental estimate</h2><strong class="office-detail-amount">{{ is_numeric($record['estimate']) ? 'CAD $'.number_format((float)$record['estimate'],2) : 'Not recorded' }}</strong><p>Saved estimate, not a payment receipt.</p></div>
            </div>
        </x-ui.card>
        <x-ui.card size="sm" class="office-detail-panel">
            <h2>Rental schedule</h2>
            <div class="office-detail-schedule">
                <div><h3 class="office-detail-pickup"><x-ui.icon name="calendar-days"/> Pickup</h3><strong>{{ $dateLabel($record['pickup_date']) }}</strong><p>{{ $record['pickup_location'] ?: 'Branch unavailable' }}</p></div>
                <div><h3 class="office-detail-return"><x-ui.icon name="calendar-days"/> Return</h3><strong>{{ $dateLabel($record['return_date']) }}</strong><p>{{ $record['return_location'] ?: 'Branch unavailable' }}</p></div>
            </div>
        </x-ui.card>
        <x-ui.card size="sm" class="office-detail-panel">
            <h2><x-ui.icon name="user-round"/> Customer information</h2>
            <dl><dt>Name</dt><dd>{{ $customerName ?: 'Not recorded' }}</dd><dt>Customer account</dt><dd>{{ $record['client_email'] ?: 'Not recorded' }}</dd></dl>
        </x-ui.card>
        <x-ui.card size="sm" class="office-detail-panel">
            <h2><x-ui.icon name="clipboard-list"/> Inspection summary</h2>
            <dl><dt>Review status</dt><dd><x-ui.badge :variant="$tone">{{ $status }}</x-ui.badge></dd><dt>Recorded evidence</dt><dd>{{ count($damages) }} findings · {{ count($photos) }} photos</dd></dl>
            <div><a class="ui-button ui-button--outline ui-button--sm" href="{{ route('office.inspections.show',$record['reference']) }}"><x-ui.icon name="eye" size="sm"/> View inspection report</a></div>
        </x-ui.card>
        <x-ui.card size="sm" class="office-detail-panel">
            <h2><x-ui.icon name="clock-3"/> Rental activity</h2>
            @if($events)
                <ol class="office-event-list office-detail-timeline">
                    @foreach(array_reverse($events) as $event)
                        <li><strong>{{ $event['label'] ?? 'Workflow event' }}</strong><span>{{ !empty($event['at']) ? \Illuminate\Support\Carbon::parse($event['at'])->format('M j, Y g:i A') : 'Time unavailable' }} · {{ $event['by'] ?? 'Staff unavailable' }}</span></li>
                    @endforeach
                </ol>
            @else
                <p>No activity events recorded.</p>
            @endif
        </x-ui.card>
    </div>
</div>
</x-layouts.staff>
