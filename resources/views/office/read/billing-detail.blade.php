<x-layouts.staff :title="$title" role="office" :navigation="$navigation">
    @php
        $pdfUrl = route('office.billing.pdf', ['reference' => $record['reference']]);
        $printUrl = route('office.billing.pdf', ['reference' => $record['reference'], 'inline' => '1']);
        $amount = 'CAD $'.number_format((float) $record['estimate'], 2);
        $dateLabel = fn ($value) => $value ? \Illuminate\Support\Carbon::parse($value)->format('M j, Y') : 'Not recorded';
    @endphp
    <div class="office-pages office-reservation-detail office-billing-detail">
        <div class="office-billing-actions">
            <a class="ui-button ui-button--ghost ui-button--md" href="{{ route('office.billing.index') }}">← Back to billing</a>
            <a class="ui-button ui-button--outline ui-button--md" href="{{ $printUrl }}" target="_blank" rel="noopener">Print estimate (PDF)</a>
            <a class="ui-button ui-button--primary ui-button--md" href="{{ $pdfUrl }}" download>
                <x-ui.icon name="download" size="sm" />
                <span>Download PDF</span>
            </a>
        </div>
        <section class="ui-card ui-card--md office-detail-panel office-billing-sheet">
            <div>
                <div class="office-detail-heading">
                    <div><h2>PrairieRentals</h2><p>Vehicle rental services</p></div>
                    <div><h2>Rental estimate</h2><p>{{ $record['reference'] }}</p></div>
                </div>
                <dl class="office-detail-grid">
                    <div><dt>Customer account</dt><dd>{{ $record['client_email'] ?: 'Not recorded' }}</dd></div>
                    <div><dt>Vehicle</dt><dd>{{ $record['vehicle'] }}</dd><p>{{ $record['category'] }}</p></div>
                    <div><dt>Pickup date</dt><dd>{{ $dateLabel($record['pickup_date']) }}</dd><p>{{ $record['pickup_location'] ?: 'Branch unavailable' }}</p></div>
                    <div><dt>Return date</dt><dd>{{ $dateLabel($record['return_date']) }}</dd><p>{{ $record['return_location'] ?: 'Branch unavailable' }}</p></div>
                </dl>
                <table class="office-billing-line">
                    <thead><tr><th scope="col">Description</th><th scope="col">Amount (CAD)</th></tr></thead>
                    <tbody><tr><td>Recorded rental estimate</td><td>{{ $amount }}</td></tr></tbody>
                </table>
                <div class="office-detail-heading"><strong>Total estimated amount</strong><strong class="office-detail-amount">{{ $amount }}</strong></div>
                <x-ui.alert variant="info" title="Payment not recorded">This estimate is not a payment receipt or tax invoice. Payment processing is not implemented.</x-ui.alert>
            </div>
        </section>
    </div>
</x-layouts.staff>
