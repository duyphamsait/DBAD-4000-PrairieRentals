@props(['title', 'description', 'icon' => 'circle-help', 'tone' => 'neutral'])
<div {{ $attributes->class(['ui-empty-state', 'ui-empty-state--info' => $tone === 'info']) }}>
    <span class="ui-empty-state__icon" aria-hidden="true"><x-ui.icon :name="$icon" size="lg" /></span>
    <h2>{{ $title }}</h2>
    <p>{{ $description }}</p>
    @if($slot->isNotEmpty())
        <div class="ui-empty-state__actions">{{ $slot }}</div>
    @endif
</div>
