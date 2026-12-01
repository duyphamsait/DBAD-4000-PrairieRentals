<x-layouts.staff :title="$title" role="admin" :navigation="$navigation">
@php
$tab = request('tab') === 'usage' ? 'usage' : 'inventory';
$q = is_string(request('q')) ? trim(request('q')) : '';
$location = is_string(request('location')) ? request('location') : '';
$status = is_string(request('status')) ? request('status') : '';
$per = (int) request('per_page',5); if(!in_array($per,[5,10,20,50],true)) $per=5;
$error = false; $locations=collect(); $all=collect(); $usage=collect(); $suppliers=collect();
try {
 $db=\Illuminate\Support\Facades\DB::connection('pgsql');
 $all=$db->table('public.inventory as i')->join('public.parts as p','p.part_id','=','i.part_id')->select('i.*','p.part_name','p.part_number','p.unit_price','p.part_description')->orderBy('p.part_name')->orderBy('i.inventory_id')->get();
 $locations=$all->pluck('storage_location')->filter(fn($v)=>$v!==null && $v!=='')->unique()->sort()->values();
 $usage=$db->table('public.workorderparts as w')->join('public.parts as p','p.part_id','=','w.part_id')->join('public.maintenanceworkorders as m','m.work_order_id','=','w.work_order_id')->select('w.*','p.part_name','p.part_number','m.work_order_date','m.work_status')->orderByDesc('m.work_order_date')->orderBy('w.work_order_id')->get();
 $suppliers=$db->table('public.supplierparts as sp')->join('public.suppliers as s','s.supplier_id','=','sp.supplier_id')->select('sp.part_id','s.supplier_name','sp.supply_price')->get()->groupBy('part_id');
} catch (\Throwable $e) { report($e); $error=true; }
$scope=$all->filter(fn($r)=>$location==='' || $r->storage_location===$location);
$state=fn($r)=>$r->quantity_in_stock==0?'Out of stock':($r->quantity_in_stock<=$r->reorder_level?'Low stock':'In stock');
$filtered=($tab==='usage'?$usage:$scope)->filter(fn($r)=>($q==='' || mb_stripos($r->part_name.' '.($r->part_number??''),$q)!==false) && ($tab==='usage'||$status===''||$state($r)===$status))->values();
$page=max(1,min((int)request('page',1),max(1,(int)ceil($filtered->count()/$per))));
$rows=new \Illuminate\Pagination\LengthAwarePaginator($filtered->forPage($page,$per),$filtered->count(),$per,$page,['path'=>url()->current(),'query'=>request()->except('page')]);
$detail=$tab==='inventory'?$all->first(fn($r)=>(string)$r->inventory_id===(string)request('detail','')):null;
@endphp
<div class="admin-page inv-page">
@if($error)
<x-ui.card size="sm">
<h2>Inventory unavailable</h2><p>Check the PostgreSQL connection and server logs. No sample records have been substituted.</p>
</x-ui.card>

@elseif($detail)
<a class="text-link" href="{{ route('admin.inventory',request()->except('detail')) }}">← Back to inventory</a>

<x-ui.card size="sm">
<h2>{{ $detail->part_name }}</h2><p>{{ $detail->part_description ?: 'No description recorded.' }}</p><dl class="inv-details">@foreach(['Part number'=>$detail->part_number,'Storage location'=>$detail->storage_location,'Quantity'=>$detail->quantity_in_stock,'Reorder level'=>$detail->reorder_level,'Unit price (CAD)'=>'$'.number_format($detail->unit_price,2),'Status'=>$state($detail),'Last updated'=>$detail->last_updated] as $label=>$value)<div><dt>{{ $label }}</dt><dd>{{ $value ?? 'Not recorded' }}</dd></div>
@endforeach
</dl>
</x-ui.card>


<x-ui.card size="sm">
<h2>Suppliers</h2>@forelse($suppliers->get($detail->part_id,collect()) as $s)<p>{{ $s->supplier_name }} · {{ $s->supply_price===null?'Price not recorded':'$'.number_format($s->supply_price,2).' CAD' }}</p>
@empty
<p>No suppliers recorded.</p>
@endforelse

</x-ui.card>

