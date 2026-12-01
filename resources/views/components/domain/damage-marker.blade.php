@props(['location','severity','description'])
@php $registry=require app_path('Support/DomainStatuses.php');abort_unless(isset($registry['damageSeverity'][$severity]),500,'Unsupported damage severity.');$definition=$registry['damageSeverity'][$severity]; @endphp
<article class="ui-damage-marker"><x-ui.badge :variant="$definition['tone']">{{ $definition['label'] }}</x-ui.badge><strong>{{ $location }}</strong><p>{{ $description }}</p></article>
