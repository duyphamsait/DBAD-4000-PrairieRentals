@php
    $page = $page ?? 'reservations';
    $config = [
        'reservations'=>['Reservations','Manage bookings before vehicle pickup.', ['all'=>['Total reservations','calendar-days','info'],'pending'=>['Pending','clock-3','warning'],'confirmed'=>['Confirmed','circle-check','success']]],
        'active'=>['Active rentals','Track your current rentals and return dates.', ['active'=>['On track','key-round','success'],'due'=>['Due soon','clock-3','warning'],'overdue'=>['Overdue','circle-alert','error']]],
        'history'=>['Rental history','Review completed and cancelled trips.', ['all'=>['Total rentals','rotate-ccw','info'],'completed'=>['Completed','circle-check','success'],'cancelled'=>['Cancelled','calendar-x','neutral']]],
        'returns'=>['Returns','Follow the progress of your vehicle return.', ['received'=>['Received','car-front','info'],'inspection'=>['Inspection','search','warning'],'review'=>['Under review','circle-alert','warning']]],
    ];
    [$title,$description,$stats] = $config[$page];
    $items = collect($reservations ?? [])->values();
    $filters = ['all'=>'All'];
    $counts = ['all'=>$items->count()];
    foreach ($stats as $key=>[$label,$icon,$tone]) {
        $counts[$key] = $key === 'all' ? $items->count() : $items->where('client_group',$key)->count();
        if ($key !== 'all') $filters[$key]=$label;
    }
    if ($items->where('client_group','other')->isNotEmpty()) { $filters['other']='Other'; $counts['other']=$items->where('client_group','other')->count(); }
@endphp
<x-layouts.client :title="$title">
<section class="reservations-premium" x-data="{ filter: 'all', counts: @js($counts) }">
    <header class="rp-toolbar"><p>{{ $description }}</p>@if($page === 'reservations')<a class="ui-button ui-button--primary ui-button--md" href="{{ route('vehicles.index') }}"><span class="rp-book-plus" aria-hidden="true">+</span> Book a vehicle</a>@endif</header>
    <div class="rp-stats" aria-label="{{ $title }} summary">
        @foreach($stats as $key=>[$label,$icon,$tone])
            <x-domain.rental-summary-card :label="$label" :count="$counts[$key]" :icon="$icon" :tone="$tone" />
        @endforeach
    </div>
    <div class="rp-filters" role="group" aria-label="Filter {{ strtolower($title) }}">
        @foreach($filters as $key=>$label)
            <button type="button" x-on:click="filter = @js($key)" x-bind:aria-pressed="filter === @js($key)">{{ $label }} <span>{{ $counts[$key] }}</span></button>
        @endforeach
    </div>
    <p class="rp-result-count" role="status" x-text="counts[filter] + (counts[filter] === 1 ? ' record' : ' records')">{{ $counts['all'] }} records</p>
    <div class="rp-list">
        @foreach($items as $reservation)
            <div x-show="filter === 'all' || filter === @js($reservation['client_group'])"><x-domain.reservation-card :reservation="$reservation" :page="$page" :open-details="is_string(request()->query('detail')) && request()->query('detail') !== '' && request()->query('detail') === ($reservation['reference'] ?? null)" /></div>
        @endforeach
    </div>
    <div x-show="counts[filter] === 0" @if($items->isNotEmpty()) x-cloak @endif><x-ui.empty-state :title="'No '.strtolower($title).' to show'" description="Choose another filter or check your other rental records."><a class="text-link" href="{{ route($page === 'reservations' ? 'vehicles.index' : 'account.reservations') }}">{{ $page === 'reservations' ? 'Browse vehicles' : 'View reservations' }} →</a></x-ui.empty-state></div>
</section>
</x-layouts.client>
