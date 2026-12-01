<x-layouts.app title="About PrairieRentals">
<section class="page-shell information-hero"><div><p class="eyebrow">{{ $eyebrow }}</p><h1>{{ $title }}</h1><p>{{ $intro }}</p></div><div class="information-mark" aria-hidden="true"><x-ui.icon name="map-pin" size="lg" /></div></section>
<section class="page-shell values-grid">@foreach($items as $index=>$item)<x-ui.card class="value-card"><span class="value-number">{{ str_pad((string)($index+1), 2, '0', STR_PAD_LEFT) }}</span><h2>{{ $item }}</h2></x-ui.card>@endforeach</section>
<section class="page-shell journey-banner"><div><p class="eyebrow">Plan ahead</p><h2>Find a vehicle for your next trip.</h2></div><a class="text-link" href="{{ route('vehicles.index') }}">Browse the fleet <span aria-hidden="true">→</span></a></section>
</x-layouts.app>
