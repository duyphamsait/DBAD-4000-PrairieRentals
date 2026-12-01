<style>
.yov{display:grid;gap:var(--spacing-3,12px);min-width:0;color:var(--foreground)}.yov h2,.yov h3,.yov p{margin:0}.yov h2{font-size:var(--text-xl)}.yov h3{font-size:var(--text-base);font-weight:650}.yov p,.yov small{color:var(--foreground-muted);font-size:var(--text-sm)}.yov-head{display:flex;align-items:center;justify-content:space-between;gap:var(--spacing-2,8px);flex-wrap:wrap}.yov-kpis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:var(--spacing-3,12px)}.yov-card,.yov-kpi{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:var(--spacing-3,12px);min-width:0}.yov-card{display:grid;gap:var(--spacing-2,8px);align-content:start}.yov-kpi{display:grid;text-align:left;gap:4px;color:inherit;font:inherit;cursor:pointer}.yov-kpi strong{font-size:var(--text-2xl);color:var(--action);line-height:1.1}.yov-kpi[aria-pressed=true]{border-color:var(--action);box-shadow:inset 0 0 0 1px var(--action)}.yov-charts{display:grid;grid-template-columns:1fr 1fr;gap:var(--spacing-3,12px)}.yov-bar-row{display:grid;grid-template-columns:125px 1fr 28px;gap:8px;align-items:center;font-size:var(--text-sm)}.yov-track{height:12px;background:var(--surface-muted);border-radius:var(--radius-sm);overflow:hidden}.yov-track span{display:block;height:100%;background:var(--action)}.yov-warning{color:var(--warning)!important}.yov-danger{color:var(--error)!important}.yov-link,.yov-tabs button{border:0;background:none;color:var(--action);font:inherit;cursor:pointer;padding:6px;text-decoration:none;min-height:32px}.yov-primary{background:var(--action);color:var(--on-action);border:1px solid var(--action);border-radius:var(--radius-md);padding:8px 12px;font:inherit;font-weight:600;cursor:pointer;min-height:36px}.yov button:disabled{opacity:.55;cursor:not-allowed}.yov :is(button,a,input,select):focus-visible{outline:2px solid var(--action);outline-offset:2px}.yov-tabs{display:flex;flex-wrap:wrap;gap:8px;border-bottom:1px solid var(--border)}.yov-tabs button{color:var(--foreground-muted);border-bottom:2px solid transparent}.yov-tabs button[aria-pressed=true]{color:var(--action);border-color:var(--action);font-weight:600}.yov-filters{display:flex;align-items:end;gap:8px;flex-wrap:wrap}.yov-filters label{display:grid;gap:3px;flex:1;min-width:100px;font-size:var(--text-xs)}.yov input:not([type=checkbox]),.yov select{min-width:0;width:100%;background:var(--surface);color:var(--foreground);border:1px solid var(--border);border-radius:var(--radius-md);padding:6px 8px;min-height:36px;font:inherit}.yov input[type=checkbox]{width:18px;height:18px;accent-color:var(--action)}.yov-bulk,.yov-undo{display:flex;align-items:center;gap:8px;flex-wrap:wrap;background:var(--surface-muted);border-radius:var(--radius-md);padding:8px}.yov-bulk>div,.yov-undo>div{flex:1}.yov-bulk small{display:block}.yov-bulk select{width:auto}.yov-data{width:100%;border-collapse:collapse;text-align:left;font-size:var(--text-sm)}.yov-data th,.yov-data td{padding:6px 8px;border-bottom:1px solid var(--border);vertical-align:middle}.yov-data thead{background:var(--surface-muted)}.yov-data small{display:block}.yov-table-wrap{overflow:auto;max-width:100%}.yov-toggle,.yov-review{display:flex;align-items:center;gap:8px;font-size:var(--text-sm)}.yov-dialog{background:var(--surface);color:var(--foreground);border:1px solid var(--border);border-radius:var(--radius-lg);padding:var(--spacing-4,16px);width:min(560px,92vw);max-height:85vh;overflow:auto;margin:auto}.yov-dialog::backdrop{background:color-mix(in srgb,var(--foreground) 45%,transparent)}.yov-dialog .yov-review{padding:8px 0}.yov [x-cloak]{display:none!important}@media(max-width:1100px){.yov-kpis{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:760px){.yov-charts{grid-template-columns:1fr}.yov-filters label{min-width:45%}.yov-data{min-width:620px}.yov :is(button,input:not([type=checkbox]),select){min-height:44px}.yov-primary{width:100%}}

/* Shared Client Portal summary card and semantic tokens; no palette overrides. */
.yov .yov-kpi{display:grid;grid-template-rows:1fr auto;padding:0;gap:0;overflow:hidden;text-align:left;min-width:0;background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg)}
.yov .yov-kpi .rp-stat{padding:var(--spacing-3);border:0;box-shadow:none;background:transparent;gap:var(--spacing-2)}
.yov .yov-kpi .rp-stat strong{color:var(--rp-tone);font-size:var(--text-2xl);font-variant-numeric:tabular-nums}
.yov .yov-kpi .rp-stat-label{gap:var(--spacing-2);overflow-wrap:anywhere}
.yov .yov-kpi .ov-stat-action{padding:0 var(--spacing-3) var(--spacing-2)}
.yov .yov-kpi[aria-pressed=true]{border-color:var(--action);box-shadow:inset 0 0 0 1px var(--action)}
.yov .yov-card{background:var(--surface);box-shadow:none;padding:var(--spacing-3)}
.yov .yov-head h2{font-size:var(--text-base);font-weight:var(--font-weight-semibold)}
.yov-inline{display:flex;align-items:center;gap:var(--spacing-2)}
.yov-ai>div{display:grid;gap:var(--spacing-2)}
.yov-ai-actions{margin-top:var(--spacing-2);justify-content:flex-start}
.yov-status{display:inline-flex;align-items:center;gap:var(--spacing-1);white-space:normal}
.yov-row-action{display:inline-flex;align-items:center;min-height:var(--dimension-36);font-weight:var(--font-weight-semibold)}
.yov .yov-data th,.yov .yov-data td{padding:var(--spacing-1) var(--spacing-2)}
.yov .yov-data thead{background:var(--surface-muted)}
.yov .yov-bulk{padding:var(--spacing-2)}
.yov .yov-undo{border:1px solid var(--success);background:var(--surface-raised)}
.yov .yov-undo strong{color:var(--success)}
.yov .yov-link{font-size:var(--text-sm);font-weight:var(--font-weight-semibold)}
@media(min-width:1101px) and (max-height:900px){.yov{gap:var(--spacing-2)}.yov .yov-card{padding:var(--spacing-2)}.yov .yov-bar-row{line-height:1.3}.yov .yov-queue{gap:var(--spacing-1)}}
@media(max-width:760px){.yov .yov-kpi .rp-stat-icon{flex-basis:32px;height:32px}.yov .yov-kpi .rp-stat{flex-wrap:wrap}.yov .yov-row-action{min-height:44px}}
/* Category aliases: separate from status semantics; reuse existing theme values. */
.yov{--yard-category-pickup:var(--info);--yard-category-return:var(--warning);--yard-category-detailing:var(--action);--yard-category-reinspection:var(--foreground-muted)}
.yov .yov-category-0 .rp-stat{--rp-tone:var(--yard-category-pickup)}
.yov .yov-category-1 .rp-stat{--rp-tone:var(--yard-category-return)}
.yov .yov-category-2 .rp-stat{--rp-tone:var(--yard-category-detailing)}
.yov .yov-category-3 .rp-stat{--rp-tone:var(--yard-category-reinspection)}
.yov .yov-kpi .rp-stat-icon{color:var(--rp-tone);background:color-mix(in srgb,var(--rp-tone) 10%,var(--surface))}
.yov .yov-kpi .rp-stat strong{color:var(--foreground)}
.yov .yov-status.ui-badge--neutral{color:var(--foreground-muted);background:var(--surface-muted)}
.yov-dialog .yov-head{margin-top:var(--spacing-3)}

