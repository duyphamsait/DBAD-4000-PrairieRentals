@props(['variant' => 'info', 'title' => null])
@php
    $variants = ['success'=>'ui-alert--success', 'warning'=>'ui-alert--warning', 'error'=>'ui-alert--error', 'info'=>'ui-alert--info'];
    $icons = ['success'=>'circle-check', 'warning'=>'circle-alert', 'error'=>'circle-alert', 'info'=>'info'];
    abort_unless(isset($variants[$variant]), 500, 'Unsupported alert variant.');
@endphp
<div {{ $attributes->class(['ui-alert', $variants[$variant]])->merge(['role' => $variant === 'error' ? 'alert' : 'status']) }}>
    <span class="ui-alert__icon" aria-hidden="true"><x-ui.icon :name="$icons[$variant]" size="sm" /></span>
    <div class="ui-alert__content">
        @if($title)<strong class="ui-alert__title">{{ $title }}</strong>@endif
        <div class="ui-alert__body">{{ $slot }}</div>
    </div>
</div>
