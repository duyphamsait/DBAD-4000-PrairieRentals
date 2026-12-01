<x-layouts.staff :title="$title" role="office" :navigation="$navigation">
<div class="office-pages office-reservations-page office-reservations-table-page" data-office-reservations tabindex="-1">
  @php
    $display = request()->query('view') === 'cards' ? 'cards' : 'table';
    $filters = [['today','Today','calendar-days'],['upcoming','Upcoming','clock-3'],['active','Active rentals','key-round'],['risk','At risk','triangle-alert']];
  @endphp
  <section class="office-res-summary" aria-label="Reservation summary">
    @foreach($filters as [$key,$label,$icon])
      <div class="office-res-metric" data-tone="{{ $key }}">
        <span class="office-res-metric-top"><span class="office-res-metric-icon"><x-ui.icon :name="$icon" size="lg"/></span><strong>{{ $counts[$key] }}</strong></span>
        <span>{{ $label }}</span>
      </div>
    @endforeach
  </section>
  <section class="office-reservations-table-panel" aria-label="Reservations list">
    <div class="office-res-heading"><h2>Reservation list</h2><nav class="office-res-view-switch" aria-label="Display mode">
      @foreach([['table','Table view','clipboard-list'],['cards','Card view','layout-dashboard']] as [$mode,$label,$icon])
        <a class="ui-button ui-button--sm {{ $display === $mode ? 'ui-button--primary' : 'ui-button--outline' }}" href="{{ route('office.reservations.index',['filter'=>$filter,'q'=>$query,'view'=>$mode,'page'=>$reservations->currentPage()]) }}" @if($display === $mode) aria-current="true" @endif><x-ui.icon :name="$icon" size="sm"/>{{ $label }}</a>
      @endforeach
    </nav></div>
    <div class="office-reservations-toolbar">
      <nav class="office-page-filters office-filter-pills" aria-label="Filter reservations">
        @foreach([['all','All',$counts['all']],['today','Today',$counts['today']],['upcoming','Upcoming',$counts['upcoming']],['active','Active',$counts['active']],['risk','At risk',$counts['risk']]] as [$value,$label,$count])
          <a data-filter="{{ $value }}" href="{{ route('office.reservations.index',array_filter(['filter'=>$value,'q'=>$query,'view'=>$display],fn($v)=>$v!=='' && $v!==null)) }}" @if($filter===$value) aria-current="page" @endif>{{ $label }} <span>{{ $count }}</span></a>
        @endforeach
      </nav>
      <form class="office-reservations-search-form" method="get" action="{{ route('office.reservations.index') }}">
        <input type="hidden" name="view" value="{{ $display }}">
        <input type="hidden" name="filter" value="{{ $filter }}">
        <label class="office-search"><span class="office-sr-only">Search reservations</span><x-ui.icon name="search" size="sm"/><input name="q" value="{{ $query }}" type="search" placeholder="Search reservations..."></label>
        <x-ui.button type="submit" variant="secondary" size="sm">Search</x-ui.button>
      </form>
    </div>
    @if($reservations->count())
      @if($display === 'cards')
        <div class="office-res-card-grid">
          @foreach($reservations as $reservation)
            <article class="office-res-card">
              <x-domain.vehicle-image :vehicle-id="$reservation['vehicle_id']" :name="$reservation['vehicle']" :category="$reservation['category']" size="md" :show-caption="false"/>
              <div class="office-res-card-body">
                <div class="office-res-card-top"><button type="button" class="res-quick-link" data-res-open="reservation-{{ $loop->index }}" aria-haspopup="dialog">{{ $shortReferences[$reservation['reference']] }}</button><x-ui.badge :variant="strtolower($reservation['status_label']) === 'active' ? 'rented' : $reservation['status_tone']">{{ $reservation['status_label'] }}</x-ui.badge></div>
                <h3>@if(!empty($reservation['vehicle_id']) && $vehicles->has($reservation['vehicle_id']))<button type="button" class="res-quick-link" data-res-open="vehicle-{{ $loop->index }}" aria-haspopup="dialog">{{ $reservation['vehicle'] }}</button>@else{{ $reservation['vehicle'] ?: 'Vehicle assignment unavailable' }}@endif</h3>
                <p>{{ $reservation['category'] ?: 'Category unavailable' }}</p><p>{{ $reservation['client_email'] }}</p>
                <dl class="office-res-card-dates">
                  @foreach(['pickup'=>'Pickup','return'=>'Return'] as $key=>$label)
                    <div><dt>{{ $label }}</dt><dd>{{ $reservation[$key.'_date'] ? \Illuminate\Support\Carbon::parse($reservation[$key.'_date'])->format('M j, Y') : 'Date unavailable' }}</dd><dd>{{ $reservation[$key.'_location'] ?: 'Branch unavailable' }}</dd>@if($key === 'pickup')<dd>{{ ($reservation['time_label'] ?? '') === 'Pickup time not recorded in this demo record' ? 'Time not recorded' : ($reservation['time_label'] ?? '') }}</dd>@endif</div>
                  @endforeach
                </dl>
                @if($reservation['risk_reason'])<p class="office-res-card-risk">Needs review</p>@endif
                <a class="office-reservation-details-link" href="{{ route('office.reservations.show',$reservation['reference']) }}" aria-label="View details for {{ $reservation['reference'] }}"><x-ui.icon name="eye" size="sm"/> View details</a>
              </div>
            </article>
          @endforeach
        </div>
      @else
      <div class="office-reservations-table-scroll" tabindex="0" role="region" aria-label="Reservation results">
        <table class="office-compact-table">
          <thead><tr><th scope="col">Reservation</th><th scope="col">Vehicle</th><th scope="col">Pickup</th><th scope="col">Return</th><th scope="col">Status</th><th scope="col">Action</th></tr></thead>
          <tbody>
            @foreach($reservations as $reservation)
              <tr>
                <td data-label="Reservation"><div><button type="button" class="res-quick-link" data-res-open="reservation-{{ $loop->index }}" aria-haspopup="dialog">{{ $shortReferences[$reservation['reference']] }}</button><small>{{ $reservation['client_email'] }}</small></div></td>
                <td data-label="Vehicle"><div>@if(!empty($reservation['vehicle_id']) && $vehicles->has($reservation['vehicle_id']))<button type="button" class="res-quick-link" data-res-open="vehicle-{{ $loop->index }}" aria-haspopup="dialog">{{ $reservation['vehicle'] }}</button>@else{{ $reservation['vehicle'] ?: 'Vehicle assignment unavailable' }}@endif<small>{{ $reservation['category'] ?: 'Category unavailable' }}</small></div></td>
                <td data-label="Pickup"><div>{{ $reservation['pickup_date'] ? \Illuminate\Support\Carbon::parse($reservation['pickup_date'])->format('M j, Y') : 'Date unavailable' }}<small>{{ $reservation['pickup_location'] ?: 'Branch unavailable' }}</small><small>{{ ($reservation['time_label'] ?? '') === 'Pickup time not recorded in this demo record' ? 'Time not recorded' : ($reservation['time_label'] ?? '') }}</small></div></td>
                <td data-label="Return"><div>{{ $reservation['return_date'] ? \Illuminate\Support\Carbon::parse($reservation['return_date'])->format('M j, Y') : 'Date unavailable' }}<small>{{ $reservation['return_location'] ?: 'Branch unavailable' }}</small></div></td>
                <td data-label="Status"><div><x-ui.badge :variant="strtolower($reservation['status_label']) === 'active' ? 'rented' : $reservation['status_tone']">{{ $reservation['status_label'] }}</x-ui.badge>
                  @if($reservation['risk_reason'])
                    <small class="office-reservation-risk-label">Needs review</small>
                  @endif
                </div></td>
                <td data-label="Action"><div><a class="office-reservation-details-link" href="{{ route('office.reservations.show',$reservation['reference']) }}" aria-label="View details for {{ $reservation['reference'] }}"><x-ui.icon name="eye" size="sm"/> View details</a></div></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @endif
    @else
      <x-ui.empty-state title="No reservations in this view" description="Try another filter or search term." icon="calendar-days"><a class="ui-button ui-button--outline ui-button--sm" href="{{ route('office.reservations.index',['view'=>$display]) }}">Clear filters</a></x-ui.empty-state>
    @endif
    <footer class="office-reservations-table-footer">
      <p role="status">Showing {{ $reservations->firstItem() ?? 0 }}–{{ $reservations->lastItem() ?? 0 }} of {{ $reservations->total() }} reservations</p>
      <nav class="office-reservations-pagination" aria-label="Reservation pages">
        @if($reservations->previousPageUrl())
          <a href="{{ $reservations->previousPageUrl() }}" class="ui-button ui-button--outline ui-button--sm">Previous</a>
        @else
          <button type="button" class="ui-button ui-button--outline ui-button--sm" disabled>Previous</button>
        @endif
        @for($number = max(1, $reservations->currentPage() - 2); $number <= min($reservations->lastPage(), $reservations->currentPage() + 2); $number++)
          <a href="{{ $reservations->url($number) }}" class="ui-button ui-button--sm {{ $number === $reservations->currentPage() ? 'ui-button--primary' : 'ui-button--outline' }}" @if($number === $reservations->currentPage()) aria-current="page" @endif>{{ $number }}</a>
        @endfor
        @if($reservations->nextPageUrl())
          <a href="{{ $reservations->nextPageUrl() }}" class="ui-button ui-button--outline ui-button--sm">Next</a>
        @else
          <button type="button" class="ui-button ui-button--outline ui-button--sm" disabled>Next</button>
        @endif
      </nav>
    </footer>
  </section>
