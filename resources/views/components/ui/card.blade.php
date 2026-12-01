@props(['variant' => 'default', 'size' => 'md'])
@php $variants=['default'=>'ui-card','interactive'=>'ui-card ui-card--interactive']; $sizes=['sm'=>'ui-card--sm','md'=>'ui-card--md','lg'=>'ui-card--lg']; abort_unless(isset($variants[$variant]) && isset($sizes[$size]),500,'Unsupported card variant or size.'); @endphp
<section {{ $attributes->class([$variants[$variant],$sizes[$size]]) }}>
    @isset($header)<header class="ui-card__header">{{ $header }}</header>@endisset
    <div>{{ $slot }}</div>
    @isset($footer)<footer class="ui-card__footer">{{ $footer }}</footer>@endisset
</section>
