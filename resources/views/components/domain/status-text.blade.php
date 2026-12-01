@props(['status', 'tone' => 'neutral'])
@php $resolvedTone = \App\Support\ClientStatusTone::resolve((string) $status, $tone); @endphp
<span {{ $attributes->class(['domain-status-text', 'domain-status-text--'.$resolvedTone]) }}>{{ $status }}</span>
