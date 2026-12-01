<x-layouts.staff :title="$title" role="office" :navigation="$navigation">
<div class="office-activity-modern office-pages office-reservations-page office-reservations-table-page office-history-modern office-billing-modern" data-office-activity tabindex="-1">
<section class="office-res-summary" aria-label="Activity totals">
@foreach([['Total activities','all','today','clock-3'],['System / demo','system','neutral','info'],['Yard activities','yard','ready','clipboard-list']] as $metric)
<div class="office-res-metric" data-tone="{{ $metric[2] }}"><span class="office-res-metric-top"><span class="office-res-metric-icon"><x-ui.icon :name="$metric[3]" size="lg"/></span><strong>{{ $counts[$metric[1]] }}</strong></span><span>{{ $metric[0] }}</span></div>
@endforeach
</section>
<section class="office-reservations-table-panel" aria-label="Activity records">
<div class="office-res-heading"><h2>Activity log</h2></div>
<nav class="office-page-filters office-filter-pills" aria-label="Filter activity source">
@foreach(['all'=>'All','system'=>'System / demo','yard'=>'Yard','other'=>'Other'] as $key=>$label)
<a data-filter="{{ $key }}" href="{{ route('office.activity',['filter'=>$key,'q'=>$query]) }}" @if($filter===$key) aria-current="page" @endif>{{ $label }} <span>{{ $counts[$key] }}</span></a>
@endforeach
</nav>
<form class="office-reservations-search-form office-history-filters" method="get" action="{{ route('office.activity') }}">
<input type="hidden" name="filter" value="{{ $filter }}">
<label class="office-search"><span class="office-sr-only">Search activities</span><x-ui.icon name="search" size="sm"/><input type="search" name="q" value="{{ $query }}" placeholder="Search activities..."></label>
<x-ui.button type="submit" variant="secondary" size="sm">Search</x-ui.button><a class="ui-button ui-button--outline ui-button--sm" href="{{ route('office.activity') }}">Clear</a>
</form>
@if($rows->count())
<div class="office-reservations-table-scroll"><table class="office-compact-table"><thead><tr><th scope="col">Activity</th><th scope="col">Reference</th><th scope="col">Vehicle</th><th scope="col">Performed by</th><th scope="col">Date &amp; time</th><th scope="col" class="activity-action">Action</th></tr></thead><tbody>
@foreach($rows as $activityIndex => $r)
<tr><td data-label="Activity">{{ $r['label'] }}</td><td data-label="Reference"><strong>
@if(in_array($r['type'], ['reservation','return'], true))
<button type="button" class="activity-record-link activity-vehicle-link" data-activity-open="record-{{ $activityIndex }}" aria-haspopup="dialog">{{ $r['display_reference'] }}</button>
@else
{{ $r['reference'] }}
@endif
</strong></td><td data-label="Vehicle">
@if(!empty($r['vehicle_id']))
<button type="button" class="activity-record-link activity-vehicle-link" commandfor="activity-vehicle-{{ $activityIndex }}" command="show-modal" aria-haspopup="dialog">{{ $r['vehicle'] }}</button>
@else
{{ $r['vehicle'] }}
@endif
</td><td data-label="Performed by">{{ $r['by'] }}</td><td data-label="Date &amp; time">{{ strtotime((string)$r['at']) !== false ? \Illuminate\Support\Carbon::parse($r['at'])->format('M j, Y · g:i A T') : 'Not recorded' }}</td><td class="activity-action">
<button type="button" class="office-reservation-details-link" data-activity-open="{{ $activityIndex }}" aria-haspopup="dialog"><x-ui.icon name="eye" size="sm"/>View details</button>
@if(in_array($r['type'], ['reservation','return'], true))
<template data-activity-template="record-{{ $activityIndex }}">
<div class="activity-vehicle-card">
<h3>{{ $r['display_reference'] }}</h3>
<small>{{ $r['reference'] }}</small>
@if(!empty($r['vehicle_id']))
<x-domain.vehicle-image :vehicle-id="$r['vehicle_id']" :name="$r['vehicle']" :category="$r['category']" size="md" :show-caption="false"/>
@endif
<h3>{{ $r['vehicle'] }}</h3><p>{{ $r['category'] }}</p>
<dl class="activity-fields">
<dt>Status</dt><dd>{{ \Illuminate\Support\Str::headline(($r['record']['booking_status'] ?? null) ?: ($r['record']['workflow_state'] ?? 'Not recorded')) }}</dd>
<dt>Customer account</dt><dd>{{ $r['record']['client_email'] ?? 'Not recorded' }}</dd>
<dt>Pickup</dt><dd>{{ $r['record']['pickup_date'] ?? 'Not recorded' }} · {{ $r['record']['pickup_location'] ?? 'Not recorded' }}</dd>
<dt>Return</dt><dd>{{ $r['record']['return_date'] ?? 'Not recorded' }} · {{ $r['record']['return_location'] ?? 'Not recorded' }}</dd>
<dt>Rental estimate</dt><dd>{{ is_numeric($r['record']['estimate'] ?? null) ? 'CAD $'.number_format((float)$r['record']['estimate'],2) : 'Not recorded' }}</dd>
</dl></div>
<div class="activity-drawer-actions"><a class="ui-button ui-button--primary" href="{{ route($r['type']==='return'?'office.inspections.show':'office.reservations.show',$r['reference']) }}">{{ $r['type']==='return'?'Open full inspection':'Open full reservation' }}</a><button type="button" class="ui-button ui-button--outline" data-activity-close>Close</button></div>
</template>
@endif
<template data-activity-template="{{ $activityIndex }}">
<div class="activity-event">@php
$eventLabel = strtolower(trim((string) $r['label']));
$eventTone = match ($eventLabel) {
    'reservation confirmed', 'rental completed', 'return completed' => 'success',
    'reservation requested', 'rental started' => 'info',
    'inspection submitted', 'reinspection requested' => 'warning',
    default => 'neutral',
};
@endphp
<span class="activity-event-icon" data-event-tone="{{ $eventTone }}">
<svg xmlns="http://www.w3.org/2000/svg" class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
@if($eventTone === 'success')
<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>
@elseif($eventLabel === 'reservation requested')
<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M12 13v5m-2.5-2.5h5"/>
@elseif($eventLabel === 'rental started')
<circle cx="8" cy="15" r="5"/><path d="m12 11 8-8m-3 3 3 3m-6 0 3 3"/>
@elseif($eventTone === 'warning')
<rect x="8" y="3" width="8" height="4" rx="1"/><path d="M8 5H6a2 2 0 0 0-2 2v13a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1V7a2 2 0 0 0-2-2h-2M8 11h8M8 15h8"/>
@else
<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
@endif
</svg></span><div><h3>{{ $r['label'] }}</h3><small>{{ strtotime((string)$r['at']) !== false ? \Illuminate\Support\Carbon::parse($r['at'])->format('M j, Y · g:i A T') : 'Not recorded' }}</small></div></div>
<h3 class="activity-section-title">Record information</h3><dl class="activity-fields">
<dt>Reference</dt><dd>{{ $r['reference'] }}</dd>
<dt>Vehicle</dt><dd>
@if(!empty($r['vehicle_id']))
{{ $r['vehicle'] }}
@else
{{ $r['vehicle'] }}
@endif
</dd>
<dt>Performed by</dt><dd>{{ $r['by'] }}</dd>

