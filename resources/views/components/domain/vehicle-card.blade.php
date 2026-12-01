@props(['name','category','rate','capacity','vehicleId'=>null,'year'=>null,'compact'=>false,'rentalDays'=>null,'rentalTotal'=>null])
<article {{ $attributes->class(['ui-vehicle-card', 'ui-vehicle-card--compact'=>$compact, 'ui-vehicle-card--results'=>isset($compare)]) }}>
    <div class="ui-vehicle-card__media">
    <x-domain.vehicle-image :vehicle-id="$vehicleId" :name="$name" :category="$category" :year="$year" size="md" :show-caption="!$compact" />
    </div>
    <div class="ui-vehicle-card__body">
        <div class="ui-vehicle-card__meta">
            <x-ui.badge variant="brand">{{ $category }}</x-ui.badge>
            @isset($compare)<div class="ui-vehicle-card__compare-inline">{{ $compare }}</div>@else @if($year)<span>{{ $year }}</span>@endif @endisset
        </div>
        <h3>{{ $name }}</h3>
        @isset($compare)
            <div class="ui-vehicle-card__summary">
                <span>{{ $year ?? 'Year unavailable' }}</span>
                @if($rate && $rentalDays)<span>{{ $rate }} / day</span>@endif
            </div>
        @endisset
        @if(!$compact && $capacity)<p>{{ $capacity }}</p>@endif
        <div class="ui-vehicle-card__bottom">
            <div class="ui-vehicle-card__price">
                @if($rentalTotal && $rentalDays)
                    <strong>{{ $rentalTotal }}</strong>
                    <span>Estimated rental total</span>
                @elseif($rate)
                    <strong>{{ $rate }}</strong><span>/ day</span>
                @else
                    <strong class="ui-vehicle-card__unavailable">Rate unavailable</strong>
                @endif
            </div>
            <div class="ui-vehicle-card__actions">{{ $slot }}</div>
        </div>
    </div>
</article>
