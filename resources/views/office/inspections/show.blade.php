<x-layouts.staff :title="$title" role="office" :navigation="$navigation">
@php
 $data = $record['workflow_data'] ?? [];
 $state = $record['workflow_state'];
 $label = match($state) {'sent_to_office'=>'Needs Office review','reinspection_completed'=>'Result ready','reinspection_required'=>'Awaiting Yard','reinspection_in_progress'=>'Yard inspecting',default=>ucfirst(str_replace('_',' ',$state))};
 $tone = match($state) {'sent_to_office'=>'warning','reinspection_completed'=>'success','reinspection_required','reinspection_in_progress'=>'info',default=>'neutral'};
 $damages = array_filter(is_array($data['damages']??null)?$data['damages']:[], 'is_array');
 $photos = array_map(fn($photo)=>[...$photo,'src'=>route('office.inspections.evidence',['reference'=>$record['reference'],'photo'=>$photo['id']??'']),'alt'=>$photo['name']??'Inspection evidence'],array_filter(is_array($data['photos']??null)?$data['photos']:[],'is_array'));
 $events = array_reverse(array_filter(is_array($data['events']??null)?$data['events']:[],'is_array'));
@endphp
<div class="office-pages office-inspection-detail">
 <div class="office-inspection-heading"><a href="{{ route('office.inspections.index') }}">← Back to inspection reviews</a><strong>{{ $record['reference'] }}</strong><x-ui.badge :variant="$tone">{{ $label }}</x-ui.badge></div>
 <x-feedback.action-feedback :success="session('office_success')" :error="session('office_error')"/>
 <x-ui.card size="sm" class="office-inspection-panel">
 <div class="office-inspection-vehicle"><x-domain.vehicle-image :vehicle-id="$record['vehicle_id'] ?? null" :name="$record['vehicle']" :category="$record['category']" size="md" :show-caption="false"/><div><h2>{{ $record['vehicle'] }}</h2><p>{{ $record['category'] }}</p><strong>{{ $record['license_plate'] ?: 'Plate unavailable' }}</strong><p><x-ui.icon name="map-pin" size="sm"/> {{ $record['return_location'] ?: 'Branch unavailable' }}</p></div><div><p>Inspection status</p><strong>{{ ucfirst(str_replace('_',' ',$state)) }}</strong></div></div>
 </x-ui.card>
 <x-ui.card size="sm" class="office-inspection-panel"><h2><x-ui.icon name="clipboard-list"/> Return readings</h2><dl class="office-inspection-readings">
 @foreach(['Odometer'=>$data['odometer']??'Not recorded','Fuel level'=>$data['fuel_level']??'Not recorded','Battery'=>$data['checkout_battery_percent']??'Not applicable or unavailable','Yard notes'=>$data['notes']??'No Yard notes recorded'] as $key=>$value)
 <div><dt>{{ $key }}</dt><dd>{{ $value }}</dd></div>
 @endforeach
 </dl></x-ui.card>
 <x-ui.card size="sm" class="office-inspection-panel"><h2><x-ui.icon name="clipboard-list"/> Five-area inspection</h2><ul class="office-inspection-areas">
 @foreach(\App\Services\GuidedInspection::AREAS as $key=>$area)
 @php
 $result=$data['guided_areas'][$key]??null;
 @endphp
 <li><strong>{{ $area['title'] }}</strong><span>{{ is_array($result)?($result['condition']??'Not recorded'):'Not recorded' }}</span>
 @if(is_array($result)&&!empty($result['description']))<p>{{ $result['description'] }}</p>@endif
 </li>
 @endforeach
 </ul></x-ui.card>
 <div class="office-inspection-pair">
 <x-ui.card size="sm" class="office-inspection-panel"><h2><x-ui.icon name="triangle-alert"/> Damage findings <span class="office-inspection-count">{{ count($damages) }}</span></h2>
 @forelse($damages as $damage)
 <x-ui.alert variant="warning" title="{{ $damage['location']??'Damage location not recorded' }}">{{ ucfirst($damage['severity']??'Severity unavailable') }} · {{ $damage['description']??'No description recorded' }}</x-ui.alert>
 @empty<p>No damage findings are recorded.</p>@endforelse
 </x-ui.card>
 <x-ui.card size="sm" class="office-inspection-panel"><h2><x-ui.icon name="eye"/> Evidence photos <span class="office-inspection-count">{{ count($photos) }}</span></h2>
 @if(count($photos))<x-feedback.photo-lightbox :photos="$photos"/>@else<p class="office-inspection-empty"><x-ui.icon name="info"/> No evidence photos are attached.</p>@endif
 </x-ui.card></div>
 <x-ui.card size="sm" class="office-inspection-panel"><h2><x-ui.icon name="clock-3"/> Yard activity</h2><ol class="office-inspection-timeline">
 @forelse($events as $event)<li><strong>{{ $event['label']??'Workflow event' }}</strong><span>{{ $event['by']??'Staff unavailable' }} · {{ $event['at']??'Time unavailable' }}</span></li>@empty<li class="office-inspection-no-event">No activity recorded.</li>@endforelse
 </ol></x-ui.card>
@if(in_array($record['workflow_state'],['sent_to_office','reinspection_completed'],true))<x-ui.card size="sm" class="office-inspection-panel"><h2>Office review action</h2><p>Completing the return records completion only. No customer liability or charge decision is made by this demo.</p><form x-data="{action:'complete',busy:false}" x-ref="review" method="post" action="{{ route('office.inspections.action',$record['reference']) }}" @submit="if(!busy){$event.preventDefault();$refs.confirm.showModal()}else{busy=true}">@csrf<input type="hidden" name="action" x-bind:value="action"><x-forms.textarea name="reason" label="Review note" required minlength="8" maxlength="500" help="Record the basis for completion or explain why a second Yard inspection is needed."/><div class="ui-actions"><button type="button" class="ui-button ui-button--primary" x-on:click="action='complete';$refs.confirm.showModal()"><x-ui.icon name="check" size="sm"/> Complete review without charges</button><button type="button" class="ui-button ui-button--secondary" x-on:click="action='reinspection';$refs.confirm.showModal()"><x-ui.icon name="rotate-ccw" size="sm"/> Request reinspection</button></div><dialog x-ref="confirm" class="office-confirm-dialog" aria-labelledby="office-confirm-title" aria-describedby="office-confirm-description"><h2 id="office-confirm-title">Review this Office action</h2><p id="office-confirm-description" x-text="action==='complete'?'Complete the return record without recording any customer charge or liability decision?':'Send a reinspection request to Yard Staff? Your review note will be included.'"></p><div><button type="button" class="ui-button ui-button--outline" x-on:click="$refs.confirm.close()">Go back</button><button type="button" class="ui-button ui-button--primary" x-bind:disabled="busy" x-on:click="busy=true;$refs.confirm.close();$nextTick(()=>$refs.review.requestSubmit())"><span x-show="!busy">Confirm action</span><span x-show="busy">Submitting…</span></button></div><p role="status" aria-live="polite" x-show="busy">Submitting your Office review…</p></dialog></form></x-ui.card>@if($record['workflow_state']==='reinspection_completed')<x-ui.card size="sm" class="office-inspection-panel"><h2>Reinspection result</h2><p>{{ $record['workflow_data']['reinspection_result']['result']??'Submitted; details unavailable' }}</p><p>{{ $record['workflow_data']['reinspection_result']['result_notes']??'No additional notes' }}</p><p>Review this result with Yard Staff. Customer liability and charges remain unassessed.</p></x-ui.card>@endif @endif

</div>
</x-layouts.staff>
