<x-layouts.staff :title="$title" role="office" :navigation="$navigation">
<div class="office-pages office-reservations-page office-reservations-table-page office-customers-modern" data-office-customers tabindex="-1">
<section class="office-res-summary" aria-label="Customer counts">
@foreach([['Customer profiles',$accountCount,'today','user-round','Saved profiles and rental accounts'],['Rental records',$recordCount,'active','clipboard-list','Reservations and returns']] as $metric)
<div class="office-res-metric" data-tone="{{ $metric[2] }}"><span class="office-res-metric-top"><span class="office-res-metric-icon"><x-ui.icon :name="$metric[3]" size="lg"/></span><strong>{{ $metric[1] }}</strong></span><span>{{ $metric[0] }}</span><small>{{ $metric[4] }}</small></div>
@endforeach
</section>
<section class="office-reservations-table-panel" aria-label="Customer directory">
<div class="office-res-heading"><h2>Customer directory</h2><nav class="office-res-view-switch" aria-label="Display mode">
@foreach(['table'=>'Table view','cards'=>'Card view'] as $mode=>$label)
<a class="ui-button ui-button--sm {{ $display===$mode?'ui-button--primary':'ui-button--outline' }}" href="{{ route('office.customers.index',['q'=>$query,'view'=>$mode]) }}" @if($display===$mode) aria-current="true" @endif><x-ui.icon :name="$mode==='table'?'clipboard-list':'layout-dashboard'" size="sm"/>{{ $label }}</a>
@endforeach
</nav></div>
<div class="office-reservations-toolbar"><form class="office-reservations-search-form" method="get" action="{{ route('office.customers.index') }}"><input type="hidden" name="view" value="{{ $display }}"><label class="office-search"><span class="office-sr-only">Search customers</span><x-ui.icon name="search" size="sm"/><input type="search" name="q" value="{{ $query }}" placeholder="Search name or email..."></label><x-ui.button type="submit" variant="secondary" size="sm">Search</x-ui.button></form></div>
@if($rows->count())
@if($display==='table')
<div class="office-reservations-table-scroll"><table class="office-compact-table"><thead><tr><th scope="col">Customer</th><th scope="col">Email</th><th scope="col">Rental records</th><th scope="col">Action</th></tr></thead><tbody>
@else
<div class="office-res-card-grid">
@endif
@foreach($rows as $customer)
@php
$name=$customer['name'] ?: $customer['email'];
$initial=mb_strtoupper(mb_substr($name,0,1));
$detail=route('office.customers.show',$customer['id']);
@endphp
@if($display==='table')
<tr><td data-label="Customer"><div class="office-customer-identity"><span class="office-customer-avatar" aria-hidden="true">{{ $initial }}</span><div><span class="customer-name">{{ $name }}</span><small>{{ $customer['name'] ? 'Demo profile' : 'Rental account' }}</small></div></div></td><td data-label="Email"><span class="customer-email-value">{{ $customer['email'] }}</span></td><td data-label="Rental records">{{ $customer['count'] }}</td><td data-label="Action"><a class="office-reservation-details-link" href="{{ $detail }}"><x-ui.icon name="eye" size="sm"/>View details</a></td></tr>
@else
<article class="office-res-card"><div class="office-res-card-body"><div class="office-customer-identity"><span class="office-customer-avatar" aria-hidden="true">{{ $initial }}</span><div><h3 class="customer-name">{{ $name }}</h3><small>{{ $customer['name'] ? 'Demo profile' : 'Rental account' }}</small></div></div><div class="customer-card-email"><span>Email</span><p>{{ $customer['email'] }}</p></div><dl class="office-res-card-dates"><div><dt>Rental records</dt><dd>{{ $customer['count'] }}</dd></div></dl><a class="office-reservation-details-link" href="{{ $detail }}"><x-ui.icon name="eye" size="sm"/>View details</a></div></article>
@endif
@endforeach
@if($display==='table')
</tbody></table></div>
@else
</div>
@endif
@else
<x-ui.empty-state title="No matching customers" description="Try another name or email." icon="user-round"/>
@endif
<footer class="office-reservations-table-footer"><p>Showing {{ $rows->firstItem() ?? 0 }}–{{ $rows->lastItem() ?? 0 }} of {{ $rows->total() }} customers</p><nav class="office-reservations-pagination" aria-label="Customer pages">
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
</nav></footer></section></div>
<style>
[data-office-customers] .customer-name{color:var(--foreground);font-weight:var(--font-weight-semibold);overflow-wrap:anywhere;}
[data-office-customers] .office-reservations-toolbar{justify-content:stretch;}
[data-office-customers] .office-reservations-search-form{display:flex;width:100%;max-width:none;min-width:0;gap:var(--spacing-2);}
[data-office-customers] .office-search{flex:1;min-width:0;max-width:none;}
[data-office-customers] .office-search input{width:100%;min-width:0;}
[data-office-customers] .office-compact-table :is(th,td):last-child{text-align:end;}
[data-office-customers] .office-res-card-grid{grid-template-columns:repeat(auto-fill,minmax(min(100%,var(--dimension-320)),1fr));}
[data-office-customers] .office-res-card{min-width:0;overflow-wrap:anywhere;}
@media(max-width:767px){
.office-unified.yi-shell:has([data-office-customers]) > .yi-header{flex-wrap:nowrap;gap:var(--spacing-2);padding:var(--spacing-2);min-width:0;}
.office-unified:has([data-office-customers]) .yi-header :is(.workspace-role,.yi-progress:empty,.yi-save:empty){display:none;}
.office-unified:has([data-office-customers]) .yi-header .yi-brand{flex:1;min-width:0;gap:var(--spacing-1);font-size:var(--text-sm);white-space:nowrap;}
.office-unified:has([data-office-customers]) .yi-header .yi-brand > span:nth-child(2){overflow:hidden;text-overflow:ellipsis;}
.office-unified:has([data-office-customers]) .yi-header > :is(.yi-theme,.yard-unified-account,.yi-icon-button){flex:none;margin:0;}
[data-office-customers], [data-office-customers] .office-reservations-table-panel{min-width:0;max-width:100%;}
[data-office-customers] .office-res-heading,[data-office-customers] .office-res-view-switch,[data-office-customers] .office-reservations-table-footer{flex-wrap:wrap;gap:var(--spacing-2);}
[data-office-customers] .office-reservations-table-scroll{overflow:visible;min-width:0;max-width:100%;}
[data-office-customers] .office-compact-table{display:block;width:100%;min-width:0;max-width:100%;}
[data-office-customers] .office-compact-table thead{position:absolute;width:var(--dimension-1);height:var(--dimension-1);overflow:hidden;clip-path:inset(50%);}
[data-office-customers] .office-compact-table tbody{display:grid;gap:var(--spacing-3);width:100%;}
[data-office-customers] .office-compact-table tbody tr{display:grid;grid-template-columns:minmax(0,1fr);gap:var(--spacing-3);padding:var(--spacing-3);border:var(--dimension-1) solid var(--border);border-radius:var(--radius-md);background:var(--surface);}
[data-office-customers] .office-compact-table tbody tr > td{display:block;width:auto;min-width:0;padding:0;border:0;text-align:start;white-space:normal;background:transparent;overflow-wrap:anywhere;word-break:normal;}
[data-office-customers] .office-compact-table tbody td:nth-child(2)::before,[data-office-customers] .office-compact-table tbody td:nth-child(3)::before{content:attr(data-label);display:block;color:var(--foreground-muted);font-size:var(--text-xs);margin-bottom:var(--spacing-1);}
[data-office-customers] .office-compact-table tbody td:last-child a{display:flex;width:100%;justify-content:center;}
[data-office-customers] .office-res-card-grid{grid-template-columns:minmax(0,1fr);}
}

