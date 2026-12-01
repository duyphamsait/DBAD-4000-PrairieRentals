@props(['lines'=>3])
<div class="ui-skeleton" aria-hidden="true"><span class="sr-only">Loading content</span>@for($line=0;$line<$lines;$line++)<span class="ui-skeleton__line"></span>@endfor</div>
