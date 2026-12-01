@props(['label','count','icon','tone'=>'neutral'])
<div class="ui-card rp-stat rp-stat--{{ $tone }}">
    <span class="rp-stat-label"><span class="rp-stat-icon"><x-ui.icon :name="$icon" size="lg" /></span>{{ $label }}</span>
    <strong>{{ $count }}</strong>
</div>
