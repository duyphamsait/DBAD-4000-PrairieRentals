<?php
$navigation = [['label'=>'Overview','url'=>route('yard.dashboard'),'icon'=>'circle-check'],['label'=>'Return queue','url'=>route('yard.queue'),'current'=>true,'icon'=>'calendar-days'],['label'=>'Detailing priority','url'=>route('yard.detailing'),'icon'=>'car-front'],['label'=>'Reinspection','url'=>route('yard.reinspection'),'icon'=>'rotate-ccw'],['label'=>'Fleet','url'=>route('yard.fleet'),'icon'=>'car-front']];
$s = $record['workflow_state']; $d = $record['workflow_data'] ?? []; $ref = $record['reference'];
$editing = (request()->query('step') === 'inspect' || ($hasDraft??false)) && in_array($s,['return_due','inspection'],true);
$step = match($s) {'return_due'=>($editing || $errors->any() ? 2 : 1), 'inspection'=>($editing ? 2 : 3), 'damage_review'=>3, 'submitting'=>4, 'completed','sent_to_office'=>5, default=>1};
$damage = ($d['condition'] ?? '') === 'damage' || !empty($d['damages']);
$heading = match($step) {1=>'Vehicle return',2=>'Inspection',3=>$damage?'Damage review':'Confirm return',4=>'Submitting…',5=>$s==='sent_to_office'?'Sent to office':'Return completed'};
$status = match($step) {1=>['Awaiting inspection','warning','clock-3'],2=>['In progress','info','rotate-ccw'],3=>$damage?['Needs office review','warning','circle-alert']:['Ready','success','circle-check'],4=>['Submitting','info','rotate-ccw'],5=>$s==='sent_to_office'?['Pending decision','warning','clock-3']:['Completed','success','circle-check']};
$fuels = ['empty'=>'Empty','quarter'=>'¼ full','half'=>'½ full','three_quarter'=>'¾ full','full'=>'Full','electric'=>'Electric charge'];
$checkout = $d['checkout_odometer'] ?? null; $fuelOut = $d['checkout_fuel'] ?? null; $checkoutDamage = $d['known_damage'] ?? null;
$photos = $d['photos'] ?? []; $damagePhoto = collect($photos)->first(fn($p) => ($p['condition'] ?? 'Damaged') === 'Damaged'); $odometer = old('odometer',$d['odometer'] ?? ''); $condition = old('condition',$d['condition'] ?? '');
$inspectUrl = route('yard.return',['reference'=>$ref,'step'=>'inspect']);
$reviewAction = $s==='damage_review' ? route('yard.send-to-office',$ref) : route('yard.confirm',$ref);
?>
<x-layouts.inspection :title="$heading" :navigation="$navigation" :reference="$ref">
@include('yard.return-workflow-styles')
@include('yard.shared-return-navigation-styles')
<div class="yr-flow" data-return-workflow data-main-step="{{ $step }}">
  <nav aria-label="Return progress"><ol class="yr-steps">
    <?php foreach (['Vehicle','Inspect','Review','Submit','Done'] as $i=>$label): ?>
    <li class="{{ $i+1<$step?'is-done':($i+1===$step?'is-current':'') }}" <?php if($i+1===$step): ?>aria-current="step"<?php endif; ?>><span class="yr-step-number" aria-hidden="true">{{ $i+1<$step?'✓':$i+1 }}</span><span>{{ $label }}</span></li>
    <?php endforeach; ?>
  </ol></nav>
  <div class="yr-compact-heading"><div class="yr-top"><a class="text-link" data-draft-exit href="{{ route('yard.queue') }}">← Back to return queue</a></div><h1 class="yr-title">{{ $heading }}</h1><div class="yr-heading"><span id="yr-current-status" class="yr-badge yr-{{ $status[1] }}"><x-ui.icon :name="$status[2]" size="sm"/><span id="yr-status-text">{{ $status[0] }}</span></span></div></div>
  <?php if ($errors->any()): ?><x-ui.alert variant="error" title="Check your inspection"><ul><?php foreach($errors->all() as $error): ?><li>{{ $error }}</li><?php endforeach; ?></ul></x-ui.alert><?php endif; ?>
  <?php if (session('unavailable')): ?><x-ui.alert variant="error" title="Unable to continue">{{ session('unavailable') }}</x-ui.alert><?php endif; ?>
  <?php if ($step===1 || $step===2): ?>
  <?php if($step===2): ?>
  <div class="pro-identity pro-identity-compact"><div class="pro-identity-image"><x-domain.vehicle-image :vehicle-id="$record['vehicle_id']" :name="$record['vehicle']" :category="$record['category']" size="lg" :show-caption="false"/></div><div><h2>{{ $panel['vehicle'] }}</h2><p class="yr-muted">{{ $ref }} · {{ $panel['license_plate'] }} · {{ $panel['return_location'] }}</p></div><button type="button" class="ui-button ui-button--outline v7-details" data-v7-open aria-haspopup="dialog" aria-controls="v7-context">Details</button></div>
  <?php endif; ?>
  <div class="yr-split {{ $step===2?'yr-inspection-split':'yr-vehicle-split' }}">
    <section class="yr-card">
      <?php if ($step===1): ?>
      <div class="yr-hero"><x-domain.vehicle-image :vehicle-id="$record['vehicle_id']" :name="$record['vehicle']" :category="$record['category']" size="lg" :show-caption="false"/></div>
      <h3>{{ $record['vehicle'] }} is back</h3><p class="yr-muted">{{ $panel['reference'] }} · {{ $panel['license_plate'] }}</p><p class="yr-muted">Inspect before closing the rental.</p>
      <div class="yr-metrics"><div><span>Return date</span><strong>{{ \Illuminate\Support\Carbon::parse($record['return_date'])->format('M j, Y') }}</strong></div><div><span>Inspector</span><strong>Yard Staff</strong></div></div>
      <div class="yr-actions"><a class="ui-button ui-button--primary ui-button--lg" href="{{ $inspectUrl }}">Start inspection →</a></div>
      <?php else: ?>
      @include('yard.guided-inspection-form')

      <?php endif; ?>
    </section>
    @include('yard.inspection-vehicle-panel')
  </div>
  <?php else: ?>
  <section class="yr-card yr-result-card">
    <?php if($step===4): ?>
    <div class="yr-submitting" role="status"><?php if(session('status') && !session('unavailable')): ?><span class="yr-spinner" aria-hidden="true"></span><h3>Sending inspection</h3><p>Please don’t close this page while the report is being sent.</p><?php else: ?><h3>Submission not yet confirmed</h3><p>Your saved report is available. Continue submission to finish.</p><?php endif; ?></div>
    <form id="yr-finalize" method="post" action="{{ route('yard.finalize',$ref) }}" data-submission data-operation="finalize" data-verify-url="{{ route('yard.submission-status',$ref) }}" data-success-url="{{ route('yard.return',$ref) }}" data-auto="{{ session('status') && !session('unavailable') ? 'yes':'no' }}">@csrf
    <div class="yr-actions"><button type="submit" class="ui-button ui-button--primary">{{ session('unavailable')?'Try again':'Continue submission' }}</button></div></form>
    <?php else: ?>
    <?php if($step===5): ?>
