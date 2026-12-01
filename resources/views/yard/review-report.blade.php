<?php
$areas = \App\Services\GuidedInspection::AREAS;
$results = $d['guided_areas'] ?? [];
$completed = count(array_filter($results, fn($r) => in_array($r['condition'] ?? '', ['Good','Damaged'], true)));
$damageByArea = []; $otherDamages = [];
foreach ($reviewDamages as $entry) {
    $matched = null;
    foreach ($areas as $key => $area) {
        if (($entry['area'] ?? null) === $key || strcasecmp(trim($entry['location'] ?? ''), $area['title']) === 0) { $matched = $key; break; }
    }
    if ($matched === null) $otherDamages[] = $entry; else $damageByArea[$matched][] = $entry;
}
$damagedCount = count(array_filter(array_intersect_key($results,$areas), fn($r) => ($r['condition'] ?? '') === 'Damaged'));
$out = $panel['checkout_percent'] ?? null; $in = $panel['return_percent'] ?? null;
$delta = $out !== null && $in !== null ? $in - $out : null;
$energy = ($panel['energy_type'] ?? '') === 'battery' ? 'charge' : 'fuel';
$severityTone = static fn($v) => strtolower((string)$v) === 'major' ? 'yr-error' : (in_array(strtolower((string)$v), ['minor','moderate'],true) ? 'yr-warning' : 'yr-muted');
$unassigned = array_filter($photos, fn($p) => !isset($areas[$p['area'] ?? '']));
?>
<style>
.yi-scroll:has(.rr-report){padding:12px 24px;min-width:0}
.yi-scroll .yr-flow:has(.rr-report){width:100%;max-width:none;margin:0;min-height:0;height:auto;gap:12px}
.yi-scroll .yr-result-card:has(.rr-report){display:block;height:auto;min-height:0;padding:16px;overflow:visible}
.rr-report{display:grid;gap:14px;min-width:0;color:var(--foreground)}
.rr-identity{display:flex;align-items:center;gap:12px;min-width:0}.rr-identity .vehicle-image{width:108px;height:64px;flex:none;overflow:hidden;border-radius:8px}.rr-identity .vehicle-image img{width:100%;height:100%;object-fit:cover}.rr-identity h2,.rr-report h3,.rr-report p{margin:0}.rr-identity h2{font-size:18px}.rr-identity p{overflow-wrap:anywhere}.rr-identity .yr-muted{font-size:13px}
.rr-metrics{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:8px}.rr-metrics>div{background:var(--surface-muted,var(--surface));border:1px solid var(--border);border-radius:8px;padding:10px 12px;display:grid;gap:3px}.rr-metrics strong{font-size:18px;font-variant-numeric:tabular-nums}.rr-metrics span{font-size:13px}
.rr-body{display:grid;grid-template-columns:minmax(0,1fr);gap:16px;align-items:start}.rr-body>section{min-width:0}.rr-heading{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:8px}.rr-heading h3{font-size:16px}.rr-table{width:100%;border-collapse:collapse;table-layout:fixed}.rr-table th,.rr-table td{text-align:left;padding:8px;border-bottom:1px solid var(--border);vertical-align:middle;overflow-wrap:anywhere}.rr-table th{font-size:12px;font-weight:600}.rr-table th:first-child{width:48%}.rr-table th:nth-child(2){width:20%}.rr-table th:last-child{width:12%}.rr-table td:last-child{text-align:right}.rr-table a{display:inline-flex;align-items:center;min-height:44px}.rr-thumbs{display:flex;gap:6px;flex-wrap:wrap}.rr-thumbs img{display:block;width:52px;height:40px;object-fit:cover;border-radius:6px}.rr-damage{border:1px solid var(--border);border-radius:8px;padding:12px;display:grid;gap:8px;margin-bottom:8px}.rr-damage p{overflow-wrap:anywhere;white-space:pre-wrap}.rr-summary{border-top:1px solid var(--border);padding-top:10px;display:grid;gap:4px}.rr-report a:focus-visible{outline:2px solid var(--foreground);outline-offset:3px}
@media(max-width:1050px){.rr-body{grid-template-columns:1fr}}@media(max-width:640px){.yi-scroll:has(.rr-report){padding:8px 12px}.yi-scroll .yr-result-card:has(.rr-report){padding:12px}.rr-metrics{grid-template-columns:repeat(2,minmax(0,1fr))}.rr-table,.rr-table tbody{display:block}.rr-table thead{position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%)}.rr-table tr{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:4px;border-bottom:1px solid var(--border);padding:8px 0}.rr-table td{display:block;border:0;padding:0}.rr-table td:nth-child(2){text-align:right}.rr-table td:last-child{align-self:center}.rr-table .yr-badge{white-space:normal}.rr-identity .vehicle-image{width:80px;height:52px}}
.rr-table th:last-child{text-align:right}.rr-inline-damage{display:grid;gap:3px;margin-top:5px;font-size:13px}.rr-inline-damage p{white-space:pre-wrap;overflow-wrap:anywhere}.rr-inline-damage .yr-badge{justify-self:start}.rr-summary{background:var(--surface-muted,var(--surface));border:1px solid var(--border);border-radius:8px;padding:10px 12px}.rr-extra{display:grid;gap:8px}.rr-table td{padding-block:6px}

