@php
$navigation = [['label'=>'Overview','url'=>route('yard.dashboard'),'icon'=>'circle-check'],['label'=>'Return queue','url'=>route('yard.queue'),'icon'=>'calendar-days'],['label'=>'Detailing priority','url'=>route('yard.detailing'),'icon'=>'sparkles','current'=>request()->routeIs('yard.detailing*')],['label'=>'Reinspection','url'=>route('yard.reinspection'),'icon'=>'rotate-ccw','current'=>request()->routeIs('yard.reinspection*')],['label'=>'Fleet','url'=>route('yard.fleet'),'icon'=>'car-front','current'=>request()->routeIs('yard.fleet')]];
@endphp
<x-layouts.staff :title="$title" :navigation="$navigation">
@include('yard.operations-styles')
<section class="yop" x-data="{search:'',status:'',view:'grid'}"><p class="muted">Monitor vehicle records and inspection history.</p><div class="metrics">
@foreach(['Total records'=>[null,'blue','car-front'],'Completed'=>[['completed','reinspection_completed'],'green','circle-check'],'Sent to Office'=>[['sent_to_office'],'blue','info'],'Needs attention'=>[['reinspection_required','reinspection_in_progress','inspection_saved'],'amber','circle-alert']] as $label=>$meta)<div class="metric {{ $meta[1] }}"><span class="metric-label"><x-ui.icon :name="$meta[2]"/>{{ $label }}</span><strong>{{ count(array_filter($records,fn($r)=>$meta[0]===null||in_array($r['workflow_state'],$meta[0],true))) }}</strong></div>
@endforeach
</div>
<section class="panel"><div class="filters"><label class="field">Search vehicles<input type="search" x-model="search" placeholder="Name, plate or reference"></label><label class="field">Workflow status<select x-model="status"><option value="">All statuses</option>
@foreach(array_unique(array_column($records,'workflow_state')) as $state)<option value="{{ $state }}">{{ ucfirst(str_replace('_',' ',$state)) }}</option>
@endforeach
</select></label><button type="button" x-on:click="search='';status=''">Clear filters</button><div class="actions" role="group" aria-label="Fleet view"><button type="button" :class="view==='grid'?'primary':''" :aria-pressed="view==='grid'" x-on:click="view='grid'">Grid</button><button type="button" :class="view==='list'?'primary':''" :aria-pressed="view==='list'" x-on:click="view='list'">List</button></div></div>
<div :class="view==='grid'?'fleet-grid':'fleet-list'">
@forelse($records as $record)<article class="vehicle" x-show="(!status||status===$el.dataset.state)&&$el.dataset.search.includes(search.toLowerCase())" data-state="{{ $record['workflow_state'] }}" data-search="{{ strtolower($record['vehicle'].' '.$record['license_plate'].' '.$record['reference'].' '.$record['category']) }}"><x-domain.vehicle-image :vehicle-id="$record['vehicle_id']" :name="$record['vehicle']" :category="$record['category']" :show-caption="false"/><div><small>{{ $record['category'] }}</small><h3>{{ $record['vehicle'] }}</h3><small>{{ $record['license_plate'] }} · {{ $record['reference'] }}</small></div><div><x-domain.status-badge context="yardWorkflow" :status="$record['workflow_state']"/></div><x-ui.button variant="secondary" :href="route('yard.vehicle',$record['vehicle_id'])">Details &amp; inspection history</x-ui.button></article>
@empty
<p class="empty muted">No fleet records available.</p>
@endforelse
</div></section></section>
</x-layouts.staff>
