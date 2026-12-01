<x-layouts.auth title="Password help">
<div class="auth-heading"><p class="eyebrow">Account help</p><h1>Need a hand signing in?</h1><p>Password recovery is not connected in this academic demo.</p></div>
@if(session('status'))<x-ui.alert variant="info" title="No email was sent">{{ session('status') }}</x-ui.alert>@endif
<form method="post" action="{{ route('password.email') }}" class="stack-form">@csrf<x-forms.input label="Email address" name="email" type="email" autocomplete="email" required/><x-ui.button type="submit" variant="outline">Show account help</x-ui.button></form>
<p class="auth-links"><a class="text-link" href="{{ route('login') }}">Back to sign in</a></p>
</x-layouts.auth>
