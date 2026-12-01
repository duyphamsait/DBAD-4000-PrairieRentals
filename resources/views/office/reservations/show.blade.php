<x-layouts.staff :title="$title" role="office" :navigation="$navigation">
<div class="office-pages office-reservation-detail">
  <div class="office-detail-heading"><a href="{{ route('office.reservations.index') }}">← Back to reservations</a><strong>{{ $record['reference'] }}</strong><x-ui.badge :variant="\App\Support\ClientStatusTone::resolve((string)($record['booking_status']?:$record['workflow_state']))">{{ $record['booking_status'] ?: ucfirst($record['workflow_state']) }}</x-ui.badge></div>
  <x-feedback.action-feedback :success="session('office_success')" :error="session('office_error')" :notice="session('office_notice')"/>
  <div class="office-detail-layout">
  <x-ui.card size="sm" class="office-detail-panel office-detail-summary">
    <div class="office-detail-heading"><h2>Vehicle information</h2></div>
    <div class="office-detail-vehicle">
      <x-domain.vehicle-image :vehicle-id="$record['vehicle_id']" :name="$record['vehicle']" :category="$record['category']" size="md" :show-caption="false"/>
      <div><h3>{{ $record['vehicle'] ?: 'Vehicle not assigned' }}</h3><p>{{ $record['category'] ?: 'Vehicle category unavailable' }}</p><dl><dt>License plate</dt><dd>{{ $record['license_plate'] ?: 'Not recorded' }}</dd></dl></div>
      <div class="office-detail-estimate"><h2><x-ui.icon name="receipt"/> Rental estimate</h2><p>Saved rental estimate</p><strong class="office-detail-amount">{{ $record['estimate']!==null?'CAD $'.number_format((float)$record['estimate'],2):'Amount unavailable' }}</strong></div>
    </div>
    @if($riskReason)
      <x-ui.alert variant="warning" title="At-risk reservation">{{ $riskReason }}</x-ui.alert>
    @endif
  </x-ui.card>
  <x-ui.card size="sm" class="office-detail-panel">
    <h2>Rental schedule</h2>
    <div class="office-detail-schedule">
      <div><h3 class="office-detail-pickup"><x-ui.icon name="calendar-days"/> Pickup</h3><strong>{{ $record['pickup_date'] ? \Illuminate\Support\Carbon::parse($record['pickup_date'])->format('M j, Y') : 'Date unavailable' }}</strong><p>{{ $record['pickup_location'] ?: 'Branch unavailable' }}</p><p>Time not recorded</p></div>
      <div><h3 class="office-detail-return"><x-ui.icon name="calendar-days"/> Return</h3><strong>{{ $record['return_date'] ? \Illuminate\Support\Carbon::parse($record['return_date'])->format('M j, Y') : 'Date unavailable' }}</strong><p>{{ $record['return_location'] ?: 'Branch unavailable' }}</p></div>
    </div>
  </x-ui.card>
  <x-ui.card size="sm" class="office-detail-panel"><h2><x-ui.icon name="user-round"/> Customer information</h2><dl><dt>Customer account</dt><dd>{{ $record['client_email'] }}</dd><dt>Reservation reference</dt><dd>{{ $record['reference'] }}</dd></dl></x-ui.card>

  @if($undoToken && !empty($record['workflow_data']['reassignment']))
    @php
      $assignment=$record['workflow_data']['reassignment'];
    @endphp
    <x-ui.card class="office-undo-card office-detail-wide"><div><p class="eyebrow">Recent vehicle change</p><h2>{{ $assignment['from_vehicle'] }} → {{ $assignment['to_vehicle'] }}</h2><p>Undo remains available until {{ \Illuminate\Support\Carbon::parse($assignment['undo_until'])->format('g:i:s A') }} if the original vehicle still meets eligibility checks.</p></div><form method="post" action="{{ route('office.reassignments.undo',['reference'=>$record['reference'],'operation'=>$assignment['operation_id']]) }}">@csrf<input type="hidden" name="undo_token" value="{{ $undoToken }}"><x-ui.button type="submit" variant="outline">Undo reassignment</x-ui.button></form></x-ui.card>
  @endif

  <x-ui.card size="sm" class="office-page-panel office-detail-wide"><x-slot:header><div><h2>Vehicle reassignment</h2><p>All four checks must be verified. Office approval is required before any record changes.</p></div></x-slot:header>
    @if($errors->any())<x-ui.alert variant="error" title="Review the replacement selection">{{ $errors->first() }}</x-ui.alert>@endif
    <ul class="office-detail-checks"><li>Confirmed readiness</li><li>Matching vehicle category</li><li>Matching pickup branch</li><li>No overlapping reservation</li></ul>
    @php
      $eligibleCandidates=array_values(array_filter($candidates,fn($item)=>$item['eligible']));
    @endphp
    @if(!$eligibleCandidates)
      <div class="office-detail-empty"><h3><x-ui.icon name="info"/> No eligible replacement verified</h3><p>No alternative vehicle currently meets all four requirements.</p><a href="{{ route('office.fleet.index') }}" class="ui-button ui-button--outline ui-button--sm"><x-ui.icon name="car-front" size="sm"/> Review fleet records</a></div>
    @else
      <form method="post" action="{{ route('office.reservations.reassignment.review',$record['reference']) }}" class="office-reassignment-form">@csrf<input type="hidden" name="operation_id" value="{{ $operationId }}"><input type="hidden" name="expected_vehicle_id" value="{{ $record['vehicle_id'] }}"><input type="hidden" name="source" value="manual">
        <fieldset><legend>Eligible replacements</legend><div class="office-candidate-list">
        @foreach($candidates as $candidate)<label class="office-candidate {{ $candidate['eligible']?'':'office-candidate--blocked' }}"><input type="radio" name="replacement_vehicle_id" value="{{ $candidate['id'] }}" @disabled(!$candidate['eligible']) @checked($candidate['eligible'] && (string)$candidate['id']===(string)$eligibleCandidates[0]['id'])><span><strong>{{ $candidate['name'] }}</strong><small>{{ $candidate['category'] }} · {{ $candidate['location_name'] }}</small>@if($candidate['eligible'])<small>Ready · verified in {{ $candidate['readiness_source'] }} · no overlapping booking</small>@else<small>{{ implode(' ', $candidate['reasons']) }}</small>@endif</span><x-ui.badge :variant="$candidate['eligible']?'success':'neutral'">{{ $candidate['eligible']?'Eligible':'Not verified' }}</x-ui.badge></label>@endforeach
        </div></fieldset>
        <x-forms.textarea label="Reason for reassignment" name="reason" rows="3" maxlength="500" required help="Describe the recorded reservation issue. Do not enter a customer liability or billing decision."></x-forms.textarea>
        <x-ui.button type="submit" variant="primary">Review reassignment</x-ui.button>
      </form>
    @endif
  </x-ui.card>
  </div>
  <x-ui.card size="sm" class="office-page-panel office-detail-wide"><x-slot:header><div><h2>Reservation activity</h2></div></x-slot:header>
    @php
      $events=is_array($record['workflow_data']['events']??null)?$record['workflow_data']['events']:[];
    @endphp
    @if($events)<ol class="office-event-list office-detail-timeline">@foreach(array_reverse($events) as $event)@if(is_array($event))<li><strong>{{ $event['label'] ?? 'Reservation updated' }}</strong><span>{{ !empty($event['at']) ? \Illuminate\Support\Carbon::parse($event['at'])->format('M j, Y g:i A') : 'Time unavailable' }} · {{ $event['by'] ?? 'Staff unavailable' }}</span></li>@endif @endforeach</ol>@else<p>No activity events are recorded for this reservation.</p>@endif
  </x-ui.card>
</div>
</x-layouts.staff>
