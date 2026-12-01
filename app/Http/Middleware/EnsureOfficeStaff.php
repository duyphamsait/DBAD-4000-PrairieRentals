<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsureOfficeStaff
{
    public function handle(Request $request, Closure $next): Response
    {
        if (config('app.data_mode') !== 'demo') {
            abort(503, 'Office demo workflows are disabled in PostgreSQL read-only mode.');
        }

        $staff = $request->session()->get('demo_staff');
        if (! is_array($staff) || empty($staff['email'])) {
            return redirect()->guest(route('office.login'));
        }
        abort_unless(($staff['role'] ?? null) === 'office_staff', 403);
        $account = app(\App\Services\AdminDemoStore::class)->account($staff['email']);
        abort_unless($account && $account['active'] && $account['role'] === 'office_staff', 403);

        return $next($request);
    }
}
