<?php

namespace App\Http\Controllers;

use App\Services\DemoWorkflowStore;
use App\Services\FleetCatalog;
use App\Services\OfficeOperationsDashboard;
use App\Services\OfficeNavigation;
use App\Services\VehicleImageCatalog;
use App\Services\AdminDemoStore;
use Illuminate\Http\Request;

final class OfficeController extends Controller
{
    public function login()
    {
        abort_unless(config('app.data_mode') === 'demo', 503, 'Office demo sign-in is unavailable in PostgreSQL read-only mode.');

        return view('office.login', ['account' => config('app.demo_office')]);
    }

    public function authenticate(Request $request, AdminDemoStore $accounts)
    {
        abort_unless(config('app.data_mode') === 'demo', 503, 'Office demo sign-in is unavailable in PostgreSQL read-only mode.');
        $credentials = $request->validate(['email' => ['required', 'email', 'max:254'], 'password' => ['required', 'string', 'max:200']]);
        $office = config('app.demo_office');
        if (! $accounts->authenticate($credentials['email'], $credentials['password'], 'office_staff')) {
            return back()->withInput($request->only('email'))->withErrors(['email' => 'The Office demo email or password is incorrect.']);
        }

        $request->session()->put('demo_staff', ['email' => mb_strtolower($credentials['email']), 'role' => 'office_staff']);
        $request->session()->regenerate();

        return redirect()->route('office.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('demo_staff');
        $request->session()->regenerateToken();

        return redirect()->route('office.login');
    }

    public function dashboard(OfficeOperationsDashboard $dashboard, DemoWorkflowStore $store, FleetCatalog $catalog, VehicleImageCatalog $images, OfficeNavigation $navigation)
    {
        return view('office.dashboard', [
            ...$dashboard->build($store, $catalog, $images),
            'title' => 'Operations dashboard',
            'navigation' => $navigation->items('office.dashboard'),
        ]);
    }
}
