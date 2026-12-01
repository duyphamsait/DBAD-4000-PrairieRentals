<x-layouts.staff title="Operations dashboard" role="office" role-label="Office Staff" workspace-label="Office workspace" avatar-label="OS" :navigation="$navigation">
<div class="office-dashboard" x-data="{ filter: 'today', search: '', matches(el) { return el.dataset.views.split(' ').includes(this.filter) && el.dataset.search.includes(this.search.trim().toLowerCase()) }, matchingRows() { return [...this.$root.querySelectorAll('[data-reservation]')].filter(el => this.matches(el)) }, visibleCount() { return this.matchingRows().length }, showRow(el) { return this.matchingRows().slice(0, 3).includes(el) } }">
  <div class="office-dashboard__grid">
    <div class="office-dashboard__main">
      <header class="office-compact-heading"><h1>Operations Dashboard</h1><small>{{ now()->format('M j, Y') }}</small></header>
  <section class="office-kpis" aria-label="Operations summary">
    <a class="office-kpi-link" href="{{ route('office.reservations.index',['filter'=>'today']) }}"><span class="office-kpi-icon"><x-ui.icon name="calendar-days"/></span><x-ui.stat-card label="Reservations today" :value="$counts['today']" :trend="$counts['today']===0?'No pickups recorded today':'Scheduled pickups today'" /></a>
    <a class="office-kpi-link" href="{{ route('office.fleet.index') }}"><span class="office-kpi-icon"><x-ui.icon name="car-front"/></span><x-ui.stat-card label="Ready vehicles" :value="$counts['available']" :trend="$fleet['counts']['unverified'].' of '.$fleet['total'].' without confirmed readiness'" /></a>
    <a class="office-kpi-link" href="{{ route('office.reservations.index',['filter'=>'active']) }}"><span class="office-kpi-icon"><x-ui.icon name="key-round"/></span><x-ui.stat-card label="Active rentals" :value="$counts['active']" trend="Across active bookings" /></a>
    <a class="office-kpi-link" href="{{ route('office.inspections.index') }}"><span class="office-kpi-icon"><x-ui.icon name="circle-alert"/></span><x-ui.stat-card label="Needs attention" :value="$counts['needs_attention']" :trend="$counts['needs_attention']===0?'No recorded conflicts or Office handoffs':'Review at-risk reservations and Office handoffs'" /></a>
  </section>

      <x-ui.card class="office-panel office-reservations" id="reservations">
        <x-slot:header><div class="office-panel__heading"><div><h2>Reservations</h2></div><a class="office-compact-link" href="{{ route('office.reservations.index') }}">View all →</a></div></x-slot:header>
        <div class="office-reservation-tools">
          <div class="office-filters" role="group" aria-label="Filter reservations">
            @foreach([['today','Today',$counts['today']],['upcoming','Upcoming',$counts['upcoming']],['active','Active',$counts['active']],['risk','At risk',$counts['at_risk']]] as [$key,$label,$count])
              <button type="button" data-reservation-filter="{{ $key }}" x-on:click="filter='{{ $key }}'" :aria-pressed="filter==='{{ $key }}'">{{ $label }} <span>{{ $count }}</span></button>
            
