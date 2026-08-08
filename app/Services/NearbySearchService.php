<?php

namespace App\Services;

use App\Models\Facility;
use App\Models\Lab;
use App\Models\Pharmacy;
use App\Services\Contracts\NearbyProviderInterface;
use Illuminate\Support\Collection;

class NearbySearchService implements NearbyProviderInterface
{
    // ── NearbyProviderInterface ─────────────────────────────────────────────────

    /**
     * Adapter entry point required by NearbyProviderInterface. Delegates to
     * the existing nearby()/all() methods so current callers are unaffected.
     */
    public function search(float $lat, float $lng, float $radiusKm = 5.0, ?string $type = null): Collection
    {
        return $this->nearby($lat, $lng, $radiusKm, $type);
    }

    // ── All (no location filter) ───────────────────────────────────────────────

    public function all(?string $type = null): Collection
    {
        $results = $this->allFacilities($type);

        if (!$type || $type === 'all' || $type === 'laboratory') {
            $labs = $this->allLabs();
            // Skip labs already represented by a facility within 200 m
            $labs = $labs->filter(fn ($l) =>
                $results->every(fn ($f) =>
                    $this->haversineKm($l['latitude'], $l['longitude'], $f['latitude'], $f['longitude']) > 0.2
                )
            );
            $results = $results->concat($labs);
        }

        if (!$type || $type === 'all' || $type === 'pharmacy') {
            $pharmacies = $this->allPharmacies();
            $pharmacies = $pharmacies->filter(fn ($p) =>
                $results->every(fn ($f) =>
                    $this->haversineKm($p['latitude'], $p['longitude'], $f['latitude'], $f['longitude']) > 0.2
                )
            );
            $results = $results->concat($pharmacies);
        }

        return $results->sortBy('name')->values();
    }

    /**
     * All active labs from the labs table (no distance filter).
     */
    public function allLabs(): Collection
    {
        return Lab::where('is_active', true)->with('tests')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderBy('name')
            ->get()
            ->map(fn ($l) => $this->buildLabRow($l, null))
            ->values();
    }

    /**
     * All active pharmacies from the pharmacies table (no distance filter).
     */
    public function allPharmacies(): Collection
    {
        return Pharmacy::where('is_active', true)->with('medicines')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderBy('name')
            ->get()
            ->map(fn ($p) => $this->buildPharmacyRow($p, null))
            ->values();
    }

    // ── Nearby (Haversine) ────────────────────────────────────────────────────

    public function nearby(float $lat, float $lng, float $radiusKm = 5.0, ?string $type = null): Collection
    {
        $results = $this->nearbyFacilities($lat, $lng, $radiusKm, $type);

        if (!$type || $type === 'all' || $type === 'laboratory') {
            $labs = $this->nearbyLabs($lat, $lng, $radiusKm);
            $labs = $labs->filter(fn ($l) =>
                $results->every(fn ($f) =>
                    $this->haversineKm($l['latitude'], $l['longitude'], $f['latitude'], $f['longitude']) > 0.2
                )
            );
            $results = $results->concat($labs);
        }

        if (!$type || $type === 'all' || $type === 'pharmacy') {
            $pharmacies = $this->nearbyPharmacies($lat, $lng, $radiusKm);
            $pharmacies = $pharmacies->filter(fn ($p) =>
                $results->every(fn ($f) =>
                    $this->haversineKm($p['latitude'], $p['longitude'], $f['latitude'], $f['longitude']) > 0.2
                )
            );
            $results = $results->concat($pharmacies);
        }

        return $results->sortBy('distance_km')->values();
    }

    /**
     * Labs within radius from the labs table.
     */
    public function nearbyLabs(float $lat, float $lng, float $radiusKm = 5.0): Collection
    {
        return Lab::where('is_active', true)->with('tests')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(function (Lab $lab) use ($lat, $lng) {
                $dist = $this->haversineKm($lat, $lng, $lab->latitude, $lab->longitude);
                return $this->buildLabRow($lab, $dist);
            })
            ->filter(fn ($l) => $l['distance_km'] <= $radiusKm)
            ->sortBy('distance_km')
            ->values();
    }

    /**
     * Pharmacies within radius from the pharmacies table.
     */
    public function nearbyPharmacies(float $lat, float $lng, float $radiusKm = 5.0): Collection
    {
        return Pharmacy::where('is_active', true)->with('medicines')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(function (Pharmacy $pharmacy) use ($lat, $lng) {
                $dist = $this->haversineKm($lat, $lng, $pharmacy->latitude, $pharmacy->longitude);
                return $this->buildPharmacyRow($pharmacy, $dist);
            })
            ->filter(fn ($p) => $p['distance_km'] <= $radiusKm)
            ->sortBy('distance_km')
            ->values();
    }

