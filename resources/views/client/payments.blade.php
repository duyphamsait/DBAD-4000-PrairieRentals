@php
    $items = collect($records ?? [])->map(function ($record) {
        [$section, $group, $label, $tone] = \App\Services\ClientRentalLifecycle::classify($record, now()->toDateString());
        $kind = match ($record['document_type'] ?? '') {
            'Demo invoice' => 'invoices', 'Rental estimate' => 'estimates', default => 'unavailable',
        };
        return [...$record, 'section' => $section, 'label' => $label, 'tone' => \App\Support\ClientStatusTone::resolve($label, $tone), 'kind' => $kind];
    })->values();
    $filters = ['all'=>'All records', 'estimates'=>'Estimates', 'invoices'=>'Invoices', 'unavailable'=>'Amount unavailable'];
    $counts = ['all'=>$items->count()];
    foreach (array_keys($filters) as $key) { if ($key !== 'all') $counts[$key] = $items->where('kind', $key)->count(); }
    $date = static function ($value) {
        if (!is_string($value)) return 'Date unavailable';
        $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $parsed && $parsed->format('Y-m-d') === $value ? $parsed->format('M j, Y') : 'Date unavailable';
    };
@endphp
<x-layouts.client title="Invoices & payments">
<section class="client-payments billing-page" x-data="{ filter: 'all', counts: @js($counts) }">
    <p class="client-payments__intro">View your rental estimates, invoices and payment records.</p>
    <div class="rp-stats" aria-label="Billing summary">
        <x-domain.rental-summary-card label="Rental estimates" :count="$counts['estimates']" icon="receipt" tone="info" />
        <x-domain.rental-summary-card label="Invoices" :count="$counts['invoices']" icon="circle-check" tone="neutral" />
        <x-domain.rental-summary-card label="Amount unavailable" :count="$counts['unavailable']" icon="info" tone="neutral" />
    </div>
    <div class="rp-filters" role="group" aria-label="Filter billing records">
        @foreach($filters as $key => $label)
            <button type="button" @click="filter = @js($key)" :aria-pressed="filter === @js($key)">{{ $label }} <span>{{ $counts[$key] }}</span></button>
        @endforeach
    </div>
    <p class="rp-result-count" role="status" x-text="counts[filter] + (counts[filter] === 1 ? ' record' : ' records')">{{ $counts['all'] }} records</p>
    <div class="billing-list">
        @foreach($items as $record)
            @php
                $pricing = $record['pricing'] ?? null;
                $priced = isset($pricing['subtotal'], $pricing['tax'], $pricing['total']) && is_numeric($pricing['subtotal']) && is_numeric($pricing['tax']) && is_numeric($pricing['total']);
                $invoice = $record['kind'] === 'invoices';
            @endphp
            <article class="ui-card billing-card" x-show="filter === 'all' || filter === @js($record['kind'])">
                <div class="billing-identity">
                    <span class="billing-icon"><x-ui.icon name="receipt" size="lg" /></span>
                    <div class="billing-name">
                        <p class="billing-meta">{{ $record['document_type'] ?? ($invoice ? 'Invoice' : 'Billing record') }} · {{ $record['reference'] ?? 'Reference unavailable' }}</p>
                        <h2>{{ $record['vehicle'] ?? 'Vehicle unavailable' }}</h2>
                        <p class="billing-meta">{{ $date($record['pickup_date'] ?? null) }} – {{ $date($record['return_date'] ?? null) }}</p>
                        <x-ui.badge :variant="$record['tone']">{{ $record['label'] }}</x-ui.badge>
                    </div>
                </div>
                <div class="billing-detail-grid">
                    <section class="billing-payment">
                        <h3>Payment information</h3>
                        <dl class="billing-values">
                            <div><dt>Payment status</dt><dd>{{ $record['kind'] === 'estimates' ? 'Not yet invoiced' : 'Payment not recorded' }}</dd></div>
                            <div><dt>Payment method</dt><dd>Not available</dd></div>
                        </dl>
                        <p class="billing-meta">No payment transaction information is available.</p>
                    </section>
                    <section class="billing-price">
                        <h3>Price breakdown</h3>
                        @if($priced)
                            <dl class="billing-values">
                                <div><dt>Rental subtotal</dt><dd>CAD ${{ number_format($pricing['subtotal'], 2) }}</dd></div>
                                <div><dt>GST (5%)</dt><dd>CAD ${{ number_format($pricing['tax'], 2) }}</dd></div>
                                <div class="billing-grand-total"><dt>{{ $invoice ? 'Invoice total' : 'Estimated total' }}</dt><dd>CAD ${{ number_format($pricing['total'], 2) }}</dd></div>
                            </dl>
                        @else
                            <p class="billing-meta">No rental amount has been recorded.</p>
                        @endif
                    </section>
                </div>
                <div class="billing-action-row">
                    @if($priced)
                        <a class="ui-button ui-button--primary ui-button--md billing-download" href="{{ route('account.payments.download', ['reference'=>$record['reference']]) }}"><x-ui.icon name="download" /> {{ $invoice ? 'Download invoice' : 'Download estimate' }}</a>
                    @else
                        <p class="billing-meta">Download unavailable until an amount is recorded.</p>
                    @endif
                    <a class="text-link billing-link" href="{{ route('account.'.$record['section'], ['detail'=>$record['reference'] ?? '']) }}">View rental <span aria-hidden="true">→</span></a>
                </div>
            </article>
        @endforeach
    </div>
    <div x-show="counts[filter] === 0" @if($items->isNotEmpty()) x-cloak @endif>
        <x-ui.empty-state title="No billing records to show" description="Choose another filter or review your rental records." icon="receipt" tone="info">
            <a class="ui-button ui-button--primary ui-button--md client-payments__action" href="{{ route('account.history') }}">View rental history</a>
        </x-ui.empty-state>
    </div>
</section>
</x-layouts.client>
