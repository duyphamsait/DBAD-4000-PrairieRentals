<dialog x-ref="vehicleDrawer" class="yov-dialog yov-vehicle-drawer" aria-labelledby="yov-vehicle-title" @close="restoreVehicleFocus()" @click.self="$refs.vehicleDrawer.close()">
<header class="yov-head"><h3 id="yov-vehicle-title">Vehicle details</h3><button type="button" class="yov-link yov-drawer-close" aria-label="Close vehicle details" @click="$refs.vehicleDrawer.close()" autofocus><x-ui.icon name="x" size="md"/></button></header>
<div class="yov-drawer-body">
<template x-if="vehicleInfo.image"><img class="yov-drawer-image" :src="vehicleInfo.image" :alt="vehicleTask?.vehicle || 'Vehicle'"></template>
<div x-show="!vehicleInfo.image" class="yov-drawer-placeholder">Vehicle image unavailable</div>
<h2 x-text="vehicleTask?.vehicle || 'Vehicle information'">Vehicle information</h2><small x-text="vehicleTask?.reference"></small>
<div class="yov-drawer-badges" x-show="vehicleTask"><span class="yov-semantic" :data-tone="vehicleTask ? tone(vehicleTask) : 'neutral'" x-text="vehicleTask?.status"></span><span class="yov-semantic" :data-tone="priorityTone(vehicleTask?.priority)" x-text="priorityLabel(vehicleTask?.priority)"></span></div>
<h3>Vehicle information</h3><dl class="yov-drawer-fields"><dt>Category</dt><dd x-text="vehicleInfo.category || 'Not available'"></dd><dt>Licence plate</dt><dd x-text="vehicleInfo.plate || 'Not available'"></dd><dt>Recorded location</dt><dd x-text="vehicleInfo.location || 'Not available'"></dd></dl>
<h3>Recorded inspection</h3><dl class="yov-drawer-fields"><dt>Odometer</dt><dd x-text="vehicleInfo.odometer ?? 'Not recorded'"></dd><dt>Fuel level</dt><dd x-text="vehicleInfo.fuel?.replaceAll('_',' ') || 'Not recorded'"></dd><dt>Condition</dt><dd x-text="vehicleInfo.condition || 'Not recorded'"></dd><dt>Damage records</dt><dd x-text="vehicleInfo.damageCount ?? 'Not recorded'"></dd></dl>
<h3>Current task</h3><dl class="yov-drawer-fields"><dt>Task</dt><dd x-text="vehicleTask?.type"></dd><dt>Due date</dt><dd x-text="formatDue(vehicleTask?.due)"></dd></dl>
<h3>Rental record</h3><dl class="yov-drawer-fields"><dt>Pickup date</dt><dd x-text="formatDue(vehicleInfo.pickup)"></dd><dt>Return date</dt><dd x-text="formatDue(vehicleInfo.return)"></dd></dl>
</div><footer class="yov-drawer-footer"><a class="ui-button ui-button--primary" :href="vehicleTask?.url" x-text="vehicleTask ? actionLabel(vehicleTask) : 'Open task'"></a><a class="ui-button ui-button--outline" x-show="vehicleInfo.history" :href="vehicleInfo.history">View vehicle history</a></footer>
</dialog>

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