.rr-metrics small{font-size:12px;line-height:1.35}.rr-meter{height:5px;background:var(--border);border-radius:8px;overflow:hidden}.rr-meter i{display:block;height:100%;background:currentColor}.rr-table th:first-child{width:20%}.rr-table th:nth-child(2){width:16%}.rr-table th:nth-child(3){width:38%}.rr-table th:nth-child(4){width:18%}.rr-table th:last-child{width:8%}.rr-thumbs img{width:80px;height:60px;object-fit:contain;background:var(--surface-muted)}.rr-findings{font-size:13px}.rr-inline-damage{margin-top:0}.rr-inline-damage+.rr-inline-damage{margin-top:8px}
@media(max-width:640px){.rr-table td:nth-child(3){grid-column:1/-1}.rr-table td:nth-child(4){grid-column:1}.rr-table td:nth-child(5){grid-column:2}.rr-table td:nth-child(3):before{content:'Findings: ';font-weight:600}.rr-table td:nth-child(4):before{content:'Evidence';display:block;font-size:12px;margin-bottom:4px}}
</style>
<div class="rr-report">
  <div class="rr-identity">
    <x-domain.vehicle-image :vehicle-id="$record['vehicle_id']" :name="$record['vehicle']" :category="$record['category']" size="lg" :show-caption="false"/>
    <div><h2>{{ $record['vehicle'] }}</h2><p class="yr-muted">{{ $ref }} · {{ $panel['license_plate'] }} · {{ $panel['return_location'] }}</p></div>
  </div>
  <div class="rr-metrics">
    <div class="rr-metric rr-mileage"><span class="rr-metric-label"><x-ui.icon name="car-front" size="sm"/> Return mileage</span><strong>{{ $panel['return_mileage'] !== null ? number_format($panel['return_mileage']).' km' : 'Not recorded' }}</strong><small class="yr-muted">Checkout: {{ $panel['checkout_mileage'] !== null ? number_format($panel['checkout_mileage']).' km' : 'Not recorded' }}</small></div>
    <div class="rr-metric rr-distance"><span class="rr-metric-label"><x-ui.icon name="map-pin" size="sm"/> Distance driven</span><strong>{{ $panel['distance'] !== null ? number_format($panel['distance']).' km' : 'Not available' }}</strong><small class="yr-muted">During this rental</small></div>
    <div class="rr-metric {{ $delta === null ? 'yr-muted' : ($delta < 0 ? 'yr-warning' : 'yr-success') }}"><span class="rr-metric-label"><x-ui.icon name="info" size="sm"/> Return {{ $energy }}</span><strong class="{{ $delta === null ? 'yr-muted' : ($delta < 0 ? 'yr-warning' : 'yr-success') }}">{{ $in !== null ? $in.'%' : 'Not recorded' }}</strong><?php if($in !== null): ?><div class="rr-meter" aria-hidden="true"><i class="{{ $delta === null ? 'yr-muted' : ($delta < 0 ? 'yr-warning' : 'yr-success') }}" style="width:{{ max(0,min(100,$in)) }}%"></i></div><?php endif; ?><small class="{{ $delta === null ? 'yr-muted' : ($delta < 0 ? 'yr-warning' : 'yr-success') }}">{{ $delta === null ? 'Comparison unavailable' : ($delta === 0 ? 'Same as checkout' : sprintf('%+d percentage points',$delta)) }}</small></div>
    <div class="rr-metric {{ $damage ? 'yr-error' : ($completed === count($areas) ? 'yr-success' : 'yr-muted') }}"><span class="rr-metric-label"><x-ui.icon :name="$damage ? 'triangle-alert' : 'circle-check'" size="sm"/> New damage</span><strong class="{{ $damage ? 'yr-error' : ($completed === count($areas) ? 'yr-success' : 'yr-muted') }}">{{ $damagedCount ? $damagedCount.' '.($damagedCount === 1 ? 'area' : 'areas') : ($damage ? 'Damage reported' : ($completed === count($areas) ? 'None' : 'Not recorded')) }}</strong><small class="{{ $damage ? 'yr-error' : 'yr-muted' }}">{{ $damage ? 'Office review required' : ($completed === count($areas) ? 'No new damage reported' : 'Inspection incomplete') }}</small></div>
  </div>
  <div class="rr-body">
    <section aria-label="Inspection results">
      <div class="rr-heading"><h3>Inspection results</h3><span class="yr-muted">{{ $completed }} of 5 completed · {{ count($photos) }} photos</span></div>
      <table class="rr-table"><thead><tr><th scope="col">Area</th><th scope="col">Condition</th><th scope="col">Severity</th><th scope="col">Notes</th><th scope="col">Evidence</th><th scope="col">Actions</th></tr></thead><tbody>
      <?php foreach($areas as $key=>$area): $result=$results[$key]??[]; $evidence=array_filter($photos,fn($p)=>($p['area']??'')===$key); $bad=($result['condition']??'')==='Damaged'; $severity=$result['severity']??''; $noteParts=[]; foreach($damageByArea[$key]??[] as $entry) { $description=trim((string)($entry['description']??'')); if($description!=='') $noteParts[]=$description; } $additional=trim((string)($result['notes']??'')); if($additional!=='') $noteParts[]=$additional; $note=implode(' · ',array_unique($noteParts)); $editable=$step===3 && $s==='inspection'; $editUrl=route('yard.return',['reference'=>$ref,'step'=>'inspect','area'=>$key,'from'=>'review']); ?>
      <tr class="{{ $bad ? 'rr-has-damage' : 'rr-no-damage' }}"><td><strong>{{ $area['title'] }}</strong></td><td><span class="yr-badge {{ !$result?'yr-info':($bad?'yr-error':'yr-success') }}">{{ $result['condition']??'Not recorded' }}</span></td><td><span class="{{ $severityTone($severity) }}">{{ $bad ? (ucfirst($severity) ?: 'Not recorded') : '—' }}</span></td><td class="rr-note-cell {{ $note === '' ? 'rr-note-empty' : '' }}"><span class="rr-note-preview">{{ $note !== '' ? $note : '—' }}</span></td><td><div class="rr-thumbs"><?php foreach($evidence as $photo): ?><button type="button" class="rr-photo-button" data-rr-photo data-src="{{ route('yard.evidence',[$ref,$photo['id']]) }}"><img src="{{ route('yard.evidence',[$ref,$photo['id']]) }}" alt="{{ $area['title'] }} evidence"></button><?php endforeach; ?><?php if(!$evidence): ?><span class="yr-error">Missing photo</span><?php endif; ?></div></td><td><div class="rr-actions"><button type="button" class="rr-action rr-detail-button" data-rr-open="rr-detail-{{ $key }}" aria-label="Details for {{ $area['title'] }}"><x-ui.icon name="eye" size="sm"/> Details</button><?php if($editable): ?><a class="rr-action rr-edit-button" href="{{ $editUrl }}" aria-label="Edit {{ $area['title'] }}"><x-ui.icon name="pencil" size="sm"/> Edit</a><?php endif; ?></div>
      <dialog class="rr-drawer" id="rr-detail-{{ $key }}" aria-labelledby="rr-title-{{ $key }}"><header><h2 id="rr-title-{{ $key }}">{{ $area['title'] }}</h2><button type="button" class="ui-button ui-button--outline" data-rr-close autofocus>Close</button></header><div class="rr-drawer-body"><p><strong>Condition:</strong> {{ $result['condition']??'Not recorded' }}</p><?php if($bad): ?><p><strong>Affected component:</strong> {{ $checklist[$result['item']??-1]??'Not recorded' }}</p><p><strong>Severity:</strong> {{ ucfirst($severity) }}</p><?php foreach($damageByArea[$key]??[] as $entry): ?><p><strong>Damage description:</strong> {{ $entry['description']??'' }}</p><?php endforeach; ?><?php endif; ?><h3>Additional notes</h3><p>{{ trim((string)($result['notes']??'')) !== '' ? $result['notes'] : 'No notes added' }}</p><h3>Photo evidence ({{ count($evidence) }})</h3><div class="rr-detail-photos"><?php foreach($evidence as $photo): ?><button type="button" class="rr-photo-button" data-rr-photo data-src="{{ route('yard.evidence',[$ref,$photo['id']]) }}"><img loading="lazy" src="{{ route('yard.evidence',[$ref,$photo['id']]) }}" alt="{{ $area['title'] }} evidence"></button><?php endforeach; ?></div></div></dialog></td></tr>
      <?php endforeach; ?></tbody></table>
    </section>
    <?php if($otherDamages || $unassigned || ($damage && !$reviewDamages)): ?><section class="rr-extra" aria-label="Additional findings">
    <?php foreach($otherDamages as $entry): ?><div class="rr-damage"><div class="rr-heading"><strong>{{ $entry['location'] }}</strong><span class="yr-badge {{ $severityTone($entry['severity'] ?? '') }}">{{ ucfirst($entry['severity'] ?? '') }}</span></div><p>{{ $entry['description'] }}</p></div><?php endforeach; ?>
    <?php if($damage && !$reviewDamages): ?><x-ui.alert :variant="$damage?'warning':'success'">{{ $damage?'Damage flagged. Review recorded inspection details.':'No new damage reported.' }}</x-ui.alert><?php endif; ?>

    <?php if($unassigned): ?><h3>Additional evidence</h3><div class="rr-thumbs"><?php foreach($unassigned as $photo): ?><button type="button" class="rr-photo-button" data-rr-photo data-src="{{ route('yard.evidence',[$ref,$photo['id']]) }}"><img src="{{ route('yard.evidence',[$ref,$photo['id']]) }}" alt="{{ $photo['name'] ?? 'Additional evidence' }}"></button><?php endforeach; ?></div><?php endif; ?>
    </section><?php endif; ?>
  </div>

