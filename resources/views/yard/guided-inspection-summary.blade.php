<?php if(!empty($d['guided_areas'])): ?>
<section class="yg-summary" aria-label="Guided inspection results">
  <h3>Inspection areas</h3>
  <?php foreach(\App\Services\GuidedInspection::AREAS as $key=>$area): $result=$d['guided_areas'][$key]??null; $count=count(array_filter($photos,fn($p)=>($p['area']??'')===$key)); ?>
  <div class="yg-summary-row"><div><strong>{{ $area['title'] }}</strong><p class="yr-muted">{{ $count }} {{ $count===1?'photo':'photos' }}</p></div><span class="yr-badge {{ !$result?'yr-info':($result['condition']==='Damaged'?'yr-error':'yr-success') }}"><x-ui.icon :name="!$result?'info':($result['condition']==='Damaged'?'circle-alert':'circle-check')" size="sm"/>{{ $result['condition']??'Not recorded' }}</span><?php if($step===3 && $s==='inspection'): ?><a class="text-link" href="{{ route('yard.return',['reference'=>$ref,'step'=>'inspect','area'=>$key]) }}" aria-label="Edit {{ $area['title'] }}">Edit</a><?php endif; ?></div>
  <?php endforeach; ?>
  <p class="yr-muted">Demo inspection: unrecorded checklist items outside the five guided areas default to Good. Previously recorded results are preserved.</p>
</section>
<?php endif; ?>
