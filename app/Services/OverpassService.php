<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Queries OpenStreetMap's Overpass API for nearby healthcare POIs.
 * Used as a supplement to the database-driven NearbySearchService
 * when database coverage is thin (e.g. remote areas).
 */
class OverpassService
{
    private const ENDPOINT    = 'https://overpass-api.de/api/interpreter';
    private const TIMEOUT_SEC = 15;

    /**
     * Fetch nearby hospitals, clinics and health posts.
     * Returns [] on any failure so callers can fall back gracefully.
     */
    public function nearbyHealthcare(float $lat, float $lng, int $radiusMeters = 5000): array
    {
        $amenities = 'hospital|clinic|doctors|dentist|health_post|pharmacy';
        $query = "[out:json][timeout:10];\n"
            . "(\n"
            . "  node[\"amenity\"~\"{$amenities}\"](around:{$radiusMeters},{$lat},{$lng});\n"
            . "  way[\"amenity\"~\"{$amenities}\"](around:{$radiusMeters},{$lat},{$lng});\n"
            . "  node[\"healthcare\"](around:{$radiusMeters},{$lat},{$lng});\n"
            . ");\n"
            . "out center;";

        return $this->execute($query, 'nearbyHealthcare');
    }

    /**
     * Fetch nearby pharmacies only.
     */
    public function nearbyPharmacies(float $lat, float $lng, int $radiusMeters = 5000): array
    {
        $query = "[out:json][timeout:10];\n"
            . "(node[\"amenity\"=\"pharmacy\"](around:{$radiusMeters},{$lat},{$lng});"
            . "way[\"amenity\"=\"pharmacy\"](around:{$radiusMeters},{$lat},{$lng}););\n"
            . "out center;";

        return $this->execute($query, 'nearbyPharmacies');
    }

    /**
     * Fetch nearby laboratories.
     */
    public function nearbyLabs(float $lat, float $lng, int $radiusMeters = 5000): array
    {
        $query = "[out:json][timeout:10];\n"
            . "(node[\"healthcare\"=\"laboratory\"](around:{$radiusMeters},{$lat},{$lng});"
            . "node[\"amenity\"=\"laboratory\"](around:{$radiusMeters},{$lat},{$lng}););\n"
            . "out center;";

        return $this->execute($query, 'nearbyLabs');
    }

    // ── Internals ──────────────────────────────────────────────────────────────

    private function execute(string $query, string $context): array
    {
        try {
            $response = Http::timeout(self::TIMEOUT_SEC)
                ->withHeaders(['Content-Type' => 'application/x-www-form-urlencoded'])
                ->post(self::ENDPOINT, ['data' => $query]);

            if (! $response->successful()) {
                Log::warning('OverpassService: non-2xx response', [
                    'context' => $context,
                    'status'  => $response->status(),
                ]);
                return [];
            }

            return $this->parseElements($response->json('elements', []));
        } catch (\Exception $e) {
            Log::error('OverpassService: request failed', [
                'context' => $context,
                'error'   => $e->getMessage(),
            ]);
            return [];
        }
    }

    private function parseElements(array $elements): array
    {
        $results = [];

        foreach ($elements as $element) {
            $tags = $element['tags'] ?? [];
            $name = $tags['name'] ?? ($tags['operator'] ?? null);

            if (! $name) {
                continue;
            }

            $lat = $element['lat'] ?? ($element['center']['lat'] ?? null);
            $lng = $element['lon'] ?? ($element['center']['lon'] ?? null);

            if ($lat === null || $lng === null) {
                continue;
            }

            $results[] = [
                'name'         => $name,
                'lat'          => (float) $lat,
                'lng'          => (float) $lng,
                'type'         => $tags['healthcare'] ?? ($tags['amenity'] ?? 'facility'),
                'phone'        => $tags['phone'] ?? ($tags['contact:phone'] ?? null),
                'opening_hours'=> $tags['opening_hours'] ?? null,
                'website'      => $tags['website'] ?? null,
                'source'       => 'osm',
            ];
        }

        return $results;
    }
}
