<?php

namespace App\Http\Controllers;

use App\Services\FleetCatalog;
use App\Services\DemoWorkflowStore;
use Illuminate\Http\Request;

final class BookingController extends Controller
{
    public function start(Request $request, FleetCatalog $catalog)
    {
        $selection = $request->validate([
            'vehicle_id' => ['required', 'integer'],
            'pickup_date' => ['required', 'date', 'after_or_equal:today'],
            'return_date' => ['required', 'date', 'after:pickup_date'],
            'pickup_location' => ['required', 'integer'],
            'return_location' => ['required', 'integer'],
        ]);

        $vehicle = $catalog->vehicle($selection['vehicle_id'], [
            'pickup_date' => $selection['pickup_date'],
            'return_date' => $selection['return_date'],
            'pickup_location' => $selection['pickup_location'],
        ]);

        if (! $vehicle) {
            return redirect()->route('vehicles.index')->with('unavailable', 'That vehicle is not available for the selected trip. Please search again.');
        }

        $request->session()->put('pending_booking', $selection);

        if (config('app.data_mode') === 'postgres') {
            return redirect()->route('vehicle.show', $selection['vehicle_id'])
                ->with('unavailable', 'Bookings are read-only in PostgreSQL mode. Contact the branch to confirm this vehicle.');
        }

        if (! $request->session()->has('demo_client')) {
            $request->session()->put('url.intended', route('booking.checkout'));

            return redirect()->route('login');
        }

        return redirect()->route('booking.checkout');
    }

    public function checkout(Request $request, FleetCatalog $catalog)
    {
        $selection = $request->session()->get('pending_booking');
        if (! is_array($selection)) {
            return redirect()->route('vehicles.index')->with('status', 'Choose a vehicle and dates to start a reservation.');
        }

        $vehicle = $catalog->vehicle($selection['vehicle_id'], [
            'pickup_date' => $selection['pickup_date'],
            'return_date' => $selection['return_date'],
            'pickup_location' => $selection['pickup_location'],
        ]);

        if (! $vehicle) {
            $request->session()->forget('pending_booking');

            return redirect()->route('vehicles.index')->with('unavailable', 'Availability changed. Search again to select another vehicle.');
        }

        return view('client.checkout', [
            'selection' => $selection,
            'vehicle' => $vehicle,
            'locations' => $catalog->locations(),
            'modeLabel' => $catalog->modeLabel(),
            'readOnly' => config('app.data_mode') === 'postgres',
        ]);
    }

    public function confirm(Request $request, FleetCatalog $catalog, DemoWorkflowStore $workflows)
    {
        abort_unless(config('app.data_mode') === 'demo' && $request->session()->has('demo_client'), 403);

        $selection = $request->session()->get('pending_booking');
        if (! is_array($selection)) {
            return redirect()->route('vehicles.index')->with('unavailable', 'Your trip details expired. Search again to continue.');
        }

        $vehicle = $catalog->vehicle($selection['vehicle_id'], [
            'pickup_date' => $selection['pickup_date'],
            'return_date' => $selection['return_date'],
            'pickup_location' => $selection['pickup_location'],
        ]);
        if (! $vehicle) {
            return redirect()->route('vehicles.index')->with('unavailable', 'Availability changed. Search again to select another vehicle.');
        }

        $days = max(1, (int) \Illuminate\Support\Carbon::parse($selection['pickup_date'])->startOfDay()->diffInDays(
            \Illuminate\Support\Carbon::parse($selection['return_date'])->startOfDay(),
        ));
        $reservation = $workflows->createBooking(
            (string) $request->session()->get('demo_client.email'),
            [...$selection, 'days' => $days],
            $vehicle,
            $this->locationName($catalog, (int) $selection['pickup_location']),
            $this->locationName($catalog, (int) $selection['return_location']),
        );
        $reservation['status'] = 'Pending';
        $request->session()->put('last_demo_reservation', $reservation);
        $request->session()->forget('pending_booking');

        return redirect()->route('booking.confirmation');
    }

    public function confirmation(Request $request)
    {
        $reservation = $request->session()->get('last_demo_reservation');
        if (! $reservation || ! $request->session()->has('demo_client')) {
            return redirect()->route('account.dashboard');
        }

        return view('client.confirmation', ['reservation' => $reservation]);
    }

    private function locationName(FleetCatalog $catalog, int $id): string
    {
        foreach ($catalog->locations() as $location) {
            if ((int) $location['id'] === $id) {
                return $location['name'];
            }
        }

        return 'Location details unavailable';
    }
}