@else
<p class="inv-muted">Manage vehicle parts, stock levels and maintenance usage.</p>
<nav class="inv-tabs" aria-label="Inventory sections"><a @if($tab==='inventory') aria-current="page" @endif href="{{ route('admin.inventory') }}">Inventory</a><a @if($tab==='usage') aria-current="page" @endif href="{{ route('admin.inventory',['tab'=>'usage']) }}">Maintenance usage</a></nav>
@php
$metrics = $tab === 'inventory' ? [
 ['Stock records',number_format($scope->count()),'clipboard-list','info'],
 ['Units in stock',number_format($scope->sum('quantity_in_stock')),'check-circle','success'],
 ['Low stock',number_format($scope->filter(fn($r)=>$state($r)==='Low stock')->count()),'triangle-alert','warning'],
 ['Out of stock',number_format($scope->filter(fn($r)=>$state($r)==='Out of stock')->count()),'circle-alert','error'],
] : [
 ['Usage records',number_format($usage->count()),'clipboard-list','info'],
 ['Units used',number_format($usage->sum('quantity_used')),'check-circle','neutral'],
 ['Work orders',number_format($usage->pluck('work_order_id')->unique()->count()),'calendar-days','info'],
 ['Total parts cost (CAD)','$'.number_format($usage->sum(fn($r)=>$r->quantity_used*$r->unit_cost),2),'receipt','neutral'],
];
@endphp
<div class="inv-summary">
@foreach($metrics as [$label,$value,$icon,$tone])
<x-ui.card size="sm">
<div class="inv-metric" data-tone="{{ $tone }}">
<span class="inv-metric-icon"><x-ui.icon :name="$icon" size="lg"/></span>
<div><span class="inv-muted">{{ $label }}</span><strong>{{ $value }}</strong></div>
</div>
</x-ui.card>
@endforeach
</div>
<x-ui.card size="sm">
<form method="get" class="inv-filter"><input type="hidden" name="tab" value="{{ $tab }}"><input type="hidden" name="per_page" value="{{ $per }}"><label>Search parts<input type="search" name="q" value="{{ $q }}" placeholder="Part name or number"></label>@if($tab==='inventory')<label>Storage location<select name="location"><option value="">All storage locations</option>@foreach($locations as $l)<option @selected($location===$l)>{{ $l }}</option>
@endforeach
</select></label><label>Status<select name="status"><option value="">All statuses</option>@foreach(['In stock','Low stock','Out of stock'] as $s)<option @selected($status===$s)>{{ $s }}</option>
@endforeach
</select></label>
@endif
<button type="submit" class="ui-button ui-button--secondary ui-button--md"><x-ui.icon name="list-filter" size="sm"/><span>Apply filters</span></button><x-ui.button variant="outline" :href="route('admin.inventory',['tab'=>$tab])">Reset</x-ui.button></form>
</x-ui.card>


<x-ui.card size="sm">
<h2>{{ $tab==='inventory'?'Stock records':'Parts used in maintenance' }}</h2><p class="inv-muted">{{ $rows->total() }} records found</p>
@if($rows->isEmpty())<p>No matching records in the database.</p>
@else
<table class="inv-table" data-tab="{{ $tab }}"><thead><tr>@foreach($tab==='inventory'?['Part','Storage location','Quantity','Unit price (CAD)','Status','Actions']:['Part','Work order','Date','Quantity used','Unit cost (CAD)'] as $h)<th scope="col">{{ $h }}</th>
@endforeach
</tr></thead><tbody>
@foreach($rows as $r)<tr><td data-label="Part"><strong>{{ $r->part_name }}</strong>@if($tab==='inventory')<small>{{ $r->part_number ?: 'No part number' }}</small>
@endif
</td>@if($tab==='inventory')<td data-label="Storage location">{{ $r->storage_location ?: 'Not recorded' }}</td><td data-label="Quantity">{{ $r->quantity_in_stock }}</td><td data-label="Unit price">${{ number_format($r->unit_price,2) }}</td><td data-label="Status"><x-ui.badge :variant="$state($r) === 'Low stock' ? 'warning' : ($state($r) === 'Out of stock' ? 'error' : 'success')">{{ $state($r) }}</x-ui.badge></td><td data-label="Actions"><a class="ui-button ui-button--outline ui-button--md" href="{{ route('admin.inventory',array_merge(request()->query(),['detail'=>$r->inventory_id])) }}"><span class="ui-button__icon"><x-ui.icon name="eye" size="sm"/></span><span>View details</span></a></td>
@else
<td data-label="Work order">#{{ $r->work_order_id }}</td><td data-label="Date">{{ $r->work_order_date }}</td><td data-label="Quantity used">{{ $r->quantity_used }}</td><td data-label="Unit cost">${{ number_format($r->unit_cost,2) }}</td>
@endif
</tr>
@endforeach
</tbody></table>
@endif
@include('admin.pagination', ['recordLabel' => $tab === 'inventory' ? 'stock records' : 'maintenance records'])
</x-ui.card>

