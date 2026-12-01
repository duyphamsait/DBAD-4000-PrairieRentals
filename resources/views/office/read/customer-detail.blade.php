<div class="office-pages office-reservation-detail office-customer-detail">
<div class="office-detail-heading"><a class="office-customer-back" href="{{ route('office.customers.index') }}"><svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m12 19-7-7 7-7M5 12h14"/></svg> Back to customers</a></div>
<x-ui.card size="sm" class="office-detail-panel"><div class="office-customer-profile"><span class="office-customer-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($heading,0,1)) }}</span><div><h2>{{ $heading }}</h2><p>{{ $record['email'] }}</p><p>{{ $description }}</p></div><div class="office-detail-estimate"><p>Rental records</p><strong class="office-detail-amount">{{ count($rows) }}</strong></div></div></x-ui.card>
<x-ui.card size="sm" class="office-detail-panel"><div class="office-detail-heading"><h2><x-ui.icon name="clipboard-list"/> Rental history</h2><p>{{ count($rows) }} records</p></div>
@if(count($rows))
<div class="office-reservations-table-scroll"><table class="office-compact-table"><thead><tr><th scope="col">Reservation</th><th scope="col">Vehicle</th><th scope="col">Return date</th><th scope="col">Status</th><th scope="col">Action</th></tr></thead><tbody>
@foreach($rows as $r)
@php
$status=(string)$r['workflow_state'];
$tone=match($status){'reserved'=>'info','return_due','reinspection_required','sent_to_office'=>'warning','completed'=>'success','active','picked_up'=>'rented',default=>'neutral'};
$link=route($r['record_type']==='return'?'office.inspections.show':'office.reservations.show',$r['reference']);
@endphp
<tr><td><a href="{{ $link }}">{{ $r['reference'] }}</a></td><td>{{ $r['vehicle'] }}</td><td>{{ $r['return_date'] ? \Illuminate\Support\Carbon::parse($r['return_date'])->format('M j, Y') : 'Date unavailable' }}</td><td><x-ui.badge :variant="$tone">{{ ucfirst(str_replace('_',' ',$status)) }}</x-ui.badge></td><td><a class="office-customer-back" href="{{ $link }}"><x-ui.icon name="eye" size="sm"/> View details</a></td></tr>
@endforeach
</tbody></table></div>
@else
<x-ui.empty-state title="No rental records yet" description="This demo profile has no reservations or returns on file." icon="calendar-days"/>
@endif
</x-ui.card></div>
