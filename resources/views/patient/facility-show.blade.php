@extends('layouts.patient')
@section('title', $facility->name . ' — AfyaConnect')

@section('extra-styles')
<link rel="stylesheet" href="{{ asset('css/leaflet.css') }}">
<style>
    #facility-map { width: 100%; height: 300px; border-radius: 0; background: #f3f4f6; position: relative; }
    .fac-hero { width:100%; height:200px; border-radius:16px; overflow:hidden; margin-bottom:24px; }
    .fac-hero img.cover { width:100%; height:100%; object-fit:cover; display:block; }
    .fac-hero-placeholder { width:100%; height:100%; background:#f0fdf4; display:flex; align-items:center; justify-content:center; }
    .fac-hero-placeholder img { height:130px; width:auto; opacity:.55; }
</style>
@endsection

@section('content')

{{-- Facility image header --}}
<div class="fac-hero">
    @if ($facility->cover_image)
        <img class="cover" src="{{ asset('storage/' . $facility->cover_image) }}" alt="{{ e($facility->name) }}">
    @else
        <div class="fac-hero-placeholder">
            <img src="{{ asset('images/facilities/default-healthcare.svg') }}" alt="Healthcare facility">
        </div>
    @endif
</div>

<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px; flex-wrap:wrap; gap:12px;">
    <div>
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:6px;">
            <h1 style="font-size:1.75rem; font-weight:700; letter-spacing:-0.4px; margin:0;">{{ $facility->name }}</h1>
            @if ($facility->is_verified)
                <span class="badge badge-green" style="display:flex; align-items:center; gap:4px; padding:4px 10px; font-size:12px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:12px;height:12px;">
                        <path d="M9 12l2 2 4-4"/><path d="M12 2l8 4v6c0 5-4 8-8 10-4-2-8-5-8-10V6z"/>
                    </svg>
                    Verified
                </span>
            @endif
        </div>
        <p style="color:#6b7280; font-size:14px; text-transform:capitalize;">
            {{ $facility->type }}
            @if ($facility->address)
                · {{ $facility->address }}
            @endif
        </p>
    </div>
    <a href="{{ route('patient.appointments') }}" class="btn-primary">Book appointment</a>
</div>

<div class="split-layout">

    {{-- Left: details --}}
    <div>

        {{-- Rating --}}
        @if ($avgRating !== null || $reviewsCount > 0)
            <div style="display:flex; align-items:center; gap:14px; margin-bottom:18px;">
                <span style="display:flex; align-items:center; gap:5px; font-size:14px; font-weight:600;">
                    <svg viewBox="0 0 24 24" fill="#f59e0b" stroke="#f59e0b" style="width:15px;height:15px;">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26"/>
                    </svg>
                    {{ $avgRating ?? 'N/A' }}
                    <span style="color:#6b7280; font-weight:400;">({{ number_format($reviewsCount) }} {{ Str::plural('review', $reviewsCount) }})</span>
                </span>
            </div>
        @endif

        {{-- Description --}}
        @if ($facility->description)
            <p style="font-size:14.5px; color:#374151; line-height:1.65; margin-bottom:24px;">
                {{ $facility->description }}
            </p>
        @endif

        {{-- Services --}}
        @if ($facility->services->count())
            <h3 style="font-size:1rem; font-weight:700; margin-bottom:12px;">Services</h3>
            <div style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:24px;">
                @foreach ($facility->services as $service)
                    <div class="badge badge-gray" style="font-size:13px; padding:6px 14px;">{{ $service->name }}</div>
                @endforeach
            </div>
        @endif

        {{-- Opening hours --}}
        @if ($facility->opening_hours && count($facility->opening_hours))
            <h3 style="font-size:1rem; font-weight:700; margin-bottom:12px;">Opening hours</h3>
            <div class="card" style="margin-bottom:20px; padding:16px;">
                @foreach ($facility->opening_hours as $day => $hours)
                    <div style="display:flex; justify-content:space-between; padding:6px 0; border-bottom:1px solid #f3f4f6; font-size:13.5px;">
                        <span style="font-weight:600; text-transform:capitalize;">{{ $day }}</span>
                        <span style="color:#374151;">{{ $hours }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Insurance --}}
        @if ($facility->insurance_accepted && count($facility->insurance_accepted))
            <h3 style="font-size:1rem; font-weight:700; margin-bottom:12px;">Insurance accepted</h3>
            <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:24px;">
                @foreach ($facility->insurance_accepted as $ins)
                    <span class="badge badge-blue">{{ $ins }}</span>
                @endforeach
            </div>
        @endif

        {{-- Doctors --}}
        @if ($facility->doctors && $facility->doctors->count())
            <h3 style="font-size:1rem; font-weight:700; margin-bottom:12px;">Doctors</h3>
            <div class="card" style="margin-bottom:20px;">
                @foreach ($facility->doctors as $doc)
                    <div class="list-row">
                        <div style="display:flex; align-items:center; gap:12px;">
                            <div class="user-avatar">{{ strtoupper(substr($doc->name ?? 'D', 0, 1)) }}</div>
                            <div>
                                <div class="list-row-title">{{ $doc->name }}</div>
                                <div class="list-row-sub">{{ $doc->specialization ?? '' }}</div>
                            </div>
                        </div>
                        @if ($doc->consultation_fee)
                            <div style="text-align:right;">
                                <div style="font-size:12px; color:#9ca3af;">From</div>
                                <div style="font-weight:700; font-size:14.5px;">TSh {{ number_format($doc->consultation_fee) }}</div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

    </div>

    {{-- Right: map + contact --}}
    <div>

        {{-- Map --}}
        @if ($facility->latitude && $facility->longitude)
            <div class="card" style="padding:0; overflow:hidden; margin-bottom:16px;">
                <div id="facility-map"></div>
                <div style="padding:12px 14px; border-top:1px solid #f3f4f6; display:flex; gap:8px;">
                    <button type="button" id="facility-dir-btn" class="btn-primary" style="flex:1;">
                        Start Directions
                    </button>
                    <button type="button" id="facility-clear-btn" class="btn-outline"
                            style="flex:1; display:none; color:#dc2626; border-color:#fca5a5;">
                        Clear Route
                    </button>
                </div>
            </div>
        @endif

        {{-- Contact --}}
        <div class="card" style="margin-bottom:16px;">
            @if ($facility->address)
                <div style="display:flex; align-items:flex-start; gap:10px; font-size:14px; margin-bottom:14px; padding-bottom:14px; border-bottom:1px solid #e5e7eb;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#18a258" stroke-width="2" style="width:16px;height:16px;flex-shrink:0;margin-top:2px;">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>
                    </svg>
                    <span>{{ $facility->address }}</span>
                </div>
            @endif

            @if ($facility->phone)
                <div style="display:flex; align-items:center; gap:10px; font-size:14px; margin-bottom:14px; padding-bottom:14px; border-bottom:1px solid #e5e7eb;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#18a258" stroke-width="2" style="width:16px;height:16px;flex-shrink:0;">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.19 11.9 19.79 19.79 0 0 1 1.12 3.23 2 2 0 0 1 3.11 1h3a2 2 0 0 1 2 1.72c.127.96.362 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 8.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
                    </svg>
                    <a href="tel:{{ $facility->phone }}" style="color:#374151;">{{ $facility->phone }}</a>
                </div>
            @endif

            @if (!$facility->address && !$facility->phone)
                <p style="color:#6b7280; font-size:13.5px;">No contact information available.</p>
            @endif

            <div style="display:flex; gap:8px; flex-wrap:wrap; margin-top:4px;">
                <a href="{{ route('patient.nearby') }}" class="btn-outline" style="font-size:13px; padding:8px 14px;">
                    Back to search
                </a>
            </div>
        </div>

    </div>

