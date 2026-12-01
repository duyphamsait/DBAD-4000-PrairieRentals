@props(['message','variant'=>'info'])
@php $variants=['success'=>'ui-toast--success','warning'=>'ui-toast--warning','error'=>'ui-toast--error','info'=>'ui-toast--info'];abort_unless(isset($variants[$variant]),500,'Unsupported toast variant.'); @endphp
<div role="status" aria-live="polite" {{ $attributes->class(['ui-toast',$variants[$variant]]) }}><span>{{ $message }}</span>{{ $slot }}</div>
