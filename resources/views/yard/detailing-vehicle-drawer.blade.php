<dialog x-ref="vehicleDrawer" class="yov-dialog yov-vehicle-drawer" aria-labelledby="detailing-drawer-title" x-on:close="restoreVehicleFocus()" x-on:click.self="$refs.vehicleDrawer.close()">
<header class="yov-head"><h3 id="detailing-drawer-title">Vehicle details</h3><button type="button" class="yov-link yov-drawer-close" aria-label="Close vehicle details" x-on:click="$refs.vehicleDrawer.close()" autofocus><x-ui.icon name="x" size="md"/></button></header>
<div class="yov-drawer-body">
<template x-if="detail?.image"><img class="yov-drawer-image" :src="detail.image" :alt="detail.vehicle"></template>
<div x-show="!detail?.image" class="yov-drawer-placeholder">Vehicle image unavailable</div>
<h2 x-text="detail?.vehicle || 'Vehicle information'"></h2><small x-text="detail?.reference"></small>
<div class="yov-drawer-badges"><span class="chip" :class="tone(detail?.priority)" x-text="detail?.priority"></span><span class="chip" :class="tone(detail?.detail_status)" x-text="detail?.detail_status"></span></div>
<h3>Vehicle information</h3><dl class="yov-drawer-fields"><dt>Category</dt><dd x-text="detail?.category || 'Not available'"></dd><dt>Licence plate</dt><dd x-text="detail?.license_plate || 'Not available'"></dd><dt>Location</dt><dd x-text="detail?.return_location || 'Not available'"></dd><dt>Next pickup</dt><dd x-text="detail?.next_pickup || 'Unknown'"></dd></dl>
<h3>Recorded inspection</h3><dl class="yov-drawer-fields"><dt>Odometer</dt><dd x-text="detail?.odometer ?? 'Not recorded'"></dd><dt>Fuel level</dt><dd x-text="detail?.fuel || 'Not recorded'"></dd><dt>Condition</dt><dd x-text="detail?.condition || 'Not recorded'"></dd></dl>
<h3>Detailing progress</h3><p>Vehicle inspected</p><p x-text="detail?.detail_status==='Not started'?'Next: Start detailing':detail?.detail_status==='In progress'?'Current: Detailing in progress':'Detailing completed'"></p>
</div>
<footer class="yov-drawer-footer">
<form method="post" action="{{ route('yard.detailing.apply') }}" x-show="detail && detail.detail_status!=='Completed'" x-on:submit="if(busy || (detail.detail_status==='In progress' && !confirmed)){ $event.preventDefault(); } else { busy=true; }">
@csrf
<input type="hidden" name="operation" value="transition"><input type="hidden" name="reference" :value="detail?.reference"><input type="hidden" name="revision" :value="detail?.revision"><input type="hidden" name="target" :value="detail?.detail_status==='Not started'?'In progress':'Completed'">
<div x-show="detail?.detail_status==='In progress'"><strong>Confirm completion</strong><label class="confirm-check"><input type="checkbox" x-model="confirmed">I confirm all required cleaning and preparation tasks are complete.</label></div>
<button class="primary" type="submit" :disabled="busy || (detail?.detail_status==='In progress' && !confirmed)" x-text="busy?'Saving…':detail?.detail_status==='Not started'?'Start detailing':'Confirm completion'"></button>
</form>
<button type="button" x-on:click="$refs.vehicleDrawer.close()" x-text="detail?.detail_status==='Completed'?'Close':'Cancel'"></button>
<a class="ui-button ui-button--outline" x-show="detail?.history" :href="detail?.history">View vehicle history</a>
</footer></dialog>
<style>
.yov .yov-vehicle-drawer[open]{max-width:100%;width:min(480px,100%);padding:0;gap:0;overflow:hidden;box-sizing:border-box}
.yov .yov-vehicle-drawer>.yov-head{padding:12px 16px;border-bottom:1px solid var(--border);flex-wrap:nowrap;background:var(--surface)}
.yov .yov-drawer-close{display:grid;place-items:center;width:44px;height:44px;min-width:44px;padding:0;border-radius:var(--radius-md);color:var(--foreground)}
.yov .yov-drawer-close:focus-visible{outline:2px solid var(--action);outline-offset:-3px}
.yov .yov-drawer-body{padding:16px;gap:12px;overflow-y:auto;overflow-x:hidden;overscroll-behavior:contain;min-width:0;min-height:0;flex:1 1 0}
.yov .yov-drawer-image{display:block;width:100%;max-height:220px;aspect-ratio:16/9;object-fit:cover}
.yov .yov-drawer-fields{grid-template-columns:minmax(0,1fr) minmax(0,1.2fr);gap:8px 12px}
.yov .yov-drawer-fields dd{overflow-wrap:anywhere}
.yov .yov-drawer-footer{padding:12px 16px calc(12px + env(safe-area-inset-bottom,0px));border-top:1px solid var(--border);background:var(--surface);gap:8px}
.yov .yov-drawer-footer a{display:flex;align-items:center;min-height:44px;width:100%;white-space:normal;text-align:center;box-sizing:border-box}
.yov .yov-drawer-badges .yov-semantic{white-space:normal;max-width:100%}
@media(max-width:767px){.yov .yov-vehicle-drawer[open]{inset:0;margin:0;width:100%;max-width:100%;height:100dvh;max-height:100dvh;border:0;border-radius:0}.yov .yov-vehicle-drawer>.yov-head{padding-top:calc(8px + env(safe-area-inset-top,0px))}.yov .yov-drawer-image{max-height:180px}.yov .yov-drawer-body{gap:10px}.yov .yov-drawer-footer{padding-top:8px}}
@media(max-height:400px){.yov .yov-vehicle-drawer[open]{overflow-y:auto}.yov .yov-drawer-body{flex:none;overflow:visible}.yov .yov-drawer-footer{flex:none}}
</style>