[data-office-customers] .customer-card-email{display:grid;gap:var(--spacing-1);min-width:0;overflow-wrap:anywhere;}
[data-office-customers] .customer-card-email span{color:var(--foreground-muted);font-size:var(--text-xs);}
[data-office-customers] .customer-card-email p{margin:0;}
[data-office-customers] .office-res-card-dates{display:block;margin:0;}
[data-office-customers] .office-res-card-dates > div{display:flex;align-items:center;justify-content:space-between;gap:var(--spacing-2);}
[data-office-customers] .office-res-card-dates dd{margin:0;font-weight:var(--font-weight-semibold);text-align:end;}
@media(max-width:767px){
[data-office-customers] .office-compact-table tbody tr{gap:var(--spacing-2);}
[data-office-customers] .office-compact-table tbody tr > td:nth-child(3){display:flex;align-items:center;justify-content:space-between;gap:var(--spacing-2);font-weight:var(--font-weight-semibold);}
[data-office-customers] .office-compact-table tbody td:nth-child(3)::before{margin:0;font-weight:normal;}
[data-office-customers] .office-res-card-body{gap:var(--spacing-2);}
[data-office-customers] .office-reservation-details-link{min-height:44px;}
[data-office-customers] .office-reservations-table-footer{justify-content:center;text-align:center;}
[data-office-customers] .office-reservations-table-footer > p{width:100%;margin:0;}
[data-office-customers] .office-reservations-pagination{justify-content:center;}
}

[data-office-customers] .customer-card-email{display:grid;grid-template-columns:auto minmax(0,1fr);align-items:baseline;gap:var(--spacing-2);}
[data-office-customers] .customer-card-email p,[data-office-customers] .customer-email-value{min-width:0;overflow-wrap:anywhere;word-break:normal;color:var(--foreground);font-size:var(--text-sm);}
[data-office-customers] .customer-card-email p{text-align:end;}
[data-office-customers] .customer-card-email span,[data-office-customers] .office-res-card-dates dt{font-size:var(--text-sm);color:var(--foreground-muted);}
[data-office-customers] .office-res-card-dates dd{font-size:var(--text-sm);color:var(--foreground);}
@media(max-width:767px){
[data-office-customers] .office-compact-table tbody tr > td:nth-child(2){display:grid;grid-template-columns:auto minmax(0,1fr);align-items:baseline;gap:var(--spacing-2);}
[data-office-customers] .office-compact-table tbody td:nth-child(2)::before,[data-office-customers] .office-compact-table tbody td:nth-child(3)::before{margin:0;font-size:var(--text-sm);font-weight:normal;}
[data-office-customers] .customer-email-value{text-align:end;}
[data-office-customers] .office-compact-table tbody td:nth-child(3){font-size:var(--text-sm);color:var(--foreground);}
}
</style>
<script>
(() => {
  const selector = '[data-office-customers]';
  const indexPath = new URL(@json(route('office.customers.index')), location.href).pathname;
  let pending;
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
</x-layouts.staff>
