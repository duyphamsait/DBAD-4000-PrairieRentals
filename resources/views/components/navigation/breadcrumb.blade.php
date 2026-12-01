@props(['items'=>[]])
<nav aria-label="Breadcrumb"><ol class="ui-breadcrumb">@foreach($items as $index=>$item)<li>@if(!$loop->last && isset($item['url']))<a href="{{ $item['url'] }}">{{ $item['label'] }}</a>@else<span @if($loop->last) aria-current="page" @endif>{{ $item['label'] }}</span>@endif</li>@endforeach</ol></nav>
