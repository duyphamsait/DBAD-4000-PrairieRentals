<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsureYardStaff
{
    public function handle(Request $request, Closure $next): Response
    {
        if (config('app.data_mode') !== 'demo') {
            abort(503, 'Yard workflow actions are disabled in PostgreSQL read-only mode.');
        }

        $staff=$request->session()->get('demo_staff');
        if (!is_array($staff) || empty($staff['email'])) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Yard Staff sign-in is required.'], 401);
            }
            return redirect()->guest(route('yard.login'));
        }
        if (($staff['role'] ?? null) !== 'yard_staff') {
            if ($request->expectsJson()) return response()->json(['message'=>'Yard Staff permission is required.'],403);
            abort(403);
        }
        $account = app(\App\Services\AdminDemoStore::class)->account($staff['email']);
        abort_unless($account && $account['active'] && $account['role'] === 'yard_staff', 403);

        return $next($request);
    }
}
