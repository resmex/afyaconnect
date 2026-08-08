<?php

namespace App\Services\Contracts;

use Illuminate\Support\Collection;

/**
 * Common contract for anything that can answer "what is near this point".
 *
 * NearbySearchService implements this against our own database; the
 * OverpassProviderAdapter implements it against OpenStreetMap's Overpass
 * API. NearbyController depends on this interface (via MapProviderFactory)
 * instead of a concrete class, so a data source can be swapped without
 * touching the controller.
 */
interface NearbyProviderInterface
{
    /**
     * @return Collection<int, array>
     */
    public function search(float $lat, float $lng, float $radiusKm = 5.0, ?string $type = null): Collection;
}
