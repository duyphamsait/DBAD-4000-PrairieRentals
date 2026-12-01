@props(['status', 'start' => null, 'end' => null, 'deadline' => null, 'deadlineTone' => 'neutral'])
@php
    $confirmed = $status === 'Confirmed';
@endphp
@if(in_array($status, ['Received','Inspection','Under review'], true))
<ol class="rp-progress rp-progress--timeline">
    <li class="rp-step {{ $status === 'Received' ? 'rp-step--current rp-return-received' : 'rp-step--done' }}" @if($status === 'Received') aria-current="step" @endif>
        <span class="rp-progress-icon {{ $status === 'Received' ? 'rp-return-info' : 'rp-progress-done' }}" aria-hidden="true"><x-ui.icon :name="$status === 'Received' ? 'car-front' : 'circle-check'" size="sm" /></span>
        <div><strong>Vehicle return received</strong><p>{{ $status === 'Received' ? 'Current status: Received' : 'Return is being processed' }}</p></div>
    </li>
    <li class="rp-step {{ $status === 'Inspection' ? 'rp-step--current' : ($status === 'Received' ? 'rp-step--future' : '') }}" @if($status === 'Inspection') aria-current="step" @endif>
        <span class="rp-progress-icon {{ $status === 'Inspection' ? 'rp-progress-wait' : '' }}" aria-hidden="true"><x-ui.icon name="search" size="sm" /></span>
        <div><strong>Vehicle inspection</strong><p>{{ match($status) {'Received'=>'Awaiting inspection','Inspection'=>'Inspection in progress',default=>'Inspection outcome not available'} }}</p></div>
    </li>
    @if($status === 'Under review')
    <li class="rp-step rp-step--current" aria-current="step">
        <span class="rp-progress-icon rp-progress-wait" aria-hidden="true"><x-ui.icon name="circle-alert" size="sm" /></span>
        <div><strong>Return under review</strong><p>The rental team is reviewing your return.</p></div>
    </li>
    @endif
    <li class="rp-step rp-step--future">
        <span class="rp-progress-icon" aria-hidden="true"><x-ui.icon name="circle-check" size="sm" /></span>
        <div><strong>Return finalized</strong><p>Not yet completed</p></div>
    </li>
</ol>
@elseif(in_array($status, ['Active','Due soon','Overdue'], true))
<ol class="rp-progress rp-progress--timeline">
    <li class="rp-step rp-step--done">
        <span class="rp-progress-icon rp-progress-done" aria-hidden="true"><x-ui.icon name="circle-check" size="sm" /></span>
        <div><strong>Rental started</strong><p>{{ $start ? 'Scheduled pick-up: '.$start->format('M j, Y') : 'Pick-up date unavailable' }}</p></div>
    </li>
    <li class="rp-step rp-step--current rp-active-step--{{ $deadlineTone }}" aria-current="step">
        <span class="rp-progress-icon rp-deadline--{{ $deadlineTone }}" aria-hidden="true"><x-ui.icon :name="$deadlineTone === 'error' ? 'circle-alert' : 'key-round'" size="sm" /></span>
        <div><strong>Rental in progress</strong><p>{{ $deadline ?? 'Return date unavailable' }}</p></div>
    </li>
    <li class="rp-step rp-step--future">
        <span class="rp-progress-icon" aria-hidden="true"><x-ui.icon name="calendar-days" size="sm" /></span>
        <div><strong>Scheduled return</strong><p>{{ $end?->format('M j, Y') ?? 'Date unavailable' }}</p></div>
    </li>
</ol>
@elseif(in_array($status, ['Completed','Cancelled'], true))
<ol class="rp-progress rp-progress--timeline">
    <li class="rp-step">
        <span class="rp-progress-icon" aria-hidden="true"><x-ui.icon name="calendar-days" size="sm" /></span>
        <div><strong>Scheduled pick-up</strong><p>{{ $start?->format('M j, Y') ?? 'Date unavailable' }}</p></div>
    </li>
    <li class="rp-step">
        <span class="rp-progress-icon" aria-hidden="true"><x-ui.icon name="calendar-days" size="sm" /></span>
        <div><strong>Scheduled return</strong><p>{{ $end?->format('M j, Y') ?? 'Date unavailable' }}</p></div>
    </li>
    <li class="rp-step {{ $status === 'Completed' ? 'rp-step--done' : 'rp-step--cancelled' }}">
        <span class="rp-progress-icon {{ $status === 'Completed' ? 'rp-progress-done' : '' }}" aria-hidden="true"><x-ui.icon :name="$status === 'Completed' ? 'circle-check' : 'calendar-x'" size="sm" /></span>
        <div><strong>{{ $status === 'Completed' ? 'Rental completed' : 'Reservation cancelled' }}</strong><p>Final recorded status</p></div>
    </li>
</ol>
@else
<ol class="rp-progress rp-progress--timeline">
    <li class="rp-step rp-step--done">
        <span class="rp-progress-icon rp-progress-done" aria-hidden="true"><x-ui.icon name="circle-check" size="sm" /></span>
        <div><strong>Reservation submitted</strong><p>Completed</p></div>
    </li>
    <li class="rp-step {{ $confirmed ? 'rp-step--done' : 'rp-step--current' }}" @if(!$confirmed) aria-current="step" @endif>
        <span class="rp-progress-icon {{ $confirmed ? 'rp-progress-done' : 'rp-progress-wait' }}" aria-hidden="true"><x-ui.icon :name="$confirmed ? 'circle-check' : 'clock-3'" size="sm" /></span>
        <div><strong>{{ $confirmed ? 'Reservation confirmed' : 'Awaiting confirmation' }}</strong><p>{{ $confirmed ? 'Completed' : 'Your booking has not been confirmed yet.' }}</p></div>
    </li>
    <li class="rp-step rp-step--future" @if($confirmed) aria-current="step" @endif>
        <span class="rp-progress-icon" aria-hidden="true"><x-ui.icon name="calendar-days" size="sm" /></span>
        <div><strong>Vehicle pick-up</strong><p>{{ $start ? 'Scheduled for '.$start->format('M j, Y') : 'Date unavailable' }}</p></div>
    </li>
</ol>

@endif
