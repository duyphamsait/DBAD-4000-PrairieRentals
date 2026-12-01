@props(['label','value','trend'=>null])
<article {{ $attributes->class(['ui-stat-card']) }}><p>{{ $label }}</p><strong>{{ $value }}</strong>@if($trend)<span>{{ $trend }}</span>@endif</article>