@endforeach

          </div>
          <label class="office-search"><span class="office-sr-only">Search by reservation reference or vehicle</span><x-ui.icon name="search" size="sm"/><input type="search" x-model="search" placeholder="Search..."></label>
        </div>
        <div class="office-table-wrap"><table class="office-compact-table" role="table"><thead role="rowgroup"><tr role="row"><th role="columnheader" scope="col">Reservation</th><th role="columnheader" scope="col">Pickup</th><th role="columnheader" scope="col">Vehicle</th><th role="columnheader" scope="col">Status</th></tr></thead><tbody role="rowgroup">
          @foreach($reservations as $reservation)
          <tr role="row" id="office-reservation-{{ $reservation['reference'] }}" data-reservation data-views="{{ implode(' ', $reservation['views']) }}" data-search="{{ strtolower($reservation['reference'].' '.$reservation['vehicle'].' '.$reservation['category'].' '.$reservation['pickup_location']) }}" x-show="showRow($el)" x-cloak>
            <td role="cell" data-label="Reservation"><a href="{{ route('office.reservations.show',$reservation['reference']) }}">{{ $reservation['reference'] }}</a></td>
            <td role="cell" data-label="Pickup">{{ $reservation['pickup_date'] ? \Illuminate\Support\Carbon::parse($reservation['pickup_date'])->format('M j, Y') : 'Date unavailable' }}<small>{{ $reservation['time_label'] === 'Pickup time not recorded in this demo record' ? 'Time not recorded' : $reservation['time_label'] }}</small></td>
            <td role="cell" data-label="Vehicle">{{ $reservation['vehicle'] }}<small>{{ $reservation['category'] ?: 'Category unavailable' }}</small></td>
            <td role="cell" data-label="Status"><x-ui.badge :variant="strtolower($reservation['status_label']) === 'active' ? 'rented' : $reservation['status_tone']">{{ $reservation['status_label'] }}</x-ui.badge></td>
          </tr>
          
@endforeach

        </tbody></table></div>

        <div class="office-empty" x-show="visibleCount()===0" x-cloak><x-ui.empty-state title="No reservations in this view" description="Try another schedule filter or clear the search. Empty states reflect the current shared demo records." icon="calendar-days"><x-ui.button variant="outline" size="sm" type="button" x-on:click="filter='today';search=''">Clear filters</x-ui.button></x-ui.empty-state></div>
        <p class="office-result-count" role="status" aria-live="polite" x-text="'Showing '+Math.min(3, visibleCount())+' of '+visibleCount()+' '+(visibleCount()===1?'reservation':'reservations')"></p>
      </x-ui.card>

      <div class="office-dashboard__lower">
        <x-ui.card class="office-panel office-fleet" id="fleet-availability">
          <x-slot:header><div class="office-panel__heading"><div><h2>Fleet availability</h2></div></div></x-slot:header>
          <div class="office-donut-layout"><div class="office-donut" aria-hidden="true"><svg viewBox="0 0 120 120"><circle cx="60" cy="60" r="46" class="office-donut-track"/><g transform="rotate(-90 60 60)">@php
$offset = 0;

@endphp

 @foreach(['ready','rented','preparing','maintenance','unverified'] as $state) @php
$portion = 100 * $fleet['counts'][$state] / max(1, $fleet['total']);

@endphp

<circle cx="60" cy="60" r="46" pathLength="100" class="office-donut-segment office-fleet-item--{{ $state }}" stroke-dasharray="{{ $portion }} {{ 100-$portion }}" stroke-dashoffset="{{ -$offset }}"/>
@php
$offset += $portion;

@endphp

 
@endforeach
</g></svg><div><strong>{{ $fleet['total'] }}</strong><small>Vehicles</small></div></div><ul class="office-fleet-legend" aria-label="Fleet availability counts">
            @foreach([['ready','Ready','check'],['rented','Rented','key-round'],['preparing','Preparing','clock-3'],['maintenance','Maintenance','circle-alert'],['unverified','Unverified','info']] as [$state,$label,$icon])
              <li class="office-fleet-item office-fleet-item--{{ $state }}"><span><x-ui.icon :name="$icon" size="sm"/>{{ $label }}</span><strong>{{ $fleet['counts'][$state] }}</strong></li>
            
@endforeach

          </ul></div>
          @if($fleet['counts']['unverified'] > 0)<p class="office-section-copy">{{ $fleet['counts']['unverified'] }} unverified · excluded from availability</p>
@endif
        </x-ui.card>

        <x-ui.card class="office-panel office-alerts" id="operations-alerts">
          <x-slot:header>
            <div class="office-panel__heading"><h2>Operations alerts</h2></div>
          </x-slot:header>
          <div x-data="{ page: 0, items() { return [...this.$root.querySelectorAll('[data-alert-row]')] }, visible(el) { const i = this.items().indexOf(el); return i >= this.page * 3 && i < (this.page + 1) * 3 } }">
            <ul class="office-alert-list office-alert-list--compact">
              @foreach(collect($alerts)->reject(fn ($alert) => $alert['type'] === 'data') as $alert)
                @php
                  $kind = $alert['type'];
                  $title = $kind === 'handoff' ? 'Inspection review' : $alert['title'];
                  $subtitle = $kind === 'risk' ? $alert['reference'] : $alert['description'];
                  $url = $kind === 'handoff' && $alert['reference'] ? route('office.inspections.show', $alert['reference']) : ($kind === 'risk' && $alert['reference'] ? route('office.reservations.show', $alert['reference']) : route('office.fleet.index'));
                