    // ── Private: facilities-only ───────────────────────────────────────────────

    private function allFacilities(?string $type = null): Collection
    {
        $query = Facility::with('services')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->where('status', 'active')
            ->where('is_approved', true);

        if ($type && $type !== 'all') {
            $query->where('type', $type);
        }

        return $query->orderBy('name')
            ->get()
            ->map(fn ($f) => $this->buildRow($f, null))
            ->values();
    }

    private function nearbyFacilities(float $lat, float $lng, float $radiusKm, ?string $type = null): Collection
    {
        $query = Facility::with('services')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->where('status', 'active')
            ->where('is_approved', true);

        if ($type && $type !== 'all') {
            $query->where('type', $type);
        }

        return $query->get()
            ->map(function (Facility $facility) use ($lat, $lng) {
                $dist = $this->haversineKm($lat, $lng, (float) $facility->latitude, (float) $facility->longitude);
                return $this->buildRow($facility, $dist);
            })
            ->filter(fn ($f) => $f['distance_km'] <= $radiusKm)
            ->sortBy('distance_km')
            ->values();
    }

    // ── Row builders ──────────────────────────────────────────────────────────

    private function buildRow(Facility $facility, ?float $distanceKm): array
    {
        return [
            'id'          => $facility->id,
            'db_id'       => $facility->id,
            'entity_type' => 'facility',
            'name'        => $facility->name,
            'slug'        => $facility->slug,
            'type'        => $facility->type,
            'category'    => ucfirst($facility->type ?? 'facility'),
            'address'     => $facility->address,
            'phone'       => $facility->phone,
            'latitude'    => (float) $facility->latitude,
            'longitude'   => (float) $facility->longitude,
            'rating'      => $facility->rating,
            'open_now'    => $this->isOpenNow($facility->opening_hours),
            'is_verified' => (bool) $facility->is_verified,
            'distance_km' => $distanceKm !== null ? round($distanceKm, 1) : null,
            'source'      => 'registered',
            'services'    => $facility->services->pluck('name')->all(),
        ];
    }

    private function buildLabRow(Lab $lab, ?float $distanceKm): array
    {
        return [
            'id'          => 'lab_' . $lab->id,
            'db_id'       => $lab->id,
            'entity_type' => 'lab',
            'name'        => $lab->name,
            'slug'        => null,
            'type'        => 'laboratory',
            'category'    => 'Laboratory',
            'address'     => $lab->address,
            'phone'       => $lab->phone,
            'latitude'    => (float) $lab->latitude,
            'longitude'   => (float) $lab->longitude,
            'rating'      => null,
            'is_verified' => false,
            'distance_km' => $distanceKm !== null ? round($distanceKm, 1) : null,
            'source'      => 'registered',
            'services'    => $lab->tests->pluck('name')->all(),
            'tests'       => $lab->tests->map(fn ($t) => [
                'id'    => $t->id,
                'name'  => $t->name,
                'price' => $t->price,
            ])->all(),
        ];
    }

    private function buildPharmacyRow(Pharmacy $pharmacy, ?float $distanceKm): array
    {
        return [
            'id'          => 'phm_' . $pharmacy->id,
            'db_id'       => $pharmacy->id,
            'entity_type' => 'pharmacy',
            'name'        => $pharmacy->name,
            'slug'        => null,
            'type'        => 'pharmacy',
            'category'    => 'Pharmacy',
            'address'     => $pharmacy->address,
            'phone'       => $pharmacy->phone,
            'latitude'    => (float) $pharmacy->latitude,
            'longitude'   => (float) $pharmacy->longitude,
            'rating'      => null,
            'is_verified' => false,
            'distance_km' => $distanceKm !== null ? round($distanceKm, 1) : null,
            'source'      => 'registered',
            'services'    => $pharmacy->medicines->pluck('name')->all(),
            'medicines'   => $pharmacy->medicines->map(fn ($m) => [
                'id'    => $m->id,
                'name'  => $m->name,
                'price' => $m->price ?? 0,
            ])->all(),
        ];
    }

    // ── Haversine ─────────────────────────────────────────────────────────────

    public function haversineKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $R    = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a    = sin($dLat / 2) ** 2
              + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return $R * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    private function isOpenNow(?array $hours): ?bool
    {
        if (!$hours) {
            return null;
        }

        $today = strtolower(now()->format('D'));
        $period = $hours[$today] ?? null;

        if (!$period || !is_string($period)) {
            return null;
        }

        if (in_array(strtolower(trim($period)), ['closed', 'off'], true)) {
            return false;
        }

        if (!preg_match('/^(\d{1,2}:\d{2})\s*-\s*(\d{1,2}:\d{2})$/', $period, $matches)) {
            return null;
        }

        $now = now()->format('H:i');

        return $now >= $matches[1] && $now <= $matches[2];
    }
}