</dl>
<div class="activity-drawer-actions">
@if(in_array($r['type'], ['reservation','return'], true))
<a class="ui-button ui-button--primary" href="{{ route($r['type']==='return'?'office.inspections.show':'office.reservations.show',$r['reference']) }}">{{ $r['type']==='return'?'Open inspection':'Open reservation' }}</a>
@endif
@if(!empty($r['vehicle_id']))
<button type="button" class="ui-button ui-button--outline" data-activity-open="vehicle-{{ $activityIndex }}">View vehicle</button>
@endif
<button type="button" class="ui-button ui-button--outline" data-activity-close>Close</button></div>
</template>
</td></tr>
@endforeach
</tbody></table></div>
@else
<x-ui.empty-state title="No matching activities" description="Try changing your search or source filter." icon="circle-help"/>
@endif
<footer class="office-reservations-table-footer"><p>Showing {{ $rows->firstItem() ?? 0 }}–{{ $rows->lastItem() ?? 0 }} of {{ $rows->total() }} activities</p><nav class="office-reservations-pagination" aria-label="Activity pages">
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
</nav></footer></section>
@foreach($rows as $activityIndex => $r)
@if(!empty($r['vehicle_id']))
<dialog id="activity-vehicle-{{ $activityIndex }}" class="activity-drawer" aria-labelledby="activity-vehicle-title-{{ $activityIndex }}">
<div class="activity-drawer-header"><h2 id="activity-vehicle-title-{{ $activityIndex }}">Vehicle details</h2><button type="button" class="ui-button ui-button--outline ui-button--sm" commandfor="activity-vehicle-{{ $activityIndex }}" command="close" autofocus>Close</button></div>
<div data-activity-body>
<div class="activity-vehicle-card">
<x-domain.vehicle-image :vehicle-id="$r['vehicle_id']" :name="$r['vehicle']" :category="$r['category']" size="md" :show-caption="false"/>
<h3>{{ $r['vehicle'] }}</h3>
<dl class="activity-fields"><dt>Category</dt><dd>{{ $r['category'] }}</dd><dt>Branch</dt><dd>{{ $r['branch'] }}</dd><dt>Vehicle ID</dt><dd>{{ $r['vehicle_id'] }}</dd></dl>
</div>
<div class="activity-drawer-actions"><a class="ui-button ui-button--primary" href="{{ route('office.fleet.show',$r['vehicle_id']) }}">Open vehicle details</a><button type="button" class="ui-button ui-button--outline" commandfor="activity-vehicle-{{ $activityIndex }}" command="close">Close</button></div>
</div>
</dialog>
@endif
@endforeach
<dialog class="activity-drawer" aria-labelledby="activity-drawer-title">
<div class="activity-drawer-header"><h2 id="activity-drawer-title">Activity details</h2><button type="button" class="ui-button ui-button--outline ui-button--sm" data-activity-close autofocus>Close</button></div>
<div data-activity-body></div>
</dialog>
</div>
<style>
.office-activity-modern .activity-record-link {color:var(--action);text-decoration:none;overflow-wrap:anywhere;}
.office-activity-modern .activity-record-link:hover,.office-activity-modern .activity-record-link:focus-visible {text-decoration:underline;}
.office-activity-modern .activity-vehicle-link {font:inherit;background:none;border:0;padding:0;text-align:start;cursor:pointer;text-decoration:underline;text-underline-offset:0.15em;}
.office-activity-modern .activity-vehicle-card{display:grid;gap:var(--spacing-4);min-width:0;}
.office-activity-modern .activity-vehicle-card .vehicle-image{width:100%;max-width:none;margin:0;}
.office-activity-modern .activity-vehicle-card h3{font-size:var(--text-xl);margin:0;}