@endphp

                <li data-alert-row data-kind="{{ $kind }}" x-show="visible($el)" x-cloak>
                  <a class="office-alert-compact-row" href="{{ $url }}" title="{{ $alert['description'] }}">
                    <span class="office-alert__icon office-alert--{{ $kind }}"><x-ui.icon :name="$kind === 'risk' ? 'triangle-alert' : ($kind === 'handoff' ? 'clipboard-list' : 'info')" size="sm"/></span>
                    <span class="office-alert-compact-copy"><strong>{{ $title }}</strong><small>{{ $subtitle }}</small></span>
                    <x-ui.badge :variant="$kind === 'risk' ? 'warning' : ($kind === 'handoff' ? 'warning' : 'neutral')">{{ $kind === 'risk' ? 'At risk' : ($kind === 'handoff' ? 'Pending' : 'Info') }}</x-ui.badge>
                    <span aria-hidden="true">›</span>
                  </a>
                </li>
              
@endforeach

            </ul>
            <p class="office-section-copy" x-show="items().length === 0" x-cloak>No alerts requiring attention.</p>
            <div class="office-alert-pagination" x-show="items().length > 3" x-cloak>
              <button type="button" class="ui-button ui-button--secondary" x-on:click="page--" x-bind:disabled="page === 0" aria-label="Previous alerts">‹</button>
              <small aria-live="polite" x-text="(page + 1) + ' / ' + Math.ceil(items().length / 3)"></small>
              <button type="button" class="ui-button ui-button--secondary" x-on:click="page++" x-bind:disabled="(page + 1) * 3 >= items().length" aria-label="Next alerts">›</button>
            </div>
          </div>
        </x-ui.card>
      </div>

    </div>

    <aside class="office-assistant-rail" aria-label="Optional AI Operations Assistant">
      <section class="office-assistant-card">
        <div class="office-assistant-card__head"><span><x-ui.icon name="sparkles" size="lg"/></span><div><h2>AI Operations Assistant</h2></div></div>
        <p>Reservation support · Staff in control</p>
        @include('office.partials.assistant-flow', ['flow'=>session('office.assistant', ['state'=>'invitation','request'=>'','result'=>null]), 'embedded'=>true])
      </section>
    </aside>
  </div>
