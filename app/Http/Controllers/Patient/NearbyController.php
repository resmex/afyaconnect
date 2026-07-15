<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Services\NearbySearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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
        ]);

        $lat    = $request->filled('lat') ? (float) $request->lat : null;
        $lng    = $request->filled('lng') ? (float) $request->lng : null;
        $radius = min(50, max(1, (float) ($request->radius ?? 5)));
        $type   = $request->type ?: null;

        if ($lat !== null && $lng !== null) {
            $request->session()->put('user_latitude', $lat);
            $request->session()->put('user_longitude', $lng);
        }

        $facilities = ($lat !== null && $lng !== null)
            ? $this->nearbyService->nearby($lat, $lng, $radius, $type)
            : $this->nearbyService->all($type);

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
