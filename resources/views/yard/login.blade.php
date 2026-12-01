<x-layouts.app title="Yard Staff sign in" :staff-auth="true">
<section class="staff-auth-shell" aria-labelledby="yard-login-title">
<div class="staff-auth-card" x-data="{ show: false, busy: false }" @pageshow.window="busy = false">
<header class="staff-auth-intro">
<div class="staff-auth-mark"><x-ui.icon name="key-round" size="lg" /></div>
<p class="eyebrow">Staff portal</p>
<h1 id="yard-login-title">Yard Staff sign in</h1>
<p>Access vehicle returns, inspections and fleet operations.</p>
</header>
@if($errors->any())<x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>@endif
<form method="post" action="{{ route('yard.login.submit') }}" class="staff-auth-form" @submit="busy = true">
@csrf
@if($returnTo)<input type="hidden" name="return_to" value="{{ $returnTo }}">@endif
<x-forms.input name="email" label="Work email" type="email" value="{{ old('email', $account['email']) }}" required autocomplete="username" />
<div class="staff-auth-password">
<x-forms.input name="password" label="Password" type="password" required autocomplete="current-password" x-bind:type="show ? 'text' : 'password'" />
<button type="button" class="staff-auth-toggle" @click="show = !show" :aria-pressed="show" x-text="show ? 'Hide password' : 'Show password'">Show password</button>
</div>
<x-ui.button variant="primary" type="submit" x-bind:disabled="busy"><span x-text="busy ? 'Signing in…' : 'Sign in to Yard'">Sign in to Yard</span></x-ui.button>
</form>
<div class="staff-auth-demo">
<strong>Demo account</strong>
<p>Use these credentials to explore the staff workspace.</p>
<dl><dt>Work email</dt><dd>{{ $account['email'] }}</dd><dt>Password</dt><dd>{{ $account['password'] }}</dd></dl>
<button type="button" class="ui-button ui-button--secondary" data-email="{{ $account['email'] }}" data-password="{{ $account['password'] }}" @click="$root.querySelector('[name=email]').value = $el.dataset.email; $root.querySelector('[name=password]').value = $el.dataset.password; $root.querySelector('[name=email]').focus()">Use demo credentials</button>
</div>
<p class="staff-auth-note">Authorized staff access only</p>
</div>
<a class="staff-auth-back" href="{{ route('home') }}">Back to PrairieRentals</a>
</section>
</x-layouts.app>
