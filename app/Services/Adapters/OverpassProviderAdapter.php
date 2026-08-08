<?php

namespace App\Services\Adapters;

use App\Services\Contracts\NearbyProviderInterface;
use App\Services\OverpassService;
use Illuminate\Support\Collection;

/**
 * Adapter for OpenStreetMap data: OverpassService is the "adaptee" — it only
 * knows how to speak Overpass Query Language over HTTP and returns a
 * shape specific to OpenStreetMap (lat/lng/tags). This class adapts that
 * shape into the same array format NearbySearchService produces, so both
 * can be used interchangeably behind NearbyProviderInterface.
 */
class OverpassProviderAdapter implements NearbyProviderInterface
{
    public function __construct(private OverpassService $overpass) {}

    public function search(float $lat, float $lng, float $radiusKm = 5.0, ?string $type = null): Collection
    {
        $radiusMeters = (int) round($radiusKm * 1000);

        $pois = match ($type) {
            'pharmacy'   => $this->overpass->nearbyPharmacies($lat, $lng, $radiusMeters),
            'laboratory' => $this->overpass->nearbyLabs($lat, $lng, $radiusMeters),
            default      => $this->overpass->nearbyHealthcare($lat, $lng, $radiusMeters),
        };

        return collect($pois)
            ->map(fn (array $poi) => [
                'id'          => 'osm_' . md5($poi['name'] . $poi['lat'] . $poi['lng']),
                'entity_type' => 'osm_poi',
                'name'        => $poi['name'],
                'slug'        => null,
                'type'        => $poi['type'],
                'category'    => ucfirst(str_replace('_', ' ', $poi['type'])),
                'address'     => null,
                'phone'       => $poi['phone'],
                'latitude'    => $poi['lat'],
                'longitude'   => $poi['lng'],
                'rating'      => null,
                'is_verified' => false,
                'distance_km' => round($this->haversineKm($lat, $lng, $poi['lat'], $poi['lng']), 1),
                'source'      => 'osm',
                'services'    => [],
            ])
            ->filter(fn (array $row) => $row['distance_km'] <= $radiusKm)
            ->sortBy('distance_km')
            ->values();
    }

    private function haversineKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $R    = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a    = sin($dLat / 2) ** 2
              + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return $R * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}
