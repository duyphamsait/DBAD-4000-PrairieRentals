<x-layouts.staff :title="$title" role="office" :navigation="$navigation">
<div class="office-pages office-reservations-page office-reservations-table-page office-history-modern" data-office-history tabindex="-1">
<section class="office-res-summary" aria-label="Rental history totals">
@foreach([['Rental records',$total,'today','clock-3','Completed and reviewed returns'],['Recorded rental estimates',$amountCount ? 'CAD $'.number_format($amountTotal,2) : 'Not recorded','active','receipt',$amountCount.' of '.$total.' records with an amount']] as $metric)
<div class="office-res-metric" data-tone="{{ $metric[2] }}"><span class="office-res-metric-top"><span class="office-res-metric-icon"><x-ui.icon :name="$metric[3]" size="lg"/></span><strong>{{ $metric[1] }}</strong></span><span>{{ $metric[0] }}</span><small>{{ $metric[4] }}</small></div>
@endforeach
</section>
<section class="office-reservations-table-panel" aria-label="Rental records">
<div class="office-res-heading"><h2>Rental records</h2><nav class="office-res-view-switch" aria-label="Display mode">
@foreach(['table'=>'Table view','cards'=>'Card view'] as $mode=>$label)
<a class="ui-button ui-button--sm {{ $display===$mode?'ui-button--primary':'ui-button--outline' }}" href="{{ route('office.history',['q'=>$query,'category'=>$category,'date'=>$date,'view'=>$mode]) }}" @if($display===$mode) aria-current="true" @endif><x-ui.icon :name="$mode==='table'?'clipboard-list':'layout-dashboard'" size="sm"/>{{ $label }}</a>
@endforeach
</nav></div>
<form class="office-reservations-search-form office-history-filters" method="get" action="{{ route('office.history') }}">
<input type="hidden" name="view" value="{{ $display }}">
<label class="office-search"><span class="office-sr-only">Search rental history</span><x-ui.icon name="search" size="sm"/><input type="search" name="q" value="{{ $query }}" placeholder="Search rental history..."></label>
<label>Return date <input type="date" name="date" value="{{ $date }}"></label>
<label>Category <select name="category"><option value="">All categories</option>@foreach($categories as $item)<option value="{{ $item }}" @selected($category===$item)>{{ $item }}</option>@endforeach</select></label>
<x-ui.button type="submit" variant="secondary" size="sm">Search</x-ui.button>
<a class="ui-button ui-button--outline ui-button--sm" href="{{ route('office.history',['view'=>$display]) }}">Clear</a>
</form>
@if($rows->count())
@if($display==='table')
<div class="office-reservations-table-scroll"><table class="office-compact-table"><thead><tr><th scope="col">Reference</th><th scope="col">Vehicle</th><th scope="col">Pickup</th><th scope="col">Return</th><th scope="col">Estimate</th><th scope="col">Action</th></tr></thead><tbody>
@else
<div class="office-res-card-grid">
@endif
@foreach($rows as $i => $r)
@php
$short = preg_match('/-(\d+)$/', $r['reference'], $m) ? 'RES-'.str_pad($m[1],6,'0',STR_PAD_LEFT) : $r['reference'];
$detail = route('office.history.show',$r['reference']);
$pickup = empty($r['pickup_date']) ? 'Not recorded' : \Illuminate\Support\Carbon::parse($r['pickup_date'])->format('M j, Y');
$return = empty($r['return_date']) ? 'Not recorded' : \Illuminate\Support\Carbon::parse($r['return_date'])->format('M j, Y');
$estimate = isset($r['estimate']) && is_numeric($r['estimate']) ? 'CAD $'.number_format((float)$r['estimate'],2) : 'Not recorded';
@endphp
@if($display==='table')
<tr><td data-label="Reference"><button type="button" class="history-quick-link" title="{{ $r['reference'] }}" data-history-open="rental-{{ $i }}" aria-haspopup="dialog">{{ $short }}</button></td><td data-label="Vehicle"><button type="button" class="history-quick-link history-vehicle-link" data-history-open="vehicle-{{ $i }}" aria-haspopup="dialog">{{ $r['vehicle'] }}</button><small>{{ $r['category'] }}</small></td><td data-label="Pickup">{{ $pickup }}</td><td data-label="Return">{{ $return }}</td><td data-label="Estimate">{{ $estimate }}</td><td data-label="Action"><button type="button" class="office-reservation-details-link" data-history-open="rental-{{ $i }}" aria-haspopup="dialog"><x-ui.icon name="eye" size="sm"/>View details</button></td></tr>
@else
<article class="office-res-card"><x-domain.vehicle-image :vehicle-id="$r['vehicle_id']" :name="$r['vehicle']" :category="$r['category']" size="sm" :show-caption="false"/><div class="office-res-card-body"><div class="office-res-card-top"><button type="button" class="history-quick-link" title="{{ $r['reference'] }}" data-history-open="rental-{{ $i }}" aria-haspopup="dialog">{{ $short }}</button></div><h3><button type="button" class="history-quick-link history-vehicle-link" data-history-open="vehicle-{{ $i }}" aria-haspopup="dialog">{{ $r['vehicle'] }}</button></h3><p>{{ $r['category'] }}</p><dl class="office-res-card-dates"><div><dt>Pickup</dt><dd>{{ $pickup }}</dd></div><div><dt>Return</dt><dd>{{ $return }}</dd></div></dl><p>Rental estimate</p><strong>{{ $estimate }}</strong><button type="button" class="office-reservation-details-link" data-history-open="rental-{{ $i }}" aria-haspopup="dialog"><x-ui.icon name="eye" size="sm"/>View details</button></div></article>
@endif
@endforeach
@if($display==='table')
</tbody></table></div>
@else
</div>
@endif
@else
<x-ui.empty-state title="No matching rental records" description="Try changing your search or filters." icon="clock-3"/>
@endif
@foreach($rows as $i => $r)
@foreach(['rental'=>'Rental details','vehicle'=>'Vehicle details'] as $kind=>$heading)
<dialog class="history-drawer" id="{{ $kind }}-{{ $i }}" aria-labelledby="history-title-{{ $kind }}-{{ $i }}">
<header><h2 id="history-title-{{ $kind }}-{{ $i }}">{{ $heading }}</h2><button type="button" class="ui-button ui-button--outline" data-history-close autofocus>Close</button></header>
<div class="history-drawer-body">
<x-domain.vehicle-image :vehicle-id="$r['vehicle_id']" :name="$r['vehicle']" :category="$r['category']" size="md" :show-caption="false"/>
<h3>{{ $r['vehicle'] }}</h3><p>{{ $r['category'] }}</p>
<dl>
@if($kind==='rental')
<dt>Reference</dt><dd>{{ $r['reference'] }}</dd>
<dt>Customer</dt><dd>{{ $r['client_email'] ?? 'Not recorded' }}</dd>
<dt>Pickup</dt><dd>{{ empty($r['pickup_date']) ? 'Not recorded' : \Illuminate\Support\Carbon::parse($r['pickup_date'])->format('M j, Y') }}</dd>
<dt>Return</dt><dd>{{ empty($r['return_date']) ? 'Not recorded' : \Illuminate\Support\Carbon::parse($r['return_date'])->format('M j, Y') }}</dd>
<dt>Rental estimate</dt><dd>{{ is_numeric($r['estimate'] ?? null) ? 'CAD $'.number_format($r['estimate'],2) : 'Not recorded' }}</dd>
@else
<dt>Vehicle ID</dt><dd>{{ $r['vehicle_id'] }}</dd>
@endif
</dl>
@if($kind==='rental')<a class="ui-button ui-button--primary" href="{{ route('office.history.show',$r['reference']) }}">Open full rental details</a>
@elseif(!empty($r['vehicle_id']))<a class="ui-button ui-button--primary" href="{{ route('office.fleet.show',$r['vehicle_id']) }}">Open full vehicle details</a>@endif
</div></dialog>
@endforeach
@endforeach
<footer class="office-reservations-table-footer"><p>Showing {{ $rows->firstItem() ?? 0 }}–{{ $rows->lastItem() ?? 0 }} of {{ $rows->total() }} records</p><nav class="office-reservations-pagination" aria-label="Rental history pages">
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
[data-office-history] .history-quick-link{background:none;border:0;padding:0;color:var(--action);font:inherit;font-weight:600;text-decoration:none;cursor:pointer;text-align:start;}
[data-office-history] .history-drawer{position:fixed;inset:0 0 0 auto;margin:0;width:min(100%,var(--dimension-560));max-width:100%;height:100dvh;max-height:100dvh;overflow:auto;background:var(--surface-raised);color:var(--foreground);border:0;padding:var(--spacing-6);box-sizing:border-box;}
[data-office-history] .history-drawer::backdrop{background:color-mix(in srgb,var(--foreground) 30%,transparent);}
.history-drawer header{display:flex;align-items:center;justify-content:space-between;gap:var(--spacing-3);}
.history-drawer-body{display:grid;gap:var(--spacing-3);margin-top:var(--spacing-4);}
.history-drawer-body dl{display:grid;grid-template-columns:1fr 1fr;gap:var(--spacing-3);}
.history-drawer-body dd{margin:0;overflow-wrap:anywhere;}
[data-office-history] .office-compact-table :is(th,td):nth-last-child(-n+2){text-align:end;}

