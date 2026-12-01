<x-layouts.app title="Administrator sign in" :staff-auth="true">
<section class="staff-auth-shell" aria-labelledby="admin-login-title"><div class="staff-auth-card">
<header class="staff-auth-intro"><div class="staff-auth-mark"><x-ui.icon name="info" size="lg" /></div><p class="eyebrow">Staff portal · demo</p><h1 id="admin-login-title">Administrator sign in</h1><p>Manage demo accounts, fleet and pricing.</p></header>
@if($errors->any())<x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>@endif
<form method="post" action="{{ route('admin.login.submit') }}" class="staff-auth-form">@csrf
<x-forms.input name="email" label="Work email" type="email" :value="old('email',$account['email'])" required autocomplete="username" />
<x-forms.input name="password" label="Password" type="password" required autocomplete="current-password" />
<x-ui.button type="submit" variant="primary">Sign in to Admin</x-ui.button></form>
<div class="staff-auth-demo"><strong>Admin demo account</strong><dl><dt>Email</dt><dd>{{ $account['email'] }}</dd><dt>Password</dt><dd>{{ $account['password'] }}</dd></dl></div>
<p class="staff-auth-note">Isolated demo access · PostgreSQL stays read-only</p></div><a class="staff-auth-back" href="{{ route('home') }}">Back to PrairieRentals</a></section>
</x-layouts.app>
