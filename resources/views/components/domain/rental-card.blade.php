@props(['reference','vehicle','dates','status'])
<article class="ui-rental-card"><div class="ui-rental-card__header"><div><p>Rental {{ $reference }}</p><h2>{{ $vehicle }}</h2></div><x-ui.badge :variant="$status['tone']">{{ $status['label'] }}</x-ui.badge></div><p>{{ $dates }}</p><div>{{ $slot }}</div></article>
