@props(['name', 'label' => null, 'size' => 'md'])
@php $icons=['car-front','map-pin','calendar-days','calendar-x','search','x','check','circle-alert','circle-check','info','sun','moon','chevron-down','circle-help','key-round','clock-3','rotate-ccw','receipt','user-round','download','layout-dashboard','clipboard-list','sparkles','triangle-alert','check-circle','eye','pencil','plus','list-filter','chevron-left','chevron-right']; $sizes=['sm'=>'icon-sm','md'=>'icon-md','lg'=>'icon-lg']; abort_unless(in_array($name,$icons,true) && isset($sizes[$size]),500,'Unsupported icon or size.'); @endphp
@if(in_array($name, ['eye', 'pencil'], true))
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" {{ $attributes->class([$sizes[$size]]) }} @if($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" @endif>
    @if($name === 'eye')
        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>
    @else
        <path d="m16 3 5 5L8 21H3v-5L16 3Z"/><path d="m14 5 5 5"/>
    @endif
</svg>
@else
<i data-lucide="{{ $name }}" {{ $attributes->class([$sizes[$size]]) }} @if($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" @endif></i>

@endif
