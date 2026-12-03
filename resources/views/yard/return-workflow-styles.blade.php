<style>
.yr-flow{display:grid;gap:16px;max-width:1440px;margin:auto;color:var(--foreground);min-width:0}.yr-top,.yr-heading{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}.yr-ref,.yr-muted,.yr-step-caption,.yr-details dt,.yr-metrics span{color:var(--foreground-muted);font-size:var(--text-sm)}.yr-title{font-size:var(--text-3xl);margin:0;line-height:1.15}.yr-steps{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:8px;list-style:none;padding:0;margin:0}.yr-steps li{display:flex;align-items:center;gap:8px;padding:10px 0;border-bottom:3px solid var(--border);font-size:var(--text-sm);color:var(--foreground-muted)}.yr-steps li.is-current{border-color:var(--action);color:var(--foreground);font-weight:600}.yr-steps li.is-done{border-color:var(--success);color:var(--success)}.yr-step-number{display:grid;place-items:center;width:28px;height:28px;border-radius:50%;background:var(--surface-muted);flex:none}.is-current .yr-step-number{background:var(--action);color:var(--on-action)}.yr-badge{display:inline-flex;align-items:center;gap:6px;padding:5px 10px;border-radius:999px;background:color-mix(in srgb,currentColor 9%,var(--surface));font-size:var(--text-sm);font-weight:600}.yr-warning{color:var(--warning)}.yr-info{color:var(--info)}.yr-success{color:var(--success)}.yr-error{color:var(--error)}.yr-split{display:grid;grid-template-columns:minmax(0,1.75fr) minmax(0,1fr);gap:16px;align-items:start}.yr-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:24px;display:grid;gap:16px;min-width:0}.yr-card h3,.yr-card p{margin:0}.yr-card h3{font-size:var(--text-xl)}.yr-hero,.yr-context-image,.yr-review-image,.yr-mobile-vehicle{min-width:0;overflow:hidden;border-radius:var(--radius-md)}.yr-flow .vehicle-image{margin:0;width:100%;max-width:none;height:auto;min-height:0;aspect-ratio:16/9;display:block;position:relative;overflow:hidden}.yr-flow .vehicle-image img,.yr-review-image>img{width:100%;height:100%;object-fit:cover;display:block}.yr-review-image>img{aspect-ratio:4/3}.yr-metrics{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.yr-metrics>div{background:var(--surface-muted);border-radius:var(--radius-md);padding:12px;display:grid;gap:4px;overflow-wrap:anywhere}.yr-metrics strong{font-size:var(--text-lg)}.yr-details{display:grid;gap:5px;margin:0}.yr-details dd{margin:0 0 8px;overflow-wrap:anywhere}.yr-actions{display:flex;justify-content:flex-end;gap:12px;flex-wrap:wrap;padding-top:12px;border-top:1px solid var(--border);margin-top:8px}.yr-actions>.ui-button:first-child:not(:only-child){margin-right:auto}.yr-actions .ui-button{min-height:48px}.yr-flow form{display:grid;gap:12px;min-width:0}.yr-input{width:100%;min-width:0;min-height:48px;border:1px solid var(--component-field-border);border-radius:var(--radius-md);background:var(--surface);color:var(--foreground);padding:10px 12px;font:inherit;box-sizing:border-box}.yr-fieldset{border:0;margin:0;padding:0;min-width:0;display:grid;gap:8px}.yr-fieldset legend,.yr-label{font-weight:600;margin-bottom:5px}.yr-fuel{display:grid;grid-template-columns:repeat(8,minmax(0,1fr));gap:5px}.yr-fuel span{height:12px;border-radius:4px;background:var(--border)}.yr-fuel span.filled{background:var(--success)}.yr-choices{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.yr-choice{display:grid;gap:8px;padding:16px;border:1px solid var(--border);border-radius:var(--radius-md);cursor:pointer;min-width:0}.yr-choice:has(input:checked){border-color:currentColor;background:color-mix(in srgb,currentColor 9%,var(--surface))}.yr-choice span{font-size:var(--text-sm);color:var(--foreground-muted)}.yr-choice input{width:20px;height:20px;accent-color:var(--action)}.yr-checks{border:1px solid var(--border);padding:12px;border-radius:var(--radius-md)}.yr-checks summary{cursor:pointer;font-weight:600;min-height:32px}.yr-check-row{display:grid;grid-template-columns:minmax(0,1fr) minmax(100px,150px);align-items:center;gap:8px;margin-top:8px}.yr-damage{display:grid;gap:12px}.yr-damage[hidden]{display:none}.yr-upload{display:grid;justify-items:center;gap:5px;padding:16px;border:1px dashed var(--component-field-border);border-radius:var(--radius-md);cursor:pointer}.yr-upload span{font-size:var(--text-sm);color:var(--foreground-muted)}.yr-review-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.6fr);gap:24px;align-items:start}.yr-review-grid>div:last-child{display:grid;gap:12px;min-width:0}.yr-note{padding:12px;background:var(--surface-muted);border-radius:var(--radius-md);overflow-wrap:anywhere}.yr-photos{display:grid;grid-template-columns:repeat(auto-fit,minmax(90px,1fr));gap:8px}.yr-photos:empty{display:none}.yr-photos img{width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:var(--radius-md)}.yr-submitting{text-align:center;display:grid;justify-items:center;gap:16px;padding:32px 0}.yr-spinner{width:64px;height:64px;border:5px solid var(--border);border-top-color:var(--action);border-radius:50%;animation:yr-spin 1s linear infinite}@keyframes yr-spin{to{transform:rotate(360deg)}}.yr-sr{position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%)}.yr-mobile-vehicle{display:none}.yr-flow :focus-visible{outline:2px solid var(--focus);outline-offset:3px}.yr-flow .ui-button:disabled{opacity:.65;cursor:wait}
@media(max-width:1024px){.yr-split,.yr-review-grid{grid-template-columns:minmax(0,1fr)}.yr-context-image{display:none}.yr-mobile-vehicle{display:block}.yr-context{padding:16px}.yr-card{padding:16px}.yr-steps li{flex-direction:column;gap:4px;font-size:12px;text-align:center}.yr-title{font-size:24px}.yr-actions{display:grid;grid-template-columns:auto minmax(0,1fr)}.yr-actions>.ui-button:first-child:not(:only-child){margin:0}.yr-actions>.ui-button:only-child{grid-column:1/-1}.yr-actions .ui-button{white-space:normal;text-align:center}.yr-flow .yr-hero .vehicle-image,.yr-flow .yr-mobile-vehicle .vehicle-image{aspect-ratio:16/8}.yr-context{order:2}.yr-flow .yr-steps{gap:4px}}
@media(max-width:370px){.yr-card{padding:12px}.yr-choices{gap:8px}.yr-choice{padding:10px}.yr-step-number{width:24px;height:24px}.yr-steps li{font-size:11px}}@media(prefers-reduced-motion:reduce){.yr-spinner{animation:none}}
.yr-flow [hidden]{display:none!important}.yg-stage,.yg-damage-fields,.yg-summary{display:grid;gap:12px;min-width:0}.yg-stage h3:focus{outline:none}.yg-stage h3{font-size:var(--text-xl);margin:0}.yg-progress{display:grid;gap:8px;padding:12px;background:var(--surface-muted);border-radius:var(--radius-md)}.yg-progress-head{display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap}.yg-progress-head>span{color:var(--foreground-muted);font-size:var(--text-sm)}.yg-segments{list-style:none;display:grid;grid-template-columns:repeat(5,minmax(0,1fr));padding:0;margin:0;gap:6px}.yg-segments li{height:6px;border-radius:8px;background:var(--border)}.yg-segments li.is-done{background:var(--success)}.yg-segments li.is-current{background:var(--info)}.yg-guide{margin:0;overflow:hidden;border:1px solid var(--border);border-radius:var(--radius-md);background:var(--surface-muted)}.yg-guide img{display:block;width:100%;height:auto;max-height:280px;object-fit:contain;background:#edf2f6}.yg-guide figcaption{padding:10px 12px;display:grid;gap:4px}.yg-guide figcaption span{color:var(--foreground-muted);font-size:var(--text-sm)}.yg-damage-fields{padding:12px;border:1px solid var(--border);border-radius:var(--radius-md)}.yg-damage-fields label{font-weight:600}.yg-validation{padding:12px;color:var(--error);border:1px solid var(--error);border-radius:var(--radius-md);overflow-wrap:anywhere}.yg-summary-row{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;border-bottom:1px solid var(--border);padding:10px 0}.yg-summary-row p{margin:4px 0 0}.yg-file{max-width:100%;font-size:var(--text-sm)}.yg-actions{position:static}.yg-actions>button,.yg-actions>a{min-height:48px}.yg-stage .yr-choice{min-height:110px}.yg-stage .yr-choice:focus-within{outline:2px solid var(--focus);outline-offset:2px}.yg-stage .yr-choice>input{margin:0}.yg-stage .yr-choice>strong{color:inherit}.yg-stage .yr-upload{min-height:84px}.yg-stage .yr-upload:focus-within{outline:2px solid var(--focus)}
@media(max-width:1024px){.yg-guide img{max-height:210px}.yg-stage{gap:10px}.yg-actions{display:grid;grid-template-columns:auto minmax(0,1fr);gap:8px}.yg-actions #yg-next,.yg-actions #yg-submit{grid-column:2}.yg-actions #yg-exit,.yg-actions #yg-back{grid-column:1}.yg-stage .yr-choice{min-height:106px}.yg-stage .yr-choice span{overflow-wrap:normal}.yr-inspection-split .yr-context{display:none}.yr-flow .yr-stage{min-width:0}}
[data-guided] [data-guide-stage][hidden]{display:none!important}
/* V7 mobile adaptive workspace; desktop V6 unchanged. */
.v7-details{display:none!important}.v7-sheet:not([open]){display:none}
@media(max-width:850px){
 .yi-header{display:grid;grid-template-columns:44px minmax(0,1fr) auto;gap:4px 8px;padding:6px 12px;align-items:center}
 .yi-header .brand{min-width:0;font-size:14px;gap:6px;white-space:normal}.yi-header .brand__mark{flex:none}
 .yi-header .yi-save{font-size:12px;max-width:85px;overflow-wrap:anywhere;margin:0;text-align:right}
 .yi-header .yi-progress{grid-column:1/-1;padding:0}.yi-header .yr-steps{gap:4px;margin:0;display:grid;grid-template-columns:repeat(5,minmax(0,1fr))}
 .yi-header .yr-steps li{font-size:10px;gap:2px;padding:2px 0}.yi-header .yr-step-number{width:20px;height:20px}
 .yi-mobile-menu .yi-theme{margin-top:16px}.yi-mobile-menu .yi-theme>summary{width:100%;display:flex;gap:8px;justify-content:flex-start;padding:8px}.yi-mobile-menu .yi-theme-panel{position:static;min-width:0;box-shadow:none;margin-top:8px}.yi-mobile-menu .yi-theme>summary .yr-sr{position:static;width:auto;height:auto;clip:auto;clip-path:none;overflow:visible}
 .yi-scroll:has(.yr-flow[data-main-step="2"]){padding:8px 12px;scroll-padding:12px}
 .yr-flow[data-main-step="2"] .yr-compact-heading{flex-wrap:wrap;gap:4px 8px;min-height:0}.yr-flow[data-main-step="2"] .yr-compact-heading .yr-top{flex-basis:auto;border:0}.yr-flow[data-main-step="2"] .yr-title{font-size:16px}.yr-flow[data-main-step="2"] .yr-heading{margin-left:auto}
 .pro-identity-compact{display:grid;grid-template-columns:56px minmax(0,1fr) auto;padding:8px;gap:8px}.pro-identity-compact .pro-identity-image{width:56px}.pro-identity-compact p{font-size:12px;overflow-wrap:anywhere;margin:0}.pro-identity-compact h2{font-size:14px}.v7-details{display:inline-flex!important;min-height:44px;padding:6px 8px;font-size:12px}
 .yi-scroll .yr-inspection-split>section.yr-card{padding:12px;min-width:0;overflow:visible}.yi-scroll #yr-inspect{overflow:visible;gap:8px}
 .yi-scroll #yr-inspect .yg-progress-head{gap:6px}.yi-scroll #yr-inspect .yg-progress-head strong{font-size:16px}.yi-scroll #yr-inspect .yg-progress-head span{font-size:12px}
 .yi-scroll #yr-inspect .yg-help-row{display:flex;align-items:center;gap:8px}.yi-scroll #yr-inspect .yg-help-row p{font-size:13px;flex:1;margin:0}.yi-scroll #yr-inspect .yg-help-trigger{min-height:44px;padding:6px 8px;font-size:12px;white-space:normal}
 .yi-scroll #yr-inspect .yr-choice{min-height:44px;padding:8px;font-size:14px}.yi-scroll #yr-inspect .yg-evidence-column{padding-top:8px;gap:4px}
 .yi-scroll #yr-inspect .pro-gallery .yr-upload,.yi-scroll #yr-inspect .pro-gallery .yr-photos img{width:104px;height:78px;max-height:78px}.yi-scroll #yr-inspect .pro-gallery .yr-photos a{width:104px}
 .yi-footer.pro-task-footer{position:static;padding:8px 12px calc(8px + env(safe-area-inset-bottom,0px))}.yi-footer.pro-task-footer .yg-actions{display:flex;flex-wrap:nowrap;width:100%;margin:0;gap:8px}.yi-footer.pro-task-footer .yg-actions>.ui-button{flex:1 1 0;width:auto;min-width:0!important;min-height:44px;font-size:14px}.yi-footer.pro-task-footer .yg-actions>#yg-next,.yi-footer.pro-task-footer .yg-actions>#yg-submit{flex:1.6 1 0}
 .v7-sheet{position:fixed;inset:auto 0 0;margin:0;width:100%;max-width:100%;max-height:85dvh;overflow:auto;padding:16px 16px calc(16px + env(safe-area-inset-bottom,0px));border:0;border-radius:16px 16px 0 0;background:var(--surface);color:var(--foreground)}.v7-sheet::backdrop{background:rgb(17 24 39 / .55)}.v7-sheet-head{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:12px}.v7-sheet-head h2{font-size:18px;margin:0}.v7-sheet .yr-context{display:grid;gap:8px;min-width:0;height:auto;overflow:visible}.v7-sheet .pro-checklist li{min-height:44px}
}
</style>
<style>
/* Full-viewport inspection workspace. Scoped; existing portal shells are untouched. */
.yi-shell{height:100vh;height:100dvh;min-height:0;display:grid;grid-template-columns:var(--layout-sidebar) minmax(0,1fr);grid-template-rows:auto minmax(0,1fr);background:var(--surface-muted);color:var(--foreground);overflow:hidden}
.yi-shell[data-collapsed=true]{grid-template-columns:72px minmax(0,1fr)}
.yi-header{grid-column:1/-1;display:flex;align-items:center;gap:12px;min-height:64px;padding:8px 16px;background:var(--surface);border-bottom:1px solid var(--border);z-index:3;min-width:0}
.yi-header .brand{white-space:nowrap;font-size:var(--text-lg);gap:8px}.yi-header-ref{color:var(--foreground-muted);font-size:var(--text-sm);overflow-wrap:anywhere}.yi-save{margin-inline-start:auto;font-size:var(--text-sm);font-weight:500;color:var(--foreground-muted);text-align:end;min-width:0}.yi-save[data-state=saved]{color:var(--success)}.yi-save[data-state=error]{color:var(--error)}.yi-save[data-state=saving]{color:var(--info)}
.yi-icon-button,.yi-theme>summary{display:grid;place-items:center;width:44px;height:44px;flex:0 0 44px;border:1px solid var(--border);border-radius:var(--radius-md);background:var(--surface);color:var(--foreground);cursor:pointer}.yi-theme{position:relative;flex:none}.yi-theme summary{list-style:none}.yi-theme summary::-webkit-details-marker{display:none}.yi-theme-panel{position:absolute;right:0;top:calc(100% + 8px);background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-md);padding:12px;box-shadow:var(--shadow-md);min-width:220px;z-index:10}
.yi-sidebar{min-width:0;overflow:auto;background:var(--surface);border-right:1px solid var(--border);padding:12px 8px}.yi-sidebar nav,.yi-mobile-menu nav{display:grid;gap:6px}.yi-sidebar nav>a,.yi-mobile-menu nav>a{display:flex;align-items:center;gap:12px;padding:10px 12px;min-height:48px;border-radius:var(--radius-md);color:var(--foreground);text-decoration:none;font-weight:500}.yi-sidebar nav>a[aria-current],.yi-mobile-menu nav>a[aria-current]{background:var(--action);color:var(--on-action)}.yi-sidebar nav>a svg,.yi-sidebar nav>a i{flex:none}.yi-shell[data-collapsed=true] .yi-sidebar nav>a{justify-content:center;padding-inline:8px}.yi-shell[data-collapsed=true] .yi-sidebar nav>a span{position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%)}
.yi-mobile-menu{position:fixed;inset:env(safe-area-inset-top) auto env(safe-area-inset-bottom) env(safe-area-inset-left);margin:0;width:min(320px,calc(100vw - env(safe-area-inset-left) - env(safe-area-inset-right) - 16px));max-width:100%;height:auto;max-height:calc(100dvh - env(safe-area-inset-top) - env(safe-area-inset-bottom));box-sizing:border-box;border:0;border-right:1px solid var(--border);background:var(--surface);color:var(--foreground);padding:16px;overflow-x:hidden;overflow-y:auto;overscroll-behavior:contain}.yi-mobile-menu::backdrop{background:rgb(17 24 39 / .55)}.yi-menu-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px}.yi-menu-head h2{font-size:var(--text-lg);margin:0}
.yi-workspace{display:grid;grid-template-rows:auto minmax(0,1fr) auto;min-width:0;min-height:0;overflow:hidden}.yi-progress{background:var(--surface);padding:0 24px 12px;border-bottom:1px solid var(--border);min-width:0}.yi-progress:empty{display:none}.yi-progress .yr-steps{max-width:1400px;margin:auto}.yi-progress .yg-progress{max-width:1400px;margin:8px auto 0;padding:8px 12px}.yi-scroll{overflow:auto;min-height:0;min-width:0;overscroll-behavior:contain;padding:20px 24px;scroll-padding:16px;scrollbar-gutter:stable}.yi-scroll .yr-flow{max-width:none;width:100%;margin:0;align-content:start}.yi-scroll .yr-title{font-size:var(--text-2xl)}.yi-scroll .yr-inspection-split{grid-template-columns:minmax(0,1fr);gap:12px}.yi-scroll .yr-inspection-split .yr-context{display:none}.yi-scroll .yr-inspection-split>.yr-card{padding:20px}.yi-scroll .yr-mobile-vehicle{display:block;max-width:560px}.yi-scroll .yr-mobile-vehicle .vehicle-image{aspect-ratio:16/8}.yi-scroll .yg-stage[data-area]{grid-template-columns:minmax(0,1.05fr) minmax(0,1fr);align-items:start;gap:24px}.yg-guide-column,.yg-fields-column{display:grid;gap:12px;min-width:0;align-content:start}.yi-scroll .yg-guide img{max-height: min(40vh,400px);object-fit:contain}.yi-scroll .yg-stage:not([data-area]){max-width:760px;margin-inline:auto;width:100%}.yi-scroll .yg-stage:not([data-area]) .yr-mobile-vehicle{max-width:400px}.yi-scroll .yr-choice{min-height:100px;padding:12px}.yi-scroll .yr-upload{padding:12px}.yi-scroll .yr-review-grid{grid-template-columns:minmax(0,1fr) minmax(0,1.4fr)}
.yi-discard{justify-self:start;color:var(--foreground-muted);min-height:44px;padding:8px 4px;background:transparent;border:0;text-decoration:underline;cursor:pointer;font-size:var(--text-sm)}.yi-footer{padding:12px 24px calc(12px + env(safe-area-inset-bottom,0px));background:var(--surface);border-top:1px solid var(--border);z-index:2;box-shadow:0 -2px 12px rgb(17 24 39 / .04)}.yi-footer[hidden]{display:none}.yi-footer .yr-actions{margin:0;padding:0;border:0;max-width:1400px;margin-inline:auto;display:flex;align-items:center;gap:12px;flex-wrap:wrap}.yi-footer .yr-actions .ui-button{min-height:48px;white-space:normal}.yi-footer .yr-actions>[hidden]{display:none!important}.yi-footer .yr-actions> #yg-save-exit{margin-left:auto}.yi-footer .yr-actions> #yg-next,.yi-footer .yr-actions> #yg-submit{min-width:180px}.yi-footer .yr-actions> #yg-back{margin-right:auto}.yi-footer .yr-actions> #yg-exit{margin-right:auto}
.yi-shell :focus-visible{outline:2px solid var(--focus);outline-offset:3px}.yi-shell [hidden]{display:none!important}.yi-shell #yg-save-error{border:1px solid var(--error);border-radius:var(--radius-md);padding:12px;color:var(--error);display:grid;gap:8px}.yg-draft-evidence{display:grid;gap:8px}.yg-draft-evidence button{justify-self:start}.yi-shell .yr-photos img{max-height:180px}.yi-shell .yr-heading{justify-content:flex-start}.yi-shell .yr-heading .yr-badge{margin-left:auto}
@media(max-width:1024px){.yi-shell,.yi-shell[data-collapsed=true]{grid-template-columns:minmax(0,1fr)}.yi-sidebar{display:none}.yi-header{gap:8px;padding:8px 12px;flex-wrap:wrap}.yi-header-ref{display:none}.yi-header .brand{font-size:var(--text-base);margin-right:auto}.yi-header .profile-avatar{display:none}.yi-save{order:5;flex-basis:100%;margin:0;text-align:start}.yi-save:empty{display:none}.yi-progress{padding:0 12px 8px}.yi-scroll{padding:12px;scrollbar-gutter:auto}.yi-scroll .yr-flow{gap:10px}.yi-scroll .yr-inspection-split>.yr-card{padding:12px}.yi-scroll .yg-stage[data-area],.yi-scroll .yr-review-grid{grid-template-columns:minmax(0,1fr);gap:12px}.yi-scroll .yg-guide img{max-height:240px}.yi-footer{padding:8px 12px calc(8px + env(safe-area-inset-bottom,0px))}.yi-footer .yr-actions{gap:8px;display:grid;grid-template-columns:auto minmax(0,1fr)}.yi-footer .yr-actions>.ui-button{width:100%;min-width:0!important;margin:0!important}.yi-footer #yg-save-exit:not([hidden]){grid-column:1/-1;grid-row:1;min-height:44px}.yi-footer .yr-actions>.ui-button:only-child{grid-column:1/-1}.yi-progress .yr-steps li{font-size:12px;gap:2px;padding:6px 0}.yi-progress .yr-step-number{height:22px;width:22px}.yi-progress .yg-progress{padding:6px 8px;margin-top:6px}.yi-scroll .yr-title{font-size:var(--text-xl)}}
@media(max-width:360px){.yi-header .brand__mark{display:none}.yi-header .brand{font-size:14px}.yi-header{gap:6px}.yi-progress .yr-steps li{font-size:11px}.yi-scroll .yr-choices{gap:8px}.yi-scroll .yr-choice{padding:8px}.yi-footer .yr-actions .ui-button{font-size:13px}}
/* At short viewport/large zoom, don't trap content behind oversized fixed chrome. */
@media(max-height:480px){.yi-shell{height:auto;min-height:100dvh;overflow:visible;grid-template-rows:auto minmax(0,1fr)}.yi-workspace{overflow:visible;grid-template-rows:auto auto auto}.yi-scroll{overflow:visible}.yi-footer{position:sticky;bottom:0}.yi-progress{position:static}}
/* V7 mobile adaptive workspace; desktop V6 unchanged. */
.v7-details{display:none!important}.v7-sheet:not([open]){display:none}
@media(max-width:850px){
 .yi-header{display:grid;grid-template-columns:44px minmax(0,1fr) auto;gap:4px 8px;padding:6px 12px;align-items:center}
 .yi-header .brand{min-width:0;font-size:14px;gap:6px;white-space:normal}.yi-header .brand__mark{flex:none}
 .yi-header .yi-save{font-size:12px;max-width:85px;overflow-wrap:anywhere;margin:0;text-align:right}
 .yi-header .yi-progress{grid-column:1/-1;padding:0}.yi-header .yr-steps{gap:4px;margin:0;display:grid;grid-template-columns:repeat(5,minmax(0,1fr))}
 .yi-header .yr-steps li{font-size:10px;gap:2px;padding:2px 0}.yi-header .yr-step-number{width:20px;height:20px}
 .yi-mobile-menu .yi-theme{margin-top:16px}.yi-mobile-menu .yi-theme>summary{width:100%;display:flex;gap:8px;justify-content:flex-start;padding:8px}.yi-mobile-menu .yi-theme-panel{position:static;min-width:0;box-shadow:none;margin-top:8px}.yi-mobile-menu .yi-theme>summary .yr-sr{position:static;width:auto;height:auto;clip:auto;clip-path:none;overflow:visible}
 .yi-scroll:has(.yr-flow[data-main-step="2"]){padding:8px 12px;scroll-padding:12px}
 .yr-flow[data-main-step="2"] .yr-compact-heading{flex-wrap:wrap;gap:4px 8px;min-height:0}.yr-flow[data-main-step="2"] .yr-compact-heading .yr-top{flex-basis:auto;border:0}.yr-flow[data-main-step="2"] .yr-title{font-size:16px}.yr-flow[data-main-step="2"] .yr-heading{margin-left:auto}
 .pro-identity-compact{display:grid;grid-template-columns:56px minmax(0,1fr) auto;padding:8px;gap:8px}.pro-identity-compact .pro-identity-image{width:56px}.pro-identity-compact p{font-size:12px;overflow-wrap:anywhere;margin:0}.pro-identity-compact h2{font-size:14px}.v7-details{display:inline-flex!important;min-height:44px;padding:6px 8px;font-size:12px}
 .yi-scroll .yr-inspection-split>section.yr-card{padding:12px;min-width:0;overflow:visible}.yi-scroll #yr-inspect{overflow:visible;gap:8px}
 .yi-scroll #yr-inspect .yg-progress-head{gap:6px}.yi-scroll #yr-inspect .yg-progress-head strong{font-size:16px}.yi-scroll #yr-inspect .yg-progress-head span{font-size:12px}
 .yi-scroll #yr-inspect .yg-help-row{display:flex;align-items:center;gap:8px}.yi-scroll #yr-inspect .yg-help-row p{font-size:13px;flex:1;margin:0}.yi-scroll #yr-inspect .yg-help-trigger{min-height:44px;padding:6px 8px;font-size:12px;white-space:normal}
 .yi-scroll #yr-inspect .yr-choice{min-height:44px;padding:8px;font-size:14px}.yi-scroll #yr-inspect .yg-evidence-column{padding-top:8px;gap:4px}
 .yi-scroll #yr-inspect .pro-gallery .yr-upload,.yi-scroll #yr-inspect .pro-gallery .yr-photos img{width:104px;height:78px;max-height:78px}.yi-scroll #yr-inspect .pro-gallery .yr-photos a{width:104px}
 .yi-footer.pro-task-footer{position:static;padding:8px 12px calc(8px + env(safe-area-inset-bottom,0px))}.yi-footer.pro-task-footer .yg-actions{display:flex;flex-wrap:nowrap;width:100%;margin:0;gap:8px}.yi-footer.pro-task-footer .yg-actions>.ui-button{flex:1 1 0;width:auto;min-width:0!important;min-height:44px;font-size:14px}.yi-footer.pro-task-footer .yg-actions>#yg-next,.yi-footer.pro-task-footer .yg-actions>#yg-submit{flex:1.6 1 0}
 .v7-sheet{position:fixed;inset:auto 0 0;margin:0;width:100%;max-width:100%;max-height:85dvh;overflow:auto;padding:16px 16px calc(16px + env(safe-area-inset-bottom,0px));border:0;border-radius:16px 16px 0 0;background:var(--surface);color:var(--foreground)}.v7-sheet::backdrop{background:rgb(17 24 39 / .55)}.v7-sheet-head{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:12px}.v7-sheet-head h2{font-size:18px;margin:0}.v7-sheet .yr-context{display:grid;gap:8px;min-width:0;height:auto;overflow:visible}.v7-sheet .pro-checklist li{min-height:44px}
}
</style>

<style>
.yi-shell .yg-stage[hidden]{display:none!important}.yi-shell .yg-stage:not([hidden]){min-width:0}.yi-shell .yg-stage[data-area]:not([hidden]){display:grid}.yi-footer #yg-save-exit{font-size:var(--text-sm)}
@media(max-width:1024px){.yi-footer #yg-save-exit:not([hidden]){grid-column:1/-1;grid-row:1}.yi-footer .yr-actions{grid-template-columns:minmax(0,1fr) minmax(0,1fr)}}
/* V7 mobile adaptive workspace; desktop V6 unchanged. */
.v7-details{display:none!important}.v7-sheet:not([open]){display:none}
@media(max-width:850px){
 .yi-header{display:grid;grid-template-columns:44px minmax(0,1fr) auto;gap:4px 8px;padding:6px 12px;align-items:center}
 .yi-header .brand{min-width:0;font-size:14px;gap:6px;white-space:normal}.yi-header .brand__mark{flex:none}
 .yi-header .yi-save{font-size:12px;max-width:85px;overflow-wrap:anywhere;margin:0;text-align:right}
 .yi-header .yi-progress{grid-column:1/-1;padding:0}.yi-header .yr-steps{gap:4px;margin:0;display:grid;grid-template-columns:repeat(5,minmax(0,1fr))}
 .yi-header .yr-steps li{font-size:10px;gap:2px;padding:2px 0}.yi-header .yr-step-number{width:20px;height:20px}
 .yi-mobile-menu .yi-theme{margin-top:16px}.yi-mobile-menu .yi-theme>summary{width:100%;display:flex;gap:8px;justify-content:flex-start;padding:8px}.yi-mobile-menu .yi-theme-panel{position:static;min-width:0;box-shadow:none;margin-top:8px}.yi-mobile-menu .yi-theme>summary .yr-sr{position:static;width:auto;height:auto;clip:auto;clip-path:none;overflow:visible}
 .yi-scroll:has(.yr-flow[data-main-step="2"]){padding:8px 12px;scroll-padding:12px}
 .yr-flow[data-main-step="2"] .yr-compact-heading{flex-wrap:wrap;gap:4px 8px;min-height:0}.yr-flow[data-main-step="2"] .yr-compact-heading .yr-top{flex-basis:auto;border:0}.yr-flow[data-main-step="2"] .yr-title{font-size:16px}.yr-flow[data-main-step="2"] .yr-heading{margin-left:auto}
 .pro-identity-compact{display:grid;grid-template-columns:56px minmax(0,1fr) auto;padding:8px;gap:8px}.pro-identity-compact .pro-identity-image{width:56px}.pro-identity-compact p{font-size:12px;overflow-wrap:anywhere;margin:0}.pro-identity-compact h2{font-size:14px}.v7-details{display:inline-flex!important;min-height:44px;padding:6px 8px;font-size:12px}
 .yi-scroll .yr-inspection-split>section.yr-card{padding:12px;min-width:0;overflow:visible}.yi-scroll #yr-inspect{overflow:visible;gap:8px}
 .yi-scroll #yr-inspect .yg-progress-head{gap:6px}.yi-scroll #yr-inspect .yg-progress-head strong{font-size:16px}.yi-scroll #yr-inspect .yg-progress-head span{font-size:12px}
 .yi-scroll #yr-inspect .yg-help-row{display:flex;align-items:center;gap:8px}.yi-scroll #yr-inspect .yg-help-row p{font-size:13px;flex:1;margin:0}.yi-scroll #yr-inspect .yg-help-trigger{min-height:44px;padding:6px 8px;font-size:12px;white-space:normal}
 .yi-scroll #yr-inspect .yr-choice{min-height:44px;padding:8px;font-size:14px}.yi-scroll #yr-inspect .yg-evidence-column{padding-top:8px;gap:4px}
 .yi-scroll #yr-inspect .pro-gallery .yr-upload,.yi-scroll #yr-inspect .pro-gallery .yr-photos img{width:104px;height:78px;max-height:78px}.yi-scroll #yr-inspect .pro-gallery .yr-photos a{width:104px}
 .yi-footer.pro-task-footer{position:static;padding:8px 12px calc(8px + env(safe-area-inset-bottom,0px))}.yi-footer.pro-task-footer .yg-actions{display:flex;flex-wrap:nowrap;width:100%;margin:0;gap:8px}.yi-footer.pro-task-footer .yg-actions>.ui-button{flex:1 1 0;width:auto;min-width:0!important;min-height:44px;font-size:14px}.yi-footer.pro-task-footer .yg-actions>#yg-next,.yi-footer.pro-task-footer .yg-actions>#yg-submit{flex:1.6 1 0}
 .v7-sheet{position:fixed;inset:auto 0 0;margin:0;width:100%;max-width:100%;max-height:85dvh;overflow:auto;padding:16px 16px calc(16px + env(safe-area-inset-bottom,0px));border:0;border-radius:16px 16px 0 0;background:var(--surface);color:var(--foreground)}.v7-sheet::backdrop{background:rgb(17 24 39 / .55)}.v7-sheet-head{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:12px}.v7-sheet-head h2{font-size:18px;margin:0}.v7-sheet .yr-context{display:grid;gap:8px;min-width:0;height:auto;overflow:visible}.v7-sheet .pro-checklist li{min-height:44px}
}
</style>

<style>
/* Figma return workspace: stable vehicle context, one visible stage, in-card navigation. */
.yi-shell{grid-template-rows:60px minmax(0,1fr)}
.yi-header{grid-column:2;min-height:0;padding:6px 16px;gap:10px;flex-wrap:nowrap}
.yi-sidebar{grid-column:1;grid-row:1/-1;padding-top:68px}
.yi-workspace{grid-column:2;grid-row:2;grid-template-rows:minmax(0,1fr) auto}
.yi-header .yi-progress{flex:1;padding:0;border:0;background:transparent;min-width:0}
.yi-header .yr-steps{gap:10px;display:flex;justify-content:center;flex-wrap:wrap}
.yi-header .yr-steps li{border:0;padding:0;gap:5px;font-size:12px;white-space:nowrap}
.yi-header .yr-step-number{width:24px;height:24px}
.yi-header .is-current .yr-step-number{background:var(--info);color:var(--surface)}
.yi-header .is-done .yr-step-number{background:var(--success);color:var(--surface)}
.yi-header .yi-save{margin:0;max-width:140px;font-size:12px}
.yi-scroll{padding:16px 24px;scrollbar-gutter:auto}
.yi-scroll .yr-flow{gap:8px;max-width:1440px;margin-inline:auto}
.yi-shell .yr-heading{justify-content:flex-start}.yi-shell .yr-heading .yr-badge{margin:0}
.yi-scroll .yr-title{margin-bottom:6px}
.yi-scroll .yr-split,.yi-scroll .yr-inspection-split{grid-template-columns:minmax(0,1.8fr) minmax(0,1fr);align-items:stretch;gap:16px}
.yi-scroll .yr-inspection-split>.yr-card,.yi-scroll .yr-card{padding:16px;gap:10px;align-content:start}
.yi-scroll .yr-inspection-split .yr-context{display:grid;align-content:start}
.yi-scroll .yr-context-image{display:block}.yi-scroll .yr-context-image .vehicle-image{aspect-ratio:16/10;max-height:220px}
.yi-scroll .yr-details{grid-template-columns:minmax(0,1fr) minmax(0,1.2fr);gap:8px;align-items:baseline}.yi-scroll .yr-details dd{margin:0;font-weight:600;font-size:var(--text-sm)}
.yi-scroll .yr-inspection-split>section{display:flex;flex-direction:column;min-height:0}
.yi-scroll #yr-inspect{display:flex;flex-direction:column;flex:1;gap:10px;min-height:0}
.yi-scroll .yg-progress{padding:6px 10px;gap:5px}.yi-scroll .yg-progress-head strong{font-size:var(--text-sm)}
.yi-scroll .yg-stage:not([data-area]){max-width:none;margin:0;gap:8px}
.yi-scroll .yg-stage[data-area]{grid-template-columns:minmax(0,1fr);gap:8px}
.yi-scroll .yg-guide-column,.yi-scroll .yg-fields-column{gap:8px}
.yi-scroll .yg-guide-column h3{font-size:var(--text-lg)}
.yi-scroll .yg-guide img{height:clamp(88px,17vh,180px);max-height:none;object-fit:contain}
.yi-scroll .yg-guide figcaption{padding:5px 10px;display:flex;gap:8px;flex-wrap:wrap;font-size:12px}
.yi-scroll .yr-choice{min-height:0;padding:8px 10px;display:flex;align-items:center;gap:8px;flex-wrap:wrap}.yi-scroll .yr-choice span{display:none}.yi-scroll .yr-choice svg{width:18px;height:18px}
.yi-scroll .yr-upload{min-height:0;padding:6px 10px;display:flex;flex-wrap:wrap;justify-content:flex-start;gap:8px}.yi-scroll .yr-upload span{font-size:12px}
.yi-scroll .yr-input{min-height:44px;padding:6px 10px}.yi-scroll .yg-file{min-height:36px;padding:5px 8px}.yi-scroll .yg-fields-column>p.yr-muted{font-size:12px}
.yi-scroll .yg-actions{margin-top:auto;padding-top:10px;display:flex;justify-content:space-between;flex-wrap:wrap;position:sticky;bottom:0;background:var(--surface);z-index:1}
.yi-scroll .yg-actions .ui-button{min-height:44px}.yi-scroll .yg-actions #yg-next,.yi-scroll .yg-actions #yg-submit{margin-left:auto}
.yi-scroll .yi-discard{min-height:32px;padding:2px 4px}.yi-scroll .yr-photos img{max-height:100px}
@media(min-width:1025px) and (min-height:650px){
 .yi-scroll .yr-flow[data-main-step="2"]{height:100%;grid-template-rows:auto auto auto minmax(0,1fr)}
 .yi-scroll .yr-flow[data-main-step="2"]:has(>.ui-alert){height:auto;grid-template-rows:none}
 .yi-scroll .yr-inspection-split{min-height:0}
 .yi-scroll .yr-inspection-split>section{overflow:auto;scroll-padding:12px 12px 70px}
 .yi-scroll .yr-context{overflow:auto}
}
@media(max-width:1250px){.yi-header .yi-header-ref{display:none}.yi-header .brand{font-size:14px}.yi-header .yr-steps{gap:6px}.yi-header .yr-steps li{font-size:11px}}
@media(max-width:1024px){
 .yi-shell,.yi-shell[data-collapsed=true]{grid-template-rows:auto minmax(0,1fr)}
 .yi-header{grid-column:1;flex-wrap:wrap;padding:8px 12px;gap:8px}.yi-header .yi-progress{order:6;flex-basis:100%}.yi-header .yr-steps{justify-content:space-between;flex-wrap:nowrap}.yi-header .yr-steps li{flex-direction:column;gap:3px}.yi-header .yi-save{max-width:none;flex-basis:auto;order:0;margin-left:auto}.yi-header .brand{margin-right:0}
 .yi-workspace{grid-column:1;grid-row:2}.yi-scroll{padding:12px}.yi-scroll .yr-split,.yi-scroll .yr-inspection-split{grid-template-columns:minmax(0,1fr)}
 .yi-scroll .yr-inspection-split .yr-context{display:grid}.yi-scroll .yr-context-image{display:none}.yi-scroll .yr-inspection-split>section{overflow:visible}
 .yi-scroll .yg-guide img{height:clamp(100px,20vh,180px)}.yi-scroll .yg-actions{bottom:0;padding-bottom:8px}
}
@media(max-height:480px){.yi-shell{grid-template-rows:auto auto}.yi-scroll .yr-flow{height:auto!important;grid-template-rows:none!important}.yi-scroll .yr-inspection-split>section{overflow:visible}.yi-scroll .yg-actions{position:static}}
/* V7 mobile adaptive workspace; desktop V6 unchanged. */
.v7-details{display:none!important}.v7-sheet:not([open]){display:none}
@media(max-width:850px){
 .yi-header{display:grid;grid-template-columns:44px minmax(0,1fr) auto;gap:4px 8px;padding:6px 12px;align-items:center}
 .yi-header .brand{min-width:0;font-size:14px;gap:6px;white-space:normal}.yi-header .brand__mark{flex:none}
 .yi-header .yi-save{font-size:12px;max-width:85px;overflow-wrap:anywhere;margin:0;text-align:right}
 .yi-header .yi-progress{grid-column:1/-1;padding:0}.yi-header .yr-steps{gap:4px;margin:0;display:grid;grid-template-columns:repeat(5,minmax(0,1fr))}
 .yi-header .yr-steps li{font-size:10px;gap:2px;padding:2px 0}.yi-header .yr-step-number{width:20px;height:20px}
 .yi-mobile-menu .yi-theme{margin-top:16px}.yi-mobile-menu .yi-theme>summary{width:100%;display:flex;gap:8px;justify-content:flex-start;padding:8px}.yi-mobile-menu .yi-theme-panel{position:static;min-width:0;box-shadow:none;margin-top:8px}.yi-mobile-menu .yi-theme>summary .yr-sr{position:static;width:auto;height:auto;clip:auto;clip-path:none;overflow:visible}
 .yi-scroll:has(.yr-flow[data-main-step="2"]){padding:8px 12px;scroll-padding:12px}
 .yr-flow[data-main-step="2"] .yr-compact-heading{flex-wrap:wrap;gap:4px 8px;min-height:0}.yr-flow[data-main-step="2"] .yr-compact-heading .yr-top{flex-basis:auto;border:0}.yr-flow[data-main-step="2"] .yr-title{font-size:16px}.yr-flow[data-main-step="2"] .yr-heading{margin-left:auto}
 .pro-identity-compact{display:grid;grid-template-columns:56px minmax(0,1fr) auto;padding:8px;gap:8px}.pro-identity-compact .pro-identity-image{width:56px}.pro-identity-compact p{font-size:12px;overflow-wrap:anywhere;margin:0}.pro-identity-compact h2{font-size:14px}.v7-details{display:inline-flex!important;min-height:44px;padding:6px 8px;font-size:12px}
 .yi-scroll .yr-inspection-split>section.yr-card{padding:12px;min-width:0;overflow:visible}.yi-scroll #yr-inspect{overflow:visible;gap:8px}
 .yi-scroll #yr-inspect .yg-progress-head{gap:6px}.yi-scroll #yr-inspect .yg-progress-head strong{font-size:16px}.yi-scroll #yr-inspect .yg-progress-head span{font-size:12px}
 .yi-scroll #yr-inspect .yg-help-row{display:flex;align-items:center;gap:8px}.yi-scroll #yr-inspect .yg-help-row p{font-size:13px;flex:1;margin:0}.yi-scroll #yr-inspect .yg-help-trigger{min-height:44px;padding:6px 8px;font-size:12px;white-space:normal}
 .yi-scroll #yr-inspect .yr-choice{min-height:44px;padding:8px;font-size:14px}.yi-scroll #yr-inspect .yg-evidence-column{padding-top:8px;gap:4px}
 .yi-scroll #yr-inspect .pro-gallery .yr-upload,.yi-scroll #yr-inspect .pro-gallery .yr-photos img{width:104px;height:78px;max-height:78px}.yi-scroll #yr-inspect .pro-gallery .yr-photos a{width:104px}
 .yi-footer.pro-task-footer{position:static;padding:8px 12px calc(8px + env(safe-area-inset-bottom,0px))}.yi-footer.pro-task-footer .yg-actions{display:flex;flex-wrap:nowrap;width:100%;margin:0;gap:8px}.yi-footer.pro-task-footer .yg-actions>.ui-button{flex:1 1 0;width:auto;min-width:0!important;min-height:44px;font-size:14px}.yi-footer.pro-task-footer .yg-actions>#yg-next,.yi-footer.pro-task-footer .yg-actions>#yg-submit{flex:1.6 1 0}
 .v7-sheet{position:fixed;inset:auto 0 0;margin:0;width:100%;max-width:100%;max-height:85dvh;overflow:auto;padding:16px 16px calc(16px + env(safe-area-inset-bottom,0px));border:0;border-radius:16px 16px 0 0;background:var(--surface);color:var(--foreground)}.v7-sheet::backdrop{background:rgb(17 24 39 / .55)}.v7-sheet-head{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:12px}.v7-sheet-head h2{font-size:18px;margin:0}.v7-sheet .yr-context{display:grid;gap:8px;min-width:0;height:auto;overflow:visible}.v7-sheet .pro-checklist li{min-height:44px}
}
</style>

<style>
/* Keep one stable workspace; only the active stage body scrolls when necessary. */
@media(min-width:1025px) and (min-height:650px){
 .yi-scroll .yr-flow[data-main-step="2"]{grid-template-rows:auto auto auto minmax(0,1fr);margin-block:0}
 .yi-scroll .yr-flow[data-main-step="2"]:has(>.ui-alert){height:auto;grid-template-rows:none}
 .yi-scroll .yr-inspection-split>section{overflow:hidden}
 .yi-scroll #yr-inspect{overflow:hidden}
 .yi-scroll #yr-inspect>.yg-stage:not([hidden]){flex:1 1 auto;min-height:0;overflow:auto;align-content:start;scroll-padding:8px}
 .yi-scroll #yr-inspect>.yg-progress,.yi-scroll #yr-inspect>.yg-actions{flex:0 0 auto}
 .yi-scroll #yr-inspect>.yg-actions{position:static;margin-top:auto}
 .yi-scroll .yg-stage[data-area]:not([hidden]){grid-template-columns:minmax(0,1fr) minmax(0,1fr);align-items:start;gap:12px}
 .yi-scroll .yg-guide img{height:clamp(90px,19vh,190px)}
 .yi-scroll #yr-inspect>.yi-discard{flex:0 0 auto}
}
@media(max-width:1024px){.yi-scroll .yr-inspection-split .yr-context{display:grid}.yi-scroll .yg-stage[data-area]:not([hidden]){grid-template-columns:minmax(0,1fr)}}
@media(max-height:480px){.yi-workspace{overflow:visible}.yi-scroll{overflow:visible}.yi-footer{position:static}}

/* Compact vehicle context: scoped to inspection only. */
.yr-context-v2{gap:10px!important;align-content:start;min-width:0;font-size:var(--text-sm)}
.yr-context-v2 .yr-context-image .vehicle-image{max-height:clamp(100px,18vh,170px)}
.yr-context-v2 h3{font-size:var(--text-lg);margin-bottom:4px}
.yr-context-section{display:grid;gap:5px;border-top:1px solid var(--border);padding-top:8px;min-width:0}
.yr-context-section h4{font-size:inherit;font-weight:600;margin:0}
.yr-context-list{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.25fr);gap:4px 10px;margin:0}
.yr-context-list dt,.yr-context-mileages dt,.yr-context-level>span{color:var(--foreground-muted)}
.yr-context-list dd,.yr-context-mileages dd{margin:0;overflow-wrap:anywhere;text-align:right;font-weight:400}
.yr-context-mileages{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;margin:0}
.yr-context-mileages>div{background:var(--surface-muted);border-radius:var(--radius-md);padding:7px 9px}
.yr-context-mileages dd{text-align:left;font-size:var(--text-lg);font-weight:600;font-variant-numeric:tabular-nums}
.yr-context-number{font-variant-numeric:tabular-nums;font-weight:600!important}
.yr-context-level{display:flex;justify-content:space-between;align-items:baseline;gap:8px;flex-wrap:wrap}
.yr-context-meter{height:8px;background:var(--border);border-radius:4px;overflow:hidden}
.yr-context-meter>span{display:block;height:100%;background:var(--success);border-radius:4px}
.yr-context-meter.is-lower>span{background:var(--warning)}
.yr-context-v2 [hidden]{display:none!important}
.yr-context-damage{border:1px solid var(--border);border-radius:var(--radius-md);padding:7px 9px;overflow-wrap:anywhere}
.yr-context-damage p{color:var(--foreground-muted);margin-top:3px}
@media(max-width:480px){.yr-context-list{grid-template-columns:minmax(0,1fr)}.yr-context-list dd{text-align:left;margin-bottom:4px}}

/* Balanced inspection workspace; keep the live summary in a single DOM instance. */
.yr-reading-summary,.yr-reading-summary-home{display:grid;gap:10px;min-width:0}
.yr-reading-summary-home:empty{display:none}
#yr-reading-summary-slot .yr-reading-summary{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
#yr-reading-summary-slot .yr-context-section{border:1px solid var(--border);border-radius:var(--radius-md);padding:12px;align-content:start}
#yr-reading-summary-slot .yr-context-section h4{font-size:var(--text-sm)}
#yr-reading-summary-slot .yr-context-mileages dd{font-size:var(--text-base)}
.yr-reading-summary [hidden],.yg-draft-menu[hidden]{display:none!important}
.yi-scroll .yr-inspection-split .yr-context-v2{grid-auto-rows:max-content;min-height:0;overflow:auto}
.yi-scroll .yr-inspection-split .yr-context-v2 .yr-context-image{display:block;min-height:0}
.yi-scroll .yr-inspection-split .yr-context-v2 .yr-context-image .vehicle-image{height:auto;min-height:0;max-height:none;aspect-ratio:16/9;background:var(--surface-muted)}
.yi-scroll .yr-inspection-split .yr-context-v2 .yr-context-image img{object-fit:contain;position:absolute;inset:0;width:100%;height:100%}
.yg-progress-head{align-items:center}
.yg-draft-menu{position:relative;flex:none;margin-left:4px}
.yg-draft-menu summary{list-style:none;cursor:pointer;display:grid;place-items:center;width:44px;height:44px;border-radius:var(--radius-md);font-size:24px;color:var(--foreground)}
.yg-draft-menu summary::-webkit-details-marker{display:none}
.yg-draft-menu-pop{position:absolute;right:0;top:100%;z-index:5;background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-md);padding:6px;min-width:150px;box-shadow:0 4px 12px rgb(0 0 0 / .12)}
.yg-draft-menu-pop .yi-discard{width:100%;min-height:44px;color:var(--error);text-decoration:none;text-align:left;padding:8px}
@media(min-width:1025px){.yi-scroll .yr-inspection-split{grid-template-columns:minmax(0,1.22fr) minmax(0,1fr)}}
@media(max-width:1250px){#yr-reading-summary-slot .yr-reading-summary{grid-template-columns:minmax(0,1fr)}}
@media(max-width:1024px){.yi-scroll .yr-inspection-split .yr-context-v2{overflow:visible}.yi-scroll .yr-inspection-split .yr-context-v2 .yr-context-image .vehicle-image{max-width:480px}}
/* V7 mobile adaptive workspace; desktop V6 unchanged. */
.v7-details{display:none!important}.v7-sheet:not([open]){display:none}
@media(max-width:850px){
 .yi-header{display:grid;grid-template-columns:44px minmax(0,1fr) auto;gap:4px 8px;padding:6px 12px;align-items:center}
 .yi-header .brand{min-width:0;font-size:14px;gap:6px;white-space:normal}.yi-header .brand__mark{flex:none}
 .yi-header .yi-save{font-size:12px;max-width:85px;overflow-wrap:anywhere;margin:0;text-align:right}
 .yi-header .yi-progress{grid-column:1/-1;padding:0}.yi-header .yr-steps{gap:4px;margin:0;display:grid;grid-template-columns:repeat(5,minmax(0,1fr))}
 .yi-header .yr-steps li{font-size:10px;gap:2px;padding:2px 0}.yi-header .yr-step-number{width:20px;height:20px}
 .yi-mobile-menu .yi-theme{margin-top:16px}.yi-mobile-menu .yi-theme>summary{width:100%;display:flex;gap:8px;justify-content:flex-start;padding:8px}.yi-mobile-menu .yi-theme-panel{position:static;min-width:0;box-shadow:none;margin-top:8px}.yi-mobile-menu .yi-theme>summary .yr-sr{position:static;width:auto;height:auto;clip:auto;clip-path:none;overflow:visible}
 .yi-scroll:has(.yr-flow[data-main-step="2"]){padding:8px 12px;scroll-padding:12px}
 .yr-flow[data-main-step="2"] .yr-compact-heading{flex-wrap:wrap;gap:4px 8px;min-height:0}.yr-flow[data-main-step="2"] .yr-compact-heading .yr-top{flex-basis:auto;border:0}.yr-flow[data-main-step="2"] .yr-title{font-size:16px}.yr-flow[data-main-step="2"] .yr-heading{margin-left:auto}
 .pro-identity-compact{display:grid;grid-template-columns:56px minmax(0,1fr) auto;padding:8px;gap:8px}.pro-identity-compact .pro-identity-image{width:56px}.pro-identity-compact p{font-size:12px;overflow-wrap:anywhere;margin:0}.pro-identity-compact h2{font-size:14px}.v7-details{display:inline-flex!important;min-height:44px;padding:6px 8px;font-size:12px}
 .yi-scroll .yr-inspection-split>section.yr-card{padding:12px;min-width:0;overflow:visible}.yi-scroll #yr-inspect{overflow:visible;gap:8px}
 .yi-scroll #yr-inspect .yg-progress-head{gap:6px}.yi-scroll #yr-inspect .yg-progress-head strong{font-size:16px}.yi-scroll #yr-inspect .yg-progress-head span{font-size:12px}
 .yi-scroll #yr-inspect .yg-help-row{display:flex;align-items:center;gap:8px}.yi-scroll #yr-inspect .yg-help-row p{font-size:13px;flex:1;margin:0}.yi-scroll #yr-inspect .yg-help-trigger{min-height:44px;padding:6px 8px;font-size:12px;white-space:normal}
 .yi-scroll #yr-inspect .yr-choice{min-height:44px;padding:8px;font-size:14px}.yi-scroll #yr-inspect .yg-evidence-column{padding-top:8px;gap:4px}
 .yi-scroll #yr-inspect .pro-gallery .yr-upload,.yi-scroll #yr-inspect .pro-gallery .yr-photos img{width:104px;height:78px;max-height:78px}.yi-scroll #yr-inspect .pro-gallery .yr-photos a{width:104px}
 .yi-footer.pro-task-footer{position:static;padding:8px 12px calc(8px + env(safe-area-inset-bottom,0px))}.yi-footer.pro-task-footer .yg-actions{display:flex;flex-wrap:nowrap;width:100%;margin:0;gap:8px}.yi-footer.pro-task-footer .yg-actions>.ui-button{flex:1 1 0;width:auto;min-width:0!important;min-height:44px;font-size:14px}.yi-footer.pro-task-footer .yg-actions>#yg-next,.yi-footer.pro-task-footer .yg-actions>#yg-submit{flex:1.6 1 0}
 .v7-sheet{position:fixed;inset:auto 0 0;margin:0;width:100%;max-width:100%;max-height:85dvh;overflow:auto;padding:16px 16px calc(16px + env(safe-area-inset-bottom,0px));border:0;border-radius:16px 16px 0 0;background:var(--surface);color:var(--foreground)}.v7-sheet::backdrop{background:rgb(17 24 39 / .55)}.v7-sheet-head{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:12px}.v7-sheet-head h2{font-size:18px;margin:0}.v7-sheet .yr-context{display:grid;gap:8px;min-width:0;height:auto;overflow:visible}.v7-sheet .pro-checklist li{min-height:44px}
}
</style>

<style>
/* Vehicle confirmation: one image, checkout-only context, natural overflow fallback. */
.yi-scroll .yr-vehicle-split{grid-template-columns:minmax(0,1.22fr) minmax(0,1fr);align-items:stretch}
.yr-vehicle-split .yr-hero .vehicle-image{height:clamp(150px,29dvh,280px);aspect-ratio:auto;max-height:280px;background:var(--surface-muted)}
.yr-vehicle-split .yr-hero .vehicle-image img{position:absolute;inset:0;width:100%;height:100%;object-fit:contain}
.yr-vehicle-split .yr-context-v2{grid-auto-rows:max-content;align-content:start}
.yr-vehicle-split .yr-checkout-value{font-size:var(--text-xl);font-variant-numeric:tabular-nums}
.yr-vehicle-split .yr-metrics>div{padding:10px}
@media(min-width:1025px) and (min-height:650px){
 .yi-scroll .yr-flow[data-main-step="1"]{min-height:100%;grid-template-rows:auto auto auto minmax(min-content,1fr);align-content:start}
 .yi-scroll .yr-flow[data-main-step="1"]:has(>.ui-alert){grid-template-rows:none}
}
@media(max-width:1024px){.yi-scroll .yr-vehicle-split{grid-template-columns:minmax(0,1fr)}.yr-vehicle-split .yr-hero .vehicle-image{height:auto;aspect-ratio:16/9;max-height:280px}}
/* V7 mobile adaptive workspace; desktop V6 unchanged. */
.v7-details{display:none!important}.v7-sheet:not([open]){display:none}
@media(max-width:850px){
 .yi-header{display:grid;grid-template-columns:44px minmax(0,1fr) auto;gap:4px 8px;padding:6px 12px;align-items:center}
 .yi-header .brand{min-width:0;font-size:14px;gap:6px;white-space:normal}.yi-header .brand__mark{flex:none}
 .yi-header .yi-save{font-size:12px;max-width:85px;overflow-wrap:anywhere;margin:0;text-align:right}
 .yi-header .yi-progress{grid-column:1/-1;padding:0}.yi-header .yr-steps{gap:4px;margin:0;display:grid;grid-template-columns:repeat(5,minmax(0,1fr))}
 .yi-header .yr-steps li{font-size:10px;gap:2px;padding:2px 0}.yi-header .yr-step-number{width:20px;height:20px}
 .yi-mobile-menu .yi-theme{margin-top:16px}.yi-mobile-menu .yi-theme>summary{width:100%;display:flex;gap:8px;justify-content:flex-start;padding:8px}.yi-mobile-menu .yi-theme-panel{position:static;min-width:0;box-shadow:none;margin-top:8px}.yi-mobile-menu .yi-theme>summary .yr-sr{position:static;width:auto;height:auto;clip:auto;clip-path:none;overflow:visible}
 .yi-scroll:has(.yr-flow[data-main-step="2"]){padding:8px 12px;scroll-padding:12px}
 .yr-flow[data-main-step="2"] .yr-compact-heading{flex-wrap:wrap;gap:4px 8px;min-height:0}.yr-flow[data-main-step="2"] .yr-compact-heading .yr-top{flex-basis:auto;border:0}.yr-flow[data-main-step="2"] .yr-title{font-size:16px}.yr-flow[data-main-step="2"] .yr-heading{margin-left:auto}
 .pro-identity-compact{display:grid;grid-template-columns:56px minmax(0,1fr) auto;padding:8px;gap:8px}.pro-identity-compact .pro-identity-image{width:56px}.pro-identity-compact p{font-size:12px;overflow-wrap:anywhere;margin:0}.pro-identity-compact h2{font-size:14px}.v7-details{display:inline-flex!important;min-height:44px;padding:6px 8px;font-size:12px}
 .yi-scroll .yr-inspection-split>section.yr-card{padding:12px;min-width:0;overflow:visible}.yi-scroll #yr-inspect{overflow:visible;gap:8px}
 .yi-scroll #yr-inspect .yg-progress-head{gap:6px}.yi-scroll #yr-inspect .yg-progress-head strong{font-size:16px}.yi-scroll #yr-inspect .yg-progress-head span{font-size:12px}
 .yi-scroll #yr-inspect .yg-help-row{display:flex;align-items:center;gap:8px}.yi-scroll #yr-inspect .yg-help-row p{font-size:13px;flex:1;margin:0}.yi-scroll #yr-inspect .yg-help-trigger{min-height:44px;padding:6px 8px;font-size:12px;white-space:normal}
 .yi-scroll #yr-inspect .yr-choice{min-height:44px;padding:8px;font-size:14px}.yi-scroll #yr-inspect .yg-evidence-column{padding-top:8px;gap:4px}
 .yi-scroll #yr-inspect .pro-gallery .yr-upload,.yi-scroll #yr-inspect .pro-gallery .yr-photos img{width:104px;height:78px;max-height:78px}.yi-scroll #yr-inspect .pro-gallery .yr-photos a{width:104px}
 .yi-footer.pro-task-footer{position:static;padding:8px 12px calc(8px + env(safe-area-inset-bottom,0px))}.yi-footer.pro-task-footer .yg-actions{display:flex;flex-wrap:nowrap;width:100%;margin:0;gap:8px}.yi-footer.pro-task-footer .yg-actions>.ui-button{flex:1 1 0;width:auto;min-width:0!important;min-height:44px;font-size:14px}.yi-footer.pro-task-footer .yg-actions>#yg-next,.yi-footer.pro-task-footer .yg-actions>#yg-submit{flex:1.6 1 0}
 .v7-sheet{position:fixed;inset:auto 0 0;margin:0;width:100%;max-width:100%;max-height:85dvh;overflow:auto;padding:16px 16px calc(16px + env(safe-area-inset-bottom,0px));border:0;border-radius:16px 16px 0 0;background:var(--surface);color:var(--foreground)}.v7-sheet::backdrop{background:rgb(17 24 39 / .55)}.v7-sheet-head{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:12px}.v7-sheet-head h2{font-size:18px;margin:0}.v7-sheet .yr-context{display:grid;gap:8px;min-width:0;height:auto;overflow:visible}.v7-sheet .pro-checklist li{min-height:44px}
}
</style>

<style>
/* Stable validation slots; do not change workspace sizing on field errors. */
#yr-inspect .yg-field-message{min-height:1.5em;line-height:1.5;min-width:0;overflow-wrap:anywhere}
#yr-inspect .yg-field-message p{margin:0}
#yr-inspect [aria-invalid="true"]{border-color:var(--error)}
#yr-inspect .yg-field-message [hidden]{display:none!important}
#yr-inspect #yg-error{margin:0;min-height:2.8em;padding:6px 8px;font-size:var(--text-sm);flex:0 0 auto}
#yr-inspect #yg-error[hidden]{display:block!important;visibility:hidden;border-color:transparent}
#yr-inspect:has(.yg-stage:not([data-area]):not([hidden])) #yg-error[hidden]{display:none!important}
@media(min-width:1025px) and (min-height:650px){
 .yi-scroll #yr-inspect>.yg-actions{flex:0 0 auto;margin-top:auto}
 .yi-scroll #yr-inspect>.yg-stage:not([hidden]){min-height:0;flex:1 1 auto;overflow:auto}
}
/* V7 mobile adaptive workspace; desktop V6 unchanged. */
.v7-details{display:none!important}.v7-sheet:not([open]){display:none}
@media(max-width:850px){
 .yi-header{display:grid;grid-template-columns:44px minmax(0,1fr) auto;gap:4px 8px;padding:6px 12px;align-items:center}
 .yi-header .brand{min-width:0;font-size:14px;gap:6px;white-space:normal}.yi-header .brand__mark{flex:none}
 .yi-header .yi-save{font-size:12px;max-width:85px;overflow-wrap:anywhere;margin:0;text-align:right}
 .yi-header .yi-progress{grid-column:1/-1;padding:0}.yi-header .yr-steps{gap:4px;margin:0;display:grid;grid-template-columns:repeat(5,minmax(0,1fr))}
 .yi-header .yr-steps li{font-size:10px;gap:2px;padding:2px 0}.yi-header .yr-step-number{width:20px;height:20px}
 .yi-mobile-menu .yi-theme{margin-top:16px}.yi-mobile-menu .yi-theme>summary{width:100%;display:flex;gap:8px;justify-content:flex-start;padding:8px}.yi-mobile-menu .yi-theme-panel{position:static;min-width:0;box-shadow:none;margin-top:8px}.yi-mobile-menu .yi-theme>summary .yr-sr{position:static;width:auto;height:auto;clip:auto;clip-path:none;overflow:visible}
 .yi-scroll:has(.yr-flow[data-main-step="2"]){padding:8px 12px;scroll-padding:12px}
 .yr-flow[data-main-step="2"] .yr-compact-heading{flex-wrap:wrap;gap:4px 8px;min-height:0}.yr-flow[data-main-step="2"] .yr-compact-heading .yr-top{flex-basis:auto;border:0}.yr-flow[data-main-step="2"] .yr-title{font-size:16px}.yr-flow[data-main-step="2"] .yr-heading{margin-left:auto}
 .pro-identity-compact{display:grid;grid-template-columns:56px minmax(0,1fr) auto;padding:8px;gap:8px}.pro-identity-compact .pro-identity-image{width:56px}.pro-identity-compact p{font-size:12px;overflow-wrap:anywhere;margin:0}.pro-identity-compact h2{font-size:14px}.v7-details{display:inline-flex!important;min-height:44px;padding:6px 8px;font-size:12px}
 .yi-scroll .yr-inspection-split>section.yr-card{padding:12px;min-width:0;overflow:visible}.yi-scroll #yr-inspect{overflow:visible;gap:8px}
 .yi-scroll #yr-inspect .yg-progress-head{gap:6px}.yi-scroll #yr-inspect .yg-progress-head strong{font-size:16px}.yi-scroll #yr-inspect .yg-progress-head span{font-size:12px}
 .yi-scroll #yr-inspect .yg-help-row{display:flex;align-items:center;gap:8px}.yi-scroll #yr-inspect .yg-help-row p{font-size:13px;flex:1;margin:0}.yi-scroll #yr-inspect .yg-help-trigger{min-height:44px;padding:6px 8px;font-size:12px;white-space:normal}
 .yi-scroll #yr-inspect .yr-choice{min-height:44px;padding:8px;font-size:14px}.yi-scroll #yr-inspect .yg-evidence-column{padding-top:8px;gap:4px}
 .yi-scroll #yr-inspect .pro-gallery .yr-upload,.yi-scroll #yr-inspect .pro-gallery .yr-photos img{width:104px;height:78px;max-height:78px}.yi-scroll #yr-inspect .pro-gallery .yr-photos a{width:104px}
 .yi-footer.pro-task-footer{position:static;padding:8px 12px calc(8px + env(safe-area-inset-bottom,0px))}.yi-footer.pro-task-footer .yg-actions{display:flex;flex-wrap:nowrap;width:100%;margin:0;gap:8px}.yi-footer.pro-task-footer .yg-actions>.ui-button{flex:1 1 0;width:auto;min-width:0!important;min-height:44px;font-size:14px}.yi-footer.pro-task-footer .yg-actions>#yg-next,.yi-footer.pro-task-footer .yg-actions>#yg-submit{flex:1.6 1 0}
 .v7-sheet{position:fixed;inset:auto 0 0;margin:0;width:100%;max-width:100%;max-height:85dvh;overflow:auto;padding:16px 16px calc(16px + env(safe-area-inset-bottom,0px));border:0;border-radius:16px 16px 0 0;background:var(--surface);color:var(--foreground)}.v7-sheet::backdrop{background:rgb(17 24 39 / .55)}.v7-sheet-head{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:12px}.v7-sheet-head h2{font-size:18px;margin:0}.v7-sheet .yr-context{display:grid;gap:8px;min-width:0;height:auto;overflow:visible}.v7-sheet .pro-checklist li{min-height:44px}
}
</style>

<style>
.yr-compact-heading{display:flex;align-items:center;gap:12px;flex-wrap:wrap;min-width:0}
.yr-compact-heading .yr-title{margin:0;font-size:var(--text-xl)}
.yr-compact-heading .yr-top{padding-right:12px;border-right:1px solid var(--border)}
.yr-compact-heading .yr-heading{margin-left:auto}
#yr-inspect .yg-visually-hidden{position:absolute;width:1px;height:1px;min-height:0;padding:0;overflow:hidden;clip-path:inset(50%);white-space:nowrap}
#yr-inspect .yg-fields-column:has(.yg-file:focus-visible) .yr-upload{outline:2px solid var(--focus);outline-offset:3px}
#yr-inspect .yr-upload{cursor:pointer;min-height:44px}
#yr-inspect .yg-guide-column h3{position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%)}
@media(min-width:1025px) and (min-height:650px){
 .yi-scroll .yr-flow[data-main-step="2"],.yi-scroll .yr-flow[data-main-step="1"]{grid-template-rows:auto minmax(0,1fr)}
 .yi-scroll .yr-flow:has(>.ui-alert){height:auto;grid-template-rows:none}
 .yi-scroll .yr-inspection-split .yr-context-v2 .yr-context-image .vehicle-image{height:clamp(120px,24dvh,220px);aspect-ratio:auto;max-height:220px}
}
@media(max-width:600px){.yr-compact-heading .yr-top{flex-basis:100%;border:0}.yr-compact-heading .yr-heading{margin-left:0}}
/* V7 mobile adaptive workspace; desktop V6 unchanged. */
.v7-details{display:none!important}.v7-sheet:not([open]){display:none}
@media(max-width:850px){
 .yi-header{display:grid;grid-template-columns:44px minmax(0,1fr) auto;gap:4px 8px;padding:6px 12px;align-items:center}
 .yi-header .brand{min-width:0;font-size:14px;gap:6px;white-space:normal}.yi-header .brand__mark{flex:none}
 .yi-header .yi-save{font-size:12px;max-width:85px;overflow-wrap:anywhere;margin:0;text-align:right}
 .yi-header .yi-progress{grid-column:1/-1;padding:0}.yi-header .yr-steps{gap:4px;margin:0;display:grid;grid-template-columns:repeat(5,minmax(0,1fr))}
 .yi-header .yr-steps li{font-size:10px;gap:2px;padding:2px 0}.yi-header .yr-step-number{width:20px;height:20px}
 .yi-mobile-menu .yi-theme{margin-top:16px}.yi-mobile-menu .yi-theme>summary{width:100%;display:flex;gap:8px;justify-content:flex-start;padding:8px}.yi-mobile-menu .yi-theme-panel{position:static;min-width:0;box-shadow:none;margin-top:8px}.yi-mobile-menu .yi-theme>summary .yr-sr{position:static;width:auto;height:auto;clip:auto;clip-path:none;overflow:visible}
 .yi-scroll:has(.yr-flow[data-main-step="2"]){padding:8px 12px;scroll-padding:12px}
 .yr-flow[data-main-step="2"] .yr-compact-heading{flex-wrap:wrap;gap:4px 8px;min-height:0}.yr-flow[data-main-step="2"] .yr-compact-heading .yr-top{flex-basis:auto;border:0}.yr-flow[data-main-step="2"] .yr-title{font-size:16px}.yr-flow[data-main-step="2"] .yr-heading{margin-left:auto}
 .pro-identity-compact{display:grid;grid-template-columns:56px minmax(0,1fr) auto;padding:8px;gap:8px}.pro-identity-compact .pro-identity-image{width:56px}.pro-identity-compact p{font-size:12px;overflow-wrap:anywhere;margin:0}.pro-identity-compact h2{font-size:14px}.v7-details{display:inline-flex!important;min-height:44px;padding:6px 8px;font-size:12px}
 .yi-scroll .yr-inspection-split>section.yr-card{padding:12px;min-width:0;overflow:visible}.yi-scroll #yr-inspect{overflow:visible;gap:8px}
 .yi-scroll #yr-inspect .yg-progress-head{gap:6px}.yi-scroll #yr-inspect .yg-progress-head strong{font-size:16px}.yi-scroll #yr-inspect .yg-progress-head span{font-size:12px}
 .yi-scroll #yr-inspect .yg-help-row{display:flex;align-items:center;gap:8px}.yi-scroll #yr-inspect .yg-help-row p{font-size:13px;flex:1;margin:0}.yi-scroll #yr-inspect .yg-help-trigger{min-height:44px;padding:6px 8px;font-size:12px;white-space:normal}
 .yi-scroll #yr-inspect .yr-choice{min-height:44px;padding:8px;font-size:14px}.yi-scroll #yr-inspect .yg-evidence-column{padding-top:8px;gap:4px}
 .yi-scroll #yr-inspect .pro-gallery .yr-upload,.yi-scroll #yr-inspect .pro-gallery .yr-photos img{width:104px;height:78px;max-height:78px}.yi-scroll #yr-inspect .pro-gallery .yr-photos a{width:104px}
 .yi-footer.pro-task-footer{position:static;padding:8px 12px calc(8px + env(safe-area-inset-bottom,0px))}.yi-footer.pro-task-footer .yg-actions{display:flex;flex-wrap:nowrap;width:100%;margin:0;gap:8px}.yi-footer.pro-task-footer .yg-actions>.ui-button{flex:1 1 0;width:auto;min-width:0!important;min-height:44px;font-size:14px}.yi-footer.pro-task-footer .yg-actions>#yg-next,.yi-footer.pro-task-footer .yg-actions>#yg-submit{flex:1.6 1 0}
 .v7-sheet{position:fixed;inset:auto 0 0;margin:0;width:100%;max-width:100%;max-height:85dvh;overflow:auto;padding:16px 16px calc(16px + env(safe-area-inset-bottom,0px));border:0;border-radius:16px 16px 0 0;background:var(--surface);color:var(--foreground)}.v7-sheet::backdrop{background:rgb(17 24 39 / .55)}.v7-sheet-head{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:12px}.v7-sheet-head h2{font-size:18px;margin:0}.v7-sheet .yr-context{display:grid;gap:8px;min-width:0;height:auto;overflow:visible}.v7-sheet .pro-checklist li{min-height:44px}
}
</style>
<style>
/* Evidence belongs beside the camera guide, not below the damage form. */
#yr-inspect .yg-evidence-column{display:grid;gap:6px;min-width:0;align-content:start}
#yr-inspect .yg-evidence-column:has(.yg-file:focus-visible) .yr-upload{outline:2px solid var(--focus);outline-offset:3px}
#yr-inspect .yg-evidence-column .yr-photos{grid-template-columns:repeat(2,minmax(0,1fr));gap:6px}
#yr-inspect .yg-evidence-column .yr-photos a{display:block;min-width:0}
#yr-inspect .yg-evidence-column .yr-photos img{height:72px;max-height:72px;width:100%;object-fit:contain;background:var(--surface-muted)}
#yr-inspect .yg-draft-evidence{gap:4px}
#yr-inspect [data-remove-photos]{min-height:44px;padding:5px 10px;font-size:var(--text-sm)}
#yr-inspect .yg-damage-fields{gap:6px;padding:8px}
#yr-inspect .yg-damage-fields textarea{min-height:72px;resize:vertical}
.yr-rental-details summary{cursor:pointer;font-weight:600;min-height:32px;align-content:center}
.yr-rental-details[open] summary{margin-bottom:6px}
@media(min-width:1200px) and (min-height:650px){
 .yi-scroll .yr-inspection-split{grid-template-columns:minmax(0,1.5fr) minmax(0,1fr)}
 .yi-scroll .yr-inspection-split .yr-context-v2 .yr-context-image .vehicle-image{height:clamp(100px,17dvh,180px);max-height:180px}
 .yi-scroll .yr-inspection-split .yr-context-v2{gap:6px!important}
 .yi-scroll .yr-inspection-split .yr-context-section{gap:4px;padding-top:6px}
 .yi-scroll .yg-guide img{height:clamp(85px,15dvh,145px)}
 .yi-scroll #yr-inspect .yg-stage[data-area]:not([hidden]){grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:12px}
 .yi-scroll #yr-inspect .yg-fields-column,.yi-scroll #yr-inspect .yg-guide-column{gap:6px}
 .yi-scroll #yr-inspect .yr-choices{gap:6px}
 .yi-scroll #yr-inspect .yr-choice{min-height:44px;padding:7px;gap:5px}
 .yi-scroll #yr-inspect .yr-choice svg{display:none}
 .yi-scroll #yr-inspect .yg-evidence-column .yr-upload{padding:8px;gap:4px}
}
/* Narrow or short windows: one workspace scroll, never nested clipped cards. */
@media(max-width:1199px),(max-height:649px){
 .yi-scroll .yr-flow[data-main-step="2"]{height:auto;grid-template-rows:auto auto}
 .yi-scroll .yr-inspection-split>section,.yi-scroll #yr-inspect,.yi-scroll #yr-inspect>.yg-stage:not([hidden]),.yi-scroll .yr-inspection-split .yr-context-v2{overflow:visible;min-height:0}
 .yi-scroll .yr-inspection-split{grid-template-columns:minmax(0,1fr)}
 .yi-scroll #yr-inspect .yg-stage[data-area]:not([hidden]){grid-template-columns:minmax(0,1fr)}
 .yi-scroll #yr-inspect>.yg-actions{position:sticky;bottom:0;z-index:2;background:var(--surface)}
}
/* V7 mobile adaptive workspace; desktop V6 unchanged. */
.v7-details{display:none!important}.v7-sheet:not([open]){display:none}
@media(max-width:850px){
 .yi-header{display:grid;grid-template-columns:44px minmax(0,1fr) auto;gap:4px 8px;padding:6px 12px;align-items:center}
 .yi-header .brand{min-width:0;font-size:14px;gap:6px;white-space:normal}.yi-header .brand__mark{flex:none}
 .yi-header .yi-save{font-size:12px;max-width:85px;overflow-wrap:anywhere;margin:0;text-align:right}
 .yi-header .yi-progress{grid-column:1/-1;padding:0}.yi-header .yr-steps{gap:4px;margin:0;display:grid;grid-template-columns:repeat(5,minmax(0,1fr))}
 .yi-header .yr-steps li{font-size:10px;gap:2px;padding:2px 0}.yi-header .yr-step-number{width:20px;height:20px}
 .yi-mobile-menu .yi-theme{margin-top:16px}.yi-mobile-menu .yi-theme>summary{width:100%;display:flex;gap:8px;justify-content:flex-start;padding:8px}.yi-mobile-menu .yi-theme-panel{position:static;min-width:0;box-shadow:none;margin-top:8px}.yi-mobile-menu .yi-theme>summary .yr-sr{position:static;width:auto;height:auto;clip:auto;clip-path:none;overflow:visible}
 .yi-scroll:has(.yr-flow[data-main-step="2"]){padding:8px 12px;scroll-padding:12px}
 .yr-flow[data-main-step="2"] .yr-compact-heading{flex-wrap:wrap;gap:4px 8px;min-height:0}.yr-flow[data-main-step="2"] .yr-compact-heading .yr-top{flex-basis:auto;border:0}.yr-flow[data-main-step="2"] .yr-title{font-size:16px}.yr-flow[data-main-step="2"] .yr-heading{margin-left:auto}
 .pro-identity-compact{display:grid;grid-template-columns:56px minmax(0,1fr) auto;padding:8px;gap:8px}.pro-identity-compact .pro-identity-image{width:56px}.pro-identity-compact p{font-size:12px;overflow-wrap:anywhere;margin:0}.pro-identity-compact h2{font-size:14px}.v7-details{display:inline-flex!important;min-height:44px;padding:6px 8px;font-size:12px}
 .yi-scroll .yr-inspection-split>section.yr-card{padding:12px;min-width:0;overflow:visible}.yi-scroll #yr-inspect{overflow:visible;gap:8px}
 .yi-scroll #yr-inspect .yg-progress-head{gap:6px}.yi-scroll #yr-inspect .yg-progress-head strong{font-size:16px}.yi-scroll #yr-inspect .yg-progress-head span{font-size:12px}
 .yi-scroll #yr-inspect .yg-help-row{display:flex;align-items:center;gap:8px}.yi-scroll #yr-inspect .yg-help-row p{font-size:13px;flex:1;margin:0}.yi-scroll #yr-inspect .yg-help-trigger{min-height:44px;padding:6px 8px;font-size:12px;white-space:normal}
 .yi-scroll #yr-inspect .yr-choice{min-height:44px;padding:8px;font-size:14px}.yi-scroll #yr-inspect .yg-evidence-column{padding-top:8px;gap:4px}
 .yi-scroll #yr-inspect .pro-gallery .yr-upload,.yi-scroll #yr-inspect .pro-gallery .yr-photos img{width:104px;height:78px;max-height:78px}.yi-scroll #yr-inspect .pro-gallery .yr-photos a{width:104px}
 .yi-footer.pro-task-footer{position:static;padding:8px 12px calc(8px + env(safe-area-inset-bottom,0px))}.yi-footer.pro-task-footer .yg-actions{display:flex;flex-wrap:nowrap;width:100%;margin:0;gap:8px}.yi-footer.pro-task-footer .yg-actions>.ui-button{flex:1 1 0;width:auto;min-width:0!important;min-height:44px;font-size:14px}.yi-footer.pro-task-footer .yg-actions>#yg-next,.yi-footer.pro-task-footer .yg-actions>#yg-submit{flex:1.6 1 0}
 .v7-sheet{position:fixed;inset:auto 0 0;margin:0;width:100%;max-width:100%;max-height:85dvh;overflow:auto;padding:16px 16px calc(16px + env(safe-area-inset-bottom,0px));border:0;border-radius:16px 16px 0 0;background:var(--surface);color:var(--foreground)}.v7-sheet::backdrop{background:rgb(17 24 39 / .55)}.v7-sheet-head{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:12px}.v7-sheet-head h2{font-size:18px;margin:0}.v7-sheet .yr-context{display:grid;gap:8px;min-width:0;height:auto;overflow:visible}.v7-sheet .pro-checklist li{min-height:44px}
}
</style>

<style>
/* Task-first workspace: stable regions across condition changes. */
.yi-scroll #yr-inspect .yg-stage[data-area]:not([hidden]){display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);grid-template-areas:"guide fields" "evidence fields";align-content:start;align-items:start;gap:16px}
#yr-inspect .yg-guide-column{grid-area:guide}
#yr-inspect .yg-fields-column{grid-area:fields}
#yr-inspect .yg-evidence-column{grid-area:evidence;border-top:1px solid var(--border);padding-top:12px}
#yr-inspect .yg-stage[data-area]:not(:has([data-damage-fields]:not([hidden]))) {grid-template-areas:"guide fields" "guide evidence"}
#yr-inspect .yg-damage-pair{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
#yr-inspect .yg-damage-pair>div{display:grid;gap:6px;min-width:0}
#yr-inspect .yg-damage-fields{padding:12px;gap:10px}
#yr-inspect .yg-damage-fields textarea{min-height:76px}
.yi-scroll #yr-inspect .yr-choice{min-height:48px;justify-content:flex-start}
.yi-scroll #yr-inspect .yg-guide img{height:clamp(130px,23vh,210px);width:100%}
#yr-inspect .yg-evidence-column .yr-photos{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}
#yr-inspect .yg-evidence-column .yr-photos img{height:88px;max-height:88px;object-fit:cover}
#yr-inspect .yg-evidence-column [data-remove-photos]{min-height:44px;font-size:var(--text-sm)}
.yi-scroll .yr-context-v2 .yr-context-image .vehicle-image{height:auto;aspect-ratio: 2/1;max-height:190px}
.yi-scroll .yr-context-v2 .yr-context-image img{object-fit:cover;width:100%;height:100%}
.yi-scroll .yr-context-v2 .yr-context-section{gap:5px}
@media(min-width:1200px){.yi-scroll .yr-inspection-split{grid-template-columns:minmax(0,1.85fr) minmax(0,1fr)}}
/* A single scroll surface is safer than clipped nested panels. */
.yi-scroll .yr-flow[data-main-step="2"]{height:auto;min-height:100%;grid-template-rows:auto minmax(0,1fr)}
.yi-scroll .yr-inspection-split>section,.yi-scroll #yr-inspect,.yi-scroll #yr-inspect>.yg-stage:not([hidden]),.yi-scroll .yr-inspection-split .yr-context-v2{overflow:visible;min-height:0}
.yi-scroll #yr-inspect>.yg-actions{position:sticky;bottom:0;z-index:2;background:var(--surface);margin-top:auto}
@media(max-width:760px){.yi-scroll #yr-inspect .yg-stage[data-area]:not([hidden]){grid-template-columns:minmax(0,1fr);grid-template-areas:"guide" "fields" "evidence"}.yi-scroll #yr-inspect .yg-stage[data-area]:not(:has([data-damage-fields]:not([hidden]))){grid-template-areas:"guide" "fields" "evidence"}#yr-inspect .yg-damage-pair{grid-template-columns:minmax(0,1fr)}}
/* V7 mobile adaptive workspace; desktop V6 unchanged. */
.v7-details{display:none!important}.v7-sheet:not([open]){display:none}
@media(max-width:850px){
 .yi-header{display:grid;grid-template-columns:44px minmax(0,1fr) auto;gap:4px 8px;padding:6px 12px;align-items:center}
 .yi-header .brand{min-width:0;font-size:14px;gap:6px;white-space:normal}.yi-header .brand__mark{flex:none}
 .yi-header .yi-save{font-size:12px;max-width:85px;overflow-wrap:anywhere;margin:0;text-align:right}
 .yi-header .yi-progress{grid-column:1/-1;padding:0}.yi-header .yr-steps{gap:4px;margin:0;display:grid;grid-template-columns:repeat(5,minmax(0,1fr))}
 .yi-header .yr-steps li{font-size:10px;gap:2px;padding:2px 0}.yi-header .yr-step-number{width:20px;height:20px}
 .yi-mobile-menu .yi-theme{margin-top:16px}.yi-mobile-menu .yi-theme>summary{width:100%;display:flex;gap:8px;justify-content:flex-start;padding:8px}.yi-mobile-menu .yi-theme-panel{position:static;min-width:0;box-shadow:none;margin-top:8px}.yi-mobile-menu .yi-theme>summary .yr-sr{position:static;width:auto;height:auto;clip:auto;clip-path:none;overflow:visible}
 .yi-scroll:has(.yr-flow[data-main-step="2"]){padding:8px 12px;scroll-padding:12px}
 .yr-flow[data-main-step="2"] .yr-compact-heading{flex-wrap:wrap;gap:4px 8px;min-height:0}.yr-flow[data-main-step="2"] .yr-compact-heading .yr-top{flex-basis:auto;border:0}.yr-flow[data-main-step="2"] .yr-title{font-size:16px}.yr-flow[data-main-step="2"] .yr-heading{margin-left:auto}
 .pro-identity-compact{display:grid;grid-template-columns:56px minmax(0,1fr) auto;padding:8px;gap:8px}.pro-identity-compact .pro-identity-image{width:56px}.pro-identity-compact p{font-size:12px;overflow-wrap:anywhere;margin:0}.pro-identity-compact h2{font-size:14px}.v7-details{display:inline-flex!important;min-height:44px;padding:6px 8px;font-size:12px}
 .yi-scroll .yr-inspection-split>section.yr-card{padding:12px;min-width:0;overflow:visible}.yi-scroll #yr-inspect{overflow:visible;gap:8px}
 .yi-scroll #yr-inspect .yg-progress-head{gap:6px}.yi-scroll #yr-inspect .yg-progress-head strong{font-size:16px}.yi-scroll #yr-inspect .yg-progress-head span{font-size:12px}
 .yi-scroll #yr-inspect .yg-help-row{display:flex;align-items:center;gap:8px}.yi-scroll #yr-inspect .yg-help-row p{font-size:13px;flex:1;margin:0}.yi-scroll #yr-inspect .yg-help-trigger{min-height:44px;padding:6px 8px;font-size:12px;white-space:normal}
 .yi-scroll #yr-inspect .yr-choice{min-height:44px;padding:8px;font-size:14px}.yi-scroll #yr-inspect .yg-evidence-column{padding-top:8px;gap:4px}
 .yi-scroll #yr-inspect .pro-gallery .yr-upload,.yi-scroll #yr-inspect .pro-gallery .yr-photos img{width:104px;height:78px;max-height:78px}.yi-scroll #yr-inspect .pro-gallery .yr-photos a{width:104px}
 .yi-footer.pro-task-footer{position:static;padding:8px 12px calc(8px + env(safe-area-inset-bottom,0px))}.yi-footer.pro-task-footer .yg-actions{display:flex;flex-wrap:nowrap;width:100%;margin:0;gap:8px}.yi-footer.pro-task-footer .yg-actions>.ui-button{flex:1 1 0;width:auto;min-width:0!important;min-height:44px;font-size:14px}.yi-footer.pro-task-footer .yg-actions>#yg-next,.yi-footer.pro-task-footer .yg-actions>#yg-submit{flex:1.6 1 0}
 .v7-sheet{position:fixed;inset:auto 0 0;margin:0;width:100%;max-width:100%;max-height:85dvh;overflow:auto;padding:16px 16px calc(16px + env(safe-area-inset-bottom,0px));border:0;border-radius:16px 16px 0 0;background:var(--surface);color:var(--foreground)}.v7-sheet::backdrop{background:rgb(17 24 39 / .55)}.v7-sheet-head{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:12px}.v7-sheet-head h2{font-size:18px;margin:0}.v7-sheet .yr-context{display:grid;gap:8px;min-width:0;height:auto;overflow:visible}.v7-sheet .pro-checklist li{min-height:44px}
}
</style>
<style>
/* Professional inspection workspace: identity, checklist rail, single task surface. */
.yi-scroll .yr-flow[data-main-step="2"]{display:flex;flex-direction:column;gap:12px;max-width:1500px;height:auto;min-height:100%;overflow:visible}
.pro-identity{display:flex;align-items:center;gap:16px;padding:12px 16px;background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);min-width:0}
.pro-identity h2{font-size:var(--text-xl);margin:0 0 4px}.pro-identity p{margin:0;overflow-wrap:anywhere}.pro-identity-image{width:120px;flex:none}.pro-identity-image .vehicle-image{aspect-ratio:2/1;max-height:64px}.pro-identity-image img{object-fit:contain!important}
.yi-scroll .yr-inspection-split{display:grid;grid-template-columns:minmax(220px,280px) minmax(0,1fr);gap:0;align-items:stretch;background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);flex:1;min-height:0;overflow:visible}
.yi-scroll .yr-inspection-split>.yr-card{grid-column:2;grid-row:1;border:0;border-radius:0;background:transparent;padding:20px;min-width:0;overflow:visible;height:auto}
.yi-scroll .yr-inspection-split>.yr-context{grid-column:1;grid-row:1;background:var(--surface-muted);border-right:1px solid var(--border);border-radius:var(--radius-lg) 0 0 var(--radius-lg);padding:16px;align-content:start;gap:12px;overflow:visible}
.pro-checklist h3{font-size:var(--text-md);margin:0 0 6px}.pro-checklist ol{list-style:none;margin:10px 0 0;padding:0;display:grid;gap:4px}.pro-checklist li{display:flex;align-items:center;gap:10px;min-height:36px;padding:6px 8px;border-radius:var(--radius-md);font-size:var(--text-sm);color:var(--foreground-muted)}.pro-stage-dot{width:14px;height:14px;border:2px solid currentColor;border-radius:50%;flex:none}.pro-checklist li.is-current{background:color-mix(in srgb,var(--info) 10%,var(--surface));color:var(--info);font-weight:600}.pro-checklist li.is-done{color:var(--success)}.pro-checklist li.is-done .pro-stage-dot{background:currentColor}.pro-checklist li.is-current .pro-stage-dot{border-width:4px}
.yi-scroll #yr-inspect{height:auto;overflow:visible;gap:12px}.yi-scroll #yr-inspect>.yg-stage:not([hidden]){flex:none;overflow:visible;min-height:0}.yi-scroll #yr-inspect .yg-stage[data-area]:not([hidden]){grid-template-columns:minmax(0,1fr) minmax(0,1fr);grid-template-areas:"guide fields" "evidence evidence";gap:16px;align-items:start}.yi-scroll #yr-inspect .yg-stage[data-area]:not(:has([data-damage-fields]:not([hidden]))){grid-template-areas:"guide fields" "guide evidence"}.yi-scroll #yr-inspect .yg-guide img{height:clamp(130px,22dvh,200px);object-fit:contain}.yi-scroll #yr-inspect .yr-choice{min-height:48px}.yi-scroll #yr-inspect .yg-evidence-column{padding:12px 0 0}.yi-scroll #yr-inspect .yg-evidence-column .yr-photos{grid-template-columns:repeat(2,minmax(0,120px))}.yi-scroll #yr-inspect .yg-evidence-column .yr-photos img{height:80px;object-fit:cover}.yi-scroll #yr-inspect .yg-damage-fields textarea{min-height:72px}.yi-scroll #yr-inspect .yg-damage-fields{padding:8px}.yi-scroll .yr-context-v2 .yr-context-mileages{grid-template-columns:1fr}.yi-scroll .yr-context-v2 .yr-context-section{overflow-wrap:anywhere}.yi-footer .yg-actions{margin:0;border:0;padding:0;width:100%}.yi-footer .yg-actions .ui-button{min-height:44px}
@media(max-width:1100px){.yi-scroll .yr-inspection-split{grid-template-columns:minmax(180px,230px) minmax(0,1fr)}.yi-scroll #yr-inspect .yg-damage-pair{grid-template-columns:1fr}}
@media(max-width:850px){.yi-scroll .yr-inspection-split{grid-template-columns:minmax(0,1fr)}.yi-scroll .yr-inspection-split>.yr-card{grid-column:1;grid-row:1;padding:16px}.yi-scroll .yr-inspection-split>.yr-context{grid-column:1;grid-row:2;border-right:0;border-top:1px solid var(--border);border-radius:0 0 var(--radius-lg) var(--radius-lg)}.yi-scroll #yr-inspect .yg-stage[data-area]:not([hidden]),.yi-scroll #yr-inspect .yg-stage[data-area]:not(:has([data-damage-fields]:not([hidden]))){grid-template-columns:1fr;grid-template-areas:"guide" "fields" "evidence"}.pro-identity-image{width:84px}}
/* V7 mobile adaptive workspace; desktop V6 unchanged. */
.v7-details{display:none!important}.v7-sheet:not([open]){display:none}
@media(max-width:850px){
 .yi-header{display:grid;grid-template-columns:44px minmax(0,1fr) auto;gap:4px 8px;padding:6px 12px;align-items:center}
 .yi-header .brand{min-width:0;font-size:14px;gap:6px;white-space:normal}.yi-header .brand__mark{flex:none}
 .yi-header .yi-save{font-size:12px;max-width:85px;overflow-wrap:anywhere;margin:0;text-align:right}
 .yi-header .yi-progress{grid-column:1/-1;padding:0}.yi-header .yr-steps{gap:4px;margin:0;display:grid;grid-template-columns:repeat(5,minmax(0,1fr))}
 .yi-header .yr-steps li{font-size:10px;gap:2px;padding:2px 0}.yi-header .yr-step-number{width:20px;height:20px}
 .yi-mobile-menu .yi-theme{margin-top:16px}.yi-mobile-menu .yi-theme>summary{width:100%;display:flex;gap:8px;justify-content:flex-start;padding:8px}.yi-mobile-menu .yi-theme-panel{position:static;min-width:0;box-shadow:none;margin-top:8px}.yi-mobile-menu .yi-theme>summary .yr-sr{position:static;width:auto;height:auto;clip:auto;clip-path:none;overflow:visible}
 .yi-scroll:has(.yr-flow[data-main-step="2"]){padding:8px 12px;scroll-padding:12px}
 .yr-flow[data-main-step="2"] .yr-compact-heading{flex-wrap:wrap;gap:4px 8px;min-height:0}.yr-flow[data-main-step="2"] .yr-compact-heading .yr-top{flex-basis:auto;border:0}.yr-flow[data-main-step="2"] .yr-title{font-size:16px}.yr-flow[data-main-step="2"] .yr-heading{margin-left:auto}
 .pro-identity-compact{display:grid;grid-template-columns:56px minmax(0,1fr) auto;padding:8px;gap:8px}.pro-identity-compact .pro-identity-image{width:56px}.pro-identity-compact p{font-size:12px;overflow-wrap:anywhere;margin:0}.pro-identity-compact h2{font-size:14px}.v7-details{display:inline-flex!important;min-height:44px;padding:6px 8px;font-size:12px}
 .yi-scroll .yr-inspection-split>section.yr-card{padding:12px;min-width:0;overflow:visible}.yi-scroll #yr-inspect{overflow:visible;gap:8px}
 .yi-scroll #yr-inspect .yg-progress-head{gap:6px}.yi-scroll #yr-inspect .yg-progress-head strong{font-size:16px}.yi-scroll #yr-inspect .yg-progress-head span{font-size:12px}
 .yi-scroll #yr-inspect .yg-help-row{display:flex;align-items:center;gap:8px}.yi-scroll #yr-inspect .yg-help-row p{font-size:13px;flex:1;margin:0}.yi-scroll #yr-inspect .yg-help-trigger{min-height:44px;padding:6px 8px;font-size:12px;white-space:normal}
 .yi-scroll #yr-inspect .yr-choice{min-height:44px;padding:8px;font-size:14px}.yi-scroll #yr-inspect .yg-evidence-column{padding-top:8px;gap:4px}
 .yi-scroll #yr-inspect .pro-gallery .yr-upload,.yi-scroll #yr-inspect .pro-gallery .yr-photos img{width:104px;height:78px;max-height:78px}.yi-scroll #yr-inspect .pro-gallery .yr-photos a{width:104px}
 .yi-footer.pro-task-footer{position:static;padding:8px 12px calc(8px + env(safe-area-inset-bottom,0px))}.yi-footer.pro-task-footer .yg-actions{display:flex;flex-wrap:nowrap;width:100%;margin:0;gap:8px}.yi-footer.pro-task-footer .yg-actions>.ui-button{flex:1 1 0;width:auto;min-width:0!important;min-height:44px;font-size:14px}.yi-footer.pro-task-footer .yg-actions>#yg-next,.yi-footer.pro-task-footer .yg-actions>#yg-submit{flex:1.6 1 0}
 .v7-sheet{position:fixed;inset:auto 0 0;margin:0;width:100%;max-width:100%;max-height:85dvh;overflow:auto;padding:16px 16px calc(16px + env(safe-area-inset-bottom,0px));border:0;border-radius:16px 16px 0 0;background:var(--surface);color:var(--foreground)}.v7-sheet::backdrop{background:rgb(17 24 39 / .55)}.v7-sheet-head{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:12px}.v7-sheet-head h2{font-size:18px;margin:0}.v7-sheet .yr-context{display:grid;gap:8px;min-width:0;height:auto;overflow:visible}.v7-sheet .pro-checklist li{min-height:44px}
}
</style>

<style>
/* V3: actual single-column task sequence; no condition-dependent relocation. */
.yi-scroll #yr-inspect .yg-stage[data-area]:not([hidden]),
.yi-scroll #yr-inspect .yg-stage[data-area]:not(:has([data-damage-fields]:not([hidden]))):not([hidden]){display:grid;grid-template-columns:minmax(0,1fr);grid-template-areas:"guide" "fields" "evidence";gap:12px;width:100%;max-width:960px;margin-inline:auto;align-content:start}
.yi-scroll #yr-inspect>.yg-progress{max-width:960px;width:100%;margin-inline:auto;background:transparent;padding:0 0 8px;border-bottom:1px solid var(--border);border-radius:0}
.yi-scroll #yr-inspect .yg-progress-head strong{font-size:var(--text-xl)}
.yi-scroll #yr-inspect .yg-segments{display:none}
.yi-scroll #yr-inspect .yg-guide img{height:clamp(100px,17dvh,180px);max-height:none;object-fit:contain}
.yi-scroll #yr-inspect .yg-guide figcaption{justify-content:center;text-align:center;padding:6px 10px}
.yi-scroll #yr-inspect .yr-choices{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.yi-scroll #yr-inspect .yr-choice{display:flex;justify-content:center;align-items:center;min-height:52px;padding:10px;gap:8px}
.yi-scroll #yr-inspect .yr-choice svg{display:block;width:20px;height:20px}
.yi-scroll #yr-inspect .yg-damage-pair{grid-template-columns:repeat(2,minmax(0,1fr))}
.yi-scroll #yr-inspect .yg-damage-fields textarea{min-height:64px}
.yi-scroll #yr-inspect .yg-evidence-column{gap:8px;padding-top:10px}
.pro-evidence-heading{display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap}.pro-evidence-heading h4{margin:0;font-size:var(--text-base)}.pro-evidence-heading h4 span{font-size:var(--text-sm);font-weight:400;margin-left:8px}
.pro-gallery{display:flex;flex-wrap:wrap;gap:10px;align-items:flex-start;min-width:0}
.yi-scroll #yr-inspect .pro-gallery .yr-upload{display:flex;flex-direction:column;justify-content:center;align-items:center;gap:6px;width:112px;height:84px;min-height:84px;padding:8px;box-sizing:border-box;order:2;color:var(--action)}
.yi-scroll #yr-inspect .pro-gallery .yr-photos{display:flex;flex-wrap:wrap;gap:8px}.yi-scroll #yr-inspect .pro-gallery .yr-photos:empty{display:none}.yi-scroll #yr-inspect .pro-gallery .yr-photos a{width:112px;flex:none}.yi-scroll #yr-inspect .pro-gallery .yr-photos img{width:112px;height:84px;max-height:84px;object-fit:cover}
.yi-scroll #yr-inspect .pro-gallery .yg-draft-evidence{display:grid;gap:4px}.yi-scroll #yr-inspect .pro-gallery [data-remove-photos]{min-height:44px;padding:4px 8px;font-size:var(--text-sm)}
.pro-readings{border-top:1px solid var(--border);padding-top:10px}.pro-readings summary{cursor:pointer;font-weight:600;min-height:44px;align-content:center}.pro-readings[open] summary{margin-bottom:8px}
.yi-scroll .yr-inspection-split>.yr-card{align-content:start}.yi-scroll .yr-inspection-split>.yr-context{align-content:start}.yi-scroll .yr-inspection-split{flex:0 0 auto}
.yi-footer.pro-task-footer .yg-actions{max-width:1450px;margin-inline:auto;width:100%;justify-content:space-between}.yi-footer.pro-task-footer .yg-actions>#yg-next,.yi-footer.pro-task-footer .yg-actions>#yg-submit{margin-left:auto;min-width:144px}
@media(max-width:850px){.yi-scroll #yr-inspect .yg-damage-pair{grid-template-columns:minmax(0,1fr)}.yi-scroll .yr-inspection-split>.yr-context{display:grid}.yi-footer.pro-task-footer .yg-actions{max-width:none}}
@media(max-width:420px){.yi-scroll #yr-inspect .yr-choices{grid-template-columns:minmax(0,1fr)}}
/* V7 mobile adaptive workspace; desktop V6 unchanged. */
.v7-details{display:none!important}.v7-sheet:not([open]){display:none}
@media(max-width:850px){
 .yi-header{display:grid;grid-template-columns:44px minmax(0,1fr) auto;gap:4px 8px;padding:6px 12px;align-items:center}
 .yi-header .brand{min-width:0;font-size:14px;gap:6px;white-space:normal}.yi-header .brand__mark{flex:none}
 .yi-header .yi-save{font-size:12px;max-width:85px;overflow-wrap:anywhere;margin:0;text-align:right}
 .yi-header .yi-progress{grid-column:1/-1;padding:0}.yi-header .yr-steps{gap:4px;margin:0;display:grid;grid-template-columns:repeat(5,minmax(0,1fr))}
 .yi-header .yr-steps li{font-size:10px;gap:2px;padding:2px 0}.yi-header .yr-step-number{width:20px;height:20px}
 .yi-mobile-menu .yi-theme{margin-top:16px}.yi-mobile-menu .yi-theme>summary{width:100%;display:flex;gap:8px;justify-content:flex-start;padding:8px}.yi-mobile-menu .yi-theme-panel{position:static;min-width:0;box-shadow:none;margin-top:8px}.yi-mobile-menu .yi-theme>summary .yr-sr{position:static;width:auto;height:auto;clip:auto;clip-path:none;overflow:visible}
 .yi-scroll:has(.yr-flow[data-main-step="2"]){padding:8px 12px;scroll-padding:12px}
 .yr-flow[data-main-step="2"] .yr-compact-heading{flex-wrap:wrap;gap:4px 8px;min-height:0}.yr-flow[data-main-step="2"] .yr-compact-heading .yr-top{flex-basis:auto;border:0}.yr-flow[data-main-step="2"] .yr-title{font-size:16px}.yr-flow[data-main-step="2"] .yr-heading{margin-left:auto}
 .pro-identity-compact{display:grid;grid-template-columns:56px minmax(0,1fr) auto;padding:8px;gap:8px}.pro-identity-compact .pro-identity-image{width:56px}.pro-identity-compact p{font-size:12px;overflow-wrap:anywhere;margin:0}.pro-identity-compact h2{font-size:14px}.v7-details{display:inline-flex!important;min-height:44px;padding:6px 8px;font-size:12px}
 .yi-scroll .yr-inspection-split>section.yr-card{padding:12px;min-width:0;overflow:visible}.yi-scroll #yr-inspect{overflow:visible;gap:8px}
 .yi-scroll #yr-inspect .yg-progress-head{gap:6px}.yi-scroll #yr-inspect .yg-progress-head strong{font-size:16px}.yi-scroll #yr-inspect .yg-progress-head span{font-size:12px}
 .yi-scroll #yr-inspect .yg-help-row{display:flex;align-items:center;gap:8px}.yi-scroll #yr-inspect .yg-help-row p{font-size:13px;flex:1;margin:0}.yi-scroll #yr-inspect .yg-help-trigger{min-height:44px;padding:6px 8px;font-size:12px;white-space:normal}
 .yi-scroll #yr-inspect .yr-choice{min-height:44px;padding:8px;font-size:14px}.yi-scroll #yr-inspect .yg-evidence-column{padding-top:8px;gap:4px}
 .yi-scroll #yr-inspect .pro-gallery .yr-upload,.yi-scroll #yr-inspect .pro-gallery .yr-photos img{width:104px;height:78px;max-height:78px}.yi-scroll #yr-inspect .pro-gallery .yr-photos a{width:104px}
 .yi-footer.pro-task-footer{position:static;padding:8px 12px calc(8px + env(safe-area-inset-bottom,0px))}.yi-footer.pro-task-footer .yg-actions{display:flex;flex-wrap:nowrap;width:100%;margin:0;gap:8px}.yi-footer.pro-task-footer .yg-actions>.ui-button{flex:1 1 0;width:auto;min-width:0!important;min-height:44px;font-size:14px}.yi-footer.pro-task-footer .yg-actions>#yg-next,.yi-footer.pro-task-footer .yg-actions>#yg-submit{flex:1.6 1 0}
 .v7-sheet{position:fixed;inset:auto 0 0;margin:0;width:100%;max-width:100%;max-height:85dvh;overflow:auto;padding:16px 16px calc(16px + env(safe-area-inset-bottom,0px));border:0;border-radius:16px 16px 0 0;background:var(--surface);color:var(--foreground)}.v7-sheet::backdrop{background:rgb(17 24 39 / .55)}.v7-sheet-head{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:12px}.v7-sheet-head h2{font-size:18px;margin:0}.v7-sheet .yr-context{display:grid;gap:8px;min-width:0;height:auto;overflow:visible}.v7-sheet .pro-checklist li{min-height:44px}
}
</style>
<style>
/* V4: contextual guidance, outside the task layout. */
#yr-inspect .yg-help-row{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
#yr-inspect .yg-help-row p{flex:1 1 220px;margin:0}
#yr-inspect .yg-help-trigger{min-height:44px;display:inline-flex;align-items:center;gap:8px;flex:none}
#yr-inspect .yg-help-dialog:not([open]){display:none!important}
#yr-inspect .yg-help-dialog{position:fixed;inset:0 0 0 auto;margin:0;width:min(480px,100%);max-width:100%;height:100dvh;max-height:100dvh;box-sizing:border-box;overflow:auto;padding:24px;background:var(--surface);color:var(--foreground);border:0;border-left:1px solid var(--border);box-shadow:-12px 0 40px #0002}
#yr-inspect .yg-help-dialog::backdrop{background:rgba(15,23,42,.45)}
#yr-inspect .yg-help-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px}
#yr-inspect .yg-help-head h2{font-size:var(--text-xl);margin:0}
#yr-inspect .yg-help-dialog .yg-guide{margin:16px 0 0}
.yi-scroll #yr-inspect .yg-help-dialog .yg-guide img{width:100%;height:auto;max-height:360px;object-fit:contain}
.yi-scroll #yr-inspect .yg-stage[data-area]:not([hidden]){max-width:800px;gap:16px}
.yi-scroll #yr-inspect>.yg-progress{max-width:800px}
.yi-scroll #yr-inspect .pro-gallery .yg-draft-evidence[hidden]{display:none!important}
.yi-scroll #yr-inspect .pro-gallery{gap:12px}
.yi-scroll #yr-inspect .pro-gallery .yr-upload,.yi-scroll #yr-inspect .pro-gallery .yr-photos img{width:144px;height:108px;max-height:108px}
.yi-scroll #yr-inspect .pro-gallery .yr-photos a{width:144px}
.pro-checklist ol{gap:2px}
@media(max-width:640px){#yr-inspect .yg-help-dialog{inset:auto 0 0;margin:0;width:100%;height:auto;max-height:85dvh;border:0;border-radius:16px 16px 0 0;padding:20px}#yr-inspect .yg-help-row{align-items:flex-start}}
/* V7 mobile adaptive workspace; desktop V6 unchanged. */
.v7-details{display:none!important}.v7-sheet:not([open]){display:none}
@media(max-width:850px){
 .yi-header{display:grid;grid-template-columns:44px minmax(0,1fr) auto;gap:4px 8px;padding:6px 12px;align-items:center}
 .yi-header .brand{min-width:0;font-size:14px;gap:6px;white-space:normal}.yi-header .brand__mark{flex:none}
 .yi-header .yi-save{font-size:12px;max-width:85px;overflow-wrap:anywhere;margin:0;text-align:right}
 .yi-header .yi-progress{grid-column:1/-1;padding:0}.yi-header .yr-steps{gap:4px;margin:0;display:grid;grid-template-columns:repeat(5,minmax(0,1fr))}
 .yi-header .yr-steps li{font-size:10px;gap:2px;padding:2px 0}.yi-header .yr-step-number{width:20px;height:20px}
 .yi-mobile-menu .yi-theme{margin-top:16px}.yi-mobile-menu .yi-theme>summary{width:100%;display:flex;gap:8px;justify-content:flex-start;padding:8px}.yi-mobile-menu .yi-theme-panel{position:static;min-width:0;box-shadow:none;margin-top:8px}.yi-mobile-menu .yi-theme>summary .yr-sr{position:static;width:auto;height:auto;clip:auto;clip-path:none;overflow:visible}
 .yi-scroll:has(.yr-flow[data-main-step="2"]){padding:8px 12px;scroll-padding:12px}
 .yr-flow[data-main-step="2"] .yr-compact-heading{flex-wrap:wrap;gap:4px 8px;min-height:0}.yr-flow[data-main-step="2"] .yr-compact-heading .yr-top{flex-basis:auto;border:0}.yr-flow[data-main-step="2"] .yr-title{font-size:16px}.yr-flow[data-main-step="2"] .yr-heading{margin-left:auto}
 .pro-identity-compact{display:grid;grid-template-columns:56px minmax(0,1fr) auto;padding:8px;gap:8px}.pro-identity-compact .pro-identity-image{width:56px}.pro-identity-compact p{font-size:12px;overflow-wrap:anywhere;margin:0}.pro-identity-compact h2{font-size:14px}.v7-details{display:inline-flex!important;min-height:44px;padding:6px 8px;font-size:12px}
 .yi-scroll .yr-inspection-split>section.yr-card{padding:12px;min-width:0;overflow:visible}.yi-scroll #yr-inspect{overflow:visible;gap:8px}
 .yi-scroll #yr-inspect .yg-progress-head{gap:6px}.yi-scroll #yr-inspect .yg-progress-head strong{font-size:16px}.yi-scroll #yr-inspect .yg-progress-head span{font-size:12px}
 .yi-scroll #yr-inspect .yg-help-row{display:flex;align-items:center;gap:8px}.yi-scroll #yr-inspect .yg-help-row p{font-size:13px;flex:1;margin:0}.yi-scroll #yr-inspect .yg-help-trigger{min-height:44px;padding:6px 8px;font-size:12px;white-space:normal}
 .yi-scroll #yr-inspect .yr-choice{min-height:44px;padding:8px;font-size:14px}.yi-scroll #yr-inspect .yg-evidence-column{padding-top:8px;gap:4px}
 .yi-scroll #yr-inspect .pro-gallery .yr-upload,.yi-scroll #yr-inspect .pro-gallery .yr-photos img{width:104px;height:78px;max-height:78px}.yi-scroll #yr-inspect .pro-gallery .yr-photos a{width:104px}
 .yi-footer.pro-task-footer{position:static;padding:8px 12px calc(8px + env(safe-area-inset-bottom,0px))}.yi-footer.pro-task-footer .yg-actions{display:flex;flex-wrap:nowrap;width:100%;margin:0;gap:8px}.yi-footer.pro-task-footer .yg-actions>.ui-button{flex:1 1 0;width:auto;min-width:0!important;min-height:44px;font-size:14px}.yi-footer.pro-task-footer .yg-actions>#yg-next,.yi-footer.pro-task-footer .yg-actions>#yg-submit{flex:1.6 1 0}
 .v7-sheet{position:fixed;inset:auto 0 0;margin:0;width:100%;max-width:100%;max-height:85dvh;overflow:auto;padding:16px 16px calc(16px + env(safe-area-inset-bottom,0px));border:0;border-radius:16px 16px 0 0;background:var(--surface);color:var(--foreground)}.v7-sheet::backdrop{background:rgb(17 24 39 / .55)}.v7-sheet-head{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:12px}.v7-sheet-head h2{font-size:18px;margin:0}.v7-sheet .yr-context{display:grid;gap:8px;min-width:0;height:auto;overflow:visible}.v7-sheet .pro-checklist li{min-height:44px}
}
</style>

<style>
/* V5: intrinsic-height task surface; one scroll owner, no artificial vertical fill. */
.yi-scroll:has(.yr-flow[data-main-step="2"]){padding:12px 16px;scrollbar-gutter:auto}
.yi-scroll .yr-flow[data-main-step="2"]{max-width:1200px;width:100%;height:auto;min-height:0;gap:8px;margin-inline:auto;align-content:start}
.yr-flow[data-main-step="2"] .yr-compact-heading{margin:0;padding:0;min-height:32px;gap:8px}
.yr-flow[data-main-step="2"] .yr-title{margin:0;font-size:var(--text-lg)}
.pro-identity-compact{padding:6px 12px;gap:12px;min-height:0;border-radius:var(--radius-md)}
.pro-identity-compact .pro-identity-image{width:88px}.pro-identity-compact .vehicle-image{max-height:44px}.pro-identity-compact h2{font-size:var(--text-base);margin:0 0 2px}
.yi-scroll .yr-flow[data-main-step="2"] .yr-inspection-split{grid-template-columns:220px minmax(0,1fr);align-items:start;flex:none;min-height:0;height:auto;gap:0}
.yi-scroll .yr-inspection-split>section.yr-card{padding:16px;min-height:0;height:auto;align-self:start;gap:0}
.yi-scroll .yr-inspection-split>.yr-context{padding:12px;gap:4px;min-height:0;height:auto;align-self:stretch}
.pro-checklist ol{gap:0;margin-top:4px}.pro-checklist li{min-height:30px;padding:4px 6px;gap:8px}.pro-checklist h3{margin:0 0 2px}
.yr-inspection-split .yr-context-section,.yr-inspection-split .pro-readings{padding-top:4px;margin:0}.yr-inspection-split details summary{min-height:32px;cursor:pointer;font-weight:600;align-content:center}.pro-known-damage[open] summary{margin-bottom:6px}
.yi-scroll #yr-inspect{width:100%;max-width:760px;margin-inline:auto;flex:none;gap:10px;min-height:0;height:auto}
.yi-scroll #yr-inspect>.yg-progress,.yi-scroll #yr-inspect .yg-stage[data-area]:not([hidden]),.yi-scroll #yr-inspect .yg-stage[data-area]:not(:has([data-damage-fields]:not([hidden]))):not([hidden]){max-width:none;width:100%;margin:0;min-height:0;height:auto;gap:10px}
.yi-scroll #yr-inspect>.yg-progress{padding:0 0 6px}.yi-scroll #yr-inspect .yg-progress-head strong{font-size:var(--text-lg)}
.yi-scroll #yr-inspect .yg-guide-column,.yi-scroll #yr-inspect .yg-fields-column{gap:6px}.yi-scroll #yr-inspect .yg-help-row{gap:8px}.yi-scroll #yr-inspect .yr-choices{max-width:520px;gap:8px}.yi-scroll #yr-inspect .yr-choice{min-height:48px;padding:6px 10px;justify-content:flex-start}
.yi-scroll #yr-inspect .yg-evidence-column{padding-top:8px;gap:6px}.yi-scroll #yr-inspect .pro-gallery{gap:8px;align-items:flex-start}.yi-scroll #yr-inspect .pro-gallery .yr-upload,.yi-scroll #yr-inspect .pro-gallery .yr-photos img{width:120px;height:90px;max-height:90px;min-height:0}.yi-scroll #yr-inspect .pro-gallery .yr-photos a{width:120px}.yi-scroll #yr-inspect .pro-gallery [data-remove-photos]{min-height:44px;border:0;text-decoration:underline;padding:4px;color:var(--error)}
.yi-footer.pro-task-footer{padding:6px 16px calc(6px + env(safe-area-inset-bottom,0px))}.yi-footer.pro-task-footer .yg-actions{max-width:760px;margin-inline:auto;display:flex;gap:8px;justify-content:space-between}.yi-footer.pro-task-footer .yg-actions>.ui-button{min-height:44px}.yi-footer.pro-task-footer .yg-actions>#yg-next,.yi-footer.pro-task-footer .yg-actions>#yg-submit{min-width:120px}
@media(min-width:1025px){.yi-footer.pro-task-footer .yg-actions{width:calc(100% - 236px);transform:translateX(110px)}}
@media(max-width:850px){.yi-scroll .yr-flow[data-main-step="2"] .yr-inspection-split{grid-template-columns:minmax(0,1fr)}.yi-scroll .yr-inspection-split>.yr-context{grid-row:2;grid-column:1}.yi-scroll .yr-inspection-split>section.yr-card{grid-row:1;grid-column:1;padding:12px}.yi-footer.pro-task-footer .yg-actions{width:100%;transform:none}}
@media(max-width:420px){.yi-scroll #yr-inspect .yr-choices{grid-template-columns:1fr}.yi-footer.pro-task-footer .yg-actions{flex-wrap:wrap}}

/* V6: fluid workspace; use horizontal space for evidence and condition. */
.yi-scroll:has(.yr-flow[data-main-step="2"]){padding:12px 16px;}
.yi-scroll .yr-flow[data-main-step="2"]{max-width:none;width:100%;margin:0;}
.yi-scroll .yr-flow[data-main-step="2"] .yr-inspection-split{grid-template-columns:220px minmax(0,1fr);width:100%;}
.yi-scroll #yr-inspect{max-width:none;width:100%;margin:0;}
.yi-scroll #yr-inspect>.yg-progress{max-width:none;margin:0;}
.yi-scroll #yr-inspect .yg-stage[data-area]:not([hidden]),
.yi-scroll #yr-inspect .yg-stage[data-area]:not(:has([data-damage-fields]:not([hidden]))):not([hidden]){grid-template-columns:minmax(0,1.15fr) minmax(0,1fr);grid-template-areas:"guide guide" "fields evidence";gap:12px 24px;max-width:none;align-items:start;}
.yi-scroll #yr-inspect .yg-stage:not([data-area]):not([hidden]){max-width:none;margin:0;}
.yi-scroll #yr-inspect .yr-choices{max-width:none;grid-template-columns:minmax(0,1fr);}
.yi-scroll #yr-inspect .yg-evidence-column{border-top:0;padding:0;min-width:0;}
.yi-scroll #yr-inspect .yg-damage-pair{grid-template-columns:repeat(2,minmax(0,1fr));}
.yi-scroll #yr-inspect .yg-damage-fields textarea{min-height:64px;}
.yi-scroll #yr-inspect .pro-gallery .yr-upload,.yi-scroll #yr-inspect .pro-gallery .yr-photos img{width:144px;height:108px;max-width:100%;max-height:108px;}
.yi-scroll #yr-inspect .pro-gallery .yr-photos a{width:144px;max-width:100%;}
.yi-footer.pro-task-footer .yg-actions{max-width:none;width:auto;margin:0 16px 0 236px;transform:none;}
@media(max-width:1100px){.yi-scroll #yr-inspect .yg-damage-pair{grid-template-columns:minmax(0,1fr);}}
@media(max-width:950px){.yi-scroll #yr-inspect .yg-stage[data-area]:not([hidden]),.yi-scroll #yr-inspect .yg-stage[data-area]:not(:has([data-damage-fields]:not([hidden]))):not([hidden]){grid-template-columns:minmax(0,1fr);grid-template-areas:"guide" "fields" "evidence";gap:12px;}.yi-scroll #yr-inspect .yg-evidence-column{border-top:1px solid var(--border);padding-top:12px;}}
@media(max-width:850px){.yi-scroll .yr-flow[data-main-step="2"] .yr-inspection-split{grid-template-columns:minmax(0,1fr);}.yi-footer.pro-task-footer .yg-actions{margin:0;width:100%;}.yi-scroll:has(.yr-flow[data-main-step="2"]){padding:12px;}}
/* V7 mobile adaptive workspace; desktop V6 unchanged. */
.v7-details{display:none!important}.v7-sheet:not([open]){display:none}
@media(max-width:850px){
 .yi-header{display:grid;grid-template-columns:44px minmax(0,1fr) auto;gap:4px 8px;padding:6px 12px;align-items:center}
 .yi-header .brand{min-width:0;font-size:14px;gap:6px;white-space:normal}.yi-header .brand__mark{flex:none}
 .yi-header .yi-save{font-size:12px;max-width:85px;overflow-wrap:anywhere;margin:0;text-align:right}
 .yi-header .yi-progress{grid-column:1/-1;padding:0}.yi-header .yr-steps{gap:4px;margin:0;display:grid;grid-template-columns:repeat(5,minmax(0,1fr))}
 .yi-header .yr-steps li{font-size:10px;gap:2px;padding:2px 0}.yi-header .yr-step-number{width:20px;height:20px}
 .yi-mobile-menu .yi-theme{margin-top:16px}.yi-mobile-menu .yi-theme>summary{width:100%;display:flex;gap:8px;justify-content:flex-start;padding:8px}.yi-mobile-menu .yi-theme-panel{position:static;min-width:0;box-shadow:none;margin-top:8px}.yi-mobile-menu .yi-theme>summary .yr-sr{position:static;width:auto;height:auto;clip:auto;clip-path:none;overflow:visible}
 .yi-scroll:has(.yr-flow[data-main-step="2"]){padding:8px 12px;scroll-padding:12px}
 .yr-flow[data-main-step="2"] .yr-compact-heading{flex-wrap:wrap;gap:4px 8px;min-height:0}.yr-flow[data-main-step="2"] .yr-compact-heading .yr-top{flex-basis:auto;border:0}.yr-flow[data-main-step="2"] .yr-title{font-size:16px}.yr-flow[data-main-step="2"] .yr-heading{margin-left:auto}
 .pro-identity-compact{display:grid;grid-template-columns:56px minmax(0,1fr) auto;padding:8px;gap:8px}.pro-identity-compact .pro-identity-image{width:56px}.pro-identity-compact p{font-size:12px;overflow-wrap:anywhere;margin:0}.pro-identity-compact h2{font-size:14px}.v7-details{display:inline-flex!important;min-height:44px;padding:6px 8px;font-size:12px}
 .yi-scroll .yr-inspection-split>section.yr-card{padding:12px;min-width:0;overflow:visible}.yi-scroll #yr-inspect{overflow:visible;gap:8px}
 .yi-scroll #yr-inspect .yg-progress-head{gap:6px}.yi-scroll #yr-inspect .yg-progress-head strong{font-size:16px}.yi-scroll #yr-inspect .yg-progress-head span{font-size:12px}
 .yi-scroll #yr-inspect .yg-help-row{display:flex;align-items:center;gap:8px}.yi-scroll #yr-inspect .yg-help-row p{font-size:13px;flex:1;margin:0}.yi-scroll #yr-inspect .yg-help-trigger{min-height:44px;padding:6px 8px;font-size:12px;white-space:normal}
 .yi-scroll #yr-inspect .yr-choice{min-height:44px;padding:8px;font-size:14px}.yi-scroll #yr-inspect .yg-evidence-column{padding-top:8px;gap:4px}
 .yi-scroll #yr-inspect .pro-gallery .yr-upload,.yi-scroll #yr-inspect .pro-gallery .yr-photos img{width:104px;height:78px;max-height:78px}.yi-scroll #yr-inspect .pro-gallery .yr-photos a{width:104px}
 .yi-footer.pro-task-footer{position:static;padding:8px 12px calc(8px + env(safe-area-inset-bottom,0px))}.yi-footer.pro-task-footer .yg-actions{display:flex;flex-wrap:nowrap;width:100%;margin:0;gap:8px}.yi-footer.pro-task-footer .yg-actions>.ui-button{flex:1 1 0;width:auto;min-width:0!important;min-height:44px;font-size:14px}.yi-footer.pro-task-footer .yg-actions>#yg-next,.yi-footer.pro-task-footer .yg-actions>#yg-submit{flex:1.6 1 0}
 .v7-sheet{position:fixed;inset:auto 0 0;margin:0;width:100%;max-width:100%;max-height:85dvh;overflow:auto;padding:16px 16px calc(16px + env(safe-area-inset-bottom,0px));border:0;border-radius:16px 16px 0 0;background:var(--surface);color:var(--foreground)}.v7-sheet::backdrop{background:rgb(17 24 39 / .55)}.v7-sheet-head{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:12px}.v7-sheet-head h2{font-size:18px;margin:0}.v7-sheet .yr-context{display:grid;gap:8px;min-width:0;height:auto;overflow:visible}.v7-sheet .pro-checklist li{min-height:44px}
}
</style>