@endif
</div>
@include('admin.shared-ui')
<style>
.inv-page{max-width:none;display:grid;gap:var(--spacing-4)}.inv-muted,.inv-table small,.inv-details dt{color:var(--foreground-muted)}.inv-summary{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:var(--spacing-3)}.inv-summary strong{display:block;font-size:var(--text-2xl);margin-top:var(--spacing-2)}.inv-tabs{display:flex;gap:var(--spacing-4);border-bottom:var(--dimension-1) solid var(--border)}.inv-tabs a{padding:var(--spacing-3);color:var(--foreground-muted)}.inv-tabs a[aria-current]{color:var(--action);border-bottom:var(--dimension-2) solid var(--action);font-weight:600}.inv-filter{display:flex;align-items:end;gap:var(--spacing-3);flex-wrap:wrap}.inv-filter label{display:grid;gap:var(--spacing-1);flex:1;min-width:0}.inv-table{width:100%;border-collapse:collapse;margin-top:var(--spacing-3)}.inv-table th,.inv-table td{text-align:start;padding:var(--spacing-3);border-bottom:var(--dimension-1) solid var(--border);vertical-align:middle}.inv-table small{display:block}.inv-table tbody tr:nth-child(even){background:color-mix(in srgb,var(--foreground) 3%,var(--surface))}.inv-status{font-weight:600}.inv-status[data-state="In stock"]{color:var(--action)}.inv-details{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:var(--spacing-4)}.inv-details dd{margin:0;overflow-wrap:anywhere}.inv-table td{overflow-wrap:anywhere}@media(max-width:900px){.inv-summary{grid-template-columns:repeat(2,minmax(0,1fr))}.inv-filter{display:grid;grid-template-columns:minmax(0,1fr)}.inv-table,.inv-table tbody,.inv-table tr,.inv-table td{display:block}.inv-table thead{position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%)}.inv-table tr{border:var(--dimension-1) solid var(--border);border-radius:var(--radius-md);margin-bottom:var(--spacing-3);padding:var(--spacing-3)}.inv-table td{display:flex;justify-content:space-between;gap:var(--spacing-2);padding:var(--spacing-2) 0;border:0;flex-wrap:wrap}.inv-table td:before{content:attr(data-label);color:var(--foreground-muted)}.inv-table td:first-child{display:block}.inv-table td:first-child:before{display:none}}