</div>


<style>
.rr-report{gap:10px}.rr-table th:first-child{width:28%}.rr-table th:nth-child(2){width:19%}.rr-table th:nth-child(3){width:18%}.rr-table th:nth-child(4){width:12%}.rr-table th:last-child{width:23%}.rr-table td{padding-block:4px}.rr-actions{display:flex;align-items:center;justify-content:flex-end;gap:12px}.rr-actions button{min-height:44px}.rr-drawer{position:fixed;inset:0 0 0 auto;margin:0;width:min(480px,100%);max-width:100%;height:100dvh;max-height:100dvh;border:0;background:var(--surface);color:var(--foreground);padding:16px;box-shadow:0 0 24px #0003}.rr-drawer[open]{display:flex;flex-direction:column;gap:16px}.rr-drawer::backdrop{background:#0006}.rr-drawer header{display:flex;justify-content:space-between;align-items:center;gap:12px}.rr-drawer-body{flex:1;min-height:0;overflow:auto;display:grid;align-content:start;gap:12px;text-align:left;white-space:pre-wrap}.rr-detail-photos{display:grid;gap:8px}.rr-detail-photos img{width:100%;max-height:280px;object-fit:contain}.rr-drawer footer a{width:100%}.rr-summary{gap:2px}.rr-summary p:last-child{font-size:13px}@media(max-width:640px){.rr-table td:nth-child(3){grid-column:1}.rr-table td:nth-child(3):before{content:'Severity: '}.rr-table td:nth-child(4){grid-column:2;text-align:right}.rr-table td:nth-child(4):before{content:'Photos: ';display:inline}.rr-table td:nth-child(5){grid-column:1/-1}.rr-actions{justify-content:flex-end}}
</style>
<script>
(()=>{const root=document.querySelector('.rr-report');if(!root)return;root.querySelectorAll('[data-rr-open]').forEach(button=>{const dialog=document.getElementById(button.dataset.rrOpen);button.addEventListener('click',()=>dialog.showModal());dialog.querySelector('[data-rr-close]').addEventListener('click',()=>dialog.close());dialog.addEventListener('close',()=>button.focus());});})();
</script>

<style>
.rr-report{gap:10px}.rr-table th:first-child{width:26%}.rr-table th:nth-child(2){width:18%}.rr-table th:nth-child(3){width:16%}.rr-table th:nth-child(4){width:22%}.rr-table th:last-child{width:18%}.rr-thumbs{gap:6px}.rr-thumbs img{width:64px;height:48px;object-fit:contain}.rr-table td{padding-block:4px}.rr-detail-button{background:none;border:0;font:inherit;cursor:pointer;min-height:44px;padding:0 4px}.rr-notes-row{display:flex;align-items:center;justify-content:space-between;gap:12px;border-top:1px solid var(--border);padding:8px 0}.rr-notes-row p{font-size:12px}.rr-table a:focus-visible,.rr-detail-button:focus-visible{outline:2px solid var(--foreground);outline-offset:2px}@media(max-width:640px){.rr-table td:nth-child(4):before{content:'Evidence';display:block;text-align:left}.rr-table td:nth-child(4){text-align:left}.rr-table td:nth-child(4) .rr-thumbs{justify-content:flex-start}.rr-notes-row{flex-wrap:wrap}.rr-actions{gap:10px}}
</style>

<style>
.rr-metric-label{display:flex;align-items:center;gap:8px;font-weight:600}.rr-mileage{color:var(--info)}.rr-distance{color:#7650b5}[data-theme="dark"] .rr-distance{color:#c4a5ff}.rr-metrics .rr-metric{background:color-mix(in srgb,currentColor 5%,var(--surface));align-content:start}.rr-metric strong{color:inherit}.rr-metric small{color:var(--foreground-muted)}.rr-metric-label .icon-sm{width:18px;height:18px;flex:none}.rr-actions{display:flex;align-items:center;justify-content:flex-end;gap:8px;flex-wrap:wrap}.rr-report .rr-action{display:inline-flex;align-items:center;justify-content:center;box-sizing:border-box;min-height:44px;min-width:72px;padding:6px 10px;border:1px solid var(--border);border-radius:8px;background:var(--surface);color:var(--action);font:inherit;font-size:13px;font-weight:600;text-decoration:none;line-height:1.2;cursor:pointer}.rr-action:hover{border-color:var(--action)}.rr-action:focus-visible{outline:2px solid var(--focus);outline-offset:2px}.rr-table th:last-child{width:180px}.rr-table td:last-child{vertical-align:middle}.rr-table td{padding-block:5px}.rr-notes-row{padding:8px 0}.rr-thumbs a{min-height:44px}.rr-thumbs img{width:64px;height:48px;object-fit:contain}.rr-drawer:not([open]){display:none}.rr-drawer-body{white-space:normal}.rr-drawer-body p{white-space:pre-wrap;overflow-wrap:anywhere}
@media(max-width:850px){.rr-table,.rr-table tbody{display:block}.rr-table thead{position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%)}.rr-table tr{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:6px 10px;padding:10px 0;border-bottom:1px solid var(--border);align-items:center}.rr-table td{display:block;border:0;padding:0;min-width:0}.rr-table td:nth-child(1){grid-area:1/1}.rr-table td:nth-child(2){grid-area:1/2;text-align:right}.rr-table td:nth-child(3){grid-area:2/1;font-size:13px}.rr-table td:nth-child(3):before{content:'Severity: ';font-weight:500}.rr-table .rr-no-damage td:nth-child(3){display:none}.rr-table td:nth-child(4){grid-area:3/1;text-align:left}.rr-table td:nth-child(4):before{content:none}.rr-table td:nth-child(5){grid-area:3/2;align-self:center}.rr-table .rr-actions{gap:6px}.rr-report .rr-action{min-width:0;padding:6px 9px}.rr-thumbs img{width:52px;height:44px}.rr-metrics{grid-template-columns:repeat(2,minmax(0,1fr))}.rr-heading{flex-wrap:wrap}.rr-heading>span{font-size:12px}.rr-notes-row{flex-wrap:nowrap}.rr-notes-row>div:first-child{min-width:0}.rr-notes-row .rr-actions{flex:none}.rr-metric-label{font-size:12px;gap:5px}.rr-metrics strong{font-size:17px}.rr-metrics>div{padding:9px}.rr-metrics small{overflow-wrap:anywhere}}
@media(max-width:350px){.rr-table td:nth-child(5){grid-area:4/1/4/3}.rr-notes-row{flex-wrap:wrap}}
</style>

<style>
/* Shared action alignment for table and general notes. */
.rr-report .rr-actions{gap:8px;flex-wrap:nowrap;justify-content:flex-end;align-items:center}
.rr-report .rr-actions .rr-action{width:80px;min-width:80px;height:44px;min-height:44px;flex:0 0 80px;padding:0 8px;box-sizing:border-box;margin:0}
.rr-report .rr-table th:last-child,.rr-report .rr-table td:last-child{padding-inline-end:8px;text-align:right}
.rr-report .rr-notes-row{padding-inline-end:8px}
@media(max-width:850px){.rr-report .rr-table td:last-child{padding-inline-end:0}.rr-report .rr-notes-row{padding-inline-end:0}.rr-report .rr-actions .rr-action{width:72px;min-width:72px;flex-basis:72px}}
@media(max-width:350px){.rr-report .rr-notes-row .rr-actions{margin-inline-start:auto}}
</style>

<style>
.rr-report .rr-visually-hidden{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);clip-path:inset(50%);white-space:nowrap;border:0}
.rr-report .rr-table tbody tr:last-child,.rr-report .rr-table tbody tr:last-child>td{border-bottom:0}
</style>