.office-activity-modern.office-pages {width:100%;max-width:none; padding:0;}
.office-activity-modern .office-res-summary {grid-template-columns:repeat(auto-fit,minmax(min(100%,var(--dimension-200)),1fr));margin:0;}
.office-activity-modern .office-history-filters {display:flex;align-items:end;gap:var(--spacing-2);}
.office-activity-modern .office-history-filters > .office-search {flex:1;min-width:min(100%,var(--dimension-200));height:var(--layout-touch-target);box-sizing:border-box;}
.office-activity-modern .office-history-filters > .office-search input {min-width:0;width:100%;}
.office-activity-modern .office-history-filters > .ui-button,.office-activity-modern .office-history-filters select {height:var(--layout-touch-target);min-height:var(--layout-touch-target);box-sizing:border-box;}
.office-activity-modern .office-compact-table {width:100%;table-layout:auto;}
.office-activity-modern .office-compact-table td {overflow-wrap:anywhere;vertical-align:middle;}
.office-activity-modern .office-compact-table td small {display:block;color:var(--foreground-muted);}
.office-activity-modern .office-compact-table .activity-action {text-align:end;width:1%;white-space:nowrap;}
.office-activity-modern .activity-action button {background:transparent;cursor:pointer;}
.office-activity-modern .activity-action button:hover {background:var(--surface-muted);}
.office-activity-modern .activity-drawer {position:fixed;inset:0 0 0 auto;margin:0;width:min(100%,var(--dimension-560));max-width:100%;height:100dvh;max-height:100dvh;box-sizing:border-box;overflow:auto;padding:0;background:var(--surface-raised);color:var(--foreground);border:0;border-inline-start:var(--dimension-1) solid var(--border);box-shadow:var(--shadow-md);}
.office-activity-modern .activity-drawer::backdrop {background:color-mix(in srgb,var(--foreground) 30%,transparent);}
.office-activity-modern .activity-drawer-header {display:flex;justify-content:space-between;align-items:center;gap:var(--spacing-3);padding-bottom:var(--spacing-3);border-bottom:var(--dimension-1) solid var(--border);}
.office-activity-modern .activity-drawer-header h2 {margin:0;font-size:var(--text-xl);}
.office-activity-modern .activity-fields {display:grid;gap:var(--spacing-2);margin-block:var(--spacing-4);}
.office-activity-modern .activity-fields dt {color:var(--foreground-muted);font-size:var(--text-sm);}
.office-activity-modern .activity-fields dd {margin:0 0 var(--spacing-3);overflow-wrap:anywhere;}

