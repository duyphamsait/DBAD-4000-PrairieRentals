<style>
:is(.admin-page,.admin-accounts-directory) :is(input:where(:not([type=hidden]):not([type=checkbox]):not([type=radio]):not([type=file])),select,textarea){box-sizing:border-box;min-width:0;max-width:100%;min-height:var(--component-field-height);border:var(--dimension-1) solid var(--component-field-border);border-radius:var(--component-field-radius);background-color:var(--surface);color:var(--foreground);padding:var(--spacing-2) var(--spacing-3);font:inherit}
:is(.admin-page,.admin-accounts-directory) :is(input,select,textarea):focus-visible{outline:var(--dimension-2) solid var(--focus);outline-offset:var(--dimension-2)}
:is(.admin-page,.admin-accounts-directory) .ui-button--secondary{border:var(--dimension-1) solid var(--component-field-border);color:var(--foreground);background:var(--surface)}
:is(.admin-page,.admin-accounts-directory) .ui-button{display:inline-flex;align-items:center;justify-content:center;gap:var(--spacing-2);white-space:nowrap}
:is(.admin-page,.admin-accounts-directory) .ui-button:focus-visible{outline:var(--dimension-2) solid var(--focus);outline-offset:var(--dimension-2)}
.av-directory .ui-card>h2{margin:0 0 var(--spacing-1);font-weight:var(--font-weight-semibold)}
.av-directory .ui-card>h2+p{margin:0 0 var(--spacing-3);color:var(--foreground-muted);font-size:var(--text-sm)}
.av-heading>span:last-child{text-align:right}.av-actions{flex-wrap:wrap}.av-identity figure{overflow:hidden}.av-identity figure img{object-fit:cover}
.admin-list-card__actions{justify-content:flex-end}.admin-rate form{min-width:0}.admin-page .admin-filter{gap:var(--spacing-3)}
@media(max-width:600px){.av-filters{grid-template-columns:minmax(0,1fr)}.av-filters label:first-of-type{grid-column:auto}.av-filters>.ui-button{width:100%}.av-actions{justify-content:flex-end}.admin-list-card__actions{justify-content:flex-end}.admin-filter>div{min-width:0}.admin-rate form{width:100%}.admin-rate label{width:100%}}
</style>
<style>
:is(.admin-page,.admin-accounts-directory) select:not([multiple]):not([size]){appearance:none;padding-inline-end:calc(var(--spacing-8) + var(--spacing-2));background-image:linear-gradient(45deg,transparent 40%,var(--foreground) 40%,var(--foreground) 60%,transparent 60%),linear-gradient(135deg,transparent 40%,var(--foreground) 40%,var(--foreground) 60%,transparent 60%);background-position:calc(100% - var(--spacing-4) - var(--dimension-6)) 50%,calc(100% - var(--spacing-4)) 50%;background-size:var(--dimension-6) var(--dimension-6);background-repeat:no-repeat;background-clip:padding-box}
.admin-pager{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:var(--spacing-3);padding-block-start:var(--spacing-3);margin-block-start:var(--spacing-3);border-top:var(--dimension-1) solid var(--border)}
.admin-pager p{margin:0;color:var(--foreground-muted);font-size:var(--text-sm)}
.admin-page-size,.admin-pager-links{display:flex;align-items:center;gap:var(--spacing-2);flex-wrap:wrap}
.admin-page-size select{width:auto;min-width:var(--dimension-40)}
.admin-pager-links button:disabled{opacity:.5;cursor:not-allowed}
.av-filters>button{align-self:end;min-height:var(--component-field-height)}
@media(max-width:600px){.admin-pager-links{width:100%;justify-content:flex-end}}
</style>

<style>
/* Shared card renders its content inside a wrapper. Scope fixes to Admin. */
.admin-page .admin-list-card.ui-card > div{display:flex;align-items:center;justify-content:space-between;gap:var(--spacing-3);width:100%;min-width:0}
.admin-page .admin-list-card__actions{display:flex;align-items:center;flex-wrap:wrap;gap:var(--spacing-2)}
.admin-page .ad-image-panel > div{display:grid;gap:var(--spacing-3);min-width:0}
.admin-page .ad-image-panel .vehicle-image{display:block;position:relative;width:100%;height:auto;min-height:0;max-height:none;aspect-ratio:16/9;margin:0;overflow:hidden;border-radius:var(--radius-md)}
.admin-page .ad-image-panel .vehicle-image img{display:block;width:100%;height:100%;object-fit:contain}
.av-directory .ui-card > div > h2{margin:0 0 var(--spacing-1);font-weight:var(--font-weight-semibold)}
.av-directory .ui-card > div > h2+p{margin:0 0 var(--spacing-3);color:var(--foreground-muted);font-size:var(--text-sm)}
@media(max-width:767px){.admin-page .admin-list-card.ui-card > div{flex-direction:column;align-items:stretch}.admin-page .admin-list-card__actions{justify-content:flex-end}}
</style>

<style>
@media (forced-colors: active){:is(.admin-page,.admin-accounts-directory) select:not([multiple]):not([size]){appearance:auto;background-image:none}}
</style>

<style>
.admin-accounts-directory .accounts-avatar{background:color-mix(in srgb, var(--action) 14%, var(--surface));color:var(--action);border:var(--dimension-1) solid color-mix(in srgb, var(--action) 30%, var(--surface));box-sizing:border-box;}
</style>
