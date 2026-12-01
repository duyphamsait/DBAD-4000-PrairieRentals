@props(['label'])
<details {{ $attributes->class(['ui-dropdown']) }}><summary>{{ $label }} <x-ui.icon name="chevron-down" size="sm" /></summary><div class="ui-dropdown__panel">{{ $slot }}</div></details>
