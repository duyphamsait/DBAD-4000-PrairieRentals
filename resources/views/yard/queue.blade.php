@php
$navigation = [['label'=>'Overview','url'=>route('yard.dashboard'),'icon'=>'car-front'],['label'=>'Return queue','url'=>route('yard.queue'),'current'=>true,'icon'=>'calendar-days'],['label'=>'Reinspection','url'=>route('yard.reinspection'),'icon'=>'rotate-ccw'],['label'=>'Fleet','url'=>route('yard.fleet'),'icon'=>'car-front']];
$store=app(\App\Services\DemoWorkflowStore::class);
$tasks=collect(app(\App\Services\YardTaskQueue::class)->rows($store,app(\App\Services\DetailingQueue::class)))->where('type','Return / inspection')->values()->all();
$byRef=collect($records)->keyBy('reference');
$details=[];
foreach($tasks as &$task){
 $record=$byRef->get($task['reference'],[]); $data=$record['workflow_data']??[];
 $image=app(\App\Services\VehicleImageCatalog::class)->find($record['vehicle_id']??null,$task['vehicle'],$record['category']??null,null);
 $task['plate']=$record['license_plate']??null; $task['location']=$record['return_location']??null; $task['image']=$image?asset($image['path']):null;
 $details[$task['key']]=['category'=>$record['category']??null,'plate'=>$task['plate'],'location'=>$task['location'],'pickup'=>$record['pickup_date']??null,'return'=>$record['return_date']??null,'odometer'=>$data['odometer']??null,'fuel'=>$data['fuel_level']??null,'condition'=>$data['condition']??null,'damageCount'=>isset($data['damages'])&&is_array($data['damages'])?count($data['damages']):null,'image'=>$task['image'],'history'=>!empty($record['vehicle_id'])?route('yard.vehicle',$record['vehicle_id']):null];
}
unset($task);
@endphp
<x-layouts.staff title="Return queue" :navigation="$navigation">
@include('yard.overview-styles')
@include('yard.return-queue-styles')
<div class="yov overview-v2 yrq" x-data="yardReturnQueue(@js($tasks), @js($details))">
<p>Manage vehicle returns and inspections.</p>
<section class="yrq-summary" aria-label="Return queue quick filters">
@foreach([['Awaiting inspection','Awaiting inspection','clock-3','warning'],['Inspection in progress','In progress','rotate-ccw','info'],['review','Review / submission','calendar-days','review']] as $item)
<button type="button" class="yov-kpi yrq-kpi--{{ $item[3] }}" :aria-pressed="group === @js($item[0])" @click="setGroup(@js($item[0]))"><x-domain.rental-summary-card :label="$item[1]" :count="count(array_filter($tasks,fn($t)=>$item[0]==='review'?!in_array($t['status'],['Awaiting inspection','Inspection in progress'],true):$t['status']===$item[0]))" :icon="$item[2]" :tone="$item[3]"/><span class="ov-stat-action">View tasks <span aria-hidden="true">→</span></span></button>
@endforeach
</section>
<section class="ui-card yov-card yrq-list" aria-labelledby="yrq-title">
<header class="yov-head"><h2 id="yrq-title">Vehicle returns</h2><small role="status" x-text="filtered.length+' of '+rows.length+' records'"></small></header>
<div class="yov-tabs" role="group" aria-label="Return status filters">
<button type="button" :aria-pressed="group===''" @click="setGroup('')">All</button>
<button type="button" :aria-pressed="group==='Awaiting inspection'" @click="setGroup('Awaiting inspection')">Awaiting inspection</button>
<button type="button" :aria-pressed="group==='Inspection in progress'" @click="setGroup('Inspection in progress')">In progress</button>
<button type="button" :aria-pressed="group==='review'" @click="setGroup('review')">Review / submission</button>
</div>
<div class="yrq-filters"><label>Search<input type="search" x-model="search" @input="page=1" placeholder="Vehicle, plate or reference"></label><label>Priority<select x-model="priority" @change="page=1"><option value="">All priorities</option><option>Urgent</option><option>High</option><option>Normal</option><option>Low</option><option value="Unscheduled">Unassigned</option></select></label><label>Sort<select x-model="sort" @change="page=1"><option value="due">Earliest return</option><option value="priority">Highest priority</option><option value="vehicle">Vehicle name</option></select></label><button type="button" class="yov-link" @click="resetQueue()" :disabled="!search&&!priority&&!group&&sort==='due'">Clear filters</button></div>
<div x-show="!ready" role="status">Loading return queue…</div>
<div class="yrq-records" x-show="ready" x-cloak>
<template x-for="r in visible" :key="r.key"><article class="yrq-record">
<div class="yrq-identity"><div class="yrq-image"><template x-if="r.image"><img :src="r.image" alt="" loading="lazy"></template><span x-show="!r.image"><x-ui.icon name="car-front" size="lg"/><span class="yov-sr-only">Vehicle image unavailable</span></span></div><div><h3><button type="button" class="yov-vehicle-link" @click="openVehicle(r,$event.currentTarget)" x-text="r.vehicle">Vehicle details</button></h3><small x-text="r.reference"></small><small x-text="r.plate || 'Plate unavailable'"></small></div></div>
<dl class="yrq-meta"><div><dt>Return date</dt><dd x-text="formatDue(r.due)"></dd></div><div><dt>Location</dt><dd><x-ui.icon name="map-pin" size="sm"/><span x-text="r.location || 'Not available'"></span></dd></div></dl>
<div class="yrq-state"><div><small>Status</small><span class="yov-semantic" :data-tone="tone(r)">@include('components.domain.yard-status-icon')<span x-text="r.status"></span></span></div><div><small>Priority</small><span class="yov-semantic" :data-tone="priorityTone(r.priority)">@include('components.domain.yard-priority-icon')<span x-text="priorityLabel(r.priority)"></span></span></div></div>
<a class="ui-button ui-button--primary yrq-action" :href="r.url" x-text="actionLabel(r)"></a>
</article></template>
<div class="yrq-empty" x-show="!filtered.length"><x-ui.icon name="calendar-days" size="lg"/><h3 x-text="rows.length?'No matching returns':'No returns awaiting work'">No returns</h3><p x-text="rows.length?'Clear filters to see all returns.':'New returns will appear here when available.'"></p><button type="button" class="yov-link" x-show="rows.length" @click="resetQueue()">Clear filters</button></div>
</div>
<footer class="yov-head"><small x-text="filtered.length?'Showing '+((page-1)*pageSize+1)+'–'+Math.min(page*pageSize,filtered.length)+' of '+filtered.length:'0 records'"></small><div class="yrq-pagination" x-show="filtered.length>pageSize" x-cloak><button type="button" class="yov-link" :disabled="page===1" @click="page--">Previous</button><span x-text="page"></span><button type="button" class="yov-link" :disabled="page*pageSize>=filtered.length" @click="page++">Next</button></div></footer>
</section>
@include('yard.vehicle-details-drawer')
</div>
@include('yard.overview-script')
<script>
function yardReturnQueue(rows, details) {
 const base=yardOverview(rows,details);
 return Object.defineProperties(base,Object.getOwnPropertyDescriptors({group:'',ready:false,pageSize:8,init(){this.ready=true},setGroup(group){this.group=group;this.page=1},resetQueue(){this.group='';this.clearFilters()},get filtered(){const q=this.search.trim().toLowerCase();return this.rows.filter(r=>(!this.group||(this.group==='review'?!['Awaiting inspection','Inspection in progress'].includes(r.status):r.status===this.group))&&(!this.priority||r.priority===this.priority)&&(!q||[r.vehicle,r.reference,r.plate,r.location].join(' ').toLowerCase().includes(q))).sort((a,b)=>this.sort==='vehicle'?a.vehicle.localeCompare(b.vehicle):this.sort==='priority'?this.priorities.indexOf(a.priority)-this.priorities.indexOf(b.priority)||(a.due||'9999').localeCompare(b.due||'9999'):(a.due||'9999').localeCompare(b.due||'9999'))}}));
}
</script>
</x-layouts.staff>
