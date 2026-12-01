@props(['vehicleId'=>null,'name'=>null,'category'=>null,'year'=>null,'src'=>null,'alt'=>null,'size'=>'md','loading'=>'lazy','showCaption'=>true])
@php
    $sizes=['sm'=>'vehicle-image--sm','md'=>'vehicle-image--md','lg'=>'vehicle-image--lg'];
    abort_unless(isset($sizes[$size]),500,'Unsupported vehicle image size.');
    $resolved=$src ? ['path'=>$src,'alt'=>$alt ?: 'Representative vehicle image','match'=>'explicit'] : app(\App\Services\VehicleImageCatalog::class)->find($vehicleId,$name,$category,$year);
@endphp
<figure {{ $attributes->class(['vehicle-image',$sizes[$size]]) }}>
    @if($resolved)
        <img src="{{ asset($resolved['path']) }}" alt="{{ $alt ?: $resolved['alt'] }}" width="800" height="500" loading="{{ $loading }}">
        @if($showCaption)
        <figcaption>{{ $resolved['match'] === 'category' ? 'Representative '.$resolved['label'].' image' : ($resolved['match'] === 'uploaded' ? 'Vehicle image' : 'Representative vehicle image') }}</figcaption>
        @endif
    @else
        <div class="vehicle-image__fallback" role="img" aria-label="Image unavailable for {{ $name ?: ($category ?: 'vehicle') }}"><x-ui.icon name="car-front" size="lg" /><span>Image unavailable</span></div>
    @endif
</figure>