.office-activity-modern {display:grid;gap:var(--spacing-4);min-width:0;}
.office-activity-modern .activity-drawer[open]{display:flex;flex-direction:column;overflow:hidden;}
.office-activity-modern .activity-drawer-header{flex:none;padding:var(--spacing-4) var(--spacing-6);}
.office-activity-modern [data-activity-body]{flex:1;min-height:0;display:flex;flex-direction:column;overflow:auto;padding:var(--spacing-6);gap:var(--spacing-4);}
.office-activity-modern .activity-event{display:flex;align-items:center;gap:var(--spacing-3);}
.office-activity-modern .activity-event-icon{display:grid;place-items:center;background:var(--surface-muted);color:var(--action);width:var(--dimension-56);height:var(--dimension-56);border-radius:var(--radius-md);flex:none;}
.office-activity-modern .activity-event-icon svg{display:block;width:var(--dimension-28);height:var(--dimension-28);flex:none;}
.office-activity-modern .activity-event-icon[data-event-tone="success"]{color:var(--success);background:color-mix(in srgb,var(--success) 10%,var(--surface-raised));}
.office-activity-modern .activity-event-icon[data-event-tone="info"]{color:var(--info);background:color-mix(in srgb,var(--info) 10%,var(--surface-raised));}
.office-activity-modern .activity-event-icon[data-event-tone="warning"]{color:var(--warning);background:color-mix(in srgb,var(--warning) 10%,var(--surface-raised));}
.office-activity-modern .activity-event-icon[data-event-tone="neutral"]{color:var(--foreground-muted);}
.office-activity-modern .activity-event h3,.office-activity-modern .activity-section-title{margin:0;font-size:var(--text-lg);font-weight:600;}
.office-activity-modern .activity-event small{color:var(--foreground-muted);overflow-wrap:anywhere;}
.office-activity-modern .activity-fields{background:var(--surface-muted);border:var(--dimension-1) solid var(--border);border-radius:var(--radius-lg);padding:var(--spacing-4);margin:0;}
.office-activity-modern .activity-fields dd:last-child{margin-bottom:0;}
.office-activity-modern .activity-drawer-actions{margin-top:auto;position:sticky;bottom:0;background:var(--surface-raised);display:grid;gap:var(--spacing-2);padding-block:var(--spacing-4);border-top:var(--dimension-1) solid var(--border);}
.office-activity-modern .activity-drawer-actions .ui-button{width:100%;justify-content:center;}
@media(max-width:767px){
 .office-unified.yi-shell:has([data-office-activity]) > .yi-header{flex-wrap:nowrap;gap:var(--spacing-2);padding:var(--spacing-2);min-width:0;}
 .office-unified:has([data-office-activity]) .yi-header .workspace-role,.office-unified:has([data-office-activity]) .yi-header .yi-progress:empty,.office-unified:has([data-office-activity]) .yi-header .yi-save:empty{display:none;}
 .office-unified:has([data-office-activity]) .yi-header .yi-brand{flex:1;min-width:0;gap:var(--spacing-1);font-size:var(--text-sm);white-space:nowrap;}
 .office-unified:has([data-office-activity]) .yi-header .yi-brand > span:nth-child(2){overflow:hidden;text-overflow:ellipsis;}
 .office-unified:has([data-office-activity]) .yi-header > :is(.yi-theme,.yard-unified-account,.yi-icon-button){flex:none;margin:0;}
 .office-activity-modern .office-res-summary{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:var(--spacing-2);}
 .office-activity-modern .office-res-summary > :first-child{grid-column:1/-1;}
 .office-activity-modern .office-res-metric{min-width:0;min-height:0;padding:var(--spacing-3);font-size:var(--text-sm);}
 .office-activity-modern .office-reservations-table-panel{min-width:0;padding:var(--spacing-3);}
 .office-activity-modern .office-history-filters{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:var(--spacing-2);}
 .office-activity-modern .office-history-filters > .office-search{grid-column:1/-1;min-width:0;max-width:100%;width:100%;}
 .office-activity-modern .office-history-filters select{width:100%;}
 .office-activity-modern .office-history-filters > .office-search{min-width:0;width:100%;}
 .office-activity-modern .office-history-filters > .ui-button{width:100%;justify-content:center;}
 .office-activity-modern .office-reservations-table-scroll{overflow:visible;min-width:0;max-width:100%;}
 .office-activity-modern .office-compact-table{display:block;width:100%;min-width:0;max-width:100%;}
 .office-activity-modern .office-compact-table thead{position:absolute;width:var(--dimension-1);height:var(--dimension-1);overflow:hidden;clip-path:inset(50%);}
 .office-activity-modern .office-compact-table tbody{display:grid;gap:var(--spacing-3);width:100%;}
 .office-activity-modern .office-compact-table tbody tr{display:grid;grid-template-columns:minmax(0,1fr);gap:var(--spacing-2);padding:var(--spacing-3);border:var(--dimension-1) solid var(--border);border-radius:var(--radius-md);background:var(--surface-raised);}
 .office-activity-modern .office-compact-table tbody td{display:block;width:auto;min-width:0;padding:0;border:0;text-align:start;white-space:normal;background:transparent;overflow-wrap:anywhere;}
 .office-activity-modern .office-compact-table tbody td[data-label]::before{content:attr(data-label);display:block;color:var(--foreground-muted);font-size:var(--text-xs);margin-bottom:var(--spacing-1);}
 .office-activity-modern .office-compact-table tbody td:first-child{font-weight:600;font-size:var(--text-lg);}
 .office-activity-modern .office-compact-table tbody td.activity-action{width:100%;text-align:end;border-top:var(--dimension-1) solid var(--border);padding-top:var(--spacing-2);}
 .office-activity-modern .activity-action button{min-height:var(--layout-touch-target);}
 .office-activity-modern .office-reservations-table-footer{display:flex;flex-direction:column;align-items:stretch;gap:var(--spacing-3);}
 .office-activity-modern .office-reservations-pagination{display:flex;flex-wrap:wrap;justify-content:flex-end;gap:var(--spacing-1);}
 .office-activity-modern .activity-drawer{width:100%;max-width:100%;border-radius:0;}
 .office-activity-modern [data-activity-body]{padding:var(--spacing-4);}
}
</style>
<script>
(() => {
  const selector = '[data-office-activity]';
  const indexPath = new URL(@json(route('office.activity')), location.href).pathname;
  let pending;
  document.addEventListener('click', event => {
    const root = document.querySelector(selector);
    if (!root) return;
    const opener = event.target.closest('[data-activity-open]');
    const drawer = root.querySelector('dialog[aria-labelledby="activity-drawer-title"]');
    if (opener && root.contains(opener)) {
      if (opener.dataset.activityOpen.startsWith('vehicle-')) {
        const vehicleDialog = root.querySelector('#activity-' + opener.dataset.activityOpen);
        if (!vehicleDialog) return;
        event.preventDefault(); event.stopImmediatePropagation();
        if (drawer.open) drawer.close();
        vehicleDialog.showModal();
        return;
      }
      const template = root.querySelector(`[data-activity-template="${opener.dataset.activityOpen}"]`);
      if (!template || !drawer) return;
      event.preventDefault();
      event.stopPropagation();
      drawer.querySelector('#activity-drawer-title').textContent = opener.dataset.activityOpen.startsWith('record-') ? (template.content.querySelector('a.ui-button--primary')?.textContent.trim() === 'Open full inspection' ? 'Inspection details' : 'Reservation details') : 'Activity details';
      drawer.querySelector('[data-activity-body]').replaceChildren(template.content.cloneNode(true));
      if (!drawer.open) {
        drawer.addEventListener('close', () => { if (opener.isConnected) opener.focus(); }, {once:true});
        drawer.showModal();
      } else { drawer.querySelector('[data-activity-close]').focus(); }
    } else if (event.target.closest('[data-activity-close]') && drawer.open) drawer.close();
  }, true);
  // Fallback for browsers without native invoker commands.
  document.addEventListener('click', event => {
    const button = event.target.closest('[commandfor^="activity-vehicle-"]');
    if (!button || !button.closest(selector)) return;
    const dialog = document.getElementById(button.getAttribute('commandfor'));
    if (!dialog) return;
    event.preventDefault(); event.stopImmediatePropagation();
    if (button.getAttribute('command') === 'close') { if (dialog.open) dialog.close(); }
    else if (!dialog.open) dialog.showModal();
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
<x-domain.office-filter-pills-style/>
</x-layouts.staff>
