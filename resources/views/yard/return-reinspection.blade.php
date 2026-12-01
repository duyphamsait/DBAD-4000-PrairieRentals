<?php
$navigation = [
 ['label'=>'Overview','url'=>route('yard.dashboard'),'icon'=>'layout-dashboard'],
 ['label'=>'Return queue','url'=>route('yard.queue'),'icon'=>'calendar-days'],
 ['label'=>'Detailing','url'=>route('yard.detailing'),'icon'=>'sparkles'],
 ['label'=>'Reinspection','url'=>route('yard.reinspection'),'current'=>true,'icon'=>'clipboard-check'],
 ['label'=>'Fleet','url'=>route('yard.fleet'),'icon'=>'car-front'],
];
$state = $record['workflow_state'];
$data = $record['workflow_data'] ?? [];
$ref = $record['reference'];
$damages = $data['damages'] ?? [];
$photos = $data['photos'] ?? [];
$result = $data['reinspection_result'] ?? [];
$results = ['confirmed'=>'Damage confirmed','not_confirmed'=>'Damage not confirmed','needs_follow_up'=>'Needs follow-up'];
$fuels = ['empty'=>'Empty','quarter'=>'¼ full','half'=>'½ full','three_quarter'=>'¾ full','full'=>'Full','electric'=>'Electric charge'];
$formatDate = static fn($date) => $date ? \Illuminate\Support\Carbon::parse($date)->format('M j, Y') : 'Unavailable';
?>
<x-layouts.staff title="Reinspection" :navigation="$navigation">
<div class="ri-page">
  <div class="ri-top"><a class="text-link" href="{{ route('yard.reinspection') }}">← Back to reinspection queue</a><x-domain.status-badge context="yardWorkflow" :status="$state"/></div>
  <?php if ($errors->any()): ?>
  <x-ui.alert variant="error"><ul><?php foreach ($errors->all() as $error): ?><li>{{ $error }}</li><?php endforeach; ?></ul></x-ui.alert>
  <?php endif; ?>
  <?php if (session('unavailable')): ?><x-ui.alert variant="warning">{{ session('unavailable') }}</x-ui.alert><?php endif; ?>
  <?php if (session('status') && $state!=='reinspection_completed'): ?><x-ui.alert variant="success">{{ session('status') }}</x-ui.alert><?php endif; ?>
  <section class="ri-card ri-vehicle" aria-label="Vehicle information">
    <div class="ri-identity"><div class="ri-image"><x-domain.vehicle-image :vehicle-id="$record['vehicle_id']" :name="$record['vehicle']" :category="$record['category']" :show-caption="false"/></div><div><h2>{{ $record['vehicle'] }}</h2><p>{{ $ref }}</p><p>{{ $record['license_plate'] }} · {{ $record['category'] }}</p></div></div>
    <dl class="ri-meta"><div><dt>Rental period</dt><dd>{{ $formatDate($record['pickup_date'] ?? null) }} – {{ $formatDate($record['return_date'] ?? null) }}</dd></div><div><dt>Return location</dt><dd>{{ $record['return_location'] ?? 'Location unavailable' }}</dd></div></dl>
  </section>
  <div class="ri-columns">
    <section class="ri-card"><h2><x-ui.icon name="clipboard-list"/> Reinspection request</h2><p class="ri-muted">Reason for reinspection</p><p>{{ $data['reinspection_reason'] ?? 'No reason recorded.' }}</p></section>
    <section class="ri-card"><div class="ri-section-head"><h2>Previous inspection findings</h2><span class="ri-muted">{{ count($damages) }} findings</span></div>
      <?php if (!$damages): ?><p class="ri-muted">No damage findings recorded.</p><?php endif; ?>
      <?php foreach ($damages as $damage): ?>
      <div class="ri-finding"><div class="ri-section-head"><strong>{{ $damage['location'] ?? 'Location unavailable' }}</strong><span class="ri-severity ri-{{ in_array($damage['severity'] ?? '', ['minor','moderate','major'],true) ? $damage['severity'] : 'unknown' }}">{{ ucfirst($damage['severity'] ?? 'Unknown') }} damage</span></div><p>{{ $damage['description'] ?? 'No description recorded.' }}</p></div>
      <?php endforeach; ?>
      <?php if (!$photos): ?><p class="ri-muted">No evidence photos available.</p><?php else: ?>
      <div class="ri-photos"><?php foreach ($photos as $photo): ?><button type="button" class="ri-photo" data-ri-photo="{{ route('yard.evidence',[$ref,$photo['id']]) }}" aria-label="View evidence: {{ $photo['name'] ?? 'Photo' }}"><img src="{{ route('yard.evidence',[$ref,$photo['id']]) }}" alt="{{ $photo['name'] ?? 'Inspection evidence' }}" loading="lazy"></button><?php endforeach; ?></div>
      <?php endif; ?>
    </section>
  </div>
  <?php if ($state === 'reinspection_required'): ?>
  <form id="ri-action-form" method="post" action="{{ route('yard.reinspection.start',$ref) }}"><?php echo csrf_field(); ?></form>
  <?php elseif ($state === 'reinspection_in_progress'): ?>
  <form id="ri-action-form" class="ri-card" method="post" action="{{ route('yard.reinspection.submit',$ref) }}" data-submission data-operation="reinspection" data-verify-url="{{ route('yard.submission-status',$ref) }}" data-success-url="{{ route('yard.return',$ref) }}">
    <?php echo csrf_field(); ?>
    <h2>Reinspection result</h2><p class="ri-muted">Record your findings for the requested area before submitting.</p>
    <div class="ri-fields"><label>Result<select name="result" required><option value="">Select result</option><?php foreach ($results as $value=>$label): ?><option value="{{ $value }}" {{ old('result') === $value ? 'selected' : '' }}>{{ $label }}</option><?php endforeach; ?></select></label>
    <label>Odometer (km)<input name="odometer" type="number" min="0" max="2000000" required value="{{ old('odometer',$data['odometer'] ?? '') }}"></label>
    <label>Fuel or charge level<select name="fuel_level" required><option value="">Select level</option><?php foreach ($fuels as $value=>$label): ?><option value="{{ $value }}" {{ old('fuel_level',$data['fuel_level'] ?? '') === $value ? 'selected' : '' }}>{{ $label }}</option><?php endforeach; ?></select></label>
    <label class="ri-notes">Result notes<textarea name="result_notes" required minlength="5" maxlength="1000" rows="3">{{ old('result_notes') }}</textarea></label></div>
  </form>
  <?php elseif ($state === 'reinspection_completed'): ?>
  <section class="ri-card"><h2>Reinspection submitted</h2><p>The result has been recorded in history.</p><dl class="ri-meta"><div><dt>Result</dt><dd>{{ $results[$result['result'] ?? ''] ?? 'Unavailable' }}</dd></div><div><dt>Odometer</dt><dd>{{ isset($result['odometer']) ? number_format($result['odometer']).' km' : 'Unavailable' }}</dd></div><div><dt>Fuel or charge</dt><dd>{{ $fuels[$result['fuel_level'] ?? ''] ?? 'Unavailable' }}</dd></div><div><dt>Result notes</dt><dd>{{ $result['result_notes'] ?? 'None' }}</dd></div></dl></section>
  <?php endif; ?>
  <div class="ri-actions" id="ri-actions"><a class="ui-button ui-button--outline" href="{{ route('yard.reinspection') }}">Back to queue</a><?php if ($state === 'reinspection_required' || $state === 'reinspection_in_progress'): ?><button class="ui-button ui-button--primary" type="submit" form="ri-action-form">{{ $state === 'reinspection_required' ? 'Start reinspection' : 'Submit result' }}</button><?php endif; ?></div>
  <dialog id="ri-lightbox" aria-label="Inspection evidence"><button type="button" class="ui-button ui-button--outline" data-ri-close>Close</button><img alt="Inspection evidence"></dialog>
