@php
$navigation = [['label'=>'Overview','url'=>route('yard.dashboard'),'icon'=>'circle-check'],['label'=>'Return queue','url'=>route('yard.queue'),'icon'=>'calendar-days'],['label'=>'Detailing','url'=>route('yard.detailing'),'icon'=>'sparkles','current'=>request()->routeIs('yard.detailing*')],['label'=>'Reinspection','url'=>route('yard.reinspection'),'icon'=>'rotate-ccw','current'=>request()->routeIs('yard.reinspection*')],['label'=>'Fleet','url'=>route('yard.fleet'),'icon'=>'car-front','current'=>request()->routeIs('yard.fleet')]];
@endphp
<x-layouts.staff title="Detailing" :navigation="$navigation">
@include('yard.overview-styles')
@include('yard.operations-styles')
@php
$priorities=['Urgent'=>['red','triangle-alert'],'High'=>['amber','circle-alert'],'Normal'=>['blue','clock-3'],'Low'=>['green','circle-check'],'Unscheduled'=>['neutral','calendar-x']];
$statuses=['Not started'=>'neutral','In progress'=>'blue','Completed'=>'green'];
$detailRows=array_map(function($r){
    $image=app(\App\Services\VehicleImageCatalog::class)->find($r['vehicle_id']??null,$r['vehicle'],$r['category']??null,null);
    $data=$r['workflow_data']??[];
    return array_intersect_key($r,array_flip(['reference','vehicle','license_plate','next_pickup','priority','detail_status','revision','category','return_location','pickup_date','return_date'])) + ['image'=>$image?asset($image['path']):null,'odometer'=>$data['odometer']??null,'fuel'=>$data['fuel_level']??null,'condition'=>$data['condition']??null,'damageCount'=>count($data['damages']??[]),'history'=>!empty($r['vehicle_id'])?route('yard.vehicle',$r['vehicle_id']):null];
},$rows);
@endphp
<section class="yop yov detailing-workspace" x-init="fit()" x-on:resize.window.debounce.150ms="fit()" x-data="{rows:@js(array_values($detailRows)),filterOpen:false,priority:'',status:'',search:'',sort:'priority',page:1,pageSize:4,detail:null,confirmed:false,busy:false,trigger:null,open(r,el){this.detail=r;this.trigger=el;this.confirmed=false;this.busy=false;this.$nextTick(()=>this.$refs.vehicleDrawer.showModal())},restoreVehicleFocus(){this.detail=null;this.confirmed=false;this.trigger?.focus()},fit(){this.$nextTick(()=>{let el=this.$refs.queueRows;if(!el)return;let available=window.innerHeight-el.getBoundingClientRect().top-100;this.pageSize=window.innerWidth<768?6:Math.max(1,Math.floor(available/58));this.page=Math.min(this.page,Math.max(1,Math.ceil(this.filtered.length/this.pageSize)))})},get filtered(){let rank=['Urgent','High','Normal','Low','Unscheduled'];return this.rows.filter(r=>(!this.priority||r.priority===this.priority)&&(!this.status||r.detail_status===this.status)&&(!this.search||(r.vehicle+' '+r.reference+' '+(r.license_plate||'')).toLowerCase().includes(this.search.toLowerCase()))).sort((a,b)=>this.sort==='vehicle'?a.vehicle.localeCompare(b.vehicle):this.sort==='pickup'?(a.next_pickup||'9999').localeCompare(b.next_pickup||'9999'):rank.indexOf(a.priority)-rank.indexOf(b.priority))},pickupLabel(v){if(!v)return 'Unknown';let m=String(v).match(/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/);if(!m)return v;return new Intl.DateTimeFormat('en-CA',{month:'short',day:'numeric',year:'numeric',timeZone:'UTC'}).format(new Date(v+'T00:00:00Z'))},tone(p){return ({Urgent:'red',High:'amber',Normal:'blue',Low:'green',Completed:'green','In progress':'blue'})[p]||'neutral'}}">
<p class="muted">Prepare inspected vehicles for their next rental.</p>
<div class="metrics detailing-metrics" role="group" aria-label="Filter by priority">
<button type="button" class="metric neutral" :aria-pressed="priority==='' " x-on:click="priority='';page=1"><span class="metric-label">All</span><strong>{{ count($rows) }}</strong></button>
@foreach($priorities as $label=>$meta)
<button type="button" class="metric {{ $meta[0] }}" data-priority="{{ $label }}" :aria-pressed="priority===$el.dataset.priority" x-on:click="priority=$el.dataset.priority;page=1"><span class="metric-label"><x-ui.icon :name="$meta[1]"/>{{ $label }}</span><strong>{{ count(array_filter($rows,fn($r)=>$r['priority']===$label)) }}</strong></button>
@endforeach
</div>
@if(session('status'))<div class="detail-toast" role="status" x-data="{visible:true}" x-show="visible"><span>{{ session('status') }}</span><button type="button" aria-label="Dismiss notification" x-on:click="visible=false">×</button></div>
@endif
@foreach($errors->all() as $error)<p class="notice error" role="alert">{{ $error }}</p>
@endforeach
<section class="panel detailing-queue"><h2>Vehicle queue</h2><div class="filters" :class="filterOpen ? 'filters-open' : ''"><label class="field detail-search">Search vehicle<input x-ref="search" type="search" placeholder="Name, plate or ref." x-model="search" x-on:input="page=1"></label><button type="button" class="filter-toggle" :aria-expanded="filterOpen" aria-controls="detailing-priority-filter detailing-status-filter detailing-sort-filter" x-on:click="filterOpen=!filterOpen">Filters <span aria-hidden="true" x-text="filterOpen ? '−' : '+'"></span></button><label class="field extra-filter" id="detailing-priority-filter">Priority<select x-model="priority" x-on:change="page=1"><option value="">All priorities</option>
@foreach($priorities as $label=>$meta)<option>{{ $label }}</option>
@endforeach
</select></label><label class="field extra-filter" id="detailing-status-filter">Status<select x-model="status" x-on:change="page=1"><option value="">All statuses</option>
@foreach($statuses as $label=>$tone)<option>{{ $label }}</option>
@endforeach
</select></label><label class="field extra-filter" id="detailing-sort-filter">Sort by<select x-model="sort" x-on:change="page=1"><option value="priority">Highest priority</option><option value="pickup">Next pickup</option><option value="vehicle">Vehicle name</option></select></label><button class="extra-filter" type="button" x-on:click="search='';priority='';status='';page=1">Clear filters</button></div>
<p class="muted" aria-live="polite"><span x-text="filtered.length"></span> vehicles</p>
<div class="queue-head" aria-hidden="true"><span>Vehicle</span><span>Next pickup</span><span>Priority</span><span>Status</span><span>Actions</span></div><div x-ref="queueRows">
<template x-for="r in filtered.slice((page-1)*pageSize,page*pageSize)" :key="r.reference">
<div class="queue-row" :class="{'is-completed':r.detail_status==='Completed'}">
<div class="identity"><button class="vehicle-link" type="button" x-on:click="open(r,$event.currentTarget)" :aria-label="'View details for '+r.vehicle+' '+r.reference"><span class="vehicle-thumb" aria-hidden="true"><template x-if="r.image"><img :src="r.image" alt="" loading="lazy" x-on:error="$el.hidden=true"></template><span x-show="!r.image"><x-ui.icon name="car-front"/></span></span><span class="vehicle-copy"><strong x-text="r.vehicle"></strong><small x-text="r.reference"></small><span class="vehicle-pickup" x-text="'Pickup: '+pickupLabel(r.next_pickup)"></span></span></button></div>
<div class="pickup-cell"><span class="mobile-label">Next pickup</span><span x-text="pickupLabel(r.next_pickup)"></span></div>
<div class="badge-pair"><div class="priority-cell"><span class="chip" :class="tone(r.priority)" x-text="r.priority"></span></div>
<div class="status-cell"><span class="chip" :class="tone(r.detail_status)" x-text="r.detail_status"></span></div></div>
<div class="action-cell"><button class="mobile-details" type="button" x-on:click="open(r,$event.currentTarget)" :aria-label="'View details for '+r.vehicle+' '+r.reference"><x-ui.icon name="eye"/> Details</button><button type="button" x-on:click="open(r,$event.currentTarget)" class="detail-action" :class="r.detail_status==='Not started'?'start':r.detail_status==='In progress'?'complete':''"><span aria-hidden="true" x-text="r.detail_status==='Not started'?'▷':r.detail_status==='In progress'?'✓':'›'"></span><span x-text="r.detail_status==='Not started'?'Start detailing':r.detail_status==='In progress'?'Finish detailing':'View details'"></span></button></div>
</div>
</template></div>
<p class="empty muted" x-show="!filtered.length">No matching vehicles. Clear filters or complete a clean return.</p>
<div class="actions spread"><div class="actions"><button type="button" :disabled="page===1" x-on:click="page--">Previous</button><span x-text="page+' / '+Math.max(1,Math.ceil(filtered.length/pageSize))"></span><button type="button" :disabled="page*pageSize>=filtered.length" x-on:click="page++">Next</button></div></div></section>
@include('yard.detailing-vehicle-drawer')
</section>
<style>
.detailing-workspace .queue-head,.detailing-workspace .queue-row{grid-template-columns:minmax(0,2fr) repeat(3,minmax(0,1fr)) 190px}.detailing-workspace .queue-row{padding:4px 0;min-height:58px}.detailing-workspace button.vehicle-link{padding:0;border:0;min-height:24px;text-align:left;color:var(--info);background:none}.detailing-workspace .detail-action{width:100%;min-height:44px}.detailing-workspace .detail-action.start,.detailing-workspace .detail-action.complete{background:var(--surface);color:var(--info);border-color:var(--info)}.detailing-workspace .queue-head>span:last-child{text-align:center}.detailing-workspace .detail-action{white-space:normal;line-height:1.25;text-align:center}.detailing-workspace .detail-action:focus-visible{outline:2px solid var(--info);outline-offset:2px}.detail-toast{position:fixed;top:76px;right:20px;z-index:80;display:flex;align-items:center;gap:12px;padding:12px 16px;background:var(--surface);color:var(--foreground);border:1px solid var(--border);border-radius:12px;box-shadow:0 4px 16px #0002}.detail-toast button{min-height:44px;min-width:44px}.detailing-workspace .yov-drawer-footer form{width:100%}.detailing-workspace .yov-drawer-footer button{min-height:44px;width:100%}.detailing-workspace .confirm-check{display:flex;gap:10px;align-items:center;margin:12px 0}.detailing-workspace .confirm-check input{width:20px;height:20px;flex:none}.detailing-workspace .yov-vehicle-drawer[open]{position:fixed;inset:0 0 0 auto;margin:0;height:100dvh;max-height:100dvh;display:flex;flex-direction:column;background:var(--surface);color:var(--foreground)}
@media(max-width:767px){.detailing-workspace .queue-row{grid-template-columns:1fr 1fr;padding:12px}.detailing-workspace .queue-row .identity,.detailing-workspace .queue-row>div:last-child{grid-column:1/-1}.detailing-workspace button.vehicle-link{min-height:44px}.detail-toast{top:auto;bottom:16px;left:12px;right:12px}.detailing-workspace .yov-vehicle-drawer[open]{inset:0}}

.detailing-workspace .detailing-metrics{grid-template-columns:repeat(6,minmax(0,1fr))}
.detailing-workspace button.metric{display:grid;text-align:left;padding:12px;gap:4px;min-width:0;border-radius:12px}
.detailing-workspace button.metric[aria-pressed="true"]{box-shadow:inset 0 0 0 1px var(--action);border-color:var(--action)}
.detailing-workspace .metric-label{font-size:.875rem;overflow-wrap:anywhere}
.detailing-workspace button.vehicle-link{display:flex;align-items:center;justify-content:space-between;width:100%;color:var(--foreground);gap:8px;min-width:0}
.detailing-workspace .vehicle-chevron{font-size:1.5rem;color:var(--foreground-muted);line-height:1}
.detailing-workspace .detail-action{display:flex;align-items:center;justify-content:center;gap:8px}
.detailing-workspace .detail-action.complete{color:var(--success);border-color:var(--success);background:var(--surface)}
.detailing-workspace .filter-toggle{display:none}
.detailing-workspace .filters .field{min-width:0}
@media(max-width:767px){
.detailing-workspace .detailing-metrics{grid-template-columns:repeat(3,minmax(0,1fr));gap:8px}
.detailing-workspace button.metric{padding:10px;gap:2px;min-height:64px}
.detailing-workspace .metric-label{font-size:.75rem;gap:4px;line-height:1.2}
.detailing-workspace .metric-label svg{display:none}
.detailing-workspace .metric strong{font-size:1.375rem}
.detailing-workspace .detailing-queue{background:transparent;border:0;padding:0;gap:12px}
.detailing-workspace .filters{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:8px;align-items:end}
.detailing-workspace .filter-toggle{display:block}
.detailing-workspace .filters .extra-filter{display:none}
.detailing-workspace .filters.filters-open .extra-filter{display:grid;grid-column:1/-1}
.detailing-workspace .filters input,.detailing-workspace .filters select{width:100%;min-width:0}
.detailing-workspace .queue-row{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:8px;padding:12px;background:var(--surface);border-radius:12px;margin-bottom:12px;min-height:0}
.detailing-workspace .queue-row:last-child{margin-bottom:0}
.detailing-workspace .queue-row .identity{grid-column:1/-1;grid-row:1}
.detailing-workspace .priority-cell{grid-column:1;grid-row:2;justify-self:start}
.detailing-workspace .status-cell{grid-column:2;grid-row:2;justify-self:start}
.detailing-workspace .pickup-cell{grid-column:1/-1;grid-row:3;display:flex;justify-content:space-between;align-items:center;gap:8px;font-size:.875rem;padding:4px 0}
.detailing-workspace .pickup-cell .mobile-label{font-size:.875rem}
.detailing-workspace .action-cell{grid-column:1/-1;grid-row:4;border-top:1px solid var(--border);padding-top:10px}
.detailing-workspace .vehicle-link strong{font-size:1rem;overflow-wrap:anywhere}
.detailing-workspace .vehicle-link small{font-weight:400;font-size:.75rem}
.detailing-workspace .chip{white-space:normal}
}
/* Compact mobile cards; desktop table remains unchanged. */
.detailing-workspace .vehicle-thumb{display:none}
.detailing-workspace .vehicle-copy{min-width:0;flex:1}
@media(max-width:767px){
.detailing-workspace .queue-row{grid-template-columns:72px minmax(0,1fr) auto;gap:6px 10px;padding:12px;border:1px solid var(--border);align-items:center}
.detailing-workspace .queue-row .identity{grid-column:1/-1;grid-row:1}
.detailing-workspace button.vehicle-link{display:grid;grid-template-columns:72px minmax(0,1fr) 16px;gap:10px;align-items:center;min-height:56px}
.detailing-workspace .vehicle-thumb{display:grid;place-items:center;width:72px;height:56px;overflow:hidden;border-radius:8px;background:var(--border);color:var(--foreground-muted)}
.detailing-workspace .vehicle-thumb img{width:100%;height:100%;object-fit:cover;display:block}
.detailing-workspace .vehicle-copy strong{display:block;font-weight:600;line-height:1.3;font-size:.9375rem}
.detailing-workspace .vehicle-copy small{display:block;overflow-wrap:anywhere;line-height:1.35;margin-top:2px}
.detailing-workspace .priority-cell,.detailing-workspace .status-cell{grid-column:auto;grid-row:auto;justify-self:start}
.detailing-workspace .priority-cell{grid-column:2;grid-row:2;justify-self:start}
.detailing-workspace .status-cell{grid-column:2/-1;grid-row:2;justify-self:start}
/* Group the two badges in one flex region without overlapping. */
.detailing-workspace .queue-row .badge-pair{grid-column:2/-1;grid-row:2;display:flex;flex-wrap:wrap;gap:6px;align-items:center}
.detailing-workspace .badge-pair .priority-cell,.detailing-workspace .badge-pair .status-cell{display:block}
.detailing-workspace .chip{font-size:.75rem;line-height:1.25}
.detailing-workspace .pickup-cell{grid-column:1/-1;grid-row:3;padding:4px 0;gap:8px}
.detailing-workspace .action-cell{grid-column:1/-1;grid-row:4;border:0;padding:2px 0 0}
.detailing-workspace .queue-row.is-completed .action-cell{display:none}
.detailing-workspace .detail-action{font-size:.875rem;min-height:44px}
}
@media(min-width:768px){.detailing-workspace .badge-pair{display:contents}}

.detailing-workspace .mobile-details,.detailing-workspace .vehicle-pickup{display:none}
@media(max-width:767px){
.detailing-workspace .queue-row{grid-template-columns:minmax(0,1fr);gap:12px;padding:12px}
.detailing-workspace button.vehicle-link{grid-template-columns:88px minmax(0,1fr);gap:12px;min-height:66px}
.detailing-workspace .vehicle-thumb{width:88px;height:66px}
.detailing-workspace .vehicle-pickup{display:block;font-size:.75rem;font-weight:400;color:var(--foreground-muted);margin-top:4px;line-height:1.4}
.detailing-workspace .queue-row .pickup-cell{display:none}
.detailing-workspace .queue-row .badge-pair{grid-column:1/-1;grid-row:2;justify-content:space-between;gap:8px}
.detailing-workspace .queue-row .action-cell,.detailing-workspace .queue-row.is-completed .action-cell{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));grid-column:1/-1;grid-row:3;gap:8px;border-top:1px solid var(--border);padding-top:12px}
.detailing-workspace .action-cell button{display:flex;align-items:center;justify-content:center;gap:6px;width:100%;min-width:0;height:48px;min-height:44px;padding:4px 6px;font-size:.8125rem;line-height:1.2;white-space:normal;text-align:center;border-radius:8px}
.detailing-workspace .action-cell .mobile-details{color:var(--foreground);background:var(--surface);border:1px solid var(--border)}
.detailing-workspace .mobile-details svg{width:16px;height:16px;flex:none}
.detailing-workspace .queue-row.is-completed .detail-action{display:none}
.detailing-workspace .queue-row.is-completed .action-cell{grid-template-columns:minmax(0,1fr)}
.detailing-workspace .mobile-details:focus-visible{outline:2px solid var(--info);outline-offset:2px}
}
</style>
</x-layouts.staff>