.yov .yov-ai-actions{display:flex;flex-wrap:wrap;gap:8px;align-items:center;justify-content:flex-start}.yov .ui-button{min-height:44px;padding-inline:16px}.yov .yov-switch{appearance:none;width:44px;height:24px;border-radius:24px;background:var(--foreground-muted);position:relative;cursor:pointer;margin:0;flex:none}.yov .yov-switch:checked{background:var(--action)}.yov-switch::after{content:"";position:absolute;width:18px;height:18px;top:3px;left:3px;border-radius:50%;background:var(--on-action)}.yov-switch:checked::after{left:23px}.yov-confidence,.yov-review-warning{color:var(--warning);background:color-mix(in srgb,var(--warning) 9%,var(--surface));border-radius:var(--radius-md);padding:8px}.yov-basis{display:grid;grid-template-columns:1fr 1fr;gap:8px;background:var(--surface-muted);padding:8px;border-radius:var(--radius-md);font-size:var(--text-sm)}.yov-basis strong{display:block;color:var(--foreground)}.yov-review-dialog{width:min(900px,94vw);padding:24px}.yov-review-dialog[open]{display:flex;flex-direction:column;gap:16px}.yov-review-dialog .yov-head{margin:0}.yov-review-toolbar{display:flex;align-items:center;justify-content:space-between;background:var(--surface-muted);padding:8px 12px;border-radius:var(--radius-md)}.yov-review-list{overflow:auto;min-height:0}.yov-review-item{display:grid;grid-template-columns:1.1fr .85fr 1.4fr;gap:16px;padding:12px 4px;border-bottom:1px solid var(--border);font-size:var(--text-sm);align-items:start}.yov-review-item>div,.yov-review-item label span{display:grid;gap:4px}.yov-review-item .yov-review{align-items:flex-start}.yov-review-item input{flex:none}.yov-review-footer{border-top:1px solid var(--border);padding-top:12px}.yov-toast{position:fixed;top:88px;right:24px;z-index:80;width:min(360px,calc(100vw - 32px));background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:16px;box-shadow:0 8px 28px #0002;display:grid;gap:10px}.yov-toast strong{color:var(--success)}.yov .yov-undo{border:0;background:var(--surface-muted)}.yov .yov-data input[type=checkbox],.yov-review input[type=checkbox]{width:20px;height:20px;cursor:pointer}.yov-review{min-height:44px}.yov-review-warning p{margin-top:4px}.yov-review-item small{display:block}.yov .yov-bulk select{min-height:44px}.yov .yov-bulk button{min-height:44px}
@media(max-width:760px){.yov-review-dialog{padding:16px}.yov-review-item{grid-template-columns:1fr;gap:8px}.yov-toast{right:16px;top:72px}.yov-review-footer .yov-ai-actions{width:100%}.yov-review-footer .ui-button{flex:1}.yov-basis{grid-template-columns:1fr 1fr}}

.yov .yov-toast{width:min(350px,calc(100vw - 32px));padding:12px 16px;gap:4px;font-size:var(--text-sm);box-sizing:border-box}.yov-toast .yov-head{flex-wrap:nowrap}.yov-toast .yov-link{min-height:32px;padding:4px}.yov-time-track{height:4px;background:var(--surface-muted);border-radius:var(--radius-full);overflow:hidden}.yov-time-track span{display:block;height:100%;background:var(--action)}
.yov .yov-toggle input.yov-switch[type=checkbox]{appearance:none;width:44px;height:24px;min-width:44px;min-height:24px;flex:0 0 44px;padding:0;display:block;box-sizing:border-box;border:0;background-image:none}.yov .yov-toggle{white-space:nowrap}.yov .yov-switch::after{transform:none;margin:0}
.yov-review-dialog[open]{overflow:hidden;max-height:calc(100dvh - 32px);box-sizing:border-box}.yov-review-dialog>header,.yov-review-warning,.yov-review-toolbar,.yov-review-footer{flex-shrink:0}.yov-review-form{display:flex;flex-direction:column;min-height:0;flex:1;gap:12px;overflow:hidden}.yov-review-list{flex:1;overflow:auto;min-height:0;overscroll-behavior:contain}.yov-review-item{grid-template-columns:minmax(0,1.2fr) minmax(0,1.2fr) minmax(110px,.65fr);align-items:start}.yov-review-item .yov-review{padding:0}.yov-priority-field{display:grid;gap:4px}.yov-review-footer small{display:block}.yov-semantic{--badge-tone:var(--foreground-muted);display:inline-flex;align-items:center;gap:5px;border-radius:var(--radius-full);padding:4px 9px;color:var(--badge-tone);background:color-mix(in srgb,var(--badge-tone) 10%,var(--surface));font-size:var(--text-xs);font-weight:600;line-height:1.4;width:fit-content}.yov-semantic[data-tone=error]{--badge-tone:var(--error)}.yov-semantic[data-tone=warning]{--badge-tone:var(--warning)}.yov-semantic[data-tone=info]{--badge-tone:var(--info)}.yov-semantic[data-tone=success]{--badge-tone:var(--success)}
@media(max-width:760px){.yov-review-item{grid-template-columns:1fr}.yov-review-dialog[open]{overflow:auto}.yov-review-form{overflow:visible;flex:none}.yov-review-list{overflow:visible;flex:none}.yov .yov-toast{top:72px}}
/* Compact overview panels and theme-aware floating feedback. */
.yov .yov-charts{grid-template-columns:repeat(2,minmax(0,1fr));align-items:stretch}
.yov .yov-charts>.yov-card{align-self:stretch;align-content:start;padding:var(--spacing-3,12px)}
.yov .yov-charts>.yov-ai{display:flex;flex-direction:column;gap:var(--spacing-2,8px)}
.yov .yov-ai-content{flex:1;display:flex;flex-direction:column;gap:var(--spacing-2,8px)}
.yov .yov-ai-content .yov-ai-actions{margin-top:auto;padding-top:var(--spacing-2,8px)}
.yov .yov-toast{top:calc(env(safe-area-inset-top,0px) + 12px);right:calc(env(safe-area-inset-right,0px) + 16px);width:min(340px,calc(100vw - 32px));padding:10px 12px;gap:4px;background:var(--surface);background:color-mix(in srgb,var(--surface) 96%,transparent);-webkit-backdrop-filter:blur(14px);backdrop-filter:blur(14px);box-shadow:0 4px 16px #0002;line-height:1.4}
.yov .yov-toast .yov-head{gap:8px}
.yov .yov-toast .yov-link{min-height:44px;padding:4px 8px;flex-shrink:0}
.yov .yov-toast small{overflow-wrap:anywhere}
@media(max-width:760px){.yov .yov-charts{grid-template-columns:minmax(0,1fr)}.yov .yov-toast{top:calc(env(safe-area-inset-top,0px) + 8px);right:12px;width:min(340px,calc(100vw - 24px))}}
.yov-priority-field select[aria-invalid="true"]{border-color:var(--warning);outline:1px solid var(--warning)}
/* Stable review layout: hidden form payloads never participate in flex layout. */
.yov-review-form > [hidden]{display:none!important}
.yov-review-dialog[open]{height:min(720px,calc(100dvh - 32px));max-height:calc(100dvh - 32px);overflow:hidden}
.yov-review-form{flex:1 1 0;min-height:0;overflow:hidden}
.yov-review-list{flex:1 1 0;min-height:0;overflow:auto;scrollbar-gutter:stable}
.yov-review-footer{flex:0 0 auto;min-height:72px;align-items:center}
.yov-review-footer>div:first-child{flex:1;min-width:0}
.yov-validation-hidden{visibility:hidden}
.yov-review-item .yov-review>span{min-width:0;display:grid;gap:4px}
.yov-vehicle-link{color:var(--action);font:inherit;font-weight:600;text-align:left;text-decoration:underline;text-underline-offset:3px;background:none;border:0;padding:0;cursor:pointer;overflow-wrap:anywhere}
.yov-vehicle-link:focus-visible{outline:2px solid var(--action);outline-offset:3px}
.yov-vehicle-drawer[open]{position:fixed;inset:0 0 0 auto;margin:0;width:min(460px,100vw);height:100dvh;max-height:100dvh;box-sizing:border-box;border-radius:var(--radius-lg) 0 0 var(--radius-lg);display:flex;flex-direction:column;gap:16px;overflow:hidden;padding:16px}
.yov-vehicle-drawer>.yov-head{margin:0;flex:none}.yov-drawer-body{flex:1;min-height:0;overflow:auto;display:grid;align-content:start;gap:12px}.yov-drawer-image{width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:var(--radius-md)}.yov-drawer-placeholder{padding:24px;background:var(--surface-muted);border-radius:var(--radius-md);text-align:center}.yov-drawer-badges{display:flex;gap:8px;flex-wrap:wrap}.yov-drawer-fields{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin:0;padding-bottom:12px;border-bottom:1px solid var(--border);font-size:var(--text-sm)}.yov-drawer-fields dt{color:var(--foreground-muted)}.yov-drawer-fields dd{margin:0;text-align:right;overflow-wrap:anywhere}.yov-drawer-footer{display:grid;gap:8px;flex:none}.yov-drawer-footer a{justify-content:center}
@media(max-width:760px),(max-height:520px){.yov-review-dialog[open]{height:auto;overflow:auto}.yov-review-form,.yov-review-list{flex:none;overflow:visible}.yov-review-footer{min-height:96px}.yov-vehicle-drawer[open]{border-radius:0}}
/* Responsive review: stable selection, semantic tokens, compact task cards. */

.yov-task-type{display:inline-flex;align-items:center;gap:6px;color:var(--foreground);font-weight:500}
.yov-review-item .yov-review-identity{display:grid;grid-template-columns:44px minmax(0,1fr);gap:4px;align-items:start}
.yov-check-target{display:flex!important;align-items:center;justify-content:center;width:44px;height:44px;cursor:pointer}
.yov-review-close{display:grid;place-items:center;width:44px;height:44px;min-height:44px;border-radius:var(--radius-md);flex:none}
.yov-review-close:focus-visible{outline-offset:2px}
.yov-review-item:has(input[type=checkbox]:checked){background:color-mix(in srgb,var(--action) 4%,var(--surface))}
.yov-review-item .yov-review-identity>span{padding-top:8px}
@media(max-width:760px){
.yov .yov-ai-content .yov-ai-actions{display:grid;grid-template-columns:minmax(0,1.6fr) minmax(0,1fr);width:100%;gap:8px}
.yov .yov-ai-content .yov-ai-actions .ui-button{width:100%;min-width:0;padding-inline:8px;white-space:normal;justify-content:center;text-align:center}
.yov-review-dialog[open]{width:calc(100vw - 24px);height:calc(100dvh - 24px);max-height:calc(100dvh - 24px);padding:12px;gap:10px;overflow:hidden}
.yov-review-dialog>.yov-head{flex-wrap:nowrap;align-items:start}
.yov-review-warning{padding:8px}.yov-review-warning p{font-size:var(--text-xs)}
.yov-review-toolbar{padding:4px 8px;gap:8px}.yov-review-toolbar .yov-review{min-width:0}
.yov-review-form{flex:1 1 0;min-height:0;overflow:hidden;gap:8px}
.yov-review-list{flex:1 1 0;min-height:0;overflow:auto;display:grid;align-content:start;gap:12px;padding:2px;scrollbar-gutter:auto}
.yov-review-item{grid-template-columns:minmax(0,1fr);gap:8px;padding:10px;border:1px solid var(--border);border-radius:var(--radius-md)}
.yov-review-item:has(input[type=checkbox]:checked){border-color:var(--action)}
.yov-review-item .yov-review-identity{min-height:44px;grid-template-columns:36px minmax(0,1fr);gap:4px}
.yov-review-item .yov-check-target{width:36px;height:44px}
.yov-review-item .yov-review-identity>span{padding-top:4px;gap:3px}
.yov-review-context{padding-left:40px;gap:4px!important}.yov-review-context .text-link{min-height:44px;display:flex;align-items:center;width:fit-content}
.yov-priority-field{border-top:1px solid var(--border);padding-top:8px;grid-template-columns:minmax(0,1fr) minmax(0,1.3fr);align-items:center;gap:4px 8px}
.yov-priority-field select{min-height:44px}.yov-priority-field>small:last-child{grid-column:1/-1}
.yov-review-footer{min-height:0;gap:4px;padding-top:8px}.yov-review-footer>div:first-child{flex-basis:100%;min-height:40px}
.yov-review-footer .yov-ai-actions{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.7fr);width:100%;gap:8px}.yov-review-footer .ui-button{min-width:0;padding-inline:8px;white-space:normal;text-align:center;justify-content:center}
}
@media(max-width:340px){.yov .yov-ai-content .yov-ai-actions,.yov-review-footer .yov-ai-actions{grid-template-columns:1fr}.yov-priority-field{grid-template-columns:1fr}}
@media(max-height:520px){.yov-review-dialog[open]{height:auto;overflow:auto}.yov-review-form,.yov-review-list{flex:none;overflow:visible}}
/* Shared categorical mapping; semantic tokens retain their existing meaning. */
.yov{--task-pickup:var(--info);--task-return:var(--warning);--task-detailing:var(--success);--task-reinspection:#7545a6}
.yov-category-0,.yov-task-type[data-task="Pickup"]{--task-tone:var(--task-pickup)}
.yov-category-1,.yov-task-type[data-task="Return / inspection"]{--task-tone:var(--task-return)}
.yov-category-2,.yov-task-type[data-task="Detailing"]{--task-tone:var(--task-detailing)}
.yov-category-3,.yov-task-type[data-task="Reinspection"]{--task-tone:var(--task-reinspection)}
.yov .yov-kpi .rp-stat{--rp-tone:var(--task-tone)}
.yov .yov-track span{background:var(--task-tone)}
.yov .yov-task-type{color:var(--task-tone);font-weight:600}
.yov-task-type svg,.yov-semantic svg{width:16px;height:16px;flex:none}
.yov-task-type svg[x-cloak],.yov-semantic svg[x-cloak]{display:none!important}
[data-theme="dark"] .yov,.dark .yov{--task-reinspection:#c4a5f4}
.yov .yov-toast{top:12px;right:16px;width:min(320px,calc(100vw - 32px));padding:10px 12px;gap:2px}
@media(max-width:760px){.yov .yov-toast{top:auto;bottom:calc(12px + env(safe-area-inset-bottom,0px));left:12px;right:12px;width:auto;max-width:420px;margin-inline:auto;z-index:100;padding:8px 12px;gap:2px}.yov .yov-toast .yov-link{min-height:44px}.yov .yov-toast .yov-head{flex-wrap:nowrap}}
.yov-sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip-path:inset(50%);white-space:nowrap;border:0}

/* Responsive work queue: shared Alpine state, separate semantic presentations. */
.yov-mobile-queue{display:none}
@media(max-width:1023px){
.yov .yov-desktop-queue{display:none}
.yov .yov-mobile-queue{display:grid;gap:var(--spacing-3,12px);min-width:0}
.yov .yov-bulk{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:8px;padding:12px;align-items:center}
.yov .yov-bulk-summary{min-width:0;grid-column:1;overflow-wrap:normal}
.yov .yov-bulk-clear{grid-column:2;grid-row:1}
.yov .yov-bulk select,.yov .yov-bulk button[type=submit]{grid-column:1/-1;width:100%;min-width:0}
.yov .yov-mobile-select label{display:flex;align-items:center;gap:10px;min-height:44px;font-size:var(--text-sm)}
.yov .yov-mobile-task{display:grid;gap:12px;padding:12px;border:1px solid var(--border);border-radius:var(--radius-lg);background:var(--surface);min-width:0}
.yov .yov-mobile-task.is-selected{border-color:var(--action);box-shadow:inset 0 0 0 1px var(--action)}
.yov .yov-mobile-task-head{display:grid;grid-template-columns:44px minmax(0,1fr);align-items:start;gap:4px}
.yov .yov-mobile-check{display:flex;align-items:center;justify-content:center;min-height:44px;cursor:pointer}
.yov .yov-mobile-task-head .yov-vehicle-link{display:block;text-align:left;min-height:44px;white-space:normal;overflow-wrap:anywhere;padding:0}
.yov .yov-mobile-task-head small{display:block;overflow-wrap:anywhere}
.yov .yov-mobile-meta{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin:0;padding-top:12px;border-top:1px solid var(--border)}
.yov .yov-mobile-meta dt{font-size:var(--text-sm);color:var(--foreground-muted);margin-bottom:4px}
.yov .yov-mobile-meta dd{margin:0;min-width:0;font-size:var(--text-sm)}
.yov .yov-mobile-status{grid-column:1/-1}
.yov .yov-mobile-meta .yov-semantic{white-space:normal;max-width:100%;overflow-wrap:anywhere}
.yov .yov-mobile-action{display:flex;align-items:center;justify-content:center;text-align:center;width:100%;min-height:44px;white-space:normal;box-sizing:border-box}
.yov .yov-mobile-task .yov-task-type{display:flex;align-items:center;gap:6px}
}
@media(max-width:760px){.yov .yov-dialog .yov-data{min-width:0;width:100%}.yov .yov-filters{display:grid;grid-template-columns:repeat(2,minmax(0,1fr))}.yov .yov-filters label{min-width:0}.yov .yov-filters label:first-child{grid-column:1/-1}.yov .yov-tabs button{min-height:44px}}
@media(max-width:340px){.yov .yov-mobile-meta{grid-template-columns:1fr}.yov .yov-filters{grid-template-columns:1fr}}
/* Compact mobile overview: retain the layout H1 and remove redundant greeting. */
@media(max-width:1024px){
.staff-shell:has(.yov.overview-v2) .workspace-main-content{padding-block-start:var(--spacing-4,16px);gap:var(--spacing-4,16px)}
.staff-shell:has(.yov.overview-v2) .staff-shell__heading{margin-block-end:0;min-height:64px;padding-block:8px}
.staff-shell:has(.yov.overview-v2) .yard-mobile-title{margin:0;gap:var(--spacing-1,4px)}
.staff-shell:has(.yov.overview-v2) .yard-mobile-title h1{margin:0;line-height:1.25}
.staff-shell:has(.yov.overview-v2) .yard-mobile-title p{display:none}
.yov .yov-intro h2{display:none}
.yov .yov-intro p{line-height:1.5}
.staff-shell:has(.yov.overview-v2) .workspace-main-content{row-gap:var(--spacing-1,4px)}
.yov.overview-v2{gap:var(--spacing-4,16px)}
}

.yov .yov-semantic[data-tone=review]{--badge-tone:var(--task-reinspection)}
</style>
