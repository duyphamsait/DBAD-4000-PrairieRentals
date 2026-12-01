<!doctype html>
<html lang="en"><head><meta charset="utf-8"><style>
@page{margin:40px} body{font-family:DejaVu Sans,sans-serif;color:#182534;font-size:11px;line-height:1.5} h1{color:#087d50;font-size:25px;margin:0} h2{font-size:22px;margin:0} h3{font-size:12px;margin:0 0 8px} p{margin:3px 0} .muted{color:#526174} .label{font-size:9px;color:#526174;text-transform:uppercase;letter-spacing:1px} table{width:100%;border-collapse:collapse;table-layout:fixed} td,th{vertical-align:top;overflow-wrap:break-word;word-wrap:break-word} .right{text-align:right} .header{border-bottom:3px solid #087d50;margin-bottom:20px} .header td{padding-bottom:14px} .section{margin-top:18px} .details td{padding:5px 10px 5px 0} .items th{background:#087d50;color:white;padding:9px;text-align:left} .items td{padding:10px 9px;border-bottom:1px solid #dce3e9} .items .right{text-align:right} .items .summary td{background:white;padding:5px 9px;border:0} .items .summary-first td{padding-top:16px} .items .total td{border:0;font-weight:bold;font-size:15px;color:#087d50;padding:10px 9px} .items .total .total-label,.items .total .right{border-top:1px solid #dce3e9} .note{margin-top:20px;border-top:1px solid #dce3e9;padding-top:12px;font-size:9px;color:#526174} .payment{background:#f2f5f4;padding:12px 9px} tr{page-break-inside:avoid}
</style></head><body>
@php
    $days = $record['days'] ?? null;
    $rate = $record['daily_rate'] ?? null;
    $pricing = $record['pricing'];
    $itemized = is_numeric($days) && $days > 0 && is_numeric($rate) && abs(round($days * $rate, 2) - $pricing['subtotal']) < 0.005;
    $completionDate = null;
    foreach (($record['workflow_data']['events'] ?? []) as $event) {
        if (in_array($event['state'] ?? '', ['completed', 'reinspection_completed'], true) && !empty($event['at'])) {
            $completionDate = substr((string) $event['at'], 0, 10);
        }
    }
@endphp
<table class="header"><tr><td><h1>PrairieRentals</h1><p class="muted">Vehicle Rental Services</p><p class="muted">Alberta, Canada</p></td><td class="right"><h2>{{ $invoice ? 'INVOICE' : 'RENTAL ESTIMATE' }}</h2><p>{{ ($invoice ? 'INV-' : 'EST-').$record['reference'] }}</p><p class="muted">Generated: {{ now()->toDateString() }}</p></td></tr></table>
<table class="details"><tr><td><h3 class="label">Bill to</h3>
@if(!empty($customer['name']))<p><strong>{{ $customer['name'] }}</strong></p>@endif
<p>{{ $customer['email'] ?? 'Email unavailable' }}</p>
<p>{{ $customer['phone'] ?? 'Phone not available' }}</p>
<p>{{ $customer['address'] ?? 'Billing address not available' }}</p>
</td><td><h3 class="label">Document details</h3><p>Rental reference: <strong>{{ $record['reference'] }}</strong></p>
@if($invoice)<p>Return completed: {{ $completionDate ?? 'Not available' }}</p><p>Issue date: Not recorded</p>@endif
<p>Currency: CAD</p></td></tr></table>
<h3 class="section">Rental information</h3>
<table class="details"><tr><td><span class="label">Vehicle</span><p><strong>{{ $record['vehicle'] }}</strong></p></td><td><span class="label">Rental duration</span><p>{{ $days ?? 'Not available' }}{{ is_numeric($days) ? ' days' : '' }}</p></td></tr><tr><td><span class="label">Pickup</span><p>{{ $record['pickup_date'] ?? 'Not available' }}</p><p>{{ $record['pickup_location'] ?? 'Not available' }}</p></td><td><span class="label">Return</span><p>{{ $record['return_date'] ?? 'Not available' }}</p><p>{{ $record['return_location'] ?? 'Not available' }}</p></td></tr></table>
<table class="items section"><colgroup><col style="width:43%"><col style="width:12%"><col style="width:20%"><col style="width:25%"></colgroup><thead><tr><th>Description</th><th class="right">Qty</th><th class="right">Rate</th><th class="right">Amount (CAD)</th></tr></thead><tbody><tr><td>Vehicle rental</td><td class="right">{{ $itemized ? $days : '—' }}</td><td class="right">{{ $itemized ? '$'.number_format($rate,2) : '—' }}</td><td class="right">${{ number_format($pricing['subtotal'],2) }}</td></tr><tr class="summary summary-first"><td></td><td colspan="2">Subtotal</td><td class="right">${{ number_format($pricing['subtotal'],2) }}</td></tr><tr class="summary"><td></td><td colspan="2">GST (5%)</td><td class="right">${{ number_format($pricing['tax'],2) }}</td></tr><tr class="total"><td></td><td colspan="2" class="total-label">{{ $invoice ? 'Invoice total' : 'Estimated total' }}</td><td class="right">${{ number_format($pricing['total'],2) }}</td></tr></tbody></table>
<div class="payment section"><h3>Payment information</h3><table><tr><td>Payment status</td><td class="right">{{ $invoice ? 'Payment not recorded' : 'Not yet invoiced' }}</td></tr><tr><td>Payment method</td><td class="right">Not available</td></tr>@if($invoice)<tr><td>Amount paid</td><td class="right">Not recorded</td></tr><tr><td>Balance due</td><td class="right">Not available</td></tr>@endif</table></div>
<p class="note">{{ $invoice ? 'Demonstration document — not a tax invoice or proof of payment.' : 'Estimate only; not an invoice or proof of payment.' }}</p><p style="text-align:center;color:#087d50;font-weight:bold">Thank you for choosing PrairieRentals!</p>
</body></html>
