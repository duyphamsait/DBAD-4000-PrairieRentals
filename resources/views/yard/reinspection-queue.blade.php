@php
$navigation = [['label'=>'Overview','url'=>route('yard.dashboard'),'icon'=>'circle-check'],['label'=>'Return queue','url'=>route('yard.queue'),'icon'=>'calendar-days'],['label'=>'Detailing priority','url'=>route('yard.detailing'),'icon'=>'sparkles','current'=>request()->routeIs('yard.detailing*')],['label'=>'Reinspection','url'=>route('yard.reinspection'),'icon'=>'rotate-ccw','current'=>request()->routeIs('yard.reinspection*')],['label'=>'Fleet','url'=>route('yard.fleet'),'icon'=>'car-front','current'=>request()->routeIs('yard.fleet')]];
@endphp
<x-layouts.staff :title="$title" :navigation="$navigation">
@include('yard.operations-styles')
<section class="yop" x-data="{search:'',status:''}"><p class="muted">Review follow-up requests and record inspection results.</p><div class="metrics">
@foreach(['reinspection_required'=>['Requested','amber','clipboard-list'],'reinspection_in_progress'=>['In progress','blue','clock-3']] as $state=>$meta)<div class="metric {{ $meta[1] }}"><span class="metric-label"><x-ui.icon :name="$meta[2]"/>{{ $meta[0] }}</span><strong>{{ count(array_filter($records,fn($r)=>$r['workflow_state']===$state)) }}</strong></div>
@endforeach
<div class="metric purple"><span class="metric-label"><x-ui.icon name="rotate-ccw"/>Open requests</span><strong>{{ count($records) }}</strong></div></div>
<section class="panel"><div class="filters"><label class="field">Search vehicle<input type="search" x-model="search" placeholder="Name, plate or reference"></label><label class="field">Status<select x-model="status"><option value="">All open requests</option><option value="reinspection_required">Requested</option><option value="reinspection_in_progress">In progress</option></select></label><button type="button" x-on:click="search='';status=''">Clear filters</button></div>
@forelse($records as $record)<article class="vehicle reinspect" x-show="(!status||status===$el.dataset.state)&&$el.dataset.search.includes(search.toLowerCase())" data-state="{{ $record['workflow_state'] }}" data-search="{{ strtolower($record['vehicle'].' '.$record['license_plate'].' '.$record['reference']) }}"><x-domain.vehicle-image :vehicle-id="$record['vehicle_id']" :name="$record['vehicle']" :category="$record['category']" :show-caption="false"/><div><h3>{{ $record['vehicle'] }}</h3><small>{{ $record['license_plate'] }} · {{ $record['reference'] }}</small><p class="muted">Return: {{ $record['return_date'] }}</p><p class="muted">{{ $record['return_location'] ?: 'Location unavailable' }}</p><x-domain.status-badge context="yardWorkflow" :status="$record['workflow_state']"/></div><div class="reason"><strong>Reason for reinspection</strong><p>{{ $record['workflow_data']['reinspection_reason'] ?? 'Follow-up requested' }}</p></div><x-ui.button :href="route('yard.return',$record['reference'])">Open reinspection</x-ui.button></article>
@empty
<p class="empty muted">No pending requests. New work will appear here when available.</p>
@endforelse
</section></section>
</x-layouts.staff>
