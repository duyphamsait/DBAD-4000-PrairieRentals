<?php

namespace App\Http\Middleware;

use App\Services\AdminDemoStore;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(config('app.data_mode') === 'demo', 503, 'Admin demo editing is unavailable in read-only database mode.');
        $staff = $request->session()->get('demo_staff');
        if (! is_array($staff) || empty($staff['email'])) return redirect()->guest(route('admin.login'));
        abort_unless(($staff['role'] ?? null) === 'admin', 403);
        $account = app(AdminDemoStore::class)->account($staff['email']);
        abort_unless($account && $account['active'] && $account['role'] === 'admin', 403);
        return $next($request);
    }
}
