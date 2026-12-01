@props(['vehicle'])
@php
$state=$vehicle['fleet_state'] ?? 'unverified';
$tone=match($state){'ready'=>'success','rented'=>'rented','preparing'=>'warning','maintenance'=>'error',default=>'neutral'};
$label=match($state){'ready'=>'Ready','rented'=>'Rented','preparing'=>'Preparing','maintenance'=>'Maintenance',default=>'Unverified'};
$displayId='VEH-'.str_pad((string)$vehicle['id'],6,'0',STR_PAD_LEFT);
$detail=route('office.fleet.show',$vehicle['id']);
@endphp
<x-domain.vehicle-image :vehicle-id="$vehicle['id']" :name="$vehicle['name']" :category="$vehicle['category']" size="md" :show-caption="false"/><h3>{{ $vehicle['name'] }}</h3><dl class="vehicle-quick-fields fleet-fields inspection-fields"><div><dt>Vehicle ID</dt><dd>{{ $displayId }}</dd></div><div><dt>Category</dt><dd>{{ $vehicle['category'] }}</dd></div><div><dt>Branch</dt><dd>{{ $vehicle['location_name'] ?: 'Not recorded' }}</dd></div><div><dt>Status</dt><dd><x-ui.badge :variant="$tone">{{ $label }}</x-ui.badge></dd></div></dl>@if($state==='unverified')<p>Availability pending verification.</p>@endif<a class="ui-button ui-button--primary" href="{{ $detail }}">Open full vehicle details</a>
