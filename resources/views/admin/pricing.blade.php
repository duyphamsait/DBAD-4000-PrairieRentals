<x-layouts.staff :title="$title" role="admin" :navigation="$navigation">
@php
 $catalog=app(\App\Services\FleetCatalog::class);
 $branches=$catalog->locations(); $vehicles=$catalog->vehicles();
 $location=(string)request('location',''); $q=trim((string)request('q',''));
 $selected=collect($branches)->first(fn($b)=>(string)$b['id']===$location);
 if(!$selected) $location='';
 $filtered=collect($rates)->filter(fn($rate,$category)=>($q===''||str_contains(mb_strtolower($category),mb_strtolower($q)))&&($location===''||collect($vehicles)->contains(fn($v)=>$v['category']===$category&&(string)$v['location_id']===$location)));
 $per=(int)request('per_page',5); if(!in_array($per,[5,10,20,50],true)) $per=5;
 $page=min(max(1,(int)request('page',1)),max(1,(int)ceil($filtered->count()/$per)));
 $rows=new \Illuminate\Pagination\LengthAwarePaginator($filtered->forPage($page,$per),$filtered->count(),$per,$page,['path'=>request()->url(),'query'=>request()->query()]);
  $tab=in_array(request('tab'),['recommendations','simulation'],true)?'recommendations':'rates';
 $visibleInsights=collect($insights)->filter(fn($i)=>$filtered->has($i['category']));
