<?php
$areas = \App\Services\GuidedInspection::AREAS;
$guidedAnswers = $d['guided_areas'] ?? [];
// Prefill only a new reading; old input and restored drafts take precedence.
$initialMileage = old('odometer', $d['odometer'] ?? null);
if ($initialMileage === null || $initialMileage === '') { $initialMileage = $checkout ?? ''; }
$legacyDamages = $d['guided_legacy_damages'] ?? (isset($d['guided_areas']) ? [] : ($d['damages'] ?? []));
?>
<form action="{{ route('yard.inspection',$ref) }}" method="post" enctype="multipart/form-data" id="yr-inspect" novalidate data-guided data-operation="inspection" data-verify-url="{{ route('yard.submission-status',$ref) }}" data-review-edit="{{ request()->query('from')==='review' && isset($areas[request()->query('area')]) ? 'yes':'no' }}" data-initial-stage="{{ array_search(request()->query('area'),array_keys($areas),true)===false?0:array_search(request()->query('area'),array_keys($areas),true)+1 }}" data-draft-url="{{ route('yard.draft.show',$ref) }}" data-queue-url="{{ route('yard.queue') }}" data-existing-photos="{{ count($photos) }}" data-errors="{{ $errors->any()?'yes':'no' }}" data-checkout-fuel="{{ $fuelOut ?? '' }}" data-checkout-mileage="{{ $checkout ?? '' }}">
  @csrf
  <input type="hidden" name="demo_wizard" value="1">
  <input type="hidden" name="guided_inspection" value="1">
  <input type="hidden" name="notes" id="yr-notes" value="{{ old('notes',$d['notes']??'') }}">
  <input type="hidden" name="draft_revision" id="yg-draft-revision" value="">
  <div class="yg-progress" data-guide-progress hidden>
    <div class="yg-progress-head"><strong id="yg-progress-title">Mileage &amp; fuel</strong><span id="yg-progress-count">Before inspection</span><details id="yg-draft-menu" class="yg-draft-menu" hidden><summary aria-label="Draft options">⋯</summary><div class="yg-draft-menu-pop"><button type="button" id="yg-discard-active" class="yi-discard" hidden>Discard draft</button></div></details></div>
    <ol class="yg-segments" aria-label="Inspection areas">
      <?php foreach($areas as $key=>$area): ?><li data-guide-segment><span class="yr-sr">{{ $area['title'] }}</span></li><?php endforeach; ?>
    </ol>
    <p class="yr-sr" id="yg-announcement" role="status"></p>
  </div>
  <?php if($legacyDamages): ?><x-ui.alert variant="warning" title="Existing damage records">Previously recorded damage will be retained and included in the final review.</x-ui.alert><?php endif; ?>
  <?php if($errors->any()): ?><p class="yr-muted">Check the validation messages. Saved draft values and photos will be restored.</p><?php endif; ?>
  <section class="yg-stage" data-guide-stage data-title="Mileage &amp; fuel" aria-labelledby="yg-reading-title">
    <h3 id="yg-reading-title" class="yr-sr" tabindex="-1">Mileage &amp; fuel</h3>
    <p class="yr-muted">Verify the actual return mileage and fuel level before continuing. Mileage starts at the checkout reading for a new inspection.</p>
    
    <label class="yr-label" for="yr-mileage">Mileage (km)</label>
    <input id="yr-mileage" type="number" name="odometer" min="{{ $checkout ?? 0 }}" max="2000000" required inputmode="numeric" value="{{ $initialMileage }}" class="yr-input" aria-describedby="yg-mileage-help yg-mileage-error">
    <div class="yg-field-message"><p id="yg-mileage-help" class="yr-muted">{{ $checkout!==null?'Checkout: '.number_format($checkout).' km':'Checkout mileage not recorded.' }}</p><p id="yg-mileage-error" class="yr-error" role="alert" hidden></p></div>
    <fieldset class="yr-fieldset"><legend>Fuel or charge level</legend>
      <div class="yr-fuel" aria-hidden="true"><?php for($i=0;$i<8;$i++): ?><span></span><?php endfor; ?></div>
      <label for="yr-fuel" class="yr-sr">Select fuel or charge level</label><select id="yr-fuel" aria-describedby="yg-fuel-error" name="fuel_level" required class="yr-input"><option value="">Choose level</option><?php foreach($fuels as $value=>$label): ?><option value="{{ $value }}" <?php if(old('fuel_level',$d['fuel_level']??'')===$value): ?>selected<?php endif; ?>>{{ $label }}</option><?php endforeach; ?></select><div class="yg-field-message"><p id="yg-fuel-error" class="yr-error" role="alert" hidden></p></div>
    </fieldset>
    <div id="yr-reading-summary-slot"></div>
    <p class="yr-muted">Next, inspect five areas using the photo guides.</p>
  </section>
  <?php foreach($areas as $key=>$area):
    $answer=$guidedAnswers[$key]??[];
    $choice=old('guided_areas.'.$key.'.condition',$answer['condition']??'');
    $existing=array_filter($photos,fn($p)=>($p['area']??'')===$key && isset($p['path']) && \Illuminate\Support\Facades\Storage::disk('demo-evidence')->exists($p['path']));
  ?>
  <section class="yg-stage" data-guide-stage hidden aria-hidden="true" data-area="{{ $key }}" data-recorded-count="{{ count($existing) }}" data-title="{{ $area['title'] }}" aria-labelledby="yg-title-{{ $key }}">
    <div class="yg-guide-column"><h3 id="yg-title-{{ $key }}" tabindex="-1">{{ $area['title'] }}</h3>
    <div class="yg-help-row"><p class="yr-muted">{{ $area['instruction'] }}</p><button type="button" class="ui-button ui-button--outline yg-help-trigger" data-photo-guide-open aria-haspopup="dialog" aria-controls="yg-help-{{ $key }}"><x-ui.icon name="circle-help" size="md"/> Photo guide</button></div>
    <dialog class="yg-help-dialog" id="yg-help-{{ $key }}" aria-labelledby="yg-help-title-{{ $key }}"><div class="yg-help-head"><h2 id="yg-help-title-{{ $key }}">{{ $area['title'] }} — Photo guide</h2><button type="button" class="ui-button ui-button--outline" data-photo-guide-close autofocus aria-label="Close photo guide">Close</button></div><p>{{ $area['instruction'] }}</p><figure class="yg-guide"><img src="{{ asset('images/inspection-guides/'.$key.'.svg') }}" alt="Illustrated camera framing guide: {{ $area['title'] }}. {{ $area['instruction'] }}" width="640" height="320"><figcaption><strong>Photo guide</strong><span>Illustration only — capture the actual vehicle.</span></figcaption></figure></dialog></div><div class="yg-fields-column">
    <fieldset class="yr-fieldset"><legend>Condition</legend><div class="yr-choices">
      <label class="yr-choice yr-success"><input type="radio" name="guided_areas[{{ $key }}][condition]" value="Good" required <?php if($choice==='Good'): ?>checked<?php endif; ?>><x-ui.icon name="circle-check" size="lg"/><strong>Good condition</strong><span>No new damage</span></label>
      <label class="yr-choice yr-error"><input type="radio" name="guided_areas[{{ $key }}][condition]" value="Damaged" required <?php if($choice==='Damaged'): ?>checked<?php endif; ?>><x-ui.icon name="circle-alert" size="lg"/><strong>Damage found</strong><span>Record the issue</span></label>
    </div></fieldset>
    <div class="yg-damage-fields" data-damage-fields>
      <div class="yg-damage-pair"><div><label for="yg-item-{{ $key }}">Affected component</label>
      <select class="yr-input" id="yg-item-{{ $key }}" name="guided_areas[{{ $key }}][item]"><option value="">Choose component</option><?php foreach($area['items'] as $item): ?><option value="{{ $item }}" <?php if((string)old('guided_areas.'.$key.'.item',$answer['item']??'')===(string)$item): ?>selected<?php endif; ?>>{{ $checklist[$item] }}</option><?php endforeach; ?></select></div><div>
      <label for="yg-severity-{{ $key }}">Severity</label><select class="yr-input" id="yg-severity-{{ $key }}" name="guided_areas[{{ $key }}][severity]"><option value="">Choose severity</option><?php foreach(['minor','moderate','major'] as $v): ?><option value="{{ $v }}" <?php if(old('guided_areas.'.$key.'.severity',$answer['severity']??'')===$v): ?>selected<?php endif; ?>>{{ ucfirst($v) }}</option><?php endforeach; ?></select></div></div>
      <label for="yg-note-{{ $key }}">Damage description</label><textarea class="yr-input" id="yg-note-{{ $key }}" name="guided_areas[{{ $key }}][description]" minlength="5" maxlength="500" rows="3" placeholder="Describe the location and damage">{{ old('guided_areas.'.$key.'.description',$answer['description']??'') }}</textarea>
    </div>
    <label for="yg-extra-{{ $key }}" class="yr-label">Additional notes (optional)</label><textarea class="yr-input" id="yg-extra-{{ $key }}" name="guided_areas[{{ $key }}][notes]" rows="2" maxlength="1000" placeholder="Observations for this area">{{ old('guided_areas.'.$key.'.notes',$answer['notes']??'') }}</textarea>

  </div><div class="yg-evidence-column"><div class="pro-evidence-heading"><h4>Photo evidence <span class="yr-error">Required</span></h4><p class="yr-muted" data-photo-count aria-live="polite">{{ count($existing) }} / 2 photos</p></div><div class="pro-gallery"> <label for="yg-photo-{{ $key }}" class="yr-upload"><svg class="icon-sm" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M14 4H10L8 7H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3z"/><circle cx="12" cy="13" r="3"/></svg><strong>Add photo</strong></label>
    <input id="yg-photo-{{ $key }}" class="yr-input yg-file yg-visually-hidden" type="file" name="guided_evidence[{{ $key }}][]" accept="image/jpeg,image/png,image/webp" multiple aria-describedby="yg-photo-help-{{ $key }}">
    
    <div class="yr-photos" data-guide-preview></div><div class="yg-draft-evidence" data-draft-evidence hidden><p class="yr-sr">Draft evidence</p><div class="yr-photos" data-draft-preview></div><button type="button" class="ui-button ui-button--outline" data-remove-photos>Remove area photos</button></div>
    <?php if($existing): ?><p class="yr-sr">Saved evidence</p><div class="yr-photos"><?php foreach($existing as $photo): ?><a href="{{ route('yard.evidence',[$ref,$photo['id']]) }}"><img src="{{ route('yard.evidence',[$ref,$photo['id']]) }}" alt="Saved evidence: {{ $photo['name'] }}"></a><?php endforeach; ?></div><?php endif; ?>
</div><p id="yg-photo-help-{{ $key }}" class="yr-muted">1–2 photos required · JPEG, PNG or WebP · 5 MB each</p></div></section>
  <?php endforeach; ?>
  <p id="yg-error" class="yg-validation" role="alert" hidden></p>
  <div id="yg-save-error" role="alert" hidden><p id="yg-save-message"></p><button type="button" id="yg-retry" class="ui-button ui-button--outline">Retry saving</button><button type="button" id="yg-discard" class="ui-button ui-button--outline" hidden>Discard older draft</button></div>
  <div class="yr-actions yg-actions">
    <a class="ui-button ui-button--outline" id="yg-exit" data-draft-exit href="{{ route('yard.queue') }}">← Back</a>
    <button class="ui-button ui-button--outline" id="yg-back" type="button" hidden>← Previous</button>
    <button class="ui-button ui-button--primary" id="yg-next" type="button" hidden>Next →</button>
    <button type="button" id="yg-save-exit" class="ui-button ui-button--outline" hidden>Back to return queue</button>
    <button class="ui-button ui-button--primary" id="yg-submit" type="submit" hidden>Review →</button>
  </div>
  <noscript><p>JavaScript is required for guided inspection. Enable it and reload this page.</p></noscript>
</form>
