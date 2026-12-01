@props(['variant' => 'primary', 'size' => 'md', 'type' => 'button', 'disabled' => false, 'loading' => false, 'href' => null])
@php
    $variants = ['primary'=>'ui-button--primary','secondary'=>'ui-button--secondary','accent'=>'ui-button--accent','outline'=>'ui-button--outline','ghost'=>'ui-button--ghost','danger'=>'ui-button--danger'];
    $sizes = ['sm'=>'ui-button--sm','md'=>'ui-button--md','lg'=>'ui-button--lg'];
    abort_unless(isset($variants[$variant]) && isset($sizes[$size]), 500, 'Unsupported button variant or size.');
@endphp
@if($href)
    <a href="{{ $href }}" {{ $attributes->class(['ui-button', $variants[$variant], $sizes[$size]]) }} @if($disabled) aria-disabled="true" tabindex="-1" @endif>
        @isset($icon)<span class="ui-button__icon">{{ $icon }}</span>@endisset
        <span>{{ $slot }}</span>
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->class(['ui-button', $variants[$variant], $sizes[$size]]) }} @disabled($disabled || $loading) @if($loading) aria-busy="true" @endif>
        @if($loading)<i data-lucide="loader-circle" aria-hidden="true"></i>@endif
        @isset($icon)<span class="ui-button__icon">{{ $icon }}</span>@endisset
        <span>{{ $slot }}</span>
    </button>
@endif
