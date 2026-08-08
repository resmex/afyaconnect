<?php

namespace App\Services;

use App\Services\Adapters\OverpassProviderAdapter;
use App\Services\Contracts\NearbyProviderInterface;

/**
 * Factory for nearby-search providers: client code (NearbyController) never
 * instantiates NearbySearchService or OverpassProviderAdapter directly.
 * It asks this factory for "a nearby data provider", so adding a third
 * provider later only touches this class, not the controller.
 */
class MapProviderFactory
{
    public static function make(string $source = 'db'): NearbyProviderInterface
    {
        return match ($source) {
            'osm'   => new OverpassProviderAdapter(new OverpassService()),
            'db'    => app(NearbySearchService::class),
            default => throw new \InvalidArgumentException("Unknown nearby provider source [{$source}]"),
        };
    }
}
