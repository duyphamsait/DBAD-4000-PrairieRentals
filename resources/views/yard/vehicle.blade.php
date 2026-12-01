@php
    $navigation = [
        ['label'=>'Overview','url'=>route('yard.dashboard')],
        ['label'=>'Return queue','url'=>route('yard.queue')],
        ['label'=>'Detailing','url'=>route('yard.detailing')],
        ['label'=>'Reinspection','url'=>route('yard.reinspection')],
        ['label'=>'Fleet','url'=>route('yard.fleet'),'current'=>true],
    ];
    $returns = array_values(array_filter($history, fn($item) => ($item['record_type'] ?? null) === 'return'));
    $record = $returns[0] ?? $record;
    $statuses = (require app_path('Support/DomainStatuses.php'))['yardWorkflow'];
    $state = $record['workflow_state'] ?? '';
@endphp
<x-layouts.staff :title="$title" :navigation="$navigation">
@include('yard.operations-styles')
<style>
.yop .fleet-detail-identity{display:grid;grid-template-columns:minmax(0,220px) minmax(0,1fr);gap:16px;align-items:center}.yop .fleet-detail-identity .vehicle-image{width:100%;aspect-ratio:16/9;margin:0;overflow:hidden;border-radius:8px}.yop .fleet-detail-identity img{width:100%;height:100%;object-fit:cover}.yop .fleet-detail-meta{display:grid;gap:8px;min-width:0;overflow-wrap:anywhere}.yop .fleet-detail-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin:0}.yop .fleet-detail-fields dd{margin:4px 0 0;overflow-wrap:anywhere}.yop .fleet-history-item{border-top:1px solid var(--border);padding-top:12px;display:grid;gap:8px}.yop .fleet-history-heading{display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap}.yop .fleet-events{margin:0;padding-inline-start:20px;display:grid;gap:8px;overflow-wrap:anywhere}.yop .fleet-back{min-height:44px;display:inline-flex;align-items:center;gap:8px;justify-self:start}@media(max-width:767px){.yop .fleet-detail-identity{grid-template-columns:96px minmax(0,1fr);gap:12px}.yop .fleet-detail-fields{grid-template-columns:1fr}.yop .fleet-detail-meta h2{font-size:1rem}}
</style>
<section class="yop">
    <a class="text-link fleet-back" href="{{ route('yard.fleet') }}">← Back to fleet</a>
    <section class="panel" aria-labelledby="fleet-vehicle-name">
        <div class="fleet-detail-identity">
            <x-domain.vehicle-image :vehicle-id="$record['vehicle_id'] ?? null" :name="$record['vehicle'] ?? null" :category="$record['category'] ?? null" :show-caption="false"/>
            <div class="fleet-detail-meta">
                <h2 id="fleet-vehicle-name">{{ $record['vehicle'] ?? 'Vehicle' }}</h2>
                <p class="muted">{{ $record['category'] ?? 'Category unavailable' }}</p>
                <p>{{ $record['license_plate'] ?? 'Plate unavailable' }} · {{ $record['reference'] ?? 'Reference unavailable' }}</p>
                <div>
                    @if(isset($statuses[$state]))
                        <x-domain.status-badge context="yardWorkflow" :status="$state"/>
                    @else
                        <span class="chip neutral">{{ $state ? ucfirst(str_replace('_',' ',$state)) : 'Status unavailable' }}</span>
                    @endif
                </div>
            </div>
        </div>
        <dl class="fleet-detail-fields">
            <div><dt class="muted">Return location</dt><dd>{{  ($record['return_location'] ?? null) ?: 'Location unavailable' }}</dd></div>
            <div><dt class="muted">Return date</dt><dd>{{ $record['return_date'] ?? 'Date unavailable' }}</dd></div>
        </dl>
    </section>
    <section class="panel" aria-labelledby="fleet-history-title">
        <div class="fleet-history-heading"><h2 id="fleet-history-title">Inspection history</h2><span class="muted">{{ count($returns) }} records</span></div>
        @forelse($returns as $item)
            @php
                $itemState = $item['workflow_state'] ?? '';
                $events = $item['workflow_data']['events'] ?? [];
            @endphp
            <article class="fleet-history-item">
                <div class="fleet-history-heading">
                    <h3>{{ $item['reference'] ?? 'Reference unavailable' }}</h3>
                    @if(isset($statuses[$itemState]))
                        <x-domain.status-badge context="yardWorkflow" :status="$itemState"/>
                    @else
                        <span class="chip neutral">{{ $itemState ? ucfirst(str_replace('_',' ',$itemState)) : 'Status unavailable' }}</span>
                    @endif
                </div>
                <p class="muted">{{ $item['return_date'] ?? 'Date unavailable' }} · {{ ($item['return_location'] ?? null) ?: 'Location unavailable' }}</p>
                @if(is_array($events) && count($events))
                    <ol class="fleet-events">
                        @foreach($events as $event)
                            <li>{{ $event['label'] ?? 'Workflow event' }} <span class="muted">{{ $event['at'] ?? '' }}</span></li>
                        @endforeach
                    </ol>
                @else
                    <p class="muted">No inspection events recorded.</p>
                @endif
            </article>
        @empty
            <p class="empty muted">No return inspection history available.</p>
        @endforelse
    </section>
</section>
</x-layouts.staff>
