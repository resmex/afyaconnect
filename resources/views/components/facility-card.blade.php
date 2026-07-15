@props(['facility'])

<div class="card" style="margin-bottom:14px;">
    <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:6px;">
        <div style="font-size:15px; font-weight:700; color:#111;">{{ $facility['name'] }}</div>
        <span class="badge {{ ($facility['is_verified'] ?? false) ? 'badge-green' : 'badge-gray' }}">
            {{ ($facility['is_verified'] ?? false) ? 'Verified' : 'Nearby' }}
        </span>
    </div>

    <div style="font-size:13px; color:#6b7280; margin-bottom:8px; text-transform:capitalize;">
        {{ $facility['type'] ?? 'Health facility' }}
    </div>

    <div style="font-size:13px; color:#374151; margin-bottom:10px;">
        {{ $facility['address'] ?? 'No address available' }}
    </div>

    <div style="display:flex; align-items:center; gap:16px; font-size:13px; color:#374151; margin-bottom:14px;">
        @if (!empty($facility['rating']))
            <span>⭐ {{ $facility['rating'] }}</span>
        @endif
        @if (!empty($facility['distance_km']))
            <span>📍 {{ $facility['distance_km'] }} km away</span>
        @endif
    </div>

    <div style="display:flex; gap:6px; flex-wrap:wrap;">
        @if (!empty($facility['phone']))
            <a href="tel:{{ $facility['phone'] }}" class="btn-outline">Call</a>
        @endif
        @if (!empty($facility['latitude']) && !empty($facility['longitude']))
            <button type="button" class="btn-primary"
                    onclick="if(window.AfyaDirs){AfyaDirs.go({{ $facility['latitude'] }},{{ $facility['longitude'] }},{{ json_encode($facility['name']) }},this);}">
                Start Directions
            </button>
        @endif
        @if (!empty($facility['slug']))
            <a href="{{ route('patient.facility.show', $facility['slug']) }}" class="btn-outline">View</a>
        @endif
    </div>
</div>
