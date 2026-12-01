<x-layouts.staff :title="$title" role="admin" :navigation="$navigation">
@if($section==='accounts')
@include('admin.accounts-directory')
@elseif($section==='vehicles')
@include('admin.vehicles-directory')
@else
@php $isCategory=$section==='categories'; $singular=$isCategory?'category':'location'; @endphp
<div class="admin-page admin-refined">
<header class="ar-toolbar"><p>{{ $isCategory?'Manage vehicle categories and descriptions.':'Manage rental branches and fleet assignments.' }}</p><a class="ui-button ui-button--primary" href="{{ route('admin.'.$section.'.create') }}"><x-ui.icon name="plus" size="sm"/>Add {{ $singular }}</a></header>
@if(session('status'))<x-ui.admin-toast :message="session('status')"/>@endif
<div class="ar-directory-search"><x-ui.card><form method="get" class="ar-filter"><input type="hidden" name="per_page" value="{{ $rows->perPage() }}"><label>Search {{ $section }}<input type="search" name="q" value="{{ $q }}" placeholder="{{ $isCategory?'Category name':'Branch name, city or ID' }}"></label><button class="ui-button ui-button--secondary" type="submit" aria-label="Search {{ $section }}"><x-ui.icon name="search" size="sm"/><span class="ar-search-text">Search</span></button>@if($q!=='')<a class="ui-button ui-button--outline" href="{{ route('admin.'.$section.'.index',['per_page'=>$rows->perPage()]) }}">Clear</a>@endif</form></x-ui.card></div>
<div class="ar-directory-records"><x-ui.card><div class="ar-directory-heading"><h2>{{ ucfirst($singular) }} records</h2><p class="ar-muted">{{ $rows->total() }} {{ $section }} found</p></div>
@if($rows->isEmpty())<x-ui.empty-state title="No matching records" description="Try another search." icon="search"/>@else
<div role="table" aria-label="{{ ucfirst($section) }}" class="ar-table {{ $isCategory?'ar-category':'ar-location' }}"><div role="row" class="ar-row ar-head"><span role="columnheader">{{ ucfirst($singular) }}</span>@if($isCategory)<span role="columnheader">Description</span>@endif<span role="columnheader" class="ar-number">Total vehicles</span>@unless($isCategory)<span role="columnheader" class="ar-number">Ready vehicles</span>@endunless<span role="columnheader">Actions</span></div>
@foreach($rows as $row)<div role="row" class="ar-row"><div role="cell" class="ar-identity"><span class="ar-icon"><x-ui.icon :name="$isCategory?'car-front':'map-pin'"/></span><div><strong>{{ $row['name'] }}</strong>@unless($isCategory)<small>{{ implode(', ',array_filter([$row['city']??null,$row['province']??null])) }}</small>@endunless</div></div>@if($isCategory)<div role="cell"><small class="ar-mobile">Description</small>{{ ($row['description']??'')?:'Not recorded' }}</div>@endif<div role="cell" class="ar-number"><small class="ar-mobile">Total vehicles</small>{{ $row['count'] }}</div>@unless($isCategory)<div role="cell" class="ar-number"><small class="ar-mobile">Ready vehicles</small><span class="{{ $row['available'] > 0 ? 'ar-ready' : 'ar-muted' }}">{{ $row['available'] }}</span></div>@endunless<div role="cell" class="ar-actions"><a class="ui-button ui-button--outline" href="{{ route('admin.'.$section.'.show',$row['id']) }}" aria-label="View details for {{ $row['name'] }}"><x-ui.icon name="eye" size="sm"/>View details</a><a class="ui-button ui-button--secondary" href="{{ route('admin.'.$section.'.edit',$row['id']) }}" aria-label="Edit {{ $row['name'] }}"><x-ui.icon name="pencil" size="sm"/>Edit</a></div></div>@endforeach</div>@endif
@include('admin.pagination',['recordLabel'=>$section])</x-ui.card></div></div>
@include('admin.refined-ui')
<style>
@media (min-width:1001px){
.admin-refined .ar-location{display:table;width:100%;border-collapse:collapse;table-layout:auto}
.admin-refined .ar-location .ar-row{display:table-row}
.admin-refined .ar-location .ar-row>[role=cell],.admin-refined .ar-location .ar-row>[role=columnheader]{display:table-cell;vertical-align:middle;padding:var(--spacing-3)}
.admin-refined .ar-location .ar-identity>div{display:inline-block;vertical-align:middle}
.admin-refined .ar-location .ar-identity>.ar-icon{display:inline-grid;vertical-align:middle;margin-inline-end:var(--spacing-3)}
.admin-refined .ar-location .ar-actions{text-align:end;white-space:nowrap}
.admin-refined .ar-location .ar-actions>a+a{margin-inline-start:var(--spacing-2)}
.admin-refined .ar-location .ar-number{text-align:end;font-variant-numeric:tabular-nums}
}
.admin-refined .ar-location .ar-ready{color:var(--action);font-weight:var(--font-weight-semibold)}

@media(max-width:1000px){
.admin-refined .ar-directory-records>.ui-card{padding:0;background:transparent;border:0;box-shadow:none}
.admin-refined .ar-directory-heading{display:flex;align-items:baseline;justify-content:space-between;gap:var(--spacing-2);flex-wrap:wrap}
.admin-refined .ar-directory-heading h2{margin:0}
.admin-refined .ar-directory-records .ar-row:not(.ar-head){background:var(--surface);padding:var(--spacing-4);margin:0;border-radius:var(--radius-lg)}
.admin-refined .ar-directory-records .ar-table{display:grid;gap:var(--spacing-3)}
.admin-refined .ar-directory-records .ar-number{font-size:var(--text-xl);font-weight:var(--font-weight-semibold);font-variant-numeric:tabular-nums}
.admin-refined .ar-directory-records .ar-number small{font-weight:var(--font-weight-normal);margin-bottom:var(--spacing-1)}
.admin-refined .ar-directory-records .ar-actions{border-top:var(--dimension-1) solid var(--border);padding-top:var(--spacing-3)}
.admin-refined .ar-directory-records .ar-actions>a{flex:1;justify-content:center;white-space:normal;text-align:center}
.admin-refined .ar-directory-search .ar-filter{display:grid;grid-template-columns:minmax(0,1fr) auto;align-items:end;gap:var(--spacing-2)}
.admin-refined .ar-directory-search .ar-filter label{min-width:0}
.admin-refined .ar-directory-search .ar-filter>a{grid-column:1/-1;justify-self:start}
.admin-refined .ar-directory-search .ar-search-text{display:none}
.admin-refined .ar-directory-search button[type=submit]{min-width:var(--component-field-height);justify-content:center}
}
</style>
@endif
@include('admin.shared-ui')
</x-layouts.staff>
