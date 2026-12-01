@props(['status','context'=>'return'])
@php $registry=require app_path('Support/DomainStatuses.php');abort_unless(isset($registry[$context][$status]),500,'Unknown domain status.');$definition=$registry[$context][$status]; @endphp
<span class="ui-status domain-status-text--{{ $definition['tone'] }}" title="{{ $definition['description'] }}"><x-ui.icon :name="$definition['icon']" size="sm"/><x-ui.badge :variant="$definition['tone']">{{ $definition['label'] }}</x-ui.badge></span>