@foreach($reservations as $reservation)
<template data-res-template="reservation-{{ $loop->index }}">
<x-domain.vehicle-image :vehicle-id="$reservation['vehicle_id']" :name="$reservation['vehicle']" :category="$reservation['category']" size="md" :show-caption="false"/>
<h3>{{ $shortReferences[$reservation['reference']] }}</h3><p>{{ $reservation['vehicle'] }}</p>
<x-ui.badge :variant="strtolower($reservation['status_label']) === 'active' ? 'rented' : $reservation['status_tone']">{{ $reservation['status_label'] }}</x-ui.badge>
<dl class="res-quick-fields"><div><dt>Customer</dt><dd>{{ $reservation['client_email'] }}</dd></div>
@foreach(['pickup'=>'Pickup','return'=>'Return'] as $key=>$label)
<div><dt>{{ $label }}</dt><dd>{{ $reservation[$key.'_date'] ? \Illuminate\Support\Carbon::parse($reservation[$key.'_date'])->format('M j, Y') : 'Date unavailable' }}<br>{{ $reservation[$key.'_location'] ?: 'Branch unavailable' }}</dd></div>
@endforeach
</dl><a class="ui-button ui-button--primary" href="{{ route('office.reservations.show',$reservation['reference']) }}">Open full reservation</a>
</template>
@if(!empty($reservation['vehicle_id']) && $vehicles->has($reservation['vehicle_id']))<template data-res-template="vehicle-{{ $loop->index }}"><x-domain.vehicle-quick-view :vehicle="$vehicles->get($reservation['vehicle_id'])"/></template>@endif
@endforeach
<dialog class="res-quick-dialog" aria-labelledby="res-quick-title"><div class="res-quick-header"><h2 id="res-quick-title">Reservation details</h2><button type="button" class="ui-button ui-button--outline" data-res-close autofocus>Close</button></div><div data-res-body></div></dialog>
</div>
<style>
[data-office-reservations] .res-quick-link{background:none;border:0;padding:0;color:var(--action);font:inherit;font-weight:var(--font-weight-semibold);text-decoration:underline;cursor:pointer;text-align:start;}
[data-office-reservations] .office-compact-table :is(th,td):last-child{text-align:end;}
[data-office-reservations] .office-res-card-grid{grid-template-columns:repeat(auto-fill,minmax(min(100%,var(--dimension-320)),1fr));}
.res-quick-dialog{position:fixed;inset:0 0 0 auto;margin:0;width:min(100%,var(--dimension-560));max-width:100%;height:100%;max-height:100%;border:0;background:var(--surface);color:var(--foreground);padding:var(--spacing-4);overflow:auto;}
.res-quick-header,.res-quick-dialog dl>div{display:flex;justify-content:space-between;align-items:baseline;gap:var(--spacing-2);padding-block:var(--spacing-2);}.res-quick-dialog dd{margin:0;text-align:end;overflow-wrap:anywhere;min-width:0;}.res-quick-dialog dt{color:var(--foreground-muted);}
@media(max-width:767px){
.office-unified.yi-shell:has([data-office-reservations]) > .yi-header{flex-wrap:nowrap;gap:var(--spacing-2);padding:var(--spacing-2);min-width:0;}
.office-unified:has([data-office-reservations]) .yi-header :is(.workspace-role,.yi-progress:empty,.yi-save:empty){display:none;}
.office-unified:has([data-office-reservations]) .yi-header .yi-brand{flex:1;min-width:0;gap:var(--spacing-1);font-size:var(--text-sm);white-space:nowrap;}
.office-unified:has([data-office-reservations]) .yi-header .yi-brand > span:nth-child(2){overflow:hidden;text-overflow:ellipsis;}
.office-unified:has([data-office-reservations]) .yi-header > :is(.yi-theme,.yard-unified-account,.yi-icon-button){flex:none;margin:0;}
[data-office-reservations] .office-res-summary{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:var(--spacing-2);}
[data-office-reservations] .office-res-metric{min-width:0;padding:var(--spacing-2);}
[data-office-reservations] .office-page-filters{display:flex;flex-wrap:wrap;white-space:normal;overflow:visible;gap:var(--spacing-1);}
[data-office-reservations] :is(.office-reservations-toolbar,.office-res-heading,.office-res-view-switch,.office-reservations-table-footer){flex-wrap:wrap;gap:var(--spacing-2);}
[data-office-reservations] .office-reservations-search-form{width:100%;display:flex;min-width:0;gap:var(--spacing-2);}
[data-office-reservations] .office-search{flex:1;min-width:0;}[data-office-reservations] .office-search input{min-width:0;width:100%;}
[data-office-reservations], [data-office-reservations] .office-reservations-table-panel{min-width:0;max-width:100%;}
[data-office-reservations] .office-reservations-table-scroll{overflow:visible;min-width:0;max-width:100%;}
[data-office-reservations] .office-compact-table{display:block;width:100%;min-width:0;max-width:100%;}
[data-office-reservations] .office-compact-table thead{position:absolute;width:var(--dimension-1);height:var(--dimension-1);overflow:hidden;clip-path:inset(50%);}
[data-office-reservations] .office-compact-table tbody{display:grid;gap:var(--spacing-2);width:100%;}
[data-office-reservations] .office-compact-table tbody tr{display:grid;grid-template-columns:minmax(0,1fr);gap:var(--spacing-2);padding:var(--spacing-3);border:var(--dimension-1) solid var(--border);border-radius:var(--radius-md);background:var(--surface);}
[data-office-reservations] .office-compact-table tbody tr > td{display:flex;justify-content:space-between;align-items:baseline;gap:var(--spacing-2);width:auto;min-width:0;padding:0;border:0;text-align:end;white-space:normal;background:transparent;overflow-wrap:anywhere;word-break:normal;font-size:var(--text-sm);}
[data-office-reservations] .office-compact-table td:not(:first-child):not(:last-child)::before{content:attr(data-label);color:var(--foreground-muted);flex:none;text-align:start;}
[data-office-reservations] .office-compact-table td>div{min-width:0;}[data-office-reservations] .office-compact-table td:first-child>div{text-align:start;}[data-office-reservations] .office-compact-table td small{display:block;}
[data-office-reservations] .office-compact-table tbody td:last-child>div{width:100%;}[data-office-reservations] .office-compact-table tbody td:last-child a{display:flex;width:100%;justify-content:center;min-height:var(--dimension-48);}
[data-office-reservations] .office-res-card-grid{grid-template-columns:minmax(0,1fr);}
[data-office-reservations] .office-reservations-table-footer{justify-content:center;text-align:center;}[data-office-reservations] .office-reservations-table-footer>p{width:100%;}
.res-quick-dialog{width:100%;}
}
</style>
<script>
(() => {
  const selector = '[data-office-reservations]';
  const indexPath = new URL(@json(route('office.reservations.index')), location.href).pathname;
  let pending;
  document.addEventListener('click', event => {
    const root=document.querySelector(selector);
    if (!root) return;
    const dialog=root.querySelector('.res-quick-dialog');
    const opener=event.target.closest('[data-res-open]');
    if(opener && root.contains(opener)) {
      const template=[...root.querySelectorAll('[data-res-template]')].find(t=>t.dataset.resTemplate===opener.dataset.resOpen);
      if(!template || !dialog) return;
      event.preventDefault();
      dialog.querySelector('#res-quick-title').textContent=opener.dataset.resOpen.startsWith('vehicle-')?'Vehicle details':'Reservation details';
      dialog.querySelector('[data-res-body]').replaceChildren(template.content.cloneNode(true));
      if(!dialog.open){dialog.addEventListener('close',()=>opener.focus(),{once:true});dialog.showModal();}
    } else if(event.target.closest('[data-res-close]') && dialog?.open) dialog.close();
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
