<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

final class EnsureClient
{
    public function handle(Request $request, Closure $next): Response
    {
        if (config('app.data_mode') === 'demo') {
            if (! $request->session()->has('demo_client')) {
                return redirect()->guest(route('login'));
            }
            $email = $request->session()->get('demo_client.email');
            $account = app(\App\Services\AdminDemoStore::class)->account((string) $email);
            if ($account && (! $account['active'] || $account['role'] !== 'client')) abort(403);

            return $next($request);
        }

        $account = Auth::user();
        if (! $account || ! $account->is_active || ! $account->customer_id || $account->employee_id) {
            Auth::logout();

            return redirect()->guest(route('login'));
        }

        return $next($request);
    }
}
