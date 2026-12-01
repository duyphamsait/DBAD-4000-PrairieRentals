<x-layouts.staff title="Overview" role="admin" :navigation="$navigation">
<div class="admin-page admin-overview admin-overview-compact">
    <section class="admin-kpis" aria-label="Business metrics">
        @foreach([
            ['Total vehicles',count($vehicles),'car-front','info'],
            ['Currently rented',$fleet['counts']['rented'],'key-round','rented'],
            ['Available vehicles',$fleet['counts']['ready'],'circle-check','success'],
            ['Under maintenance',$fleet['counts']['maintenance'],'circle-alert','error'],
            ['Unverified',$fleet['counts']['unverified'],'circle-help','neutral'],
            ['Reservations',count($reservations),'calendar-days','info'],
            ['Customers',$customerCount,'user-round','rented'],
            ['Completed rentals',count($completed),'clipboard-list','success'],
        ] as [$label,$value,$icon,$tone])
            <x-ui.card size="sm" class="admin-metric" data-tone="{{ $tone }}"><div class="admin-metric-top"><span class="admin-metric-icon"><x-ui.icon :name="$icon"/></span><strong>{{ $value }}</strong></div><p>{{ $label }}</p></x-ui.card>
        @endforeach
    </section>
    <div class="admin-overview-charts">
        <x-ui.card class="admin-chart-panel admin-month-panel">
            <x-slot:header><div class="admin-chart-heading"><div><h2>Monthly rental activity</h2><p>Records by pickup month</p></div><form method="get" class="admin-inline"><label for="overview-year">Year</label><select id="overview-year" name="year" onchange="this.form.requestSubmit()">@foreach(array_unique([$year,...array_keys($years)]) as $option)<option value="{{ $option }}" @selected($year==(int)$option)>{{ $option }}</option>@endforeach</select><noscript><x-ui.button type="submit" variant="outline" size="sm">Apply</x-ui.button></noscript></form></div></x-slot:header>
            @php $peak=max(1,max($monthly)); $step=max(1,(int)ceil($peak/4)); $scale=$step*4; @endphp
            @if(array_sum($monthly))
            <div class="admin-column-chart">
                <svg viewBox="0 0 600 154" role="img" aria-labelledby="admin-month-title admin-month-desc">
                    <title id="admin-month-title">Monthly rental records in {{ $year }}</title><desc id="admin-month-desc">@foreach($monthly as $month=>$count){{ \Illuminate\Support\Carbon::create(2000,$month,1)->format('M') }}: {{ $count }}. @endforeach</desc>
                    @for($i=0;$i<=4;$i++)<line x1="36" x2="592" y1="{{ 122-$i*25 }}" y2="{{ 122-$i*25 }}" class="admin-chart-grid"/><text x="28" y="{{ 126-$i*25 }}" text-anchor="end">{{ $i*$step }}</text>@endfor
                    @foreach($monthly as $month=>$count)
                        @php $x=43+($month-1)*46; $height=100*$count/$scale; @endphp
                        @if($count>0)<rect class="admin-chart-column" x="{{ $x }}" y="{{ 122-$height }}" width="30" height="{{ $height }}" rx="3"/><text x="{{ $x+15 }}" y="{{ 115-$height }}" text-anchor="middle" class="admin-chart-value">{{ $count }}</text>@endif
                        <text x="{{ $x+15 }}" y="144" text-anchor="middle">{{ \Illuminate\Support\Carbon::create(2000,$month,1)->format('M') }}</text>
                    @endforeach
                </svg>
            </div>
            <details class="admin-chart-data"><summary>Monthly data</summary><dl>@foreach($monthly as $month=>$count)<div><dt>{{ \Illuminate\Support\Carbon::create(2000,$month,1)->format('M') }}</dt><dd>{{ $count }}</dd></div>@endforeach</dl></details>
            @else<x-ui.empty-state title="No rental history for this year" description="Choose another year or wait for recorded rentals." icon="calendar-days"/>@endif
            <div class="admin-chart-footer"><span>Total records in {{ $year }} <strong>{{ array_sum($monthly) }}</strong></span><a class="text-link" href="{{ route('admin.reports') }}">View reports →</a></div>
        </x-ui.card>
        <x-ui.card class="admin-chart-panel admin-fleet-panel"><x-slot:header><h2>Fleet status</h2></x-slot:header>
            <div class="admin-fleet-chart"><div class="office-donut" aria-hidden="true"><svg viewBox="0 0 120 120"><circle cx="60" cy="60" r="46" class="office-donut-track"/><g transform="rotate(-90 60 60)">@php $offset=0; @endphp
                @foreach(['ready','rented','preparing','maintenance','unverified'] as $state)@php $portion=100*($fleet['counts'][$state]??0)/max(1,$fleet['total']); @endphp
                @if($portion>0)<circle cx="60" cy="60" r="46" pathLength="100" class="office-donut-segment office-fleet-item--{{ $state }}" stroke-dasharray="{{ $portion }} {{ 100-$portion }}" stroke-dashoffset="{{ -$offset }}"/>@endif @php $offset+=$portion; @endphp @endforeach
            </g></svg><div><strong>{{ $fleet['total'] }}</strong><small>Vehicles</small></div></div>
            <ul class="admin-fleet-legend">@foreach(['ready','rented','preparing','maintenance','unverified'] as $state)<li class="office-fleet-item--{{ $state }}"><span class="admin-legend-dot" aria-hidden="true"></span><span>{{ ucfirst($state) }}</span><strong>{{ $fleet['counts'][$state]??0 }}</strong><span class="admin-fleet-percent">{{ $fleet['total'] ? number_format(100*($fleet['counts'][$state]??0)/$fleet['total'],1).'%' : '—' }}</span></li>@endforeach</ul></div>
            <div class="admin-chart-footer"><span>Fleet utilization <strong>{{ $fleet['total'] ? number_format(100*($fleet['counts']['rented']??0)/$fleet['total'],1).'%' : '—' }}</strong></span><a class="text-link" href="{{ route('admin.vehicles.index') }}">View vehicles →</a></div>
        </x-ui.card>
    </div>
    <div class="admin-panels admin-overview-lists">
        <x-ui.card class="admin-chart-panel"><x-slot:header><h2>Vehicles by location</h2></x-slot:header><div class="admin-location-list">@forelse($locations as $label=>$count)<div><div class="admin-list-line"><span>{{ $label }}</span><strong>{{ $count }}</strong></div><progress value="{{ $count }}" max="{{ max(1,count($vehicles)) }}" aria-label="{{ $label }}: {{ $count }} of {{ count($vehicles) }} vehicles"></progress></div>@empty<p>No locations recorded.</p>@endforelse</div><div class="admin-chart-footer"><span>{{ count($locations) }} represented locations</span><a class="text-link" href="{{ route('admin.locations.index') }}">View locations →</a></div></x-ui.card>
        <x-ui.card class="admin-chart-panel"><x-slot:header><h2>Vehicles by category</h2></x-slot:header><ul class="admin-category-list">@forelse($categories as $label=>$count)<li><x-ui.icon name="car-front" size="sm"/><span>{{ $label }}</span><strong>{{ $count }}</strong></li>@empty<li>No categories recorded.</li>@endforelse</ul><div class="admin-chart-footer"><span>{{ count($categories) }} represented categories</span><a class="text-link" href="{{ route('admin.categories.index') }}">View categories →</a></div></x-ui.card>
    </div>
    <x-ui.card class="admin-chart-panel admin-insights"><x-slot:header><div class="admin-chart-heading"><div class="admin-insight-heading"><span class="admin-metric-icon"><x-ui.icon name="sparkles"/></span><div><h2>AI Pricing Insights</h2><p>Demand-based pricing recommendations</p></div></div><a class="text-link" href="{{ route('admin.pricing.index') }}">Manage pricing →</a></div></x-slot:header>
        @forelse($insights as $insight)<div class="admin-insight-row"><strong>{{ $insight['category'] }}</strong><span>CAD ${{ number_format($insight['current'],2) }} → CAD ${{ number_format($insight['suggested'],2) }}</span><p>{{ $insight['reason'] }}</p></div>@empty<div class="admin-insight-empty"><x-ui.icon name="info"/><div><strong>Collecting rental history</strong><p>At least three completed rentals in one category are needed for a rate suggestion.</p></div></div>@endforelse
    </x-ui.card>
