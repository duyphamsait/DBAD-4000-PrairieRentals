<x-layouts.staff :title="$title" role="office" :navigation="$navigation">
@php
  $groups = ['all'=>'All','review'=>'Needs review','result'=>'Reinspection','yard'=>'With Yard'];
  $icons = ['review'=>'clipboard-list','result'=>'rotate-ccw','yard'=>'clock-3'];
  $tones = ['all'=>'all','review'=>'risk','result'=>'active','yard'=>'today'];
  $groupOf = fn($r) => match($r['workflow_state']) {'sent_to_office'=>'review','reinspection_completed'=>'result',default=>'yard'};
  $counts = ['all'=>count($rows),'review'=>0,'result'=>0,'yard'=>0];
  foreach($rows as $r) { $counts[$groupOf($r)]++; }
  $filter = request()->query('filter','all');
  if (!is_string($filter) || !isset($groups[$filter])) $filter='all';
  $query = request()->query('q','');
  $query = is_string($query) ? trim($query) : '';
  $display = request()->query('view') === 'cards' ? 'cards' : 'table';
  $shortRef = fn($ref) => preg_match('/-(\d+)$/', $ref, $m) ? 'INS-'.str_pad($m[1],6,'0',STR_PAD_LEFT) : $ref;
  $refCounts = array_count_values(array_map(fn($r) => $shortRef($r['reference']), $rows));
  $displayRef = fn($ref) => $refCounts[$shortRef($ref)] === 1 ? $shortRef($ref) : $ref;
  $filtered = array_values(array_filter($rows, fn($r) => ($filter==='all' || $groupOf($r)===$filter) && ($query==='' || stripos(implode(' ',[$r['reference'],$displayRef($r['reference']),$r['vehicle'],$r['category'],$r['license_plate'],$r['return_location']]),$query)!==false)));
  $page = min(max(1,(int) request()->query('page',1)),max(1,(int) ceil(count($filtered)/10)));
  $records = new \Illuminate\Pagination\LengthAwarePaginator(array_slice($filtered,($page-1)*10,10),count($filtered),10,$page,['path'=>route('office.inspections.index'),'query'=>['filter'=>$filter,'q'=>$query,'view'=>$display]]);
  $url = fn($f,$v) => route('office.inspections.index',['filter'=>$f,'view'=>$v,'q'=>$query]);
@endphp
<div class="office-pages office-reservations-page office-reservations-table-page office-inspections-modern" data-office-inspections tabindex="-1">
<section class="office-res-summary" aria-label="Inspection workload">
@foreach(['review'=>'Needs Office review','result'=>'Reinspection results','yard'=>'With Yard Staff'] as $key=>$label)
<div class="office-res-metric" data-tone="{{ $tones[$key] }}" ><span class="office-res-metric-top"><span class="office-res-metric-icon"><x-ui.icon :name="$icons[$key]" size="lg"/></span><strong>{{ $counts[$key] }}</strong></span><span>{{ $label }}</span></div>
@endforeach
</section>
<section class="office-reservations-table-panel" aria-label="Inspection reports">
<div class="office-res-heading"><h2>Inspection reports</h2><nav class="office-res-view-switch" aria-label="Display mode">
@foreach(['table'=>'Table view','cards'=>'Card view'] as $mode=>$label)
<a class="ui-button ui-button--sm {{ $display===$mode?'ui-button--primary':'ui-button--outline' }}" href="{{ $url($filter,$mode) }}" @if($display===$mode) aria-current="true" @endif><x-ui.icon :name="$mode==='table'?'clipboard-list':'layout-dashboard'" size="sm"/>{{ $label }}</a>
@endforeach
</nav></div>
<div class="office-reservations-toolbar"><nav class="office-page-filters office-filter-pills" aria-label="Filter inspections">
@foreach($groups as $key=>$label)
<a data-filter="{{ $tones[$key] }}" href="{{ $url($key,$display) }}" @if($filter===$key) aria-current="page" @endif>{{ $label }} <span>{{ $counts[$key] }}</span></a>
@endforeach
</nav><form class="office-reservations-search-form" method="get" action="{{ route('office.inspections.index') }}"><input type="hidden" name="filter" value="{{ $filter }}"><input type="hidden" name="view" value="{{ $display }}"><label class="office-search"><span class="office-sr-only">Search inspections</span><x-ui.icon name="search" size="sm"/><input type="search" name="q" value="{{ $query }}" placeholder="Search inspections..."></label><x-ui.button type="submit" variant="secondary" size="sm">Search</x-ui.button></form></div>
@if($records->count())
@if($display==='table')
<div class="office-reservations-table-scroll"><table class="office-compact-table"><thead><tr>@foreach(['Reference','Vehicle','Return','Evidence','Status','Action'] as $heading)<th scope="col">{{ $heading }}</th>@endforeach</tr></thead><tbody>
@else
<div class="office-res-card-grid">
@endif
@foreach($records as $idx => $r)
      @php
        $state = $r['workflow_state'];
        $label = match($state) {'sent_to_office'=>'Needs Office review','reinspection_completed'=>'Result ready','reinspection_required'=>'Awaiting Yard','reinspection_in_progress'=>'Yard inspecting',default=>'Review status'};
        $tone = $state === 'sent_to_office' ? 'warning' : ($state === 'reinspection_completed' ? 'success' : 'info');
        $damages = is_array($r['workflow_data']['damages'] ?? null) ? count($r['workflow_data']['damages']) : 0;
        $photos = is_array($r['workflow_data']['photos'] ?? null) ? count($r['workflow_data']['photos']) : 0;
      @endphp

