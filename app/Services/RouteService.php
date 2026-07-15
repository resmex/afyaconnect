<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Server-side route calculation using the public OSRM API.
 * Complements the client-side AfyaDirs JS library for cases
 * where distance / duration is needed in PHP (e.g. estimated delivery time,
 * provider dispatch, or API responses).
 */
class RouteService
{
    private const OSRM_BASE = 'https://router.project-osrm.org/route/v1/driving';
    private const TIMEOUT   = 10;

    /**
     * Calculate a driving route between two points.
     *
     * Returns:
     *   ['distance_km' => float, 'duration_min' => float, 'geometry' => array|null]
     * or null if the request fails or no route is found.
     *
     * Note: OSRM coordinates are (longitude, latitude) — this method accepts
     * the more common (lat, lng) order and converts internally.
     */
    public function drive(float $fromLat, float $fromLng, float $toLat, float $toLng): ?array
    {
        // OSRM uses lon,lat order in the URL
        $coords = "{$fromLng},{$fromLat};{$toLng},{$toLat}";
        $url    = self::OSRM_BASE . "/{$coords}?overview=full&geometries=geojson";

        try {
            $response = Http::timeout(self::TIMEOUT)->get($url);

            if (! $response->successful()) {
                Log::warning('RouteService: OSRM non-2xx', [
                    'status' => $response->status(),
                    'from'   => "{$fromLat},{$fromLng}",
                    'to'     => "{$toLat},{$toLng}",
                ]);
                return null;
            }

            $data  = $response->json();
            $route = $data['routes'][0] ?? null;

            if (! $route) {
                return null;
            }

            return [
                'distance_km'  => round(($route['distance'] ?? 0) / 1000, 2),
                'duration_min' => round(($route['duration'] ?? 0) / 60),
                'geometry'     => $route['geometry'] ?? null,
            ];
        } catch (\Exception $e) {
            Log::error('RouteService: OSRM request failed', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Fast straight-line (Haversine) distance in kilometres.
     * Use this as a fallback when OSRM is unreachable or for quick estimates.
     */
    public function haversineKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $R    = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return round($R * 2 * asin(sqrt($a)), 2);
    }

    /**
     * Estimate driving distance with OSRM, falling back to haversine * 1.4 if unavailable.
     */
    public function estimateDistanceKm(float $fromLat, float $fromLng, float $toLat, float $toLng): float
    {
        $route = $this->drive($fromLat, $fromLng, $toLat, $toLng);

        if ($route) {
            return $route['distance_km'];
        }

        // Road distance is roughly 1.4× straight-line distance in urban areas
        return round($this->haversineKm($fromLat, $fromLng, $toLat, $toLng) * 1.4, 2);
    }
}
