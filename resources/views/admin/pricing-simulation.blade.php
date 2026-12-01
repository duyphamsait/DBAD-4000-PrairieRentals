@php
 $generation=max(0,min(1000000,(int)request('generation',0)));
 $recommendations=collect();
 foreach($filtered as $category=>$rate) {
   if(!is_numeric($rate)||$rate<=0) continue;
   foreach(collect($branches)->filter(fn($b)=>($location===''||(string)$b['id']===$location)&&collect($vehicles)->contains(fn($v)=>$v['category']===$category&&(string)$v['location_id']===(string)$b['id'])) as $branch) {
     $seed=hexdec(substr(hash('sha256',$category.'|'.$branch['id'].'|'.$generation),0,7));
     $demand=['low','normal','high'][$seed%3]; $util=25+($seed%71); $season=['normal','holiday','offpeak'][intdiv($seed,3)%3];
     $result=app(\App\Services\PricingSimulationService::class)->calculate((float)$rate,$demand,$util,$season);
     $recommendations->push(compact('category','rate','branch','demand','util','season','result'));
   }
 }
 $recPage=min(max(1,(int)request('rec_page',1)),max(1,(int)ceil($recommendations->count()/$per)));
 $recRows=new \Illuminate\Pagination\LengthAwarePaginator($recommendations->forPage($recPage,$per),$recommendations->count(),$per,$recPage,['path'=>request()->url(),'query'=>request()->query(),'pageName'=>'rec_page']);
@endphp
<x-ui.card>
<div class="pricing-footer"><div><h2>Pricing recommendations</h2><p class="ar-muted">Demo recommendations use simulated demand data. No rates are changed automatically.</p></div><a class="ui-button ui-button--primary" href="{{ request()->fullUrlWithQuery(['tab'=>'recommendations','generation'=>$generation+1,'rec_page'=>1]) }}"><x-ui.icon name="rotate-ccw" size="sm"/> Generate recommendations</a></div>
@forelse($recRows as $rec)
<section class="pricing-insight">
<div><h3>{{ $rec['category'] }}</h3><p class="ar-muted">{{ $rec['branch']['name'] }}</p></div>
<div class="pricing-kpis"><div><small>Current global rate</small><strong>${{ number_format($rec['rate'],2) }}</strong></div><div><small>Recommended rate</small><strong>${{ number_format($rec['result']['rate'],2) }}</strong></div><div><small>Adjustment</small><strong>{{ sprintf('%+d',$rec['result']['percent']) }}%</strong></div></div>
<details><summary class="ui-button ui-button--outline"><x-ui.icon name="eye" size="sm"/> View details</summary><div class="pricing-form"><h4>Pricing rationale</h4><p>Booking demand: {{ ucfirst($rec['demand']) }} ({{ sprintf('%+d',$rec['result']['demand']) }}%)</p><p>Fleet utilization: {{ $rec['util'] }}% ({{ sprintf('%+d',$rec['result']['utilization']) }}%)</p><p>Season: {{ ucfirst($rec['season']) }} ({{ sprintf('%+d',$rec['result']['season']) }}%)</p><p>Base rate × (1 + total adjustment / 100), rounded to cents. These are hypothetical inputs, not measured demand.</p><a class="ui-button ui-button--secondary" href="{{ route('admin.pricing.index',['tab'=>'rates','location'=>$rec['branch']['id'],'q'=>$rec['category']]) }}"><x-ui.icon name="pencil" size="sm"/> Review manual pricing</a><small>Manual changes apply globally, not just to this location.</small></div></details>
</section>
@empty<p>No matching categories with available rates.</p>@endforelse
<div class="pricing-footer"><small>{{ $recRows->total() }} recommendations</small><nav aria-label="Recommendation pages">@if($recRows->previousPageUrl())<a class="ui-button ui-button--secondary" href="{{ $recRows->previousPageUrl() }}">Previous</a>@endif @if($recRows->nextPageUrl())<a class="ui-button ui-button--secondary" href="{{ $recRows->nextPageUrl() }}">Next</a>@endif</nav></div>
</x-ui.card>