</div>

@endsection

@section('scripts')
@if ($facility->latitude && $facility->longitude)
<script src="{{ asset('js/leaflet.js') }}"></script>
<script>
const fLat = {{ (float) $facility->latitude }};
const fLng = {{ (float) $facility->longitude }};
let   uLat = null, uLng = null;

// ── Map ───────────────────────────────────────────────────────────────────────
const map = L.map('facility-map', { zoomControl: true }).setView([fLat, fLng], 15);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank">OpenStreetMap</a> contributors',
    maxZoom: 19,
}).addTo(map);

const popupContent = '<b>{{ e(addslashes($facility->name)) }}</b>'
    + @if($facility->address) '<br><small>{{ e(addslashes($facility->address)) }}</small>' @else '' @endif;

L.marker([fLat, fLng]).addTo(map).bindPopup(popupContent).openPopup();

// Ensure map tiles render after layout is settled
setTimeout(() => map.invalidateSize(), 300);
window.addEventListener('load', () => setTimeout(() => map.invalidateSize(), 400));

// ── Directions (loaded after map so AfyaDirs is ready) ────────────────────────
const dirBtn   = document.getElementById('facility-dir-btn');
const clearBtn = document.getElementById('facility-clear-btn');
</script>
<script src="{{ asset('js/afya-directions.js') }}"></script>
<script>
// AfyaDirs is now guaranteed to be defined before this block runs
AfyaDirs.configure(map, () => uLat, () => uLng);

// Make the route panel appear inside the map container, not as a page overlay
(function () {
    const mapEl = document.getElementById('facility-map');
    const _orig = AfyaDirs.go.bind(AfyaDirs);
    AfyaDirs.go = function (lat, lng, name, btn) {
        _orig(lat, lng, name, btn);
        const panel = document.getElementById('afya-dir-panel');
        if (!panel || !mapEl) return;
        if (panel.parentElement !== mapEl) mapEl.appendChild(panel);
        Object.assign(panel.style, {
            position: 'absolute', bottom: '8px', right: '8px',
            top: 'auto', left: 'auto',
            minWidth: '170px', maxWidth: '210px', padding: '10px 12px',
            zIndex: '9999',
        });
    };
})();

// Silently pre-fetch GPS on page load
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
        pos => { uLat = pos.coords.latitude; uLng = pos.coords.longitude; },
        () => {}
    );
}

function startDirections() {
    clearBtn.style.display = '';
    AfyaDirs.go(fLat, fLng, {{ json_encode($facility->name) }}, dirBtn);
}

dirBtn.addEventListener('click', function () {
    if (uLat !== null && uLng !== null) {
        startDirections();
    } else if (navigator.geolocation) {
        dirBtn.textContent = 'Getting location…';
        dirBtn.disabled = true;
        navigator.geolocation.getCurrentPosition(
            pos => {
                uLat = pos.coords.latitude; uLng = pos.coords.longitude;
                dirBtn.textContent = 'Start Directions'; dirBtn.disabled = false;
                startDirections();
            },
            () => {
                dirBtn.textContent = 'Start Directions'; dirBtn.disabled = false;
                startDirections();
            },
            { timeout: 8000, enableHighAccuracy: false }
        );
    } else {
        startDirections();
    }
});

clearBtn.addEventListener('click', function () {
    AfyaDirs.clear();
    clearBtn.style.display = 'none';
});
</script>
@endif
@endsection