<style>
.rr-report .rr-thumbs a,.rr-report .rr-detail-photos a{cursor:zoom-in;position:relative}
.rr-report .rr-thumbs a:focus-visible,.rr-report .rr-detail-photos a:focus-visible{outline:2px solid var(--focus,var(--action));outline-offset:3px}
.rr-lightbox{position:fixed;inset:0;margin:auto;width:min(960px,96vw);max-width:96vw;height:min(780px,92dvh);max-height:92dvh;padding:12px;border:0;border-radius:12px;background:#141414;color:#fff;box-sizing:border-box}
.rr-lightbox[open]{display:grid;grid-template-rows:auto minmax(0,1fr) auto;gap:8px}.rr-lightbox::backdrop{background:#000b}
.rr-lightbox header,.rr-lightbox footer{display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap}.rr-lightbox button{background:#303030;color:#fff;border:1px solid #777;border-radius:8px;min-height:44px;min-width:44px;padding:6px 12px;cursor:pointer}.rr-lightbox button:disabled{opacity:.45;cursor:default}.rr-lightbox button:focus-visible{outline:2px solid white;outline-offset:2px}.rr-lightbox-stage{overflow:auto;min-height:0;display:grid;place-items:center;touch-action:pan-x pan-y pinch-zoom}.rr-lightbox-stage img{display:block;max-width:100%;max-height:100%;object-fit:contain}.rr-lightbox-stage.is-zoomed{display:block}.rr-lightbox-stage.is-zoomed img{max-width:none;max-height:none;width:200%;height:auto}.rr-lightbox-controls{display:flex;gap:6px;align-items:center}
@media(max-width:850px){
.rr-report .rr-heading{align-items:baseline;gap:4px 8px}.rr-report .rr-heading>span{font-size:12px}
.rr-report .rr-table tbody{display:grid;gap:8px}.rr-report .rr-table tbody tr{display:grid;grid-template-columns:64px minmax(0,1fr) auto;grid-template-rows:auto auto;gap:4px 10px;align-items:center;padding:10px;border:1px solid var(--border);border-radius:10px;background:var(--surface)}
.rr-report .rr-table tbody tr:last-child{border-bottom:1px solid var(--border)}
.rr-report .rr-table td:nth-child(1){grid-area:1/2;align-self:end;font-size:14px}.rr-report .rr-table td:nth-child(2){grid-area:1/3;text-align:right}.rr-report .rr-table td:nth-child(3){grid-area:2/2;align-self:start;font-size:12px}.rr-report .rr-table td:nth-child(4){grid-area:1/1/3/2;align-self:center}.rr-report .rr-table td:nth-child(5){grid-area:3/2/4/4;align-self:center}.rr-report .rr-table td:nth-child(4):before{content:none}.rr-report .rr-thumbs{gap:4px}.rr-report .rr-thumbs img{width:64px;height:52px;object-fit:cover}.rr-report .rr-table .yr-badge{font-size:12px;white-space:nowrap}.rr-report .rr-actions{gap:6px}.rr-report .rr-actions .rr-action{width:auto;min-width:64px;flex:0 1 72px;height:44px;font-size:12px}.rr-report .rr-metrics>div{padding:8px;gap:2px}.rr-report .rr-metrics strong{font-size:16px}.rr-report .rr-metrics small{font-size:11px}.rr-report .rr-metric-label{font-size:12px}.rr-report .rr-drawer{inset:auto 0 0;margin:0;width:100%;height:min(85dvh,720px);max-height:85dvh;border-radius:16px 16px 0 0}.rr-lightbox{width:100%;max-width:100%;height:100dvh;max-height:100dvh;border-radius:0;padding:12px 12px max(12px,env(safe-area-inset-bottom))}
}
@media(max-width:360px){.rr-report .rr-table tbody tr{grid-template-columns:52px minmax(0,1fr) auto;gap:4px 6px}.rr-report .rr-thumbs img{width:52px;height:48px}.rr-report .rr-table td:nth-child(5){grid-area:3/1/4/4}}
</style>
<dialog class="rr-lightbox" aria-label="Photo evidence viewer">
<header><strong data-photo-title>Photo evidence</strong><button type="button" data-photo-close aria-label="Close photo viewer" autofocus>✕</button></header>
<div class="rr-lightbox-stage"><img alt="Inspection evidence"></div>
<footer><div class="rr-lightbox-controls"><button type="button" data-photo-prev aria-label="Previous photo">←</button><span data-photo-count aria-live="polite"></span><button type="button" data-photo-next aria-label="Next photo">→</button></div><button type="button" data-photo-zoom aria-pressed="false">Zoom in</button></footer>
</dialog>
<script>
(()=>{const viewer=document.querySelector('.rr-lightbox');if(!viewer||viewer.dataset.ready)return;viewer.dataset.ready='1';const root=viewer.previousElementSibling;const report=document.querySelector('.rr-report');if(!report)return;const image=viewer.querySelector('img'),stage=viewer.querySelector('.rr-lightbox-stage'),prev=viewer.querySelector('[data-photo-prev]'),next=viewer.querySelector('[data-photo-next]'),zoom=viewer.querySelector('[data-photo-zoom]');let items=[],index=0,trigger=null,start=null;
function resetZoom(){stage.classList.remove('is-zoomed');zoom.textContent='Zoom in';zoom.setAttribute('aria-pressed','false');stage.scrollTop=stage.scrollLeft=0;}
function render(){const a=items[index];if(!a)return;resetZoom();image.src=a.dataset.src;image.alt=a.querySelector('img')?.alt||'Inspection evidence';viewer.querySelector('[data-photo-title]').textContent=image.alt;viewer.querySelector('[data-photo-count]').textContent=`${index+1} / ${items.length}`;prev.disabled=index===0;next.disabled=index===items.length-1;}
function move(n){if(index+n>=0&&index+n<items.length){index+=n;render();}}
report.addEventListener('click',e=>{const a=e.target.closest('button[data-rr-photo]');if(!a)return;e.preventDefault();trigger=a;items=Array.from(a.closest('.rr-thumbs,.rr-detail-photos').querySelectorAll('button[data-rr-photo]'));index=items.indexOf(a);render();viewer.showModal();});
viewer.querySelector('[data-photo-close]').onclick=()=>viewer.close();prev.onclick=()=>move(-1);next.onclick=()=>move(1);zoom.onclick=()=>{const on=stage.classList.toggle('is-zoomed');zoom.textContent=on?'Zoom out':'Zoom in';zoom.setAttribute('aria-pressed',String(on));if(!on)resetZoom();};viewer.addEventListener('keydown',e=>{if(e.key==='ArrowLeft')move(-1);if(e.key==='ArrowRight')move(1);});viewer.addEventListener('close',()=>{image.removeAttribute('src');trigger?.focus({preventScroll:true});});stage.addEventListener('touchstart',e=>{start=e.touches.length===1?e.touches[0].clientX:null;},{passive:true});stage.addEventListener('touchend',e=>{if(start!==null&&!stage.classList.contains('is-zoomed')){const dx=e.changedTouches[0].clientX-start;if(Math.abs(dx)>60)move(dx<0?1:-1);}start=null;},{passive:true});})();
</script>

<style>
.rr-report .rr-actions .rr-action{width:100px;min-width:100px;flex:0 0 100px;gap:6px;color:var(--foreground);border-color:var(--border)}
.rr-report .rr-actions .rr-edit-button{color:var(--info);border-color:var(--info)}
.rr-report .rr-actions .rr-action:hover{background:var(--surface-muted);border-color:currentColor}
.rr-report .rr-action svg{width:16px;height:16px;flex:none}
.rr-report .rr-table th:last-child{width:224px}
.rr-photo-button{display:block;padding:0;border:0;background:transparent;cursor:zoom-in;border-radius:6px;min-height:44px;max-width:100%}
.rr-photo-button:focus-visible{outline:2px solid var(--focus);outline-offset:3px}
.rr-detail-photos .rr-photo-button{width:100%}
@media(max-width:850px){
.rr-report .rr-table tbody tr{grid-template-columns:76px minmax(0,1fr);grid-template-rows:auto auto auto;gap:6px 12px;padding:12px}
.rr-report .rr-table td:nth-child(1){grid-area:1/2;align-self:start;font-size:15px}
.rr-report .rr-table td:nth-child(2){grid-area:2/2;text-align:left;align-self:start}
.rr-report .rr-table td:nth-child(3){grid-area:3/2;align-self:start}
.rr-report .rr-table td:nth-child(4){grid-area:1/1/4/2;align-self:start}
.rr-report .rr-table td:nth-child(5){grid-area:4/1/5/3;padding-top:4px}
.rr-report .rr-thumbs img{width:76px;height:76px;object-fit:contain}
.rr-report .rr-actions{display:grid;grid-auto-flow:column;grid-auto-columns:minmax(0,1fr);gap:8px}
.rr-report .rr-actions .rr-action{width:100%;min-width:0;height:44px;font-size:14px;padding:0 6px}
.rr-report .rr-heading{align-items:flex-start;flex-direction:column}
}
</style>

<style>
/* Review notes: final layout overrides for six columns. */
.rr-report .rr-table th:nth-child(1){width:18%}
.rr-report .rr-table th:nth-child(2){width:12%}
.rr-report .rr-table th:nth-child(3){width:10%}
.rr-report .rr-table th:nth-child(4){width:auto}
.rr-report .rr-table th:nth-child(5){width:12%}
.rr-report .rr-table th:last-child{width:224px;text-align:center}
.rr-note-preview{display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:2;overflow:hidden;overflow-wrap:anywhere;white-space:normal;color:var(--foreground-muted);font-size:13px;line-height:1.4}
@media(max-width:850px){
.rr-report .rr-table tbody tr{grid-template-columns:64px minmax(0,1fr) auto;grid-template-rows:auto auto auto auto;gap:5px 8px;padding:10px;align-items:start}
.rr-report .rr-table td:nth-child(1){grid-area:1/2/2/3;align-self:center;font-size:14px}
.rr-report .rr-table td:nth-child(2){grid-area:1/3/2/4;align-self:center;text-align:right}
.rr-report .rr-table td:nth-child(3){grid-area:2/2/3/4;align-self:start}
.rr-report .rr-table td:nth-child(4){grid-area:3/2/4/4;text-align:left;align-self:start}
.rr-report .rr-table td:nth-child(4):before{content:none}
.rr-report .rr-table td:nth-child(5){grid-area:1/1/4/2;align-self:start}
.rr-report .rr-table td:nth-child(6){grid-area:4/1/5/4;padding-top:4px}
.rr-report .rr-table td.rr-note-empty{display:none}
.rr-report .rr-thumbs img{width:64px;height:64px;object-fit:contain}
.rr-report .rr-table .yr-badge{font-size:12px;white-space:normal}
.rr-report .rr-actions .rr-action{min-width:0;width:100%;height:44px}
}
@media(max-width:360px){.rr-report .rr-table tbody tr{grid-template-columns:48px minmax(0,1fr) auto;gap:4px 6px;padding:8px}.rr-report .rr-thumbs img{width:48px;height:52px}.rr-report .rr-table td:nth-child(1){font-size:13px}}
</style>
