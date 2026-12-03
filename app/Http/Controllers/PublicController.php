<?php

namespace App\Http\Controllers;

use App\Services\FleetCatalog;
use App\Services\VehicleImageCatalog;
use Illuminate\Http\Request;

final class PublicController extends Controller
{
    public function home(FleetCatalog $catalog, VehicleImageCatalog $images)
    {
        $vehicles = $catalog->vehicles();
        $photoMatches = array_values(array_filter($vehicles, fn ($vehicle) => ($images->find($vehicle['id'], $vehicle['name'], $vehicle['category'], $vehicle['year'] ?? null)['match'] ?? null) === 'model'));
        $featured = array_slice($photoMatches ?: $vehicles, 0, 3);
        $categories = [];
        $categoryImages = [];
        foreach ($vehicles as $vehicle) {
            if (in_array($vehicle['id'], array_column($featured, 'id'), true)) continue;
            $image = $images->find($vehicle['id'], $vehicle['name'], $vehicle['category'], $vehicle['year'] ?? null);
            if (! $image || in_array($image['path'], $categoryImages, true)) continue;
            $categories[] = $vehicle;
            $categoryImages[] = $image['path'];
            if (count($categories) === 2) break;
        }
        if (! $categories) $categories = collect($featured)->unique('category')->take(3)->values()->all();

        return view('public.home', [
            'locations' => $catalog->locations(),
            'featured' => $featured,
            'categoryVehicles' => $categories,
            'modeLabel' => $catalog->modeLabel(),
        ]);
    }

    public function vehicles(Request $request, FleetCatalog $catalog)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'pickup_date' => ['nullable', 'date', 'after_or_equal:today'],
            'return_date' => ['nullable', 'required_with:pickup_date', 'date', 'after_or_equal:pickup_date'],
            'pickup_location' => ['nullable', 'integer'],
            'return_location' => ['nullable', 'integer'],
            'class' => ['nullable', 'string', 'max:80'],
        ]);

        return view('public.vehicles', [
            'vehicles' => $catalog->vehicles($filters),
            'locations' => $catalog->locations(),
            'categories' => $catalog->categories(),
            'filters' => $filters,
            'modeLabel' => $catalog->modeLabel(),
        ]);
    }

    public function vehicle(Request $request, int $vehicle, FleetCatalog $catalog)
    {
        $filters = $request->only(['pickup_date', 'return_date', 'pickup_location', 'return_location']);
        $record = $catalog->vehicle($vehicle, $filters);

        abort_unless($record, 404);

        return view('public.vehicle', [
            'vehicle' => $record,
            'filters' => $filters,
            'modeLabel' => $catalog->modeLabel(),
        ]);
    }

    public function compare(Request $request, FleetCatalog $catalog)
    {
        $selection = $request->validate([
            'vehicle' => ['required', 'array', 'min:1', 'max:3'],
            'vehicle.*' => ['required', 'integer'],
        ]);

        return view('public.compare', ['vehicles' => $catalog->compare($selection['vehicle'])]);
    }

    public function locations(FleetCatalog $catalog)
    {
        return view('public.locations', ['locations' => $catalog->locations(), 'modeLabel' => $catalog->modeLabel()]);
    }

    public function about()
    {
        return view('public.information', [
            'eyebrow' => 'Our approach',
            'title' => 'Good trips start with a good plan.',
            'intro' => 'PrairieRentals makes it easier to find the right vehicle for the road ahead, from city errands to wide-open weekends.',
            'items' => ['Clear daily rates where available', 'Convenient Alberta and western Canada locations', 'A helpful team at every step'],
        ]);
    }

    public function faq()
    {
        return view('public.faq');
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:254'],
            'message' => ['required', 'string', 'max:1200'],
        ]);

        return back()->with('status', 'Thanks — this demo recorded no email or external message. Contact handling is not connected.');
    }
}
