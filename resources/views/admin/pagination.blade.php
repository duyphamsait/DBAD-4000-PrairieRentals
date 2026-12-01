<footer class="admin-pager">
<p>Showing {{ $rows->firstItem() ?? 0 }}–{{ $rows->lastItem() ?? 0 }} of {{ $rows->total() }} {{ $recordLabel }}</p>
<form method="get" class="admin-page-size">
@foreach(request()->except(['page','per_page']) as $key=>$value)
@if(is_scalar($value))<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endif
@endforeach
<label for="admin-per-page">Rows per page</label>
<select id="admin-per-page" name="per_page" onchange="this.form.submit()">
@foreach([5,10,20,50] as $size)<option value="{{ $size }}" @selected($rows->perPage()===$size)>{{ $size }}</option>@endforeach
</select><noscript><button type="submit" class="ui-button ui-button--secondary">Apply</button></noscript>
</form>
<nav aria-label="Pagination" class="admin-pager-links">
@if($rows->onFirstPage())<button type="button" disabled class="ui-button ui-button--secondary ui-button--sm" aria-label="Previous page"><x-ui.icon name="chevron-left" size="sm"/></button>@else<a class="ui-button ui-button--secondary ui-button--sm" href="{{ $rows->previousPageUrl() }}" aria-label="Previous page"><x-ui.icon name="chevron-left" size="sm"/></a>@endif
@for($n=max(1,$rows->currentPage()-2);$n<=min($rows->lastPage(),$rows->currentPage()+2);$n++)
<a href="{{ $rows->url($n) }}" aria-label="Page {{ $n }}" class="ui-button ui-button--sm {{ $n===$rows->currentPage()?'ui-button--primary':'ui-button--secondary' }}" @if($n===$rows->currentPage()) aria-current="page" @endif>{{ $n }}</a>
@endfor
@if($rows->hasMorePages())<a class="ui-button ui-button--secondary ui-button--sm" href="{{ $rows->nextPageUrl() }}" aria-label="Next page"><x-ui.icon name="chevron-right" size="sm"/></a>@else<button type="button" disabled class="ui-button ui-button--secondary ui-button--sm" aria-label="Next page"><x-ui.icon name="chevron-right" size="sm"/></button>@endif
</nav></footer>
