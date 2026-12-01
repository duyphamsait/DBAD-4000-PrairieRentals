@php
$navigation = [['label'=>'Overview','url'=>route('yard.dashboard'),'current'=>true,'icon'=>'car-front'],['label'=>'Return queue','url'=>route('yard.queue'),'icon'=>'calendar-days'],['label'=>'Reinspection','url'=>route('yard.reinspection'),'icon'=>'rotate-ccw'],['label'=>'Fleet','url'=>route('yard.fleet'),'icon'=>'car-front']];
$tasks=app(\App\Services\YardTaskQueue::class)->rows(app(\App\Services\DemoWorkflowStore::class),app(\App\Services\DetailingQueue::class));
$vehicleDetails=[];
$store=app(\App\Services\DemoWorkflowStore::class);
foreach ($tasks as $task) {
    $record=$store->find($task['reference']);
    if (!$record) continue;
    $data=$record['workflow_data'] ?? [];
    $image=app(\App\Services\VehicleImageCatalog::class)->find($record['vehicle_id'] ?? null,$record['vehicle'],$record['category'] ?? null,null);
    $vehicleDetails[$task['key']]=[
        'category'=>$record['category'] ?? null,'plate'=>$record['license_plate'] ?? null,
        'location'=>$task['type']==='Pickup' ? ($record['pickup_location'] ?? null) : ($record['return_location'] ?? null),
        'pickup'=>$record['pickup_date'] ?? null,'return'=>$record['return_date'] ?? null,
        'odometer'=>$data['odometer'] ?? null,'fuel'=>$data['fuel_level'] ?? null,'condition'=>$data['condition'] ?? null,
        'damageCount'=>isset($data['damages']) && is_array($data['damages']) ? count($data['damages']) : null,
        'image'=>$image ? asset($image['path']) : null,
        'history'=>!empty($record['vehicle_id']) ? route('yard.vehicle',$record['vehicle_id']) : null,
    ];
}
$types=['Pickup','Return / inspection','Detailing','Reinspection'];
$counts=array_count_values(array_column($tasks,'type'));
$peak=max([1,...array_values($counts)]);
@endphp
<x-layouts.staff title="Overview" :navigation="$navigation">
@include('yard.overview-styles')
<div class="yov overview-v2" x-data="yardOverview(@js($tasks), @js($vehicleDetails))">
<header class="yov-head yov-intro"><div><h2>Welcome back, Yard Staff!</h2><p>Manage pickups, returns and vehicle preparation.</p></div></header>
<section class="yov-kpis" aria-label="Quick task filters">
<?php foreach ($types as $i=>$type): ?>
<button type="button" class="overview-stat-link yov-kpi yov-category-{{ $i }}" :aria-pressed="type === @js($type)" @click="setType(@js($type))">
<x-domain.rental-summary-card :label="['Upcoming pickups','Returns / inspections','Detailing tasks','Reinspection requests'][$i]" :count="$counts[$type] ?? 0" :icon="['key-round','calendar-days','car-front','rotate-ccw'][$i]" :tone="['info','warning','success','category-reinspection'][$i]" />
<span class="ov-stat-action">View tasks <span aria-hidden="true">→</span></span></button>
<?php endforeach; ?>
</section>
<section class="yov-charts">
<article class="ui-card yov-card"><header class="yov-head"><h3>Outstanding work</h3><button type="button" class="yov-link" @click="$refs.chart.showModal()">View data table</button></header>
<?php foreach ($types as $i=>$type): ?><div class="yov-bar-row yov-category-{{ $i }}"><span>{{ $type }}</span><div class="yov-track" aria-hidden="true"><span style="width:{{ 100*($counts[$type]??0)/$peak }}%"></span></div><strong>{{ $counts[$type]??0 }}</strong></div><?php endforeach; ?>
<small>Open tasks by type · Counts are not unique vehicles.</small>
<dialog x-ref="chart" class="yov-dialog" @click.self="$refs.chart.close()"><header class="yov-head"><h3>Outstanding work by task</h3><button class="yov-link" @click="$refs.chart.close()">Close</button></header><table class="yov-data"><thead><tr><th>Task</th><th>Count</th></tr></thead><tbody><?php foreach ($types as $type): ?><tr><th scope="row">{{ $type }}</th><td>{{ $counts[$type]??0 }}</td></tr><?php endforeach; ?></tbody></table></dialog></article>
@include('yard.overview-ai')
</section>
@include('yard.overview-queue')
@include('yard.vehicle-details-drawer')
</div>
@include('yard.overview-script')
</x-layouts.staff>
