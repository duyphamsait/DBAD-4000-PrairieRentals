<x-layouts.staff :title="$title" role="office" :navigation="$navigation">
<div class="office-pages office-reservations-page office-reservations-table-page office-history-modern office-billing-modern" data-office-billing tabindex="-1">
<section class="office-res-summary" aria-label="All billing records totals">
@foreach([['Billing records',$total,'today','receipt','Recorded estimates'],['Total rental estimates','CAD $'.number_format($amountTotal,2),'active','clipboard-list','Not actual revenue'],['Average estimate',$total ? 'CAD $'.number_format($amountTotal/$total,2) : 'Not recorded','ready','receipt','Across all recorded estimates']] as $metric)
<div class="office-res-metric" data-tone="{{ $metric[2] }}"><span class="office-res-metric-top"><span class="office-res-metric-icon"><x-ui.icon :name="$metric[3]" size="lg"/></span><strong>{{ $metric[1] }}</strong></span><span>{{ $metric[0] }}</span><small>{{ $metric[4] }}</small></div>
@endforeach
</section>
<section class="office-reservations-table-panel" aria-label="Billing records">
<div class="office-res-heading"><h2>Billing records</h2><small>Estimates only · CAD</small></div>
<form class="office-reservations-search-form office-history-filters" method="get" action="{{ route('office.billing.index') }}">
<label class="office-search"><span class="office-sr-only">Search billing records</span><x-ui.icon name="search" size="sm"/><input type="search" name="q" value="{{ $query }}" placeholder="Search reference, customer or vehicle..."></label>
<label>Return date <input type="date" name="date" value="{{ $date }}"></label>
<x-ui.button type="submit" variant="secondary" size="sm">Search</x-ui.button>
<a class="ui-button ui-button--outline ui-button--sm" href="{{ route('office.billing.index') }}">Clear</a>
</form>
@if($rows->count())
<div class="office-reservations-table-scroll"><table class="office-compact-table" role="table"><thead role="rowgroup"><tr role="row"><th role="columnheader" scope="col">Reference</th><th role="columnheader" scope="col">Vehicle</th><th role="columnheader" scope="col">Return</th><th role="columnheader" scope="col">Estimate (CAD)</th><th role="columnheader" scope="col">Actions</th></tr></thead><tbody role="rowgroup">
@foreach($rows as $r)
<tr role="row"><td role="cell"><strong>{{ $r['reference'] }}</strong><small>{{ $r['client_email'] }}</small></td><td role="cell">{{ $r['vehicle'] }}<small>{{ $r['category'] }}</small></td><td role="cell"><span class="billing-mobile-label">Return date</span>{{ $r['return_date'] ? \Illuminate\Support\Carbon::parse($r['return_date'])->format('M j, Y') : 'Not recorded' }}</td><td role="cell" class="office-billing-money"><span class="billing-mobile-label">Estimate (CAD)</span>${{ number_format((float)$r['estimate'],2) }}</td><td role="cell"><div class="office-billing-actions"><a class="office-reservation-details-link" href="{{ route('office.billing.show',$r['reference']) }}"><x-ui.icon name="eye" size="sm"/>View details</a><a class="office-reservation-details-link" href="{{ route('office.billing.pdf',$r['reference']) }}" download aria-label="Download estimate PDF for {{ $r['reference'] }}"><x-ui.icon name="download" size="sm"/>PDF</a></div></td></tr>
@endforeach
</tbody></table></div>
@else
<x-ui.empty-state title="No matching billing records" description="Try changing your search or return date." icon="receipt"/>
@endif
<footer class="office-reservations-table-footer"><p>Showing {{ $rows->firstItem() ?? 0 }}–{{ $rows->lastItem() ?? 0 }} of {{ $rows->total() }} records</p><nav class="office-reservations-pagination" aria-label="Billing pages">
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
.office-billing-modern .billing-mobile-label{display:none;}
.office-billing-modern .office-compact-table th:last-child,.office-billing-modern .office-compact-table td:last-child{text-align:end;}
.office-billing-modern .office-billing-actions{justify-content:flex-end;}
.office-billing-modern .office-billing-actions a{min-height:var(--layout-touch-target);white-space:nowrap;}
.office-billing-modern .office-history-filters > .ui-button{min-height:var(--layout-touch-target);}
@media(max-width:767px){
.office-unified.yi-shell:has([data-office-billing]) > .yi-header{flex-wrap:nowrap;gap:var(--spacing-2);padding:var(--spacing-2);min-width:0;}
.office-unified:has([data-office-billing]) .yi-header .workspace-role,.office-unified:has([data-office-billing]) .yi-header .yi-progress:empty,.office-unified:has([data-office-billing]) .yi-header .yi-save:empty{display:none;}
.office-unified:has([data-office-billing]) .yi-header .yi-brand{flex:1;min-width:0;gap:var(--spacing-1);font-size:var(--text-sm);white-space:nowrap;}
.office-unified:has([data-office-billing]) .yi-header .yi-brand > span:nth-child(2){overflow:hidden;text-overflow:ellipsis;}
.office-unified:has([data-office-billing]) .yi-header > :is(.yi-theme,.yard-unified-account,.yi-icon-button){flex:none;margin:0;}
.office-billing-modern .office-res-summary{display:grid;grid-template-columns:minmax(0,1fr);gap:var(--spacing-2);}
.office-billing-modern .office-res-metric{min-width:0;min-height:0;padding:var(--spacing-3);gap:var(--spacing-1);}
.office-billing-modern .office-res-metric-top strong{font-size:var(--text-xl);overflow-wrap:anywhere;}
.office-billing-modern .office-reservations-table-panel{min-width:0;padding:var(--spacing-3);}
.office-billing-modern .office-res-heading{flex-wrap:wrap;gap:var(--spacing-1);}
.office-billing-modern .office-history-filters{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:var(--spacing-2);}
.office-billing-modern .office-history-filters > label{grid-column:1/-1;min-width:0;width:100%;max-width:100%;}
.office-billing-modern .office-history-filters input{min-width:0;width:100%;}
.office-billing-modern .office-history-filters > .ui-button{width:100%;justify-content:center;}
.office-billing-modern .office-reservations-table-scroll{overflow:visible;min-width:0;max-width:100%;}
.office-billing-modern .office-compact-table{display:block;width:100%;min-width:0;max-width:100%;}
.office-billing-modern .office-compact-table thead{position:absolute;width:var(--dimension-1);height:var(--dimension-1);overflow:hidden;clip-path:inset(50%);}
.office-billing-modern .office-compact-table tbody{display:grid;gap:var(--spacing-3);width:100%;}
.office-billing-modern .office-compact-table tbody tr{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:var(--spacing-3);padding:var(--spacing-3);border:var(--dimension-1) solid var(--border);border-radius:var(--radius-md);background:var(--surface-raised);}
.office-billing-modern .office-compact-table tbody td{display:block;width:auto;min-width:0;padding:0;border:0;text-align:start;white-space:normal;background:transparent;overflow-wrap:anywhere;}
.office-billing-modern .office-compact-table tbody td:is(:first-child,:nth-child(2),:last-child){grid-column:1/-1;}
.office-billing-modern .office-compact-table tbody td:nth-child(4){text-align:end;font-weight:600;}
.office-billing-modern .billing-mobile-label{display:block;color:var(--foreground-muted);font-size:var(--text-xs);font-weight:400;margin-bottom:var(--spacing-1);}
.office-billing-modern .office-compact-table tbody td:last-child{border-top:var(--dimension-1) solid var(--border);padding-top:var(--spacing-2);}
.office-billing-modern .office-billing-actions{flex-wrap:wrap;justify-content:flex-end;}
.office-billing-modern .office-reservations-table-footer{display:flex;flex-direction:column;align-items:stretch;gap:var(--spacing-2);}
.office-billing-modern .office-reservations-pagination{display:flex;flex-wrap:wrap;justify-content:flex-end;}
}
</style>
<script>
(() => {
  const selector = '[data-office-billing]';
  const indexPath = new URL(@json(route('office.billing.index')), location.href).pathname;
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
    if (!link || link.hasAttribute('download') || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || link.target) return;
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
