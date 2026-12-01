@php
    $state = $record['fleet_state'];
    $tone = match($state) {'ready'=>'success','rented'=>'rented','preparing'=>'warning','maintenance'=>'error',default=>'neutral'};
    $preparation = $record['preparation'];
@endphp
<div class="office-pages office-vehicle-detail office-reservation-detail">
    <div class="office-detail-heading">
        <a class="office-vehicle-back" href="{{ route('office.fleet.index') }}"><svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7M5 12h14"/></svg> Back to fleet</a>
        <x-ui.badge :variant="$tone">{{ ucfirst($state) }}</x-ui.badge>
    </div>
    <x-ui.card size="sm" class="office-detail-panel">
        <div class="office-vehicle-summary">
            <x-domain.vehicle-image :vehicle-id="$record['id']" :name="$record['name']" :category="$record['category']" size="md" :show-caption="false"/>
            <div class="office-vehicle-identity">
                <h2>{{ $heading }}</h2>
                <p>{{ $record['category'] }}</p>
                <p><x-ui.icon name="map-pin" size="sm"/> {{ $record['location_name'] ?: 'Branch unavailable' }}</p>
                <p>Vehicle ID: {{ $record['id'] }}</p>
            </div>
        </div>
        <dl class="office-vehicle-metrics">
            <div><dt>Readiness</dt><dd><x-ui.badge :variant="$tone">{{ ucfirst($state) }}</x-ui.badge></dd>@if($state==='unverified')<p>Availability not confirmed</p>@endif</div>
            <div><dt>Preparation records</dt><dd>{{ count($preparation) }}</dd></div>
            <div><dt>Workflow records</dt><dd>{{ count($rows) }}</dd></div>
        </dl>
    </x-ui.card>
    <x-ui.card size="sm" class="office-detail-panel">
        <div class="office-detail-heading"><h2><x-ui.icon name="clipboard-list"/> Related workflow records</h2><p>{{ count($rows) }} records</p></div>
        @if(count($rows))
            <div class="office-vehicle-table-scroll"><table class="office-compact-table office-vehicle-table"><thead><tr><th scope="col">Reference</th><th scope="col">Return date</th><th scope="col">Status</th><th scope="col">Action</th></tr></thead><tbody>
            @foreach($rows as $r)
                @php
                    $status = str_replace('_',' ',(string)$r['workflow_state']);
                    $statusTone = \App\Support\ClientStatusTone::resolve($status, $status==='return due'?'warning':'neutral');
                    $detail = route($r['record_type']==='return'?'office.inspections.show':'office.reservations.show',$r['reference']);
                @endphp
                <tr><td><a href="{{ $detail }}">{{ $r['reference'] }}</a></td><td>{{ $r['return_date'] ? \Illuminate\Support\Carbon::parse($r['return_date'])->format('M j, Y') : 'Date unavailable' }}</td><td><x-ui.badge :variant="$statusTone">{{ ucfirst($status) }}</x-ui.badge></td><td><a class="office-vehicle-back" href="{{ $detail }}"><x-ui.icon name="eye" size="sm"/> View details</a></td></tr>
            @endforeach
            </tbody></table></div>
        @else
            <p>No related workflow records.</p>
        @endif
    </x-ui.card>
    <x-ui.card size="sm" class="office-detail-panel">
        <h2><x-ui.icon name="clipboard-list"/> Preparation history</h2>
        @if(count($preparation))
            <ul class="office-detail-timeline">
                @foreach($preparation as $p)
                    <li><strong>{{ $p['reference'] }}</strong><span>{{ ucfirst(str_replace('_',' ',$p['status'] ?? 'Status unavailable')) }}</span></li>
                @endforeach
            </ul>
        @else
            <div class="office-detail-empty"><strong>No preparation records</strong>@if($state==='unverified')<p>Vehicle readiness has not been confirmed.</p>@endif</div>
        @endif
    </x-ui.card>
</div>
