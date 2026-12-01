@props(['variant' => 'neutral', 'size' => 'sm'])
@php $variants=['neutral'=>'ui-badge--neutral','success'=>'ui-badge--success','warning'=>'ui-badge--warning','error'=>'ui-badge--error','info'=>'ui-badge--info','brand'=>'ui-badge--brand','rented'=>'ui-badge--rented']; $sizes=['sm'=>'ui-badge--sm','md'=>'ui-badge--md']; abort_unless(isset($variants[$variant]) && isset($sizes[$size]),500,'Unsupported badge variant or size.'); @endphp
<span {{ $attributes->class(['ui-badge',$variants[$variant],$sizes[$size]]) }}>{{ $slot }}</span>