@endphp
<div class="admin-page admin-refined pricing-workspace">
<p class="ar-muted">Manage category rental rates and review pricing recommendations.</p>
@if(session('status'))<x-ui.admin-toast :message="session('status')"/>@endif
@if($errors->any())<x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>@endif
<div class="pricing-kpis">
<x-ui.card><small>Vehicle categories</small><strong>{{ count($rates) }}</strong></x-ui.card>
<x-ui.card><small>Rental locations</small><strong>{{ count($branches) }}</strong></x-ui.card>
<x-ui.card><small>Recommendations available</small><strong>{{ count($insights) }}</strong></x-ui.card>
</div>
<x-ui.card>
<nav class="pricing-tabs" aria-label="Pricing sections">
@foreach(['rates'=>'Current rates','recommendations'=>'Recommendations'] as $key=>$label)
<a href="{{ request()->fullUrlWithQuery(['tab'=>$key,'page'=>1]) }}" @if($tab===$key) aria-current="page" @endif>{{ $label }}</a>
@endforeach
</nav>
<form method="get" action="{{ route('admin.pricing.index') }}" class="pricing-filter">
<input type="hidden" name="tab" value="{{ $tab }}"><input type="hidden" name="per_page" value="{{ $per }}">
<label>Search categories<input name="q" value="{{ $q }}" placeholder="Category name"></label>
<label>Location<select name="location"><option value="">All locations</option>@foreach($branches as $branch)<option value="{{ $branch['id'] }}" @selected($location===(string)$branch['id'])>{{ $branch['name'] }}</option>@endforeach
</select></label>
<x-ui.button type="submit" variant="secondary"><x-slot name="icon">
<x-ui.icon name="list-filter" size="sm"/>
</x-slot>
Filter</x-ui.button>
</form>
<p class="pricing-note"><x-ui.icon name="info" size="sm"/> Location filters fleet categories only. Current rates and recommendations apply across all locations.</p>
</x-ui.card>
@if($tab==='rates')
<x-ui.card><h2>Current rental rates</h2><p class="ar-muted">{{ $rows->total() }} categories found</p>
<div class="pricing-records">
<div class="pricing-row pricing-head"><span>Category / locations</span><span>Daily rate (CAD)</span><span>Suggested rate</span><span>Actions</span></div>
@forelse($rows as $category=>$rate)
@php $locationsForCategory=collect($vehicles)->where('category',$category)->pluck('location_name')->filter()->unique(); $suggestion=collect($insights)->firstWhere('category',$category); @endphp
<div class="pricing-row"><div><strong>{{ $category }}</strong><small>{{ $locationsForCategory->implode(', ') ?: 'No assigned vehicles' }}</small></div><div><small class="pricing-mobile">Daily rate (CAD)</small><strong>{{ $rate>0?'$'.number_format($rate,2):'Unavailable' }}</strong></div><div><small class="pricing-mobile">Suggested rate</small>{{ $suggestion?'$'.number_format($suggestion['suggested'],2):'Not available' }}</div><details class="pricing-edit"><summary class="ui-button ui-button--secondary"><x-ui.icon name="pencil" size="sm"/> Edit</summary><form method="post" action="{{ route('admin.pricing.update') }}" class="pricing-form">@csrf
<input type="hidden" name="category" value="{{ $category }}"><strong>Update global rate</strong><label>New daily rate (CAD)<input name="daily" type="number" min="1" max="10000" step="0.01" required value="{{ $rate }}"></label><small>Applies to all locations for this category. Existing reservation estimates stay fixed.</small><x-ui.button type="submit" variant="primary">Save rate</x-ui.button></form></details></div>
@empty<p>No matching categories.</p>@endforelse
</div>
<div class="pricing-footer"><small>Showing {{ $rows->firstItem()??0 }}–{{ $rows->lastItem()??0 }} of {{ $rows->total() }} categories</small><form method="get"><input type="hidden" name="tab" value="rates"><input type="hidden" name="location" value="{{ $location }}"><input type="hidden" name="q" value="{{ $q }}"><label>Rows per page <select name="per_page" onchange="this.form.submit()">@foreach([5,10,20,50] as $n)<option @selected($per===$n)>{{ $n }}</option>@endforeach
</select></label><noscript><button type="submit">Apply</button></noscript></form><nav aria-label="Pricing pagination">@if($rows->previousPageUrl())<a href="{{ $rows->previousPageUrl() }}" class="ui-button ui-button--secondary" aria-label="Previous page">‹</a>@endif @for($n=1;$n<=$rows->lastPage();$n++)<a href="{{ $rows->url($n) }}" class="ui-button {{ $n===$page?'ui-button--primary':'ui-button--secondary' }}" @if($n===$page) aria-current="page" @endif>{{ $n }}</a>@endfor @if($rows->nextPageUrl())<a href="{{ $rows->nextPageUrl() }}" class="ui-button ui-button--secondary" aria-label="Next page">›</a>@endif
</nav></div>
</x-ui.card>
@else
@include('admin.pricing-simulation')
<x-ui.card><h2>Rental history recommendations</h2><p class="ar-muted">Rule-based analysis of completed rentals. No automatic price changes.</p>
@forelse($visibleInsights as $insight)
<section class="pricing-insight"><h3>{{ $insight['category'] }}</h3><p>Current: CAD ${{ number_format($insight['current'],2) }} · Suggested: CAD ${{ number_format($insight['suggested'],2) }} ({{ $insight['percent'] }}%)</p><p><strong>Reason:</strong> {{ $insight['reason'] }}</p><p class="ar-muted">Analysis horizon: {{ $insight['period'] }}. Applying changes the global rate immediately for future bookings; it does not schedule an expiry.</p><div class="ar-actions"><form method="post" action="{{ route('admin.pricing.recommendation') }}">@csrf
<input type="hidden" name="category" value="{{ $insight['category'] }}"><input type="hidden" name="action" value="dismiss"><x-ui.button type="submit" variant="secondary">Dismiss</x-ui.button></form><details><summary class="ui-button ui-button--outline">Review recommendation</summary><form method="post" action="{{ route('admin.pricing.recommendation') }}" class="pricing-form">@csrf
<input type="hidden" name="category" value="{{ $insight['category'] }}"><input type="hidden" name="action" value="apply"><p>Confirm global rate of CAD ${{ number_format($insight['suggested'],2) }}.</p><x-ui.button type="submit" variant="primary">Approve rate</x-ui.button></form></details></div></section>
@empty<x-ui.empty-state title="No recommendations available" description="The current rule requires at least three completed rentals per category. Recommendations may also have been dismissed or excluded by filters." icon="sparkles"/>@endforelse
</x-ui.card>
@endif
<x-ui.card><details class="ar-help"><summary><x-ui.icon name="circle-help" size="sm"/> Helpful tips</summary><p>Manual pricing remains available without recommendations. The current calculation uses completed rental history, not competitor prices or a forecasting model. Location-specific rates and scheduled plans are not supported by the current pricing engine.</p></details></x-ui.card>
</div>
@include('admin.refined-ui')
@include('admin.shared-ui')
<style>
.pricing-workspace{display:grid;gap:var(--spacing-4)}.pricing-kpis{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:var(--spacing-3)}.pricing-kpis strong{display:block;font-size:var(--text-2xl);margin-top:var(--spacing-2)}.pricing-tabs,.pricing-footer,.pricing-footer nav{display:flex;align-items:center;gap:var(--spacing-3);flex-wrap:wrap}.pricing-tabs{border-bottom:var(--dimension-1) solid var(--border);margin-bottom:var(--spacing-4)}.pricing-tabs a{padding:var(--spacing-3);color:var(--foreground-muted)}.pricing-tabs a[aria-current]{color:var(--action);border-bottom:var(--dimension-2) solid var(--action);font-weight:var(--font-weight-semibold)}.pricing-filter{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr) auto;gap:var(--spacing-3);align-items:end}.pricing-filter label,.pricing-form label{display:grid;gap:var(--spacing-1);min-width:0}.pricing-filter input,.pricing-filter select,.pricing-form input{width:100%}.pricing-note{display:flex;align-items:start;gap:var(--spacing-2);padding-top:var(--spacing-3);color:var(--foreground-muted)}.pricing-records{margin-top:var(--spacing-3)}.pricing-row{display:grid;grid-template-columns:minmax(0,2fr) minmax(0,1fr) minmax(0,1fr) minmax(0,1fr);align-items:start;gap:var(--spacing-3);padding:var(--spacing-3);border-bottom:var(--dimension-1) solid var(--border)}.pricing-row:nth-child(odd){background:var(--surface-muted)}.pricing-row small{display:block;overflow-wrap:anywhere}.pricing-head{font-weight:var(--font-weight-semibold)}.pricing-edit{justify-self:end;min-width:0}.pricing-edit[open]{grid-column:1/-1;justify-self:stretch}.pricing-form{display:grid;gap:var(--spacing-3);margin-top:var(--spacing-3);padding:var(--spacing-3);border:var(--dimension-1) solid var(--border);border-radius:var(--radius-md)}.pricing-form button{justify-self:end}.pricing-footer{justify-content:space-between;margin-top:var(--spacing-3)}.pricing-row .pricing-mobile{display:none}.pricing-insight{display:grid;gap:var(--spacing-3);padding-block:var(--spacing-4);border-bottom:var(--dimension-1) solid var(--border)}
@media(max-width:760px){.pricing-kpis{grid-template-columns:repeat(2,minmax(0,1fr))}.pricing-filter{grid-template-columns:minmax(0,1fr)}.pricing-head{display:none}.pricing-row{grid-template-columns:repeat(2,minmax(0,1fr));padding-inline:0;background:transparent!important}.pricing-row>div:first-child,.pricing-edit{grid-column:1/-1}.pricing-row .pricing-mobile{display:block}.pricing-edit{justify-self:stretch}.pricing-edit summary{width:100%}.pricing-footer{align-items:start}.pricing-tabs a{padding-inline:0}.pricing-form button{width:100%}}
</style>
</x-layouts.staff>
