<x-layouts.staff :title="$title" role="office" :navigation="$navigation">
@php
$groups=['all'=>'All','ready'=>'Ready','rented'=>'Rented','preparing'=>'Preparing','maintenance'=>'Maintenance','unverified'=>'Unverified'];
$icons=['ready'=>'car-front','rented'=>'key-round','preparing'=>'clock-3','maintenance'=>'circle-alert','unverified'=>'circle-help'];
$tones=['all'=>'all','ready'=>'ready','rented'=>'active','preparing'=>'risk','maintenance'=>'maintenance','unverified'=>'all'];
$counts['all']=$total;
$url=fn($f,$v)=>route('office.fleet.index',['filter'=>$f,'view'=>$v,'q'=>$query]);
@endphp
<div class="office-pages office-reservations-page office-reservations-table-page office-fleet-modern" data-office-fleet tabindex="-1">
<section class="office-res-summary" aria-label="Fleet status counts">
@foreach($icons as $key=>$icon)
<div class="office-res-metric" data-tone="{{ $tones[$key] }}"><span class="office-res-metric-top"><span class="office-res-metric-icon"><x-ui.icon :name="$icon" size="lg"/></span><strong>{{ $counts[$key] ?? 0 }}</strong></span><span>{{ $groups[$key] }}</span></div>
@endforeach
</section>
<section class="office-reservations-table-panel" aria-label="Vehicle records">
<div class="office-res-heading"><h2>Vehicle records</h2><nav class="office-res-view-switch" aria-label="Display mode">
@foreach(['table'=>'Table view','cards'=>'Card view'] as $mode=>$label)
<a class="ui-button ui-button--sm {{ $display===$mode?'ui-button--primary':'ui-button--outline' }}" href="{{ $url($filter,$mode) }}" @if($display===$mode) aria-current="true" @endif><x-ui.icon :name="$mode==='table'?'clipboard-list':'layout-dashboard'" size="sm"/>{{ $label }}</a>
@endforeach
</nav></div>
<div class="office-reservations-toolbar"><nav class="office-page-filters office-filter-pills" aria-label="Filter vehicles">
@foreach($groups as $key=>$label)
<a data-filter="{{ $tones[$key] }}" href="{{ $url($key,$display) }}" @if($filter===$key) aria-current="page" @endif>{{ $label }} <span>{{ $counts[$key] ?? 0 }}</span></a>
@endforeach
</nav><form class="office-reservations-search-form" method="get" action="{{ route('office.fleet.index') }}"><input type="hidden" name="filter" value="{{ $filter }}"><input type="hidden" name="view" value="{{ $display }}"><label class="office-search"><span class="office-sr-only">Search vehicles</span><x-ui.icon name="search" size="sm"/><input type="search" name="q" value="{{ $query }}" placeholder="Search vehicles..."></label><x-ui.button type="submit" variant="secondary" size="sm">Search</x-ui.button></form></div>
@if($rows->count())
@if($display==='table')
<div class="office-reservations-table-scroll"><table class="office-compact-table"><thead><tr>
@foreach(['Vehicle','Vehicle ID','Category','Branch','Status','Action'] as $heading)
<th scope="col">{{ $heading }}</th>
@endforeach
</tr></thead><tbody>
@else
<div class="office-res-card-grid">
@endif
@foreach($rows as $vehicle)
@php
$state=$vehicle['fleet_state'];
$tone=match($state){'ready'=>'success','rented'=>'rented','preparing'=>'warning','maintenance'=>'error',default=>'neutral'};
$label=$groups[$state] ?? 'Unverified';
$detail=route('office.fleet.show',$vehicle['id']);
$displayId='VEH-'.str_pad((string)$vehicle['id'],6,'0',STR_PAD_LEFT);
@endphp
@if($display==='table')
<tr><td data-label="Vehicle"><button type="button" class="fleet-quick-link" data-fleet-open="{{ $vehicle['id'] }}" aria-haspopup="dialog">{{ $vehicle['name'] }}</button></td><td data-label="Vehicle ID">{{ $displayId }}</td><td data-label="Category">{{ $vehicle['category'] }}</td><td data-label="Branch">{{ $vehicle['location_name'] ?: 'Not recorded' }}</td><td data-label="Status"><x-ui.badge :variant="$tone">{{ $label }}</x-ui.badge></td><td data-label="Action"><a class="office-reservation-details-link" href="{{ $detail }}"><x-ui.icon name="eye" size="sm"/>View details</a><template data-fleet-template="{{ $vehicle['id'] }}"><x-domain.vehicle-quick-view :vehicle="$vehicle"/></template></td></tr>
@else
<article class="office-res-card"><x-domain.vehicle-image :vehicle-id="$vehicle['id']" :name="$vehicle['name']" :category="$vehicle['category']" size="md" :show-caption="false"/><div class="office-res-card-body"><div class="office-res-card-top"><span>{{ $displayId }}</span><x-ui.badge :variant="$tone">{{ $label }}</x-ui.badge></div><h3><button type="button" class="fleet-quick-link" data-fleet-open="{{ $vehicle['id'] }}" aria-haspopup="dialog">{{ $vehicle['name'] }}</button></h3><p>{{ $vehicle['category'] }}</p><dl class="office-res-card-dates"><div><dt>Branch</dt><dd>{{ $vehicle['location_name'] ?: 'Not recorded' }}</dd></div><div><dt>Preparation records</dt><dd>{{ count($vehicle['preparation']) }}</dd></div></dl><a class="office-reservation-details-link" href="{{ $detail }}"><x-ui.icon name="eye" size="sm"/>View details</a><template data-fleet-template="{{ $vehicle['id'] }}"><x-domain.vehicle-quick-view :vehicle="$vehicle"/></template></div></article>
@endif
@endforeach
@if($display==='table')
</tbody></table></div>
@else
</div>
@endif
@else
<x-ui.empty-state title="No matching vehicles" description="Try another filter or search." icon="car-front"/>
@endif
<footer class="office-reservations-table-footer"><p>Showing {{ $rows->firstItem() ?? 0 }}–{{ $rows->lastItem() ?? 0 }} of {{ $rows->total() }} vehicles</p><nav class="office-reservations-pagination" aria-label="Fleet pages">
@foreach(['Previous'=>$rows->previousPageUrl(),'Next'=>$rows->nextPageUrl()] as $label=>$link)
@if($label==='Next')
@for($n=max(1,$rows->currentPage()-2);$n<=min($rows->lastPage(),$rows->currentPage()+2);$n++)
<a href="{{ $rows->url($n) }}" class="ui-button ui-button--sm {{ $n===$rows->currentPage()?'ui-button--primary':'ui-button--outline' }}" @if($n===$rows->currentPage()) aria-current="page" @endif>{{ $n }}</a>
@endfor
@endif
@if($link)
<a href="{{ $link }}" class="ui-button ui-button--outline ui-button--sm">{{ $label }}</a>
@else
<button type="button" disabled class="ui-button ui-button--outline ui-button--sm">{{ $label }}</button>
@endif
@endforeach
</nav></footer></section><dialog class="fleet-dialog" aria-labelledby="fleet-dialog-title"><div class="fleet-dialog-header"><h2 id="fleet-dialog-title">Vehicle details</h2><button type="button" class="ui-button ui-button--outline" data-fleet-close autofocus>Close</button></div><div data-fleet-body></div></dialog></div>
<style>
[data-office-fleet] .fleet-quick-link{border:0;background:none;padding:0;color:var(--action);font:inherit;font-weight:var(--font-weight-semibold);text-decoration:underline;cursor:pointer;text-align:start;}
[data-office-fleet] .office-compact-table :is(th,td):last-child{text-align:end;}
[data-office-fleet] .office-res-card-grid{grid-template-columns:repeat(auto-fill,minmax(min(100%,var(--dimension-320)),1fr));}
.fleet-dialog{position:fixed;inset:0 0 0 auto;margin:0;width:min(100%,32rem);max-width:100%;height:100%;max-height:100%;border:0;background:var(--surface);color:var(--foreground);padding:var(--spacing-4);overflow:auto;}
.fleet-dialog-header,.fleet-fields>div{display:flex;justify-content:space-between;align-items:baseline;gap:var(--spacing-2);}
.fleet-fields dd{margin:0;text-align:end;overflow-wrap:anywhere;}.fleet-fields dt{color:var(--foreground-muted);}.fleet-fields>div{padding-block:var(--spacing-2);}
@media(max-width:767px){
.office-unified.yi-shell:has([data-office-fleet]) > .yi-header{flex-wrap:nowrap;gap:var(--spacing-2);padding:var(--spacing-2);min-width:0;}
.office-unified:has([data-office-fleet]) .yi-header :is(.workspace-role,.yi-progress:empty,.yi-save:empty){display:none;}
.office-unified:has([data-office-fleet]) .yi-header .yi-brand{flex:1;min-width:0;gap:var(--spacing-1);font-size:var(--text-sm);white-space:nowrap;}
.office-unified:has([data-office-fleet]) .yi-header .yi-brand > span:nth-child(2){overflow:hidden;text-overflow:ellipsis;}
.office-unified:has([data-office-fleet]) .yi-header > :is(.yi-theme,.yard-unified-account,.yi-icon-button){flex:none;margin:0;}
[data-office-fleet] .office-res-summary{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:var(--spacing-2);}
[data-office-fleet] .office-res-metric{min-width:0;padding:var(--spacing-2);}
[data-office-fleet] .office-res-metric:last-child{grid-column:1/-1;}
[data-office-fleet] .office-page-filters{display:flex;flex-wrap:wrap;white-space:normal;overflow:visible;gap:var(--spacing-1);}
[data-office-fleet] :is(.office-reservations-toolbar,.office-res-heading,.office-res-view-switch,.office-reservations-table-footer){flex-wrap:wrap;gap:var(--spacing-2);}
[data-office-fleet] .office-reservations-search-form{width:100%;display:flex;min-width:0;gap:var(--spacing-2);}
[data-office-fleet] .office-search{flex:1;min-width:0;}[data-office-fleet] .office-search input{min-width:0;width:100%;}
[data-office-fleet], [data-office-fleet] .office-reservations-table-panel{min-width:0;max-width:100%;}
[data-office-fleet] .office-reservations-table-scroll{overflow:visible;min-width:0;max-width:100%;}
[data-office-fleet] .office-compact-table{display:block;width:100%;min-width:0;max-width:100%;}
[data-office-fleet] .office-compact-table thead{position:absolute;width:var(--dimension-1);height:var(--dimension-1);overflow:hidden;clip-path:inset(50%);}
[data-office-fleet] .office-compact-table tbody{display:grid;gap:var(--spacing-2);width:100%;}
[data-office-fleet] .office-compact-table tbody tr{display:grid;grid-template-columns:minmax(0,1fr);gap:var(--spacing-2);padding:var(--spacing-3);border:var(--dimension-1) solid var(--border);border-radius:var(--radius-md);background:var(--surface);}
[data-office-fleet] .office-compact-table tbody tr > td{display:flex;justify-content:space-between;align-items:baseline;gap:var(--spacing-2);width:auto;min-width:0;padding:0;border:0;text-align:end;white-space:normal;background:transparent;overflow-wrap:anywhere;word-break:normal;font-size:var(--text-sm);}
[data-office-fleet] .office-compact-table td:not(:first-child):not(:last-child)::before{content:attr(data-label);color:var(--foreground-muted);flex:none;text-align:start;}
[data-office-fleet] .office-compact-table tbody td:last-child a{display:flex;width:100%;justify-content:center;min-height:44px;}
[data-office-fleet] .office-res-card-grid{grid-template-columns:minmax(0,1fr);}
[data-office-fleet] .office-reservations-table-footer{justify-content:center;text-align:center;}[data-office-fleet] .office-reservations-table-footer>p{width:100%;}
.fleet-dialog{width:100%;}
}
</style>
<script>
(() => {
  const selector = '[data-office-fleet]';
  const indexPath = new URL(@json(route('office.fleet.index')), location.href).pathname;
  let pending;
  document.addEventListener('click', event => {
    const root=document.querySelector(selector);
    if (!root) return;
    const dialog=root.querySelector('.fleet-dialog');
    const opener=event.target.closest('[data-fleet-open]');
    if(opener && root.contains(opener)) {
      const template=[...root.querySelectorAll('[data-fleet-template]')].find(t=>t.dataset.fleetTemplate===opener.dataset.fleetOpen);
      if(!template || !dialog) return;
      event.preventDefault();
      dialog.querySelector('[data-fleet-body]').replaceChildren(template.content.cloneNode(true));
      dialog.addEventListener('close',()=>opener.focus(),{once:true});
      dialog.showModal();
    } else if(event.target.closest('[data-fleet-close]') && dialog?.open) dialog.close();
  });
  const navigate = async (url, push = true) => {
    pending?.abort();
    const controller = new AbortController();
    pending = controller;
    const current = document.querySelector(selector);
    current.setAttribute('aria-busy', 'true');
    try {
      const response = await fetch(url, {signal: controller.signal, headers: {'Accept': 'text/html'}, credentials: 'same-origin'});
      if (!response.ok) throw new Error('Request failed');
      const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
      const next = doc.querySelector(selector);
      if (!next || response.redirected) { location.assign(response.url); return; }
      if (pending !== controller) return;
      current.replaceWith(next);
      document.dispatchEvent(new Event('office:reservations-rendered'));
      if (push) history.pushState(null, '', url);
      next.focus({preventScroll: true});
    } catch (error) {
      if (error.name !== 'AbortError') location.assign(url);
    } finally {
      if (pending === controller) document.querySelector(selector)?.removeAttribute('aria-busy');
    }
  };
  document.addEventListener('click', event => {
    const link = event.target.closest(selector + ' a');
    if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || link.target) return;
    const url = new URL(link.href);
    if (url.origin !== location.origin || url.pathname !== indexPath) return;
    event.preventDefault(); navigate(url.href);
  });
  document.addEventListener('submit', event => {
    const form = event.target.closest(selector + ' .office-reservations-search-form');
    if (!form) return;
    event.preventDefault();
    const url = new URL(form.action);
    url.search = new URLSearchParams(new FormData(form)).toString();
    navigate(url.href);
  });
  window.addEventListener('popstate', () => {
    if (location.pathname === indexPath) navigate(location.href, false);
  });
})();
</script>
<x-domain.office-filter-pills-style/>
</x-layouts.staff>