[data-office-history] button.history-quick-link{color:var(--action);text-decoration:none;}
[data-office-history] button.history-vehicle-link{color:var(--action);text-decoration:underline;}
[data-office-history] button.history-quick-link:hover{text-decoration:underline;}
[data-office-history] .office-compact-table td small{display:block;color:var(--foreground-muted);}
@media(max-width:767px){
 .office-unified.yi-shell:has([data-office-history]) > .yi-header{flex-wrap:nowrap;gap:var(--spacing-2);padding:var(--spacing-2);min-width:0;}
 .office-unified:has([data-office-history]) .yi-header .workspace-role,.office-unified:has([data-office-history]) .yi-header .yi-progress:empty,.office-unified:has([data-office-history]) .yi-header .yi-save:empty{display:none;}
 .office-unified:has([data-office-history]) .yi-header .yi-brand{flex:1;min-width:0;gap:var(--spacing-1);font-size:var(--text-sm);white-space:nowrap;}
 .office-unified:has([data-office-history]) .yi-header .yi-brand > span:nth-child(2){overflow:hidden;text-overflow:ellipsis;}
 .office-unified:has([data-office-history]) .yi-header > :is(.yi-theme,.yard-unified-account,.yi-icon-button){flex:none;margin:0;}

[data-office-history], [data-office-history] .office-reservations-table-panel{min-width:0;max-width:100%;}
[data-office-history] .office-res-summary{display:grid;grid-template-columns:minmax(0,1fr);gap:var(--spacing-2);}
[data-office-history] .office-res-heading{display:flex;flex-wrap:wrap;gap:var(--spacing-2);}
[data-office-history] .office-res-view-switch{display:flex;flex-wrap:wrap;}
[data-office-history] .office-history-filters{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:var(--spacing-2);}
[data-office-history] .office-history-filters > label{min-width:0;width:100%;max-width:100%;}
[data-office-history] .office-history-filters > .office-search{grid-column:1/-1;}
[data-office-history] .office-history-filters :is(input,select){min-width:0;max-width:100%;width:100%;box-sizing:border-box;}
[data-office-history] .office-history-filters > .ui-button{width:100%;justify-content:center;}
[data-office-history] .office-reservations-table-scroll{overflow:visible;min-width:0;max-width:100%;}
[data-office-history] .office-compact-table{display:block;width:100%;min-width:0;max-width:100%;}
[data-office-history] .office-compact-table thead{position:absolute;width:var(--dimension-1);height:var(--dimension-1);overflow:hidden;clip-path:inset(50%);}
[data-office-history] .office-compact-table tbody{display:grid;gap:var(--spacing-3);width:100%;}
[data-office-history] .office-compact-table tbody tr{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:var(--spacing-3);padding:var(--spacing-3);border:var(--dimension-1) solid var(--border);border-radius:var(--radius-md);background:var(--surface-raised);}
[data-office-history] .office-compact-table tbody tr > td{display:block;width:auto;min-width:0;padding:0;border:0;text-align:start;white-space:normal;background:transparent;overflow-wrap:normal;word-break:normal;}
[data-office-history] .office-compact-table tbody td[data-label]::before{content:attr(data-label);display:block;color:var(--foreground-muted);font-size:var(--text-xs);margin-bottom:var(--spacing-1);}
[data-office-history] .office-compact-table tbody td:is(:first-child,:nth-child(2),:last-child){grid-column:1/-1;}
[data-office-history] .office-compact-table tbody td:last-child::before{display:none;}
[data-office-history] .office-compact-table tbody td:last-child button{width:100%;justify-content:center;}
[data-office-history] .office-res-card-grid{grid-template-columns:minmax(0,1fr);}
[data-office-history] .office-reservations-table-footer{flex-wrap:wrap;gap:var(--spacing-2);}
[data-office-history] .history-drawer{width:100%;max-width:100%;}
}
</style>
<script>
(() => {
  const selector = '[data-office-history]';
  const indexPath = new URL(@json(route('office.history')), location.href).pathname;
  let pending;
  document.addEventListener('click', event => {
    const root = document.querySelector(selector);
    const opener = event.target.closest('[data-history-open]');
    if (opener && root?.contains(opener)) {
      const dialog = document.getElementById(opener.dataset.historyOpen);
      if (!dialog) return;
      event.preventDefault(); event.stopImmediatePropagation();
      if (!dialog.open) dialog.showModal();
    } else if (event.target.closest('[data-history-close]')) {
      event.target.closest('dialog')?.close();
    }
  }, true);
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
