<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $key = static fn (Request $request) => (string) ($request->session()->get('demo_staff.email') ?: $request->ip());
        RateLimiter::for('yard-inspection-draft', fn (Request $request) => Limit::perMinute(60)->by($key($request)));
        RateLimiter::for('yard-inspection-submit', fn (Request $request) => Limit::perMinute(10)->by($key($request))->response(function (Request $request, array $headers) {
            if ($request->expectsJson()) return response()->json(['message' => 'Too many submissions. Wait before retrying.'], 429, $headers);
            return redirect()->route('yard.return', ['reference' => $request->route('reference'), 'step' => 'inspect'])->with('unavailable', 'Too many submissions. Wait before retrying. Your saved draft is retained.')->withHeaders($headers);
        }));
    }
}
