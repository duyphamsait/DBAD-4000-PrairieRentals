<x-layouts.staff :title="$title" role="office" :navigation="$navigation">
@if($kind === 'vehicle')
@include('office.read.vehicle-detail')
@elseif($kind === 'customer')
@include('office.read.customer-detail')
@else
<div class="office-pages"><p class="office-breadcrumb"><a href="{{ $kind==='vehicle'?route('office.fleet.index'):($kind==='customer'?route('office.customers.index'):route('office.billing.index')) }}">Back</a></p><x-ui.card><p class="eyebrow">{{ $kind==='billing'?'Billing record':ucfirst($kind) }}</p><h1>{{ $heading }}</h1><p>{{ $description }}</p>
@if($kind==='vehicle')<dl class="office-detail-grid"><div><dt>Category</dt><dd>{{ $record['category'] }}</dd></div><div><dt>Branch</dt><dd>{{ $record['location_name'] }}</dd></div><div><dt>Readiness</dt><dd>{{ ucfirst($record['fleet_state']) }} @if($record['fleet_state']==='unverified')· availability not confirmed @endif</dd></div><div><dt>Preparation records</dt><dd>{{ count($record['preparation']) }}</dd></div></dl>@endif
@if($kind==='billing')<dl class="office-detail-grid"><div><dt>Customer</dt><dd>{{ $record['client_email'] }}</dd></div><div><dt>Vehicle</dt><dd>{{ $record['vehicle'] }}</dd></div><div><dt>Rental estimate</dt><dd>{{ $record['estimate']===null?'Unavailable':'CAD $'.number_format((float)$record['estimate'],2) }}</dd></div><div><dt>Payment status</dt><dd>No payment transaction is recorded by the demo.</dd></div></dl>@endif
@if($kind==='customer')<dl class="office-detail-grid"><div><dt>Email</dt><dd>{{ $record['email'] }}</dd></div><div><dt>Rental records</dt><dd>{{ count($rows) }}</dd></div></dl>@if(!$rows)<x-ui.empty-state title="No rental records yet" description="This demo profile has no reservations or returns on file." icon="calendar-days" />@endif @endif
@if($rows)<h2>Related workflow records</h2><div class="office-read-list">@foreach($rows as $r)<x-ui.card><a href="{{ route($r['record_type']==='return'?'office.inspections.show':'office.reservations.show',$r['reference']) }}"><strong>{{ $r['reference'] }} · {{ $r['vehicle'] }}</strong><p>{{ $r['workflow_state'] }} · {{ $r['return_date']?:'Date unavailable' }}</p></a></x-ui.card>@endforeach</div>@endif
@if($kind==='vehicle'&&$record['preparation'])<h2>Preparation history</h2>@foreach($record['preparation'] as $p)<p>{{ $p['reference'] }} · {{ $p['status']??'Status unavailable' }}</p>@endforeach @endif
</x-ui.card></div>
@endif
</x-layouts.staff>