@php
 $date = $r['return_date'] ? \Illuminate\Support\Carbon::parse($r['return_date'])->format('M j, Y') : 'Date unavailable';
 $action = in_array($state,['sent_to_office','reinspection_completed'],true)?'Review report':'View progress';
 $detail = route('office.inspections.show',$r['reference']);
 $vehicle = $vehicles->get($r['vehicle_id'] ?? '');
@endphp
@if($display==='table')
<tr><td data-label="Reference"><button type="button" class="inspection-quick-link" data-inspection-open="{{ $idx }}" aria-haspopup="dialog">{{ $displayRef($r['reference']) }}</button></td><td data-label="Vehicle"><div>@if($vehicle)<button type="button" class="inspection-quick-link" data-inspection-open="vehicle-{{ $idx }}" aria-haspopup="dialog">{{ $r['vehicle'] }}</button>@else<span>{{ $r['vehicle'] }}</span>@endif<small>{{ $r['category'] }} · {{ $r['license_plate'] }}</small></div></td><td data-label="Return"><div>{{ $date }}<small>{{ $r['return_location'] ?: 'Branch unavailable' }}</small></div></td><td data-label="Evidence"><div>{{ $damages }} finding{{ $damages===1?'':'s' }}<small>{{ $photos }} photo{{ $photos===1?'':'s' }}</small></div></td><td data-label="Status"><x-ui.badge :variant="$tone">{{ $label }}</x-ui.badge></td><td data-label="Action"><a class="office-reservation-details-link" href="{{ $detail }}"><x-ui.icon name="eye" size="sm"/>{{ $action }}</a>@if($vehicle)<template data-inspection-template="vehicle-{{ $idx }}"><x-domain.vehicle-quick-view :vehicle="$vehicle"/></template>@endif<template data-inspection-template="{{ $idx }}"><x-domain.vehicle-image :vehicle-id="$r['vehicle_id']" :name="$r['vehicle']" :category="$r['category']" size="md" :show-caption="false"/><h3>{{ $r['vehicle'] }}</h3><dl class="inspection-fields"><div><dt>Reference</dt><dd>{{ $displayRef($r['reference']) }}</dd></div><div><dt>Category</dt><dd>{{ $r['category'] }}</dd></div><div><dt>Return</dt><dd>{{ $date }}</dd></div><div><dt>Branch</dt><dd>{{ $r['return_location'] ?: 'Branch unavailable' }}</dd></div><div><dt>Evidence</dt><dd>{{ $damages }} findings · {{ $photos }} photos</dd></div><div><dt>Status</dt><dd><x-ui.badge :variant="$tone">{{ $label }}</x-ui.badge></dd></div></dl><a class="office-reservation-details-link" href="{{ $detail }}"><x-ui.icon name="eye" size="sm"/>{{ $action }}</a></template></td></tr>
@else
<article class="office-res-card"><x-domain.vehicle-image :vehicle-id="$r['vehicle_id']" :name="$r['vehicle']" :category="$r['category']" size="md" :show-caption="false"/><div class="office-res-card-body"><div class="office-res-card-top"><button type="button" class="inspection-quick-link" data-inspection-open="{{ $idx }}" aria-haspopup="dialog">{{ $displayRef($r['reference']) }}</button><x-ui.badge :variant="$tone">{{ $label }}</x-ui.badge></div><h3>@if($vehicle)<button type="button" class="inspection-quick-link" data-inspection-open="vehicle-{{ $idx }}" aria-haspopup="dialog">{{ $r['vehicle'] }}</button>@else<span>{{ $r['vehicle'] }}</span>@endif</h3><p>{{ $r['category'] }} · {{ $r['license_plate'] }}</p><dl class="office-res-card-dates"><div><dt>Scheduled return</dt><dd>{{ $date }}</dd><dd>{{ $r['return_location'] ?: 'Branch unavailable' }}</dd></div><div><dt>Evidence</dt><dd>{{ $damages }} findings</dd><dd>{{ $photos }} photos</dd></div></dl><a class="office-reservation-details-link" href="{{ $detail }}"><x-ui.icon name="eye" size="sm"/>{{ $action }}</a>@if($vehicle)<template data-inspection-template="vehicle-{{ $idx }}"><x-domain.vehicle-quick-view :vehicle="$vehicle"/></template>@endif<template data-inspection-template="{{ $idx }}"><x-domain.vehicle-image :vehicle-id="$r['vehicle_id']" :name="$r['vehicle']" :category="$r['category']" size="md" :show-caption="false"/><h3>{{ $r['vehicle'] }}</h3><dl class="inspection-fields"><div><dt>Reference</dt><dd>{{ $displayRef($r['reference']) }}</dd></div><div><dt>Category</dt><dd>{{ $r['category'] }}</dd></div><div><dt>Return</dt><dd>{{ $date }}</dd></div><div><dt>Branch</dt><dd>{{ $r['return_location'] ?: 'Branch unavailable' }}</dd></div><div><dt>Evidence</dt><dd>{{ $damages }} findings · {{ $photos }} photos</dd></div><div><dt>Status</dt><dd><x-ui.badge :variant="$tone">{{ $label }}</x-ui.badge></dd></div></dl><a class="office-reservation-details-link" href="{{ $detail }}"><x-ui.icon name="eye" size="sm"/>{{ $action }}</a></template></div></article>
@endif
@endforeach
@if($display==='table')
</tbody></table></div>
@else
</div>
@endif
@else
<x-ui.empty-state title="No matching inspection reviews" description="Try another filter or search." icon="clipboard-list"/>
@endif
<footer class="office-reservations-table-footer"><p>Showing {{ $records->firstItem() ?? 0 }}–{{ $records->lastItem() ?? 0 }} of {{ $records->total() }} records</p><nav class="office-reservations-pagination" aria-label="Inspection pages">
@foreach(['Previous'=>$records->previousPageUrl(),'Next'=>$records->nextPageUrl()] as $label=>$link)
@if($label==='Next')
@for($n=max(1,$page-2);$n<=min($records->lastPage(),$page+2);$n++)
<a href="{{ $records->url($n) }}" class="ui-button ui-button--sm {{ $n===$page?'ui-button--primary':'ui-button--outline' }}" @if($n===$page) aria-current="page" @endif>{{ $n }}</a>
@endfor
@endif
@if($link)
<a href="{{ $link }}" class="ui-button ui-button--outline ui-button--sm">{{ $label }}</a>
@else
<button type="button" disabled class="ui-button ui-button--outline ui-button--sm">{{ $label }}</button>
@endif
@endforeach
</nav></footer></section><dialog class="inspection-dialog" aria-labelledby="inspection-dialog-title"><div class="inspection-dialog-header"><h2 id="inspection-dialog-title">Inspection details</h2><button type="button" class="ui-button ui-button--outline" data-inspection-close autofocus>Close</button></div><div data-inspection-body></div></dialog></div>
<style>
[data-office-inspections] .inspection-quick-link{border:0;background:none;padding:0;color:var(--action);font:inherit;font-weight:var(--font-weight-semibold);text-decoration:underline;cursor:pointer;text-align:start;}
[data-office-inspections] .office-compact-table :is(th,td):last-child{text-align:end;}
[data-office-inspections] .office-res-card-grid{grid-template-columns:repeat(auto-fill,minmax(min(100%,var(--dimension-320)),1fr));}
.inspection-dialog{position:fixed;inset:0 0 0 auto;margin:0;width:min(100%,32rem);max-width:100%;height:100%;max-height:100%;border:0;background:var(--surface);color:var(--foreground);padding:var(--spacing-4);overflow:auto;}
.inspection-dialog-header,.inspection-fields>div{display:flex;justify-content:space-between;align-items:baseline;gap:var(--spacing-2);}
.inspection-fields dd{margin:0;text-align:end;overflow-wrap:anywhere;}.inspection-fields dt{color:var(--foreground-muted);}.inspection-fields>div{padding-block:var(--spacing-2);}
@media(max-width:767px){
.office-unified.yi-shell:has([data-office-inspections]) > .yi-header{flex-wrap:nowrap;gap:var(--spacing-2);padding:var(--spacing-2);min-width:0;}
.office-unified:has([data-office-inspections]) .yi-header :is(.workspace-role,.yi-progress:empty,.yi-save:empty){display:none;}
.office-unified:has([data-office-inspections]) .yi-header .yi-brand{flex:1;min-width:0;gap:var(--spacing-1);font-size:var(--text-sm);white-space:nowrap;}
.office-unified:has([data-office-inspections]) .yi-header .yi-brand > span:nth-child(2){overflow:hidden;text-overflow:ellipsis;}
.office-unified:has([data-office-inspections]) .yi-header > :is(.yi-theme,.yard-unified-account,.yi-icon-button){flex:none;margin:0;}
[data-office-inspections] .office-res-summary{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:var(--spacing-2);}
[data-office-inspections] .office-res-metric{min-width:0;padding:var(--spacing-2);}
[data-office-inspections] .office-res-metric:last-child{grid-column:1/-1;}
[data-office-inspections] .office-page-filters{display:flex;flex-wrap:wrap;white-space:normal;overflow:visible;gap:var(--spacing-1);}
[data-office-inspections] :is(.office-reservations-toolbar,.office-res-heading,.office-res-view-switch,.office-reservations-table-footer){flex-wrap:wrap;gap:var(--spacing-2);}
[data-office-inspections] .office-reservations-search-form{width:100%;display:flex;min-width:0;gap:var(--spacing-2);}
[data-office-inspections] .office-search{flex:1;min-width:0;}[data-office-inspections] .office-search input{min-width:0;width:100%;}
[data-office-inspections], [data-office-inspections] .office-reservations-table-panel{min-width:0;max-width:100%;}
[data-office-inspections] .office-reservations-table-scroll{overflow:visible;min-width:0;max-width:100%;}
[data-office-inspections] .office-compact-table{display:block;width:100%;min-width:0;max-width:100%;}
[data-office-inspections] .office-compact-table thead{position:absolute;width:var(--dimension-1);height:var(--dimension-1);overflow:hidden;clip-path:inset(50%);}
[data-office-inspections] .office-compact-table tbody{display:grid;gap:var(--spacing-2);width:100%;}
[data-office-inspections] .office-compact-table tbody tr{display:grid;grid-template-columns:minmax(0,1fr);gap:var(--spacing-2);padding:var(--spacing-3);border:var(--dimension-1) solid var(--border);border-radius:var(--radius-md);background:var(--surface);}
[data-office-inspections] .office-compact-table tbody tr > td{display:flex;justify-content:space-between;align-items:baseline;gap:var(--spacing-2);width:auto;min-width:0;padding:0;border:0;text-align:end;white-space:normal;background:transparent;overflow-wrap:anywhere;word-break:normal;font-size:var(--text-sm);}
[data-office-inspections] .office-compact-table td:not(:first-child):not(:last-child)::before{content:attr(data-label);color:var(--foreground-muted);flex:none;text-align:start;}
[data-office-inspections] .office-compact-table tbody td:last-child a{display:flex;width:100%;justify-content:center;min-height:44px;}
[data-office-inspections] .office-res-card-grid{grid-template-columns:minmax(0,1fr);}
[data-office-inspections] .office-reservations-table-footer{justify-content:center;text-align:center;}[data-office-inspections] .office-reservations-table-footer>p{width:100%;}
.inspection-dialog{width:100%;}
}

