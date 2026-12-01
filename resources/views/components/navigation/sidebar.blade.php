@props(['items'=>[],'label'=>'Staff navigation'])
<nav class="ui-sidebar" aria-label="{{ $label }}">@foreach($items as $item)<a href="{{ $item['url'] }}" @if(($item['current']??false)) aria-current="page" @endif>@if(isset($item['icon']))<x-ui.icon :name="$item['icon']" />@endif<span>{{ $item['label'] }}</span></a>@endforeach</nav>