</div>
<style>
/* Compact admin dashboard: natural page scrolling remains available. */
.admin-overview-compact{gap:var(--spacing-3)}
.admin-overview-compact .admin-kpis{gap:var(--spacing-2)}
.admin-overview-compact .admin-metric{padding:var(--spacing-2) var(--spacing-3)}
.admin-overview-compact .admin-metric p{margin-top:var(--spacing-1)}
.admin-overview-compact .admin-chart-panel{padding:var(--spacing-3)}
.admin-overview-compact .ui-card__header{margin-bottom:var(--spacing-2)}
.admin-overview-compact{width:100%;min-width:0;max-width:100%;box-sizing:border-box}
.admin-overview-compact .admin-chart-panel,.admin-overview-compact .admin-metric,.admin-overview-compact .admin-chart-heading>div{min-width:0}
.admin-overview-compact .admin-column-chart svg{width:100%;height:auto;max-height:none}
.admin-overview-compact .admin-chart-data{margin-block:var(--spacing-1)}
.admin-overview-compact .admin-chart-footer{flex-wrap:wrap}
.admin-overview-compact .admin-fleet-chart{grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:var(--spacing-2)}
.admin-overview-compact .admin-fleet-chart .office-donut{max-width:var(--dimension-200)}
.admin-overview-compact .admin-chart-footer{margin-top:var(--spacing-2);padding-top:var(--spacing-2)}
.admin-overview-compact .admin-location-list,.admin-overview-compact .admin-category-list,.admin-overview-compact .admin-fleet-legend{gap:var(--spacing-1)}
.admin-overview-compact .admin-category-list li{padding-block:0}
.admin-overview-compact .admin-insight-empty{padding:var(--spacing-2);background:none}
.admin-overview-compact .admin-insight-heading{gap:var(--spacing-2)}
@media(min-width:1200px){
 .admin-overview-compact .admin-kpis{grid-template-columns:repeat(4,minmax(0,1fr))}
 .admin-overview-compact .admin-metric>div{display:flex;align-items:center;gap:var(--spacing-3)}
 .admin-overview-compact .admin-metric p{margin:0}
 .admin-overview-compact .admin-insights{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);align-items:center;gap:var(--spacing-3)}
 .admin-overview-compact .admin-insights .ui-card__header{margin:0}
}
@media(max-width:600px){
 .admin-overview-compact .admin-fleet-chart{grid-template-columns:minmax(0,1fr)}
 .admin-overview-compact .admin-column-chart svg{max-height:none}
 .admin-overview-compact .admin-column-chart text{font-size:var(--text-base)}
 .admin-overview-compact .admin-chart-heading .admin-inline{max-width:100%}
 .admin-overview-compact .admin-metric p{overflow-wrap:normal}
 .admin-overview-compact .admin-chart-heading{align-items:flex-start}
}
/* Keep related content together; align chart footers without fixed card heights. */
.admin-overview-compact .admin-overview-charts{grid-template-columns:minmax(0,1.35fr) minmax(0,1fr)}
.admin-overview-compact .admin-overview-charts>.ui-card{display:flex;flex-direction:column;min-width:0}
.admin-overview-compact .admin-overview-charts>.ui-card>div{display:flex;flex-direction:column;flex:1;min-width:0}
.admin-overview-compact .admin-overview-charts .admin-chart-footer{margin-top:auto}
.admin-overview-compact .admin-column-chart{flex:1;display:flex;align-items:center}
.admin-overview-compact .admin-column-chart svg{max-height:var(--dimension-200)}
.admin-overview-compact .admin-fleet-chart{flex:1;grid-template-columns:minmax(0,2fr) minmax(0,3fr);align-items:center;gap:var(--spacing-3);padding-block:var(--spacing-2)}
.admin-overview-compact .admin-fleet-chart .office-donut{width:100%;min-width:0;justify-self:center}
.admin-overview-compact .admin-fleet-legend li{grid-template-columns:auto minmax(0,1fr) auto auto;gap:var(--spacing-2)}
.admin-overview-compact .admin-fleet-percent{color:var(--foreground-muted);text-align:end;font-variant-numeric:tabular-nums;min-width:var(--dimension-48)}
.admin-overview-compact .admin-fleet-legend li>span:nth-child(2){overflow-wrap:normal}
@media(max-width:1200px){.admin-overview-compact .admin-overview-charts{grid-template-columns:minmax(0,1fr)}}
@media(max-width:600px){
 .admin-overview-compact .admin-fleet-chart{grid-template-columns:minmax(0,1fr)}
 .admin-overview-compact .admin-fleet-chart .office-donut{max-width:var(--dimension-200)}
 .admin-overview-compact .admin-column-chart svg{max-height:none}
 .admin-overview-compact .admin-fleet-legend{width:100%}
}
</style>
@include('admin.shared-ui')
</x-layouts.staff>
