<style>
.yard-unified.yi-shell{height:100dvh;display:grid;grid-template-columns:240px minmax(0,1fr);grid-template-rows:auto minmax(0,1fr);overflow:hidden;background:var(--surface-muted);color:var(--foreground)}
.yard-unified.yi-shell[data-collapsed=true]{grid-template-columns:64px minmax(0,1fr)}
.yard-unified .yi-header{grid-column:1/-1;display:flex;align-items:center;gap:12px;min-height:64px;padding:8px 16px;background:var(--surface);border-bottom:1px solid var(--border);z-index:5;min-width:0}
.yard-unified .yi-brand{display:flex;align-items:center;gap:8px;white-space:nowrap;font-weight:700;color:var(--foreground);text-decoration:none}
.yard-unified .yi-brand .brand__mark{width:36px;height:36px;flex:none}
.yard-unified .yi-header-ref,.yard-unified .yi-save{font-size:12px;color:var(--foreground-muted)}
.yard-unified .yi-save{margin-inline-start:auto}.yard-unified .yi-save:empty{visibility:hidden}
.yard-unified .yi-save[data-state=saved]{color:var(--success)}.yard-unified .yi-save[data-state=error]{color:var(--error)}
.yard-unified .yi-icon-button,.yard-unified .yi-theme>summary,.yard-unified-account>summary{display:grid;place-items:center;width:44px;height:44px;flex:0 0 44px;border:1px solid var(--border);border-radius:10px;background:var(--surface);color:var(--foreground);cursor:pointer;list-style:none}
.yard-unified summary::-webkit-details-marker{display:none}.yard-unified .yi-theme,.yard-unified-account{position:relative;flex:none}.yard-unified .yi-theme-panel{position:absolute;right:0;top:calc(100% + 8px);background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:12px;min-width:220px;z-index:20;box-shadow:var(--shadow-md)}
.yard-unified .yi-sidebar{background:var(--surface);border-right:1px solid var(--border);padding:12px 8px;overflow:auto;min-width:0}.yard-unified .yi-sidebar nav,.yard-unified .yi-mobile-menu nav{display:grid;gap:6px}
.yard-unified .yi-sidebar nav>a,.yard-unified .yi-mobile-menu nav>a{display:flex;align-items:center;gap:12px;padding:8px 12px;min-height:44px;border-radius:8px;color:var(--foreground);text-decoration:none;font-weight:500}.yard-unified nav>a svg{flex:none}.yard-unified nav>a[aria-current]{background:var(--action);color:var(--on-action)}
.yard-unified[data-collapsed=true] .yi-sidebar nav>a{justify-content:center;padding-inline:4px}.yard-unified[data-collapsed=true] .yi-sidebar nav>a span{position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%)}
.yard-unified .yi-workspace{display:flex;flex-direction:column;min-height:0;min-width:0;overflow:hidden}.yard-unified .yi-scroll{flex:1 1 auto;min-height:0;min-width:0;overflow:auto;padding:16px 24px;scroll-padding:16px}.yard-unified .yi-footer{flex:none}.yard-unified [hidden]{display:none!important}
.yard-unified .yi-progress{min-width:0}.yard-unified .yi-progress:empty{display:none}.yard-unified-title{font-size:24px;line-height:1.3;margin:0 0 16px;font-weight:600}
.yard-unified .yi-mobile-menu{position:fixed;inset:env(safe-area-inset-top) auto env(safe-area-inset-bottom) env(safe-area-inset-left);margin:0;width:min(320px,calc(100vw - env(safe-area-inset-left) - env(safe-area-inset-right) - 16px));max-width:100%;height:auto;max-height:calc(100dvh - env(safe-area-inset-top) - env(safe-area-inset-bottom));box-sizing:border-box;border:0;background:var(--surface);color:var(--foreground);padding:16px;overflow-x:hidden;overflow-y:auto;overscroll-behavior:contain}.yard-unified .yi-mobile-menu::backdrop{background:rgb(17 24 39 / .55)}.yard-unified .yi-menu-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px}.yard-unified .yi-mobile-appearance{display:grid;gap:8px;margin-top:16px;padding-top:16px;border-top:1px solid var(--border)}.yard-unified .yi-mobile-appearance h3{font-size:var(--text-sm);margin:0;color:var(--foreground-muted)}.yard-unified .yi-mobile-appearance .theme-switcher{width:100%}.yard-unified .yi-mobile-actions{display:grid;gap:8px;margin-top:16px;padding-top:16px;border-top:1px solid var(--border)}.yard-unified .yi-mobile-actions>a{display:flex;align-items:center;min-height:44px;padding:8px 12px;color:var(--foreground);text-decoration:none}.yard-unified .yi-mobile-actions form{margin:0}.yard-unified .yi-mobile-actions .ui-button{width:100%;justify-content:flex-start}.yard-unified :focus-visible{outline:2px solid var(--focus);outline-offset:3px}.yard-unified .yr-sr{position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%)}
@media(max-width:1024px){.yard-unified.yi-shell,.yard-unified.yi-shell[data-collapsed=true]{grid-template-columns:minmax(0,1fr)}.yard-unified .yi-sidebar{display:none}.yard-unified .yi-header{display:flex;flex-wrap:wrap;gap:6px;padding:8px 12px}.yard-unified .yi-header-ref{display:none}.yard-unified .yi-progress:not(:empty){order:10;flex:0 0 100%}.yard-unified .yi-scroll{padding:12px 16px}.yard-unified .yi-save{font-size:11px}.yard-unified .yi-brand{font-size:14px}.yard-unified .yi-brand .brand__mark{width:28px;height:28px}}
@media(max-width:480px){.yard-unified .yi-header{gap:4px}.yard-unified .yi-icon-button,.yard-unified .yi-theme>summary,.yard-unified-account>summary{width:44px;height:44px;flex-basis:44px}.yard-unified .yi-save{order:9;flex-basis:100%;text-align:right}.yard-unified .yi-save:empty{display:none}.yard-unified .yi-scroll{padding:12px}.yard-unified-title{font-size:22px}}
/* Explicit grid placement prevents legacy inspection styles from auto-placing the header below the workspace. */
.yard-unified.yi-shell{grid-template-areas:"header header" "sidebar workspace";grid-template-rows:auto minmax(0,1fr);min-height:0}
.yard-unified.yi-shell > .yi-header{grid-area:header;grid-row:1;grid-column:1/-1;position:relative;inset:auto;order:0;min-height:64px;z-index:30}
.yard-unified.yi-shell > .yi-sidebar{grid-area:sidebar;grid-row:2;grid-column:1;position:relative;inset:auto;order:0;min-height:0}
.yard-unified.yi-shell > .yi-workspace{grid-area:workspace;grid-row:2;grid-column:2;position:relative;inset:auto;order:0;min-height:0;display:flex;flex-direction:column}
.yard-unified.yi-shell > .yi-workspace > .yi-scroll{flex:1 1 0%;min-height:0;overflow:auto}
.yard-unified.yi-shell > .yi-workspace > .yi-footer{position:relative;inset:auto;flex:0 0 auto}
@media(max-width:1024px){.yard-unified.yi-shell,.yard-unified.yi-shell[data-collapsed=true]{grid-template-areas:"header" "workspace";grid-template-columns:minmax(0,1fr)}.yard-unified.yi-shell > .yi-workspace{grid-column:1;grid-row:2}.yard-unified.yi-shell > .yi-sidebar{display:none}}
/* Shared Yard visual contract: use existing theme tokens, not page-local palettes. */
.yard-unified.yi-shell{width:100%;max-width:100%;min-width:0;font-family:var(--font-family-sans);font-size:var(--text-base)}
.yard-unified .yi-scroll{max-width:100%;container-type:inline-size}
.yard-unified .yard-unified-title{font-size:var(--text-2xl);font-weight:700}
.yard-unified .yi-scroll :is(.yov,.yop){min-width:0;max-width:100%;gap:16px}
.yard-unified .yi-scroll :is(.yov-card,.yov-kpi,.yop .panel,.yop .metric,.yop .vehicle){border-radius:var(--radius-lg);border-color:var(--border)}
.yard-unified .yi-scroll :is(.yov-card h3,.yop h2,.yop h3){font-size:1.125rem;font-weight:600;line-height:1.4}
.yard-unified .yi-scroll :is(.yov-vehicle-link,.detailing-workspace button.vehicle-link strong){font-size:1rem;font-weight:600;color:var(--action);text-decoration:underline;text-underline-offset:3px;line-height:1.4}
.yard-unified .yi-scroll :is(.yov-data th small,.yov-mobile-task-head small,.detailing-workspace .vehicle-copy small){font-size:.8125rem;font-weight:400;color:var(--foreground-muted);line-height:1.4;overflow-wrap:anywhere}
.yard-unified .yi-scroll :is(.yov-kpi .rp-stat strong,.yop .metric strong){font-size:1.5rem;font-weight:700;color:var(--foreground);font-variant-numeric:tabular-nums}
.yard-unified .yi-scroll :is(.yop .metric-label,.yov-kpi .rp-stat-label){font-size:.875rem;font-weight:500;color:var(--foreground-muted)}
.yard-unified .yop .metric-label svg{color:var(--tone,var(--foreground-muted));flex:none}
.yard-unified .yi-scroll :is(.yov-data thead,.detailing-workspace .queue-head){background:var(--surface-muted);font-size:.875rem;font-weight:600;color:var(--foreground-muted)}
.yard-unified .detailing-workspace .queue-head{padding:8px;border-radius:var(--radius-md)}
.yard-unified .yi-scroll :is(.yov-semantic,.yop .chip){font-size:.8125rem;font-weight:600;line-height:1.4;padding:4px 9px;border-radius:var(--radius-full)}
.yard-unified .yi-scroll :is(.yov-filters input,.yov-filters select,.yop .filters input,.yop .filters select){min-width:0;max-width:100%;min-height:44px;font-size:.875rem}
.yard-unified .yov-bar-row{grid-template-columns:minmax(0,125px) minmax(0,1fr) 28px}
.yard-unified .yov-tabs{min-width:0;flex-wrap:wrap}
@container (max-width:1050px){.yard-unified .yov .yov-charts{grid-template-columns:minmax(0,1fr)}.yard-unified .yov-kpis{grid-template-columns:repeat(2,minmax(0,1fr))}.yard-unified .detailing-workspace .detailing-metrics{grid-template-columns:repeat(3,minmax(0,1fr))}}
@container (max-width:850px){.yard-unified .detailing-workspace .queue-head,.yard-unified .detailing-workspace .queue-row{grid-template-columns:minmax(0,2fr) repeat(3,minmax(0,1fr)) minmax(100px,1fr)}.yard-unified .detailing-workspace .detail-action{font-size:.8125rem;padding:6px;overflow-wrap:anywhere}}
@media(min-width:768px){.yard-unified .detailing-workspace .queue-row{font-size:.875rem}}
@media(max-width:767px){.yard-unified .detailing-workspace .queue-row{grid-template-columns:minmax(0,1fr)}.yard-unified .detailing-workspace .queue-head{display:none}.yard-unified .yi-scroll :is(.yov-kpi .rp-stat strong,.yop .metric strong){font-size:1.25rem}.yard-unified .yi-scroll :is(.yov-vehicle-link,.detailing-workspace button.vehicle-link strong){font-size:.9375rem}}
@media(max-width:1024px){.yard-unified.yi-shell > .yi-sidebar{display:none}.yard-unified.yi-shell > .yi-workspace{grid-column:1;min-width:0}.yard-unified .yi-header{max-width:100%;min-width:0}.yard-unified .yi-brand{min-width:0;white-space:normal}.yard-unified .yi-scroll{padding:12px}}

/* Shared mobile topbar: match the Admin header, preserve inspection status rows. */
@media (max-width: 767px) {
  .yard-unified.yi-shell > .yi-header {gap:var(--spacing-2);padding:var(--spacing-2);min-width:0;}
  .yard-unified.yard-standard-mode > .yi-header {flex-wrap:nowrap;}
  .yard-unified.yi-shell > .yi-header > .yi-brand {flex:1 1 0%;min-width:0;white-space:nowrap;gap:var(--spacing-1);font-size:var(--text-sm);}
  .yard-unified .yi-brand > span:nth-child(2) {min-width:0;overflow:hidden;text-overflow:ellipsis;}
  .yard-unified .yi-brand .workspace-role {display:none;}
  .yard-unified.yi-shell > .yi-header > :is(.yi-icon-button,.yi-theme,.yard-unified-account) {flex:none;margin:0;}
  .yard-unified.yi-shell > .yi-header > :is(.yi-progress,.yi-save):empty {display:none;}
  .yard-unified.yard-task-mode > .yi-header > .yi-save:not(:empty) {order:9;flex:0 0 100%;text-align:end;margin:0;}
}
</style>