</div>
<style>
.office-dashboard .office-alert-preference{display:flex;align-items:center;gap:var(--spacing-2);font-size:var(--text-xs);color:var(--foreground-muted);min-height:var(--spacing-8)}
.office-dashboard .office-alert-list--compact{list-style:none;padding:0;margin:0;display:block}
.office-dashboard .office-alert-list--compact li+li{border-top:var(--dimension-1) solid var(--border)}
.office-dashboard .office-alert-compact-row{display:grid;grid-template-columns:auto minmax(0,1fr) auto auto;align-items:center;gap:var(--spacing-2);padding:var(--spacing-2) 0;min-height:var(--layout-touch-target);color:var(--foreground);text-decoration:none}
.office-dashboard .office-alert-compact-copy{min-width:0;display:grid;gap:var(--spacing-1)}
.office-dashboard .office-alert-compact-copy strong,.office-dashboard .office-alert-compact-copy small{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.office-dashboard .office-alert-compact-copy strong{font-size:var(--text-sm);font-weight:var(--font-weight-semibold)}
.office-dashboard .office-alert-compact-copy small{font-size:var(--text-xs);color:var(--foreground-muted)}
.office-dashboard .office-alert-compact-row:hover .office-alert-compact-copy strong{text-decoration:underline}
.office-dashboard .office-alert-pagination{display:flex;align-items:center;justify-content:flex-end;gap:var(--spacing-2);margin-top:var(--spacing-1)}
.office-dashboard .office-alert-pagination button{min-height:var(--spacing-8);padding:var(--spacing-1) var(--spacing-2)}

@media (max-width: 767px) {
 .office-dashboard-shell .office-dashboard,
 .office-dashboard-shell .office-dashboard__grid,
 .office-dashboard-shell .office-dashboard__main,
 .office-dashboard-shell .office-dashboard__lower,
 .office-dashboard-shell .office-panel,
 .office-dashboard-shell .office-panel > div { min-width:0; max-width:100%; box-sizing:border-box; }
 .office-dashboard-shell .office-dashboard__grid,
 .office-dashboard-shell .office-dashboard__main,
 .office-dashboard-shell .office-dashboard__lower { grid-template-columns:minmax(0,1fr); }
 .office-dashboard-shell .office-dashboard .office-reservation-tools { display:grid; grid-template-columns:minmax(0,1fr); min-width:0; width:100%; }
 .office-dashboard-shell .office-dashboard .office-filters { display:flex; flex-wrap:nowrap; justify-content:flex-start; width:100%; min-width:0; max-width:100%; contain:inline-size; overflow-x:auto; overscroll-behavior-x:contain; border-bottom:var(--dimension-1) solid var(--border); }
 .office-dashboard-shell .office-dashboard .office-filters button[data-reservation-filter] { flex:0 0 auto; white-space:nowrap; min-height:var(--layout-touch-target); }
 .office-dashboard-shell .office-dashboard .office-search { width:100%; min-width:0; max-width:100%; box-sizing:border-box; }
 .office-dashboard-shell .office-dashboard .office-search input { min-width:0; width:100%; }
 .office-dashboard-shell .office-dashboard .office-reservations .office-table-wrap { width:100%; min-width:0; overflow:visible; }
 .office-dashboard-shell .office-dashboard .office-reservations .office-compact-table { display:block; width:100%; min-width:0; max-width:100%; }
 .office-dashboard-shell .office-dashboard .office-compact-table thead { position:absolute; width:var(--dimension-1); height:var(--dimension-1); overflow:hidden; clip-path:inset(50%); }
 .office-dashboard-shell .office-dashboard .office-compact-table tbody { display:grid; gap:var(--spacing-2); }
 .office-dashboard-shell .office-dashboard .office-compact-table tbody tr { display:grid; min-width:0; padding:var(--spacing-3); gap:var(--spacing-2); border:var(--dimension-1) solid var(--border); border-radius:var(--radius-md); background:var(--surface); }
 .office-dashboard-shell .office-dashboard .office-reservations .office-compact-table td { display:block; width:auto; min-width:0; padding:0; border:0; white-space:normal; overflow-wrap:anywhere; text-align:start; }
 .office-dashboard-shell .office-dashboard .office-compact-table td:nth-child(3) { grid-row:2; font-weight:var(--font-weight-semibold); }
 .office-dashboard-shell .office-dashboard .office-compact-table td:nth-child(2),
 .office-dashboard-shell .office-dashboard .office-compact-table td:nth-child(4) { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:var(--spacing-1); }
 .office-dashboard-shell .office-dashboard .office-compact-table td:nth-child(2)::before,
 .office-dashboard-shell .office-dashboard .office-compact-table td:nth-child(4)::before { content:attr(data-label); color:var(--foreground-muted); font-size:var(--text-sm); }
 .office-dashboard-shell .office-dashboard .office-compact-table td:nth-child(2) small { flex-basis:100%; text-align:end; }
 .office-dashboard-shell .office-dashboard .office-compact-table td small { display:block; font-weight:var(--font-weight-medium); }
 .office-unified.yard-unified .yi-header { flex-wrap:nowrap; }
 .office-unified.yard-unified .yi-brand { flex:1 1 auto; min-width:0; white-space:nowrap; }
 .office-unified.yard-unified .yi-brand .workspace-role { display:none; }
 .office-unified.yard-unified .yi-brand > span:nth-child(2) { min-width:0; overflow:hidden; text-overflow:ellipsis; }
 .office-unified.yard-unified .yi-save:empty { display:none; }
}
</style>
</x-layouts.staff>