</div>
@php($submissionFeedback=session('submission_feedback',[]))
<x-feedback.submission-dialog :reference="$ref" kind="reinspection" :initial-state="session('status')&&$state==='reinspection_completed'?'success':(($submissionFeedback['state']??'')==='error'?'error':'')" initial-title="Reinspection result submitted" initial-description="The reinspection result has been saved in the return history." initial-message="No further action is required for this reinspection." :initial-code="$submissionFeedback['code']??'unknown'" :initial-preserved="$submissionFeedback['preserved']??false" :success-url="route('yard.reinspection')" />
<style>
.ri-page{display:grid;gap:12px;min-width:0;padding-bottom:8px}.ri-page *{box-sizing:border-box}.ri-top,.ri-section-head{display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap}.ri-top a{min-height:44px;display:inline-flex;align-items:center}.ri-card{background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:16px;min-width:0;display:grid;align-content:start;gap:10px}.ri-card h2{font-size:1rem;font-weight:600;margin:0;display:flex;align-items:center;gap:8px}.ri-card p,.ri-card dl,.ri-card dd{margin:0;overflow-wrap:anywhere}.ri-muted,.ri-meta dt,.ri-identity p{color:var(--foreground-muted);font-size:.875rem}.ri-vehicle{grid-template-columns:minmax(0,1fr) minmax(0,1fr);align-items:center;gap:24px}.ri-identity{display:flex;align-items:center;gap:12px;min-width:0}.ri-identity h2{font-size:1.125rem;margin-bottom:4px}.ri-image{width:144px;flex:none}.ri-image .vehicle-image{width:100%;height:auto;aspect-ratio:4/3;margin:0;overflow:hidden;border-radius:8px}.ri-image img{width:100%;height:100%;object-fit:contain}.ri-meta{display:grid;gap:12px;grid-template-columns:repeat(2,minmax(0,1fr))}.ri-meta dd{font-weight:500;margin-top:4px}.ri-columns{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.4fr);gap:12px}.ri-finding{padding:10px 0;border-top:1px solid var(--border);display:grid;gap:6px}.ri-severity{border-radius:999px;padding:4px 9px;font-size:.8125rem;font-weight:600;background:var(--surface-muted);color:var(--foreground)}.ri-minor,.ri-moderate{color:var(--warning);background:color-mix(in srgb,var(--warning) 10%,var(--surface))}.ri-major{color:var(--error);background:color-mix(in srgb,var(--error) 10%,var(--surface))}.ri-fields{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}.ri-fields label{display:grid;gap:6px;font-weight:500;min-width:0}.ri-fields input,.ri-fields select,.ri-fields textarea{width:100%;min-width:0;min-height:44px;padding:10px;border:1px solid var(--border);border-radius:8px;background:var(--surface);color:var(--foreground);font:inherit}.ri-notes{grid-column:1/-1}.ri-actions{display:grid;grid-template-columns:repeat(2,minmax(0,200px));justify-content:space-between;gap:8px;padding:12px 24px;background:var(--surface);border-top:1px solid var(--border)}.ri-actions .ui-button{width:100%;min-height:48px;white-space:normal;text-align:center;justify-content:center}.ri-actions .ui-button:only-child{grid-column:1/-1}.ri-photos{display:flex;flex-wrap:wrap;gap:8px}.ri-photo{border:1px solid var(--border);background:var(--surface);border-radius:8px;padding:0;overflow:hidden;width:80px;height:64px;cursor:pointer}.ri-photo img{width:100%;height:100%;object-fit:cover}#ri-lightbox{max-width:calc(100vw - 24px);max-height:90dvh;background:var(--surface);color:var(--foreground);border:1px solid var(--border);border-radius:12px;padding:12px}#ri-lightbox::backdrop{background:#0009}#ri-lightbox img{display:block;max-width:100%;max-height:75dvh;object-fit:contain;margin-top:8px}
@media(max-width:850px){.ri-vehicle,.ri-columns{grid-template-columns:minmax(0,1fr);gap:12px}.ri-image{width:96px}.ri-meta{border-top:1px solid var(--border);padding-top:12px}.ri-fields{grid-template-columns:repeat(2,minmax(0,1fr))}.ri-actions{grid-template-columns:repeat(2,minmax(0,1fr));padding:8px 12px calc(8px + env(safe-area-inset-bottom,0px))}.ri-card{padding:12px}.ri-top{align-items:flex-start}}
@media(max-width:360px){.ri-fields,.ri-meta{grid-template-columns:1fr}.ri-image{width:76px}.ri-actions .ui-button{font-size:.875rem;padding-inline:6px}}
</style>
<script>
(()=>{const actions=document.getElementById('ri-actions'),footer=document.getElementById('yi-footer');if(actions&&footer){footer.append(actions);footer.hidden=false;}const form=document.getElementById('ri-action-form');if(form){let busy=false;form.addEventListener('submit',e=>{if(busy){e.preventDefault();return;}busy=true;const button=actions.querySelector('button');if(button){button.disabled=true;button.textContent='Saving…';}});window.addEventListener('pageshow',e=>{if(e.persisted)location.reload();});}const dialog=document.getElementById('ri-lightbox');let trigger;document.querySelectorAll('[data-ri-photo]').forEach(button=>button.addEventListener('click',()=>{trigger=button;dialog.querySelector('img').src=button.dataset.riPhoto;dialog.showModal();}));dialog.querySelector('[data-ri-close]').addEventListener('click',()=>dialog.close());dialog.addEventListener('close',()=>trigger?.focus());})();
</script>
</x-layouts.staff>
