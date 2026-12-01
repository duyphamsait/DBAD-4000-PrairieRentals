<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Services\AdminDemoStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Throwable;

final class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login', ['mode' => config('app.data_mode'), 'demoAccount' => config('app.demo_client')]);
    }

    public function authenticate(Request $request, AdminDemoStore $accounts)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:254'],
            'password' => ['required', 'string', 'max:200'],
        ]);

        if (config('app.data_mode') === 'postgres') {
            return $this->authenticateAccount($request, $credentials);
        }

        if (! $accounts->authenticate($credentials['email'], $credentials['password'], 'client')) {
            return back()->withInput($request->only('email'))->withErrors(['email' => 'The demo email or password is incorrect.']);
        }

        $request->session()->put('demo_client', ['email' => mb_strtolower($credentials['email']), 'label' => 'Demo Client']);
        $request->session()->regenerate();

        return redirect()->intended(route('account.dashboard'));
    }

    private function authenticateAccount(Request $request, array $credentials)
    {
        try {
            $account = Account::query()
                ->where('login_email', $credentials['email'])
                ->where('is_active', true)
                ->whereNotNull('customer_id')
                ->whereNull('employee_id')
                ->first();

            if (! $account || ! Hash::check($credentials['password'], $account->password_hash)) {
                return back()->withInput($request->only('email'))->withErrors(['email' => 'The email or password is incorrect.']);
            }

            Auth::guard('web')->login($account);
            $request->session()->regenerate();

            return redirect()->intended(route('account.dashboard'));
        } catch (Throwable) {
            return back()->withInput($request->only('email'))->withErrors(['email' => 'Sign-in is unavailable right now. Please try again later.']);
        }
    }

    public function register()
    {
        return view('auth.register', ['mode' => config('app.data_mode')]);
    }

    public function createDemoAccount(Request $request)
    {
        if (config('app.data_mode') === 'postgres') {
            return back()->with('unavailable', 'Registration is disabled in read-only database mode. Use an existing customer account or ask your branch.');
        }

        $input = $request->validate([
            'email' => ['required', 'email', 'max:254'],
            'password' => ['required', 'string', 'min:8', 'max:200', 'confirmed'],
        ]);

        $request->session()->put('demo_client', ['email' => $input['email'], 'label' => 'Demo Client']);
        $request->session()->regenerate();

        return redirect()->intended(route('account.dashboard'));
    }

    public function forgotPassword()
    {
        return view('auth.forgot-password', ['mode' => config('app.data_mode')]);
    }

    public function sendResetNotice(Request $request)
    {
        $request->validate(['email' => ['required', 'email', 'max:254']]);

        return back()->with('status', 'No reset email was sent. Password recovery is not connected in this demo. Please contact your branch.');
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            Auth::logout();
        }
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
