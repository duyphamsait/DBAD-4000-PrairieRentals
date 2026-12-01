<div class="office-flow">
@if($errors->any())
<x-ui.alert variant="error" title="Check your request">{{ $errors->first() }}</x-ui.alert>
@endif

@if($flow['state']==='invitation'||$flow['state']==='capture')
<section class="office-flow-section"><h2>{{ $flow['state']==='capture'?'Review your request':'How can I help?' }}</h2>
@if(($embedded ?? false) && $flow['state']==='invitation')
<p>Get support with reservation replacements.</p>
@endif
<form method="post" action="{{ route('office.assistant.capture') }}" x-data="{}">
@csrf

@if($embedded ?? false)
<input type="hidden" name="dashboard_context" value="1">
@endif

@if(($embedded ?? false) && $flow['state']==='invitation')
<p class="office-suggestion-label">Suggested requests</p><button type="button" class="ui-button ui-button--secondary office-suggestion" x-on:click="$el.form.elements.namedItem('request').value='Find a replacement vehicle for '; $el.form.elements.namedItem('request').focus()"><x-ui.icon name="car-front" size="sm"/> Find a replacement vehicle</button>
@endif
<x-forms.textarea name="request" label="Ask about a reservation" rows="2" minlength="5" maxlength="500" required help="Use a reservation reference. Do not include customer personal or payment information." :value="$flow['request']??''"/><button class="ui-button ui-button--primary">{{ $flow['state']==='capture'?'Save request':'Review request' }}</button></form>
@if($flow['state']==='capture')
<form method="post" action="{{ route('office.assistant.consent') }}" class="office-consent">
@csrf

@if($embedded ?? false)
<input type="hidden" name="dashboard_context" value="1">
@endif
<p>Consent is required before this local simulated analysis. Only the reservation reference and fields needed for eligibility checks are reviewed.</p><button name="consent" value="yes" class="ui-button ui-button--primary">Allow simulated analysis</button><button name="consent" value="no" class="ui-button ui-button--outline">Continue without assistant</button></form>
@endif
</section>
@if(($embedded ?? false) && $flow['state']==='invitation')
<x-ui.alert variant="info" title="AI is optional">Review and reassign vehicles manually without AI.</x-ui.alert><a class="ui-button ui-button--secondary" href="{{ route('office.reservations.index') }}">Open manual workflow</a>
@endif

@endif

@if($flow['state']==='declined')
<x-ui.alert variant="info" title="No analysis performed">Your request was saved locally in this session. Continue with the manual reservations workflow.</x-ui.alert><a class="ui-button ui-button--secondary" href="{{ route('office.reservations.index') }}">Open reservations</a>
@endif

@if($flow['state']==='loading')
<section class="office-flow-section"><h2>Analysis ready to run</h2><p>Request: {{ $flow['request'] }}</p><p role="status" aria-live="polite">Local rule checks are ready. Continue to run them, or stop and keep using the manual workflow. No external service is contacted.</p><form method="post" action="{{ route('office.assistant.continue') }}">
@csrf

@if($embedded ?? false)
<input type="hidden" name="dashboard_context" value="1">
@endif
<button class="ui-button ui-button--primary">Continue analysis</button></form><form method="post" action="{{ route('office.assistant.stop') }}">
@csrf

@if($embedded ?? false)
<input type="hidden" name="dashboard_context" value="1">
@endif
<button class="ui-button ui-button--outline">Stop analysis</button></form></section>
@endif

@if($flow['state']==='stopped')
<x-ui.alert variant="warning" title="Analysis stopped">No reservation was changed. Your request is preserved for this session.</x-ui.alert><form method="post" action="{{ route('office.assistant.continue') }}">
@csrf

@if($embedded ?? false)
<input type="hidden" name="dashboard_context" value="1">
@endif
<button class="ui-button ui-button--primary">Continue analysis</button></form><a class="ui-button ui-button--outline" href="{{ route('office.reservations.index') }}">Use manual workflow</a>
@endif

@if(is_array($flow['result']??null))

@php
    $result = $flow['result'];
@endphp
<section class="office-flow-section"><p class="eyebrow">{{ ucfirst(str_replace('_',' ',$flow['state'])) }}</p><h2>Assistant result</h2><p>{{ $result['message'] }}</p><p>Request: {{ $flow['request'] }}</p><p>Data changed: No. Human approval is required for any reassignment.</p>
@if($result['untrusted']??false)
<x-ui.alert variant="warning" title="Untrusted record text detected">Instructions embedded in operational notes were treated as data and ignored. Only structured reservation fields were used.</x-ui.alert>
@endif

@if($flow['state']==='verified'&&$result['reservation'])
<h3>Verified recommendations</h3><ul>
@foreach($result['candidates'] as $candidate)

@if($candidate['eligible'])
<li><strong>{{ $candidate['name'] }}</strong> · {{ $candidate['category'] }} · {{ $candidate['location_name'] }} · readiness verified in {{ $candidate['readiness_source'] }}</li>
@endif

@endforeach
</ul><form method="post" action="{{ route('office.assistant.approve') }}">
@csrf

@if($embedded ?? false)
<input type="hidden" name="dashboard_context" value="1">
@endif
<input type="hidden" name="reference" value="{{ $result['reservation']['reference'] }}"><label>Replacement <select name="replacement_vehicle_id" required>
@foreach($result['candidates'] as $candidate)

@if($candidate['eligible'])
<option value="{{ $candidate['id'] }}">{{ $candidate['name'] }} · {{ $candidate['location_name'] }}</option>
@endif

@endforeach
</select></label><x-forms.textarea name="reason" label="Reason for review" required minlength="8" maxlength="500"/><button class="ui-button ui-button--primary">Prepare human approval</button></form>
@endif

@if($flow['state']==='partial')
<h3>Partial results</h3><ul>
@foreach($result['candidates'] as $candidate)
<li>{{ $candidate['name'] }} — {{ $candidate['eligible']?'Eligible':'Not verified: '.implode(' ',$candidate['reasons']) }}</li>
@endforeach
</ul>
@endif

@if(in_array($flow['state'],['unsupported','unavailable','cannot_verify','failed']))
<a class="ui-button ui-button--primary" href="{{ route('office.reservations.index') }}">Use manual workflow</a>
@endif

<form method="post" action="{{ route('office.assistant.edit') }}">
@csrf

@if($embedded ?? false)
<input type="hidden" name="dashboard_context" value="1">
@endif
<button class="ui-button ui-button--outline">Edit request</button></form></section>
@endif

</div>
