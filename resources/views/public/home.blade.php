<x-layouts.app title="Vehicle rentals across the Prairies">
@php
    $locationOptions = collect($locations)->mapWithKeys(fn ($location) => [$location['id'] => $location['city'].', '.$location['province']])->all();
    $pickupDate = now()->addDays(7)->toDateString();
    $returnDate = now()->addDays(10)->toDateString();
@endphp
{{-- Home booking UI: intentionally local to this view. No global component overrides. --}}
<style>
form[data-home-ui-revision="8"] .pr-home-error {
    display:flex; align-items:flex-start; gap:6px; margin:2px 0 0; padding:0;
    color:var(--error,#dc2626); font-family:inherit; font-size:var(--text-sm,14px);
    font-weight:var(--font-weight-semibold,600); line-height:1.4; min-width:0;
    grid-row:4; text-align:left;
}
form[data-home-ui-revision="8"] .pr-home-error[hidden] {display:none!important;}
form[data-home-ui-revision="8"] .pr-home-error > svg {
    display:block; position:static; width:16px; height:16px; flex:0 0 16px;
    margin:2px 0 0; transform:none; color:inherit;
}
form[data-home-ui-revision="8"] .pr-home-error > span {
    display:block; font:inherit; color:inherit; min-width:0; white-space:normal;
    overflow-wrap:break-word;
}
form[data-home-ui-revision="8"] .pr-home-label {
    display:inline-grid; grid-template-columns:max-content 22px; align-items:center; justify-content:start;
    justify-self:start; width:max-content; max-width:100%; column-gap:8px; min-width:0;
    height:22px;
}
form[data-home-ui-revision="8"] .pr-home-label > label {
    display:inline-block; width:max-content; min-width:0; max-width:none; margin:0; padding:0; line-height:22px; white-space:nowrap;
}
form[data-home-ui-revision="8"] .pr-home-help-trigger {
    display:grid; place-items:center; position:static; flex:0 0 22px;
    width:22px; height:22px; min-width:0; min-height:0; max-width:22px; margin:0; padding:0; justify-self:start;
    border:0; background:transparent; color:var(--action); cursor:pointer; transform:none;
}
form[data-home-ui-revision="8"] .pr-home-help-trigger > svg,
form[data-home-ui-revision="8"] .pr-home-help-trigger > i {width:20px;height:20px;}
form[data-home-ui-revision="8"] .pr-home-help-panel {
    position:absolute; top:calc(100% + 8px + 8.4853px); left:0; right:auto; z-index:100;
    width:100%; min-width:0; max-width:100%; box-sizing:border-box;
    margin:0; padding:16px;
    color:var(--foreground); background:var(--surface-raised); border:1px solid var(--border);
    border-radius:var(--radius-md); box-shadow:var(--shadow-md); overflow:visible;
    overflow-wrap:break-word;
}
@media (max-width:1000px) {
    form[data-home-ui-revision="8"] .pr-home-help-panel { position:relative; top:auto; left:auto; margin-top:calc(8px + 8.4853px); }
}
form[data-home-ui-revision="8"] .pr-home-help-panel[x-cloak] {display:none!important;}
form[data-home-ui-revision="8"] .pr-home-help-panel::before {
    content:""; position:absolute; top:0; left:var(--return-help-arrow-left,50%);
    width:12px; height:12px; transform:translate(-50%,-50%) rotate(45deg);
    border-top:1px solid var(--border); border-left:1px solid var(--border);
    background:var(--surface-raised);
}
form[data-home-ui-revision="8"] .pr-home-help-heading {
    display:flex; align-items:center; justify-content:space-between; gap:8px;
}
form[data-home-ui-revision="8"] .pr-home-help-heading > strong {min-width:0;}
form[data-home-ui-revision="8"] .pr-home-help-heading > button {width:32px;height:32px;flex:none;}
form[data-home-ui-revision="8"] .pr-home-help-panel > p {
    margin:8px 0 0; color:var(--foreground-muted); font-size:var(--text-sm,14px); line-height:1.5;
}
</style>
<section class="page-shell public-hero" aria-labelledby="home-heading">
    <div class="public-hero__copy"><p class="eyebrow hero-eyebrow">PrairieRentals · Western Canada</p><h1 id="home-heading">A better vehicle for <em>every road ahead.</em></h1><p>Find the right car, SUV or truck for workdays, weekends and everything between.</p><a class="ui-button ui-button--primary ui-button--lg" href="#trip-search-heading">Find your vehicle</a></div>
    <section class="search-panel" aria-labelledby="trip-search-heading"><div class="search-panel__heading"><div><p class="eyebrow">Plan your trip</p><h2 id="trip-search-heading">Find your rental</h2></div></div>
        <aside class="rental-guidance" aria-label="First rental guidance"><i data-lucide="info" aria-hidden="true"></i><div><strong>First rental? Start here</strong><p>Choose your pick-up branch and rental dates first. Have your driver’s licence and payment method ready.</p></div></aside>

        @if($errors->any())<x-ui.alert variant="error" title="Check your search">{{ $errors->first() }}</x-ui.alert>@endif
        @if(str_contains($modeLabel,'UNAVAILABLE'))<x-ui.alert variant="warning" title="Live fleet unavailable">Search is paused while the read-only database connection is unavailable. Demo fallback is disabled in this mode.</x-ui.alert>@endif
        <form method="get" action="{{ route('vehicles.index') }}" class="trip-search home-trip-v4" data-home-ui-revision="8" x-data="rentalDateRange" data-today="{{ now()->toDateString() }}" novalidate>
            <div class="ui-field home-trip-field">
                <label class="ui-label" for="pickup_location">Pick-up location</label>
                <span class="home-trip-hint" id="pickup-hint">e.g. Calgary Airport</span>
                <div class="home-control"><select class="ui-input ui-select" id="pickup_location" name="pickup_location" required aria-describedby="pickup-hint" @disabled(empty($locations))><option value="">Choose a branch</option>@foreach($locationOptions as $id=>$text)<option value="{{ $id }}" @selected((string)request('pickup_location') === (string)$id)>{{ $text }}</option>@endforeach</select><i data-lucide="chevron-down" aria-hidden="true"></i></div>
                <p id="pickup-location-error" class="pr-home-error" hidden role="alert"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/></svg><span>Choose a pick-up branch.</span></p>
            </div>
            <div class="ui-field home-trip-field return-location-field" x-data="{ open: false }" x-init="$nextTick(() => { const alignArrow = () => { const icon = $refs.returnHelp.getBoundingClientRect(); const input = $refs.returnInput.getBoundingClientRect(); $el.style.setProperty('--return-help-arrow-left', `${icon.left + icon.width / 2 - input.left}px`) }; alignArrow(); })" @resize.window="$el.style.setProperty('--return-help-arrow-left', `${$refs.returnHelp.getBoundingClientRect().left + $refs.returnHelp.getBoundingClientRect().width / 2 - $refs.returnInput.getBoundingClientRect().left}px`)" @close-return-help.window="open = false" @click.outside="open = false" @keydown.escape="if(open){open = false; $refs.returnHelp.focus()}">
                <div class="pr-home-label"><label class="ui-label" for="return_location">Return location</label>
                <button x-ref="returnHelp" type="button" class="pr-home-help-trigger" @click="open = !open; if (open) { $dispatch('close-global-help'); const icon = $refs.returnHelp.getBoundingClientRect(); $el.style.setProperty('--return-help-arrow-left', `${icon.left + icon.width / 2 - $refs.returnInput.getBoundingClientRect().left}px`) }" :aria-expanded="open.toString()" aria-controls="return-location-popover" aria-label="About return location"><i data-lucide="circle-help" aria-hidden="true"></i></button></div>
                <span class="home-trip-hint" id="return-hint">e.g. Same branch</span>
                <div class="home-control"><select class="ui-input ui-select" x-ref="returnInput" id="return_location" name="return_location" aria-describedby="return-hint" @disabled(empty($locations))><option value="">Same as pick-up</option>@foreach($locationOptions as $id=>$text)<option value="{{ $id }}" @selected((string)request('return_location') === (string)$id)>{{ $text }}</option>@endforeach</select><i data-lucide="chevron-down" aria-hidden="true"></i>
                <div class="pr-home-help-panel" id="return-location-popover" x-cloak x-show="open"><div class="pr-home-help-heading"><strong>Return location</strong><button type="button" class="help-close" aria-label="Close return location help" @click="open = false; $refs.returnHelp.focus()"><i data-lucide="x" aria-hidden="true"></i></button></div><p>Where you drop off the vehicle. It can be different from your pick-up branch.</p></div>
                </div>
            </div>
            @foreach([['pickup_date','Pick-up date','pickup',$pickupDate],['return_date','Return date','returnDate',$returnDate]] as [$name,$label,$ref,$default])
            <div class="ui-field home-trip-field" @input="dateDisplays.{{ $ref }} = formatDate($event.target.value)" @focusin="dateDisplays.{{ $ref }} = formatDate($event.target.value)">
                <label class="ui-label" for="{{ $name }}">{{ $label }}</label><span class="home-trip-hint" id="{{ $name }}-hint">e.g. {{ \Illuminate\Support\Carbon::parse($default)->format('M j, Y') }}</span>
                <div class="home-control home-date-control"><input class="ui-input" type="date" id="{{ $name }}" name="{{ $name }}" data-home-date="{{ $ref }}" value="{{ request($name,$default) }}" required aria-describedby="{{ $name }}-hint {{ $name }}-error" aria-invalid="false"><span class="home-date-display" aria-hidden="true" x-text="dateDisplays.{{ $ref }}"></span><i data-lucide="calendar-days" aria-hidden="true"></i></div><p class="pr-home-error" data-home-error="{{ $name }}" id="{{ $name }}-error" hidden role="alert"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/></svg><span data-error-message>@if($ref === 'returnDate')Return date cannot be before pick-up date.@endif</span></p>
            </div>
            @endforeach
            <div class="home-trip-action"><x-ui.button type="submit" variant="primary" size="lg" :disabled="empty($locations)">Search vehicles</x-ui.button></div>
        </form>
    </section>
    <div class="public-hero__visual"><img src="{{ asset('images/prairie-suv-hero.png') }}" alt="Representative emerald SUV on a Prairie highway at sunset" width="1774" height="887" fetchpriority="high"></div>
</section>
<section class="page-shell public-section public-section--categories" aria-labelledby="category-heading"><header class="section-heading"><div><p class="eyebrow">Choose your fit</p><h2 id="category-heading">Find the right fit for the road ahead.</h2><p class="section-heading__intro">From weekday commutes to open-road weekends, start with the kind of trip you have in mind.</p></div><a class="text-link" href="{{ route('vehicles.index') }}">Explore the full fleet <span aria-hidden="true">→</span></a></header>
    @if($categoryVehicles)<div class="vehicle-category-grid">@foreach($categoryVehicles as $vehicle)<a class="vehicle-category-card" href="{{ route('vehicles.index',['class'=>$vehicle['category']]) }}"><x-domain.vehicle-image :vehicle-id="$vehicle['id']" :name="$vehicle['name']" :category="$vehicle['category']" :year="$vehicle['year'] ?? null" size="md" :show-caption="false"/><span class="vehicle-category-card__body"><strong>{{ $vehicle['category'] }}</strong><span>Browse vehicles <span aria-hidden="true">→</span></span></span></a>@endforeach</div>@else<x-ui.empty-state title="Categories unavailable" description="Browse again when the fleet is available."/>@endif
</section>
<section class="page-shell public-section public-section--featured" aria-labelledby="featured-heading"><header class="section-heading"><div><p class="eyebrow">Ready when you are</p><h2 id="featured-heading">A closer look at the fleet.</h2><p class="section-heading__intro">Explore a selection of vehicles and choose the one that fits your plans.</p></div><a class="text-link" href="{{ route('vehicles.index') }}">All vehicles <span aria-hidden="true">→</span></a></header>
    @if($featured)<div class="vehicle-grid">@foreach($featured as $vehicle)<x-domain.vehicle-card :compact="true" :vehicle-id="$vehicle['id']" :name="$vehicle['name']" :year="$vehicle['year'] ?? null" :category="$vehicle['category']" :rate="$vehicle['rate'] !== null ? 'CAD $'.number_format($vehicle['rate'], 0) : null" :capacity="$vehicle['vehicle_kind'] ?? $vehicle['city'].', '.$vehicle['province']"><a class="text-link" href="{{ route('vehicle.show', $vehicle['id']) }}">View details <span aria-hidden="true">→</span></a></x-domain.vehicle-card>@endforeach</div>@else<x-ui.empty-state title="Vehicles unavailable" description="Try again when the fleet data is available."/>@endif
</section>
<section class="page-shell journey-banner"><div><p class="eyebrow">Simple from start to finish</p><h2>Choose your dates. Pick your vehicle. Get moving.</h2><p>Search before you sign in, then keep your reservation details together in your account.</p></div><a class="text-link" href="{{ route('about') }}">How it works <span aria-hidden="true">→</span></a></section>
</x-layouts.app>
