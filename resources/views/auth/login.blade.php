<x-layouts.auth title="Client sign in">
    <div x-data="{}" class="client-signin">
        <div class="auth-heading">
            <p class="eyebrow">Client portal</p>
            <h1>Welcome back.</h1>
            <p>Sign in to manage your reservations.</p>
        </div>
        @if(session('unavailable'))
            <x-ui.alert variant="warning" title="Registration unavailable">{{ session('unavailable') }}</x-ui.alert>
        @endif
        <form method="post" action="{{ route('login.submit') }}" class="stack-form" x-ref="loginForm">
            @csrf
            <x-forms.input label="Email address" name="email" type="email" autocomplete="username" :value="old('email')" required/>
            <x-forms.input label="Password" name="password" type="password" autocomplete="current-password" required/>
            <div class="client-signin__forgot"><a class="text-link" href="{{ route('password.request') }}">Forgot password?</a></div>
            <x-ui.button type="submit" variant="primary" size="lg">Sign in</x-ui.button>
        </form>
        <div class="client-signin__register">
            <span>Don't have an account?</span>
            <a class="text-link" href="{{ route('register') }}">Registration information</a>
        </div>
        @if($mode === 'demo')
            <details class="client-signin__demo" x-ref="demo">
                <summary><span>Academic demo access</span><i data-lucide="chevron-down" aria-hidden="true"></i></summary>
                <div class="client-signin__demo-body">
                    <dl><dt>Email</dt><dd>{{ $demoAccount['email'] }}</dd><dt>Password</dt><dd>{{ $demoAccount['password'] }}</dd></dl>
                    <p>Demo sign-in is session-only.</p>
                    <x-ui.button variant="outline" type="button" data-email="{{ $demoAccount['email'] }}" data-password="{{ $demoAccount['password'] }}" x-on:click="const form = $refs.loginForm; form.elements.namedItem('email').value = $el.dataset.email; form.elements.namedItem('password').value = $el.dataset.password; $refs.demo.open = false; form.querySelector('button[type=submit]').focus()">Use demo credentials</x-ui.button>
                </div>
            </details>
        @endif
    </div>
</x-layouts.auth>