[data-office-inspections] .inspection-vehicle-name{color:var(--action);}
@media(max-width:767px){[data-office-inspections] .office-compact-table td>div{min-width:0;text-align:end;}[data-office-inspections] .office-compact-table td small{display:block;}[data-office-inspections] .office-compact-table td[data-label="Vehicle"]>div{overflow-wrap:anywhere;}[data-office-inspections] .office-res-card-dates>div{display:grid;grid-template-columns:1fr 1fr;gap:var(--spacing-1);}[data-office-inspections] .office-res-card-dates dd{grid-column:2;text-align:end;}}</style>
<script>
(() => {
  const selector = '[data-office-inspections]';
  const indexPath = new URL(@json(route('office.inspections.index')), location.href).pathname;
  let pending;
  document.addEventListener('click', event => {
    const root=document.querySelector(selector);
    if (!root) return;
    const dialog=root.querySelector('.inspection-dialog');
    const opener=event.target.closest('[data-inspection-open]');
    if(opener && root.contains(opener)) {
      const template=[...root.querySelectorAll('[data-inspection-template]')].find(t=>t.dataset.inspectionTemplate===opener.dataset.inspectionOpen);
      if(!template || !dialog) return;
      event.preventDefault();
      dialog.querySelector('#inspection-dialog-title').textContent = opener.dataset.inspectionOpen.startsWith('vehicle-') ? 'Vehicle details' : 'Inspection details';
      dialog.querySelector('[data-inspection-body]').replaceChildren(template.content.cloneNode(true));
      dialog.addEventListener('close',()=>opener.focus(),{once:true});
      if (!dialog.open) dialog.showModal();
    } else if(event.target.closest('[data-inspection-close]') && dialog?.open) dialog.close();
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
