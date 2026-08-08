<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Services\MapProviderFactory;
use App\Services\NearbySearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class NearbyController extends Controller
{
    public function __construct(private NearbySearchService $nearbyService) {}

    public function index(Request $request)
    {
        $lat = $request->session()->get('user_latitude');
        $lng = $request->session()->get('user_longitude');

        return view('patient.nearby', compact('lat', 'lng'));
    }

    /**
     * JSON: facilities (all types) — used by the general Nearby page.
     */
    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'lat'    => ['nullable', 'numeric'],
            'lng'    => ['nullable', 'numeric'],
            'radius' => ['nullable', 'numeric', 'min:1', 'max:50'],
            'type'   => ['nullable', 'string'],
            'north'  => ['nullable', 'numeric', 'between:-90,90'],
            'south'  => ['nullable', 'numeric', 'between:-90,90'],
            'east'   => ['nullable', 'numeric', 'between:-180,180'],
            'west'   => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $lat    = $request->filled('lat') ? (float) $request->lat : null;
        $lng    = $request->filled('lng') ? (float) $request->lng : null;
        // Radius: query string wins, otherwise fall back to the cookie saved
        // on a previous visit, otherwise 5km default.
        $radius = min(50, max(1, (float) ($request->radius ?? $request->cookie('nearby_radius', 5))));
        $type   = $request->type ?: null;

        Cookie::queue('nearby_radius', (string) $radius, 60 * 24 * 30);

        if ($lat !== null && $lng !== null) {
            $request->session()->put('user_latitude', $lat);
            $request->session()->put('user_longitude', $lng);
        }

        $facilities = ($lat !== null && $lng !== null)
            ? $this->nearbyService->nearby($lat, $lng, $radius, $type)
            : $this->nearbyService->all($type);

        // Fallback: if our own database has nothing in range,
        // ask the OSM-backed provider instead.
        if ($facilities->isEmpty() && $lat !== null && $lng !== null) {
            $facilities = MapProviderFactory::make('osm')->search($lat, $lng, $radius, $type);
        }

        if ($request->filled(['north', 'south', 'east', 'west'])) {
            $north = (float) $request->north;
            $south = (float) $request->south;
            $east = (float) $request->east;
            $west = (float) $request->west;

            $facilities = $facilities->filter(fn (array $facility) =>
                $facility['latitude'] >= $south && $facility['latitude'] <= $north
                && ($west <= $east
                    ? $facility['longitude'] >= $west && $facility['longitude'] <= $east
                    : $facility['longitude'] >= $west || $facility['longitude'] <= $east)
            )->values();
        }

        return response()->json([
            'success'    => true,
            'count'      => $facilities->count(),
            'facilities' => $facilities->values(),
        ]);
    }

    /**
     * JSON: labs only — used by the lab-bookings create page.
     */
    public function searchLabs(Request $request): JsonResponse
    {
        $request->validate([
            'lat'    => ['nullable', 'numeric'],
            'lng'    => ['nullable', 'numeric'],
            'radius' => ['nullable', 'numeric', 'min:1', 'max:50'],
        ]);

        $lat    = $request->filled('lat') ? (float) $request->lat : null;
        $lng    = $request->filled('lng') ? (float) $request->lng : null;
        $radius = min(50, max(1, (float) ($request->radius ?? 5)));

        $labs = ($lat !== null && $lng !== null)
            ? $this->nearbyService->nearbyLabs($lat, $lng, $radius)
            : $this->nearbyService->allLabs();

        return response()->json([
            'success'    => true,
            'count'      => $labs->count(),
            'facilities' => $labs->values(),
        ]);
    }

    /**
     * JSON: pharmacies only — used by the medicine-requests create page.
     */
    public function searchPharmacies(Request $request): JsonResponse
    {
        $request->validate([
            'lat'    => ['nullable', 'numeric'],
            'lng'    => ['nullable', 'numeric'],
            'radius' => ['nullable', 'numeric', 'min:1', 'max:50'],
        ]);

        $lat    = $request->filled('lat') ? (float) $request->lat : null;
        $lng    = $request->filled('lng') ? (float) $request->lng : null;
        $radius = min(50, max(1, (float) ($request->radius ?? 5)));

        $pharmacies = ($lat !== null && $lng !== null)
            ? $this->nearbyService->nearbyPharmacies($lat, $lng, $radius)
            : $this->nearbyService->allPharmacies();

        return response()->json([
            'success'    => true,
            'count'      => $pharmacies->count(),
            'facilities' => $pharmacies->values(),
        ]);
    }

    /**
     * Single facility detail page.
     */
    public function show(string $slug)
    {
        $facility = Facility::where('slug', $slug)
            ->where('status', 'active')
            ->where('is_approved', true)
            ->firstOrFail();

        $facility->load(['services', 'doctors']);

        $reviewsCount = (int) $facility->reviews()->count();
        $avgRating    = $facility->reviews()->avg('rating');
        $avgRating    = $avgRating !== null ? round((float) $avgRating, 1) : null;

        return view('patient.facility-show', compact('facility', 'reviewsCount', 'avgRating'));
    }
}