.admin-page.inv-page{width:100%;max-width:none;min-width:0;margin:0;padding:0;grid-template-columns:minmax(0,1fr);gap:var(--spacing-4)}
.inv-page .ui-card,.inv-page .ui-card>div{min-width:0;max-width:100%}
.inv-page .ui-card h2{font-size:var(--text-lg);font-weight:var(--font-weight-semibold);margin:0 0 var(--spacing-2)}
.inv-page .inv-muted{margin:0;font-size:var(--text-sm)}
.inv-page .inv-summary .ui-card>div{display:grid;gap:var(--spacing-2)}
.inv-page .inv-summary strong{margin:0;font-variant-numeric:tabular-nums}
.inv-page .inv-tabs{gap:var(--spacing-3);flex-wrap:wrap}
.inv-page .inv-tabs a{display:inline-flex;align-items:center;background:transparent;text-decoration:none;padding:var(--spacing-3);border-bottom:var(--dimension-2) solid transparent}
.inv-page .inv-tabs a[aria-current="page"]{background:transparent;color:var(--action);border-bottom-color:var(--action)}
.inv-page .inv-filter{display:grid;grid-template-columns:minmax(0,2fr) repeat(2,minmax(0,1fr)) auto auto;align-items:end}
.inv-page .inv-filter:has(input[value="usage"][name="tab"]){grid-template-columns:minmax(0,1fr) auto auto}
.inv-page .inv-filter label{font-size:var(--text-sm);font-weight:var(--font-weight-medium)}
.inv-page .inv-filter :is(input:not([type=hidden]),select){width:100%}
.inv-page .inv-table th{font-size:var(--text-sm);font-weight:var(--font-weight-semibold);background:var(--surface-muted)}
.inv-page .inv-table :is(th,td){overflow-wrap:anywhere}
.inv-page .inv-table tbody tr:nth-child(even){background:var(--surface-muted)}
.inv-page .inv-status{display:inline-block;border-radius:var(--radius-full);padding:var(--spacing-1) var(--spacing-2);font-size:var(--text-xs);background:var(--surface-muted)}
.inv-page .inv-status[data-state="Low stock"]{color:var(--warning)}
.inv-page .inv-status[data-state="Out of stock"]{color:var(--error)}
.inv-page .inv-status[data-state="In stock"]{color:var(--success)}
@media(min-width:1101px){.inv-page .inv-table :is(th,td):nth-child(3),.inv-page .inv-table :is(th,td):nth-child(4){text-align:end;font-variant-numeric:tabular-nums}}
@media(max-width:1100px){.inv-page .inv-filter,.inv-page .inv-filter:has(input[value="usage"][name="tab"]){grid-template-columns:minmax(0,1fr) minmax(0,1fr)}.inv-page .inv-filter label:first-of-type{grid-column:1/-1}.inv-page .inv-table,.inv-page .inv-table tbody,.inv-page .inv-table tr{display:block}.inv-page .inv-table thead{position:absolute;width:var(--dimension-1);height:var(--dimension-1);overflow:hidden;clip-path:inset(50%)}.inv-page .inv-table tr{border:var(--dimension-1) solid var(--border);border-radius:var(--radius-md);margin-bottom:var(--spacing-3);padding:var(--spacing-3)}.inv-page .inv-table td{display:flex;justify-content:space-between;gap:var(--spacing-2);padding:var(--spacing-2) 0;border:0;flex-wrap:wrap}.inv-page .inv-table td:before{content:attr(data-label);color:var(--foreground-muted)}.inv-page .inv-table td:first-child{display:block}.inv-page .inv-table td:first-child:before{display:none}.inv-page .inv-table td[data-label="Actions"]{justify-content:flex-end}.inv-page .inv-table td[data-label="Actions"]:before{display:none}}
@media(max-width:600px){.inv-page .inv-filter,.inv-page .inv-filter:has(input[value="usage"][name="tab"]){grid-template-columns:minmax(0,1fr)}.inv-page .inv-details{grid-template-columns:minmax(0,1fr)}.inv-page .inv-summary{gap:var(--spacing-2)}.inv-page .inv-summary .ui-card{padding:var(--spacing-3)}.inv-page .inv-filter>.ui-button{width:100%}}

.inv-page .inv-metric{display:flex;align-items:center;gap:var(--spacing-3);min-width:0;min-height:var(--dimension-40)}
.inv-page .inv-metric>div{min-width:0;overflow-wrap:anywhere}
.inv-page .inv-metric-icon{display:grid;place-items:center;flex-shrink:0;width:var(--dimension-40);height:var(--dimension-40);border-radius:var(--radius-md);color:var(--foreground-muted);background:var(--surface-muted)}
.inv-page .inv-metric[data-tone="info"]{--metric-color:var(--info)}
.inv-page .inv-metric[data-tone="success"]{--metric-color:var(--success)}
.inv-page .inv-metric[data-tone="warning"]{--metric-color:var(--warning)}
.inv-page .inv-metric[data-tone="error"]{--metric-color:var(--error)}
.inv-page .inv-metric-icon{color:var(--metric-color,var(--foreground-muted));background:color-mix(in srgb,var(--metric-color,var(--foreground-muted)) 10%,var(--surface))}
.inv-page .inv-metric strong{color:var(--foreground)}
.inv-page .inv-metric:is([data-tone="warning"],[data-tone="error"]) strong{color:var(--metric-color)}
@media(min-width:1101px){
.inv-page .inv-table[data-tab="inventory"] :is(th,td):last-child{text-align:end;width:1%;white-space:nowrap}
.inv-page .inv-table[data-tab="usage"] :is(th,td):nth-child(3){text-align:start}
.inv-page .inv-table[data-tab="usage"] :is(th,td):nth-child(5){text-align:end;font-variant-numeric:tabular-nums}
}
@media(max-width:600px){.inv-page .inv-metric{align-items:flex-start;flex-direction:column;gap:var(--spacing-2)}.inv-page .inv-metric strong{font-size:var(--text-xl)}}
</style>
</x-layouts.staff>
