<style>
.office-reservations-table-page .office-page-filters.office-filter-pills {
 display:flex; flex-wrap:nowrap; align-items:stretch; gap:var(--spacing-1); border:0; border-bottom:var(--dimension-1) solid var(--border); overflow-x:auto; overflow-y:hidden; min-width:0; max-width:100%; white-space:nowrap;
}
.office-reservations-table-page .office-page-filters.office-filter-pills > a {
 display:flex; align-items:center; justify-content:center; gap:var(--spacing-1); box-sizing:border-box; flex:0 0 auto; min-width:max-content; min-height:var(--layout-touch-target); padding:var(--spacing-2) var(--spacing-2); border:0; border-bottom:var(--dimension-2) solid transparent; border-radius:0; background:transparent; color:var(--foreground); font-size:var(--text-sm); font-weight:var(--font-weight-medium); text-align:center; text-decoration:none; white-space:nowrap; overflow-wrap:normal; word-break:normal;
}
.office-reservations-table-page .office-page-filters.office-filter-pills > a:hover {color:var(--action);}
.office-reservations-table-page .office-page-filters.office-filter-pills > a[aria-current="page"] {background:transparent; color:var(--action); border-bottom-color:var(--action); font-weight:var(--font-weight-semibold);}
.office-reservations-table-page .office-page-filters.office-filter-pills > a > span {flex-shrink:0;}
.office-reservations-table-page .office-page-filters.office-filter-pills > a:focus-visible {outline:var(--dimension-2) solid var(--focus); outline-offset:calc(-1 * var(--dimension-2));}
@media(max-width:767px){
 .office-reservations-table-page .office-page-filters.office-filter-pills {
  width:100%; box-sizing:border-box; justify-content:flex-start;
  overscroll-behavior-x:contain; scrollbar-width:thin;
  padding-bottom:var(--spacing-1);
 }
}

/* Bound intrinsic sizing before enabling local horizontal scrolling. */
.office-reservations-table-page:has(.office-filter-pills),
.office-reservations-table-page:has(.office-filter-pills) .office-reservations-table-panel {
 min-width:0; width:100%; max-width:100%; box-sizing:border-box;
 grid-template-columns:minmax(0,1fr);
}
.office-reservations-table-page:has(.office-filter-pills) .office-reservations-toolbar {
 min-width:0; max-width:100%;
}
.office-reservations-table-page .office-page-filters.office-filter-pills {
 contain:inline-size; flex:1 1 0%; min-width:0; max-width:100%;
}
@media(max-width:767px){
 .office-reservations-table-page:has(.office-filter-pills) .office-reservations-toolbar {
  display:grid; grid-template-columns:minmax(0,1fr); width:100%; box-sizing:border-box;
 }
 .office-reservations-table-page .office-page-filters.office-filter-pills {
  width:100%; min-width:0; max-width:100%;
 }
 .office-reservations-table-page:has(.office-filter-pills) .office-reservations-search-form {
  width:100%; min-width:0; max-width:100%; box-sizing:border-box;
 }
 .office-reservations-table-page:has(.office-filter-pills) .office-reservations-search-form .office-search,
 .office-reservations-table-page:has(.office-filter-pills) .office-reservations-search-form input {
  min-width:0;
 }
 .office-reservations-table-page:has(.office-filter-pills) :is(.office-res-heading,.office-res-view-switch,.office-res-summary,.office-reservations-table-scroll,.office-res-card-grid) {
  min-width:0; max-width:100%; box-sizing:border-box;
 }
}
</style>
<script>
(() => {
 const selector = '.office-page-filters.office-filter-pills';
 const reveal = () => document.querySelectorAll(selector).forEach(nav => {
  const active = nav.querySelector('a[aria-current="page"]');
  if (!active || nav.scrollWidth <= nav.clientWidth) return;
  const a = active.getBoundingClientRect(), n = nav.getBoundingClientRect();
  if (a.left < n.left) nav.scrollLeft += a.left - n.left;
  else if (a.right > n.right) nav.scrollLeft += a.right - n.right;
 });
 if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', reveal, {once:true});
 else reveal();
 document.addEventListener('office:reservations-rendered', reveal);
})();
</script>