<div class="rr-completion"><strong>{{ $s==='sent_to_office'?'Report sent to Office':'Return completed' }}</strong><p class="yr-muted">{{ $s==='sent_to_office'?'No further action is required from Yard Staff.':'Vehicle preparation can continue.' }}</p></div>
<?php endif; ?>
    @include('yard.review-report')
    <?php if($step===3): ?><form action="{{ $reviewAction }}" method="post" id="yr-review" data-submission data-operation="{{ $s==='damage_review'?'office':'confirm' }}" data-verify-url="{{ route('yard.submission-status',$ref) }}" data-success-url="{{ route('yard.return',$ref) }}">@csrf<input type="hidden" name="demo_wizard" value="1"><div class="yr-actions"><?php if($s==='inspection'): ?><a class="ui-button ui-button--outline" href="{{ $inspectUrl }}">← Previous</a><?php endif; ?><button class="ui-button ui-button--primary" type="submit">{{ session('unavailable')?'Try again':($damage?'Send for review':'Complete return') }}</button></div></form><?php else: ?><div class="yr-actions"><a class="ui-button ui-button--primary" href="{{ route('yard.queue') }}">Next return →</a></div><?php endif; ?>
    <?php endif; ?>
  </section>
  <?php endif; ?>
</div>
@php($submissionFeedback=session('submission_feedback',[]))
<x-feedback.submission-dialog :reference="$ref" :kind="$s==='sent_to_office'?'office':'return'" :initial-state="session('status')&&in_array($s,['completed','sent_to_office'],true)?'success':(($submissionFeedback['state']??'')==='error'?'error':'')" :initial-title="$s==='sent_to_office'?'Report submitted successfully':'Return completed successfully'" :initial-description="$s==='sent_to_office'?'The inspection report has been sent to Office Staff for review.':'The clean return was saved successfully.'" :initial-message="$s==='sent_to_office'?'No further action is required from Yard Staff.':'Vehicle preparation can continue.'" :initial-code="$submissionFeedback['code']??'unknown'" :initial-preserved="$submissionFeedback['preserved']??false" :success-url="route('yard.queue')" />
@include('yard.return-workflow-script')
<style>
.rr-completion{display:grid;gap:3px;margin-bottom:12px}.rr-toast{position:fixed;right:16px;top:var(--rr-toast-top,80px);z-index:60;display:flex;align-items:center;gap:10px;max-width:min(380px,calc(100vw - 32px));padding:10px 12px;background:var(--surface);border:1px solid var(--border);border-radius:10px;box-shadow:0 8px 24px #0002;color:var(--success)}.rr-toast button{display:grid;place-items:center;min-width:44px;min-height:44px;border:0;background:transparent;color:var(--foreground);cursor:pointer}.rr-toast[hidden]{display:none!important}.yi-footer .yr-actions,.yi-footer .yg-actions{max-width:none!important;width:100%!important;margin:0!important;transform:none!important;box-sizing:border-box;justify-content:space-between}.yi-footer .yr-actions>.ui-button,.yi-footer .yg-actions>.ui-button{min-height:48px}.yi-footer .yr-actions>.ui-button:only-child{margin-left:auto}.yi-footer .yr-actions>.ui-button:first-child:not(:only-child){margin-right:auto}
@media(max-width:850px){.yi-footer .yr-actions,.yi-footer.pro-task-footer .yg-actions{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px!important}.yi-footer .yr-actions>.ui-button,.yi-footer.pro-task-footer .yg-actions>.ui-button{width:100%!important;min-width:0!important;margin:0!important;white-space:normal;text-align:center;grid-column:auto!important}.yi-footer .yr-actions>.ui-button:only-child,.yi-footer .yg-actions>.ui-button:only-child{grid-column:1/-1!important}.rr-toast{top:auto;bottom:var(--rr-toast-bottom,88px);left:12px;right:12px;max-width:none}}
</style>
</x-layouts.inspection>
