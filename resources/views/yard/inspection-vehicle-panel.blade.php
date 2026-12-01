<?php
$outPercent = $panel['checkout_percent'];
$inPercent = $panel['return_percent'];
$delta = $outPercent !== null && $inPercent !== null ? $inPercent - $outPercent : null;
$energyLabel = $panel['energy_type'] === 'battery' ? 'Charge' : 'Fuel';
?>
<aside class="yr-card yr-context yr-context-v2" aria-label="Vehicle information" data-checkout-percent="{{ $outPercent ?? '' }}" data-energy-type="{{ $panel['energy_type'] }}">
  <?php if($step === 2): ?>
  <nav class="pro-checklist" aria-label="Inspection checklist"><h3>Inspection checklist</h3><p class="yr-muted" id="pro-progress-label">0 of 5 areas completed</p><ol>
  <li data-pro-stage="0"><span class="pro-stage-dot" aria-hidden="true"></span>Mileage &amp; fuel</li>
  <?php $loopIndex=0; foreach(\App\Services\GuidedInspection::AREAS as $area): ?><li data-pro-stage="{{ ++$loopIndex }}"><span class="pro-stage-dot" aria-hidden="true"></span>{{ $area['title'] }}</li><?php endforeach; ?>
  <li data-pro-stage="6"><span class="pro-stage-dot" aria-hidden="true"></span>Review report</li></ol></nav>
  <?php endif; ?>
  <?php if($step === 2): ?><details class="yr-context-section yr-rental-details"><summary>Rental information</summary><?php else: ?><section class="yr-context-section"><h4>{{ $step === 1 ? 'Checkout information' : 'Rental information' }}</h4><?php endif; ?>
    <dl class="yr-context-list"><dt>Checkout date</dt><dd>{{ $panel['checkout_at'] }}</dd><dt>Checkout location</dt><dd>{{ $panel['checkout_location'] }}</dd><dt>Return location</dt><dd>{{ $panel['return_location'] }}</dd></dl>
  <?php if($step === 2): ?></details><?php else: ?></section><?php endif; ?>
  <?php if($step === 1): ?>
  <section class="yr-context-section"><h4>Checkout mileage</h4><strong class="yr-checkout-value">{{ $panel['checkout_mileage'] !== null ? number_format($panel['checkout_mileage']).' km' : 'Not recorded' }}</strong></section>
  <section class="yr-context-section"><div class="yr-context-level"><h4>Checkout {{ strtolower($energyLabel) }}</h4><strong>{{ $outPercent !== null ? $outPercent.'%' : 'Not recorded' }}</strong></div><?php if($outPercent !== null): ?><div class="yr-context-meter" aria-hidden="true"><span style="width:{{ $outPercent }}%"></span></div><?php endif; ?></section>
  <?php else: ?>
  <details class="pro-readings"><summary>Vehicle readings</summary><div id="yr-reading-summary-home" class="yr-reading-summary-home">
  <div id="yr-reading-summary" class="yr-reading-summary">
  <section class="yr-context-section"><h4>Mileage</h4>
    <dl class="yr-context-mileages"><div><dt>Checkout</dt><dd>{{ $panel['checkout_mileage'] !== null ? number_format($panel['checkout_mileage']).' km' : 'Not recorded' }}</dd></div><div><dt>Return</dt><dd id="yr-context-mileage">{{ $panel['return_mileage'] !== null ? number_format($panel['return_mileage']).' km' : 'Not recorded' }}</dd></div></dl>
    <dl class="yr-context-list"><dt>Distance driven</dt><dd id="yr-context-distance" class="yr-context-number">{{ $panel['distance'] !== null ? number_format($panel['distance']).' km' : 'Not available' }}</dd></dl>
  </section>
  <section class="yr-context-section"><h4>{{ $energyLabel }} comparison</h4>
    <div class="yr-context-level"><span>Checkout {{ strtolower($energyLabel) }}</span><strong>{{ $outPercent !== null ? $outPercent.'%' : 'Not recorded' }}</strong></div>
    <div class="yr-context-meter" aria-hidden="true" <?php if($outPercent===null): ?>hidden<?php endif; ?>><span style="width:{{ $outPercent ?? 0 }}%"></span></div>
    <div class="yr-context-level"><span>Return {{ strtolower($energyLabel) }}</span><strong id="yr-context-fuel">{{ $inPercent !== null ? $inPercent.'%' : 'Not recorded' }}</strong></div>
    <div id="yr-context-return-meter" class="yr-context-meter {{ $delta !== null && $delta < 0 ? 'is-lower' : '' }}" aria-hidden="true" <?php if($inPercent===null): ?>hidden<?php endif; ?>><span style="width:{{ $inPercent ?? 0 }}%"></span></div>
    <p id="yr-context-fuel-status" class="{{ $delta !== null && $delta < 0 ? 'yr-warning' : 'yr-muted' }}">{{ $delta === null ? 'Comparison unavailable' : ($delta < 0 ? 'Below checkout level' : ($delta === 0 ? 'Same as checkout' : 'Above checkout level')) }}</p>
    <p id="yr-context-fuel-difference" class="yr-context-number" <?php if($delta===null): ?>hidden<?php endif; ?>>{{ $delta !== null ? sprintf('%+d percentage points', $delta) : '' }}</p>
  </section>
  </div>
  </div></details>
  <?php endif; ?>
  <?php if($step===2): ?><details class="yr-context-section pro-known-damage"><summary>Pre-existing damage ({{ count($panel['damage_items']) }})</summary><?php else: ?><section class="yr-context-section"><div class="yr-context-level"><h4>Pre-existing damage</h4><?php if(count($panel['damage_items'])): ?><span>{{ count($panel['damage_items']) }} item(s)</span><?php endif; ?></div><?php endif; ?>
    <?php if(count($panel['damage_items'])): ?>
      <?php foreach($panel['damage_items'] as $item): ?><div class="yr-context-damage"><div class="yr-context-level"><strong>{{ $item['location'] }}</strong><?php if($item['severity'] !== ''): ?><span>{{ ucfirst($item['severity']) }}</span><?php endif; ?></div><p>{{ $item['description'] }}</p></div><?php endforeach; ?>
    <?php else: ?><p class="yr-muted">{{ $panel['known_damage'] }}</p><?php endif; ?>
  <?php if($step===2): ?></details><?php else: ?></section><?php endif; ?>
</aside>
