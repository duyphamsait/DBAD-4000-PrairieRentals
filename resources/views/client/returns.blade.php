<x-layouts.client title="Return status">
<p class="muted-copy">Return inspection and charges are handled in a later staff workflow. This page only reflects an active rental if one is present.</p>
@if($reservations)<div class="reservation-list">@foreach($reservations as $reservation)<x-domain.rental-card :reference="$reservation['reference']" :vehicle="$reservation['vehicle']" :dates="$reservation['return_date'].' · '.$reservation['return_location']" :status="['label'=>$reservation['status'],'tone'=>'neutral']"><p>Inspection status will appear here after the Yard Staff workflow is available.</p></x-domain.rental-card>@endforeach</div>@else<x-ui.empty-state title="No active return" description="An active rental's return summary will appear here when available." />@endif
</x-layouts.client>
