@extends('layouts.patient')
@section('title', 'Nearby Facilities | AfyaConnect')

@section('extra-styles')
<link rel="stylesheet" href="{{ asset('css/leaflet.css') }}">
<style>
    /* ── Radius slider (green fill via JS inline bg) ── */
    input[type="range"] {
        -webkit-appearance:none; appearance:none;
        width:100%; height:6px; border-radius:4px;
        background:#e5e7eb; outline:none; cursor:pointer;
        transition:background .05s;
    }
    input[type="range"]::-webkit-slider-thumb {
        -webkit-appearance:none; width:18px; height:18px; border-radius:50%;
        background:#16a34a; cursor:pointer; border:2px solid #fff;
        box-shadow:0 1px 4px rgba(0,0,0,.25);
    }
    input[type="range"]::-moz-range-thumb {
        width:18px; height:18px; border-radius:50%;
        background:#16a34a; cursor:pointer; border:2px solid #fff;
        box-shadow:0 1px 4px rgba(0,0,0,.25);
    }

    /* ── Source filter pills ── */
    .src-btn {
        padding:5px 14px; border-radius:20px; border:1.5px solid #e5e7eb;
        background:#fff; font-size:12.5px; font-weight:600; cursor:pointer;
        color:#6b7280; font-family:inherit; transition:all .12s;
    }
    .src-btn.active { background:#f0fdf4; color:#16a34a; border-color:#bbf7d0; }
    .src-btn:hover:not(.active) { border-color:#d1d5db; color:#374151; }

    /* ── Layout ── */
    .nearby-layout {
        display:grid; grid-template-columns:360px 1fr;
        gap:20px; align-items:start;
    }
    .nearby-left {
        display:flex; flex-direction:column; gap:12px;
        max-height:calc(100vh - 120px); overflow-y:auto;
        scrollbar-width:thin; scrollbar-color:#e5e7eb transparent;
    }
    .nearby-map-wrap {
        position:sticky; top:20px;
        border-radius:16px; overflow:hidden;
        border:1px solid var(--border);
        box-shadow:0 2px 10px rgba(0,0,0,.05);
    }
    #nearby-map { width:100%; height:68vh; min-height:540px; background:#f3f4f6; }

    /* ── Badges ── */
    .source-badge-reg { display:inline-block; padding:2px 8px; border-radius:20px; font-size:11px; font-weight:700; background:#eafaf0; color:#0d6b3e; }
    .source-badge-osm { display:inline-block; padding:2px 8px; border-radius:20px; font-size:11px; font-weight:700; background:#eaf1ff; color:#1d4ed8; }
    .type-badge       { display:inline-block; padding:2px 8px; border-radius:20px; font-size:11.5px; font-weight:600; background:#f3f4f6; color:#374151; }

    /* ── Compact result card ── */
    .fac-card { background:#fff; border:1.5px solid #e5e7eb; border-radius:12px; padding:12px 14px; cursor:pointer; transition:border-color .15s; }
    .fac-card:hover { border-color:#16a34a; }
    .fac-card.route-active { border-color:#16a34a !important; box-shadow:0 0 0 3px rgba(22,163,74,.18) !important; background:#f0fdf4 !important; }
    .btn-sm { font-size:12px !important; padding:5px 10px !important; }

    /* ── GPS status ── */
    .gps-status { font-size:12.5px; padding:6px 10px; border-radius:8px; margin-top:8px; display:none; }
    .gps-status.ok  { background:#f0fdf4; color:#166534; }
    .gps-status.err { background:#fef2f2; color:#991b1b; }

    @media (max-width:900px) {
        .nearby-layout { grid-template-columns:1fr; }
        .nearby-map-wrap { position:static; order:-1; }
        #nearby-map { height:300px; min-height:300px; }
        .nearby-left { max-height:none; overflow-y:visible; }
    }
</style>
@endsection

@section('content')

<div class="page-header">
    <h1>Nearby Facilities</h1>
    <p>Find hospitals, clinics, pharmacies and labs near you.</p>
</div>

<div class="nearby-layout">

    {{-- LEFT: Filters + Results --}}
    <div class="nearby-left">

        <div class="card" style="padding:16px;">

            {{-- Text search --}}
            <div class="topbar-search" style="max-width:none; margin-bottom:12px;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input id="nearby-search" type="text" placeholder="Search by name or address...">
            </div>

            {{-- Type filter --}}
            <div class="form-group" style="margin-bottom:12px;">
                <label for="type-select" style="font-size:13px; margin-bottom:5px;">Facility type</label>
                <select id="type-select" style="font-size:13px; padding:8px 12px;">
                    <option value="all">All types</option>
                    <option value="hospital">Hospital</option>
                    <option value="clinic">Clinic</option>
                    <option value="pharmacy">Pharmacy</option>
                    <option value="laboratory">Lab</option>
                </select>
            </div>

            {{-- Source filter --}}
            <div style="margin-bottom:12px;">
                <label style="font-size:13px; margin-bottom:6px; display:block; color:#374151; font-weight:600;">Source</label>
                <div style="display:flex; gap:6px; flex-wrap:wrap;">
                    <button type="button" class="src-btn active" data-src="all">All</button>
                    <button type="button" class="src-btn" data-src="registered">AfyaConnect</button>
                    <button type="button" class="src-btn" data-src="overpass">Map Results</button>
                </div>
            </div>

            {{-- Radius slider --}}
            <div class="form-group" style="margin-bottom:8px;" id="radius-group">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                    <label for="radius-slider" style="font-size:13px; margin:0; font-weight:600; color:#374151;">Search radius</label>
                    <span id="radius-display" style="font-size:13px; font-weight:700; color:#16a34a;">5 km</span>
                </div>
                <input id="radius-slider" type="range" min="2" max="20" step="1" value="5">
            </div>

            <div id="gps-status" class="gps-status"></div>

            <button id="reset-btn" type="button" class="btn-outline" style="width:100%; font-size:13px; margin-top:10px;">Reset filters</button>
        </div>

        <div id="status-text"   style="font-size:13px; color:#6b7280; min-height:18px; padding:0 2px;"></div>
        <div id="results-count" style="font-size:12px; font-weight:600; letter-spacing:.04em; color:#9ca3af; padding:0 2px;"></div>

        <div id="facility-results"></div>

    </div>

    {{-- RIGHT: Map --}}
    <div class="nearby-map-wrap">
        <div id="nearby-map"></div>
    </div>

</div>

@endsection

@section('scripts')
<script src="{{ asset('js/leaflet.js') }}"></script>
<script src="{{ asset('js/afya-directions.js') }}"></script>
<script>
// ─────────────────────────────────────────────────────────────────────────────
// Map setup
// ─────────────────────────────────────────────────────────────────────────────
const lMap = L.map('nearby-map').setView([-6.7924, 39.2083], 12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank">OpenStreetMap</a>',
    maxZoom: 19,
}).addTo(lMap);
window.addEventListener('load', () => setTimeout(() => lMap.invalidateSize(), 300));

// ─────────────────────────────────────────────────────────────────────────────
// State
// ─────────────────────────────────────────────────────────────────────────────
let userLat = null, userLng = null;
let dbResults = [], osmResults = [];
let userMarker = null;
const facilityMarkers = [];
let hasGps = false;
let selectedSource = 'all';
const MAX_NEARBY = 50;

AfyaDirs.configure(lMap, () => userLat, () => userLng);

// ─────────────────────────────────────────────────────────────────────────────
// DOM refs
// ─────────────────────────────────────────────────────────────────────────────
const searchInput   = document.getElementById('nearby-search');
const typeSelect    = document.getElementById('type-select');
const radiusSlider  = document.getElementById('radius-slider');
const radiusDisplay = document.getElementById('radius-display');
const statusText    = document.getElementById('status-text');
const resultsCount  = document.getElementById('results-count');
const resultsBox    = document.getElementById('facility-results');
const gpsStatus     = document.getElementById('gps-status');

// ─────────────────────────────────────────────────────────────────────────────
// Green slider fill
// ─────────────────────────────────────────────────────────────────────────────
function updateSliderFill() {
    const min = parseFloat(radiusSlider.min);
    const max = parseFloat(radiusSlider.max);
    const val = parseFloat(radiusSlider.value);
    const pct = ((val - min) / (max - min) * 100).toFixed(1);
    radiusSlider.style.background =
        `linear-gradient(to right, #16a34a 0%, #16a34a ${pct}%, #e5e7eb ${pct}%, #e5e7eb 100%)`;
}

radiusSlider.addEventListener('input', () => {
    radiusDisplay.textContent = radiusSlider.value + ' km';
    updateSliderFill();
});
updateSliderFill(); // init fill

// ─────────────────────────────────────────────────────────────────────────────
// Source filter pills
// ─────────────────────────────────────────────────────────────────────────────
document.querySelectorAll('.src-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.src-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        selectedSource = btn.dataset.src;
        renderAll();
    });
});

// ─────────────────────────────────────────────────────────────────────────────
// Pins
// ─────────────────────────────────────────────────────────────────────────────
function makePin(color, label) {
    return L.divIcon({
        className: '',
        html: `<div style="width:26px;height:26px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);background:${color};border:2px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.3);display:flex;align-items:center;justify-content:center;">` +
              `<span style="transform:rotate(45deg);font-size:11px;font-weight:700;color:#fff;">${label}</span></div>`,
        iconSize: [26, 26], iconAnchor: [13, 26], popupAnchor: [0, -26],
    });
}
const iconReg = makePin('#18a258', 'A');
const iconOSM = makePin('#2563eb', 'M');

// ─────────────────────────────────────────────────────────────────────────────
// DB fetch
// ─────────────────────────────────────────────────────────────────────────────
function loadDB() {
    const p = new URLSearchParams({ type: typeSelect.value });
    if (hasGps && userLat !== null && userLng !== null) {
        p.set('lat', userLat);
        p.set('lng', userLng);
        p.set('radius', 50); // always fetch wide; client filters by slider
    }
    return fetch('{{ route("patient.nearby.search") }}?' + p)
        .then(r => r.ok ? r.json() : { facilities: [] })
        .then(d => Array.isArray(d.facilities) ? d.facilities : [])
        .catch(() => []);
}

// ─────────────────────────────────────────────────────────────────────────────
// Overpass fetch (only when GPS is available)
// ─────────────────────────────────────────────────────────────────────────────
function loadOverpass() {
    if (!hasGps || userLat === null || userLng === null) return Promise.resolve([]);

    const radiusM = Math.round(parseFloat(radiusSlider.value) * 1000);
    const type    = typeSelect.value;

    let amenityTags    = 'hospital|clinic|pharmacy|doctors|dentist';
    let healthcareTags = 'hospital|clinic|pharmacy|doctor|dentist|laboratory|sample_collection|centre';

    if (type === 'hospital') {
        amenityTags = 'hospital'; healthcareTags = 'hospital';
    } else if (type === 'pharmacy') {
        amenityTags = 'pharmacy'; healthcareTags = 'pharmacy';
    } else if (type === 'clinic') {
        amenityTags = 'clinic|doctors|dentist'; healthcareTags = 'clinic|doctor|dentist|centre';
    } else if (type === 'laboratory') {
        amenityTags    = 'clinic|hospital';
        healthcareTags = 'laboratory|sample_collection|clinic';
    }

    const query = `[out:json][timeout:12];(\n` +
        `  node["amenity"~"^(${amenityTags})$"](around:${radiusM},${userLat},${userLng});\n` +
        `  node["healthcare"~"^(${healthcareTags})$"](around:${radiusM},${userLat},${userLng});\n` +
        `);\nout body;`;
    const url = 'https://overpass-api.de/api/interpreter?data=' + encodeURIComponent(query);

    return fetch(url)
        .then(r => r.json())
        .then(data => (data.elements || [])
            .filter(e => e.lat && e.lon && e.tags?.name)
            .map(e => {
                const tags    = e.tags || {};
                const am      = tags.amenity || tags.healthcare || 'healthcare';
                const osmType = osmTypeMap(am);
                return {
                    id: 'osm-' + e.id, db_id: null, entity_type: 'overpass',
                    name: tags.name, slug: null,
                    type: osmType, category: ucFirst(osmType),
                    address: buildOsmAddress(tags),
                    phone: tags.phone || tags['contact:phone'] || null,
                    latitude: e.lat, longitude: e.lon,
                    rating: null, is_verified: false,
                    distance_km: Math.round(haversine(userLat, userLng, e.lat, e.lon) * 10) / 10,
                    source: 'overpass', services: [],
                };
            })
        )
        .catch(() => []);
}

function osmTypeMap(am) {
    const m = {
        hospital: 'hospital', clinic: 'clinic', pharmacy: 'pharmacy',
        doctors: 'clinic', doctor: 'clinic', dentist: 'dental',
        laboratory: 'laboratory', sample_collection: 'laboratory', centre: 'clinic',
    };
    return m[am] || 'clinic';
}

function buildOsmAddress(tags) {
    return [tags['addr:housenumber'], tags['addr:street'],
            tags['addr:suburb'] || tags['addr:city'] || tags['addr:town']]
        .filter(Boolean).join(', ') || null;
}

// ─────────────────────────────────────────────────────────────────────────────
// Load & merge
// ─────────────────────────────────────────────────────────────────────────────
function loadAll() {
    statusText.textContent = 'Loading facilities...';
    resultsCount.textContent = '';

    Promise.all([loadDB(), loadOverpass()]).then(([db, raw]) => {
        dbResults  = db;
        // Deduplicate: drop OSM nodes within 100 m of a registered DB facility
        osmResults = raw.filter(o =>
            !dbResults.some(d => haversine(o.latitude, o.longitude, d.latitude, d.longitude) < 0.1)
        );
        renderAll();
    }).catch(() => {
        statusText.textContent = 'Could not load facilities. Please try again.';
    });
}

// ─────────────────────────────────────────────────────────────────────────────
// Render
// ─────────────────────────────────────────────────────────────────────────────
function clearFacilityMarkers() {
    facilityMarkers.forEach(m => lMap.removeLayer(m));
    facilityMarkers.length = 0;
}

function renderAll() {
    clearFacilityMarkers();
    resultsBox.innerHTML = '';

    const q   = searchInput.value.toLowerCase().trim();
    const sel = typeSelect.value;

    // Base filter: type + source + text search
    const passesBase = f => {
        if (sel !== 'all' && f.type !== sel) return false;
        if (selectedSource === 'registered' && f.source !== 'registered') return false;
        if (selectedSource === 'overpass'   && f.source !== 'overpass')   return false;
        if (!q) return true;
        return (f.name   || '').toLowerCase().includes(q)
            || (f.type   || '').toLowerCase().includes(q)
            || (f.address|| '').toLowerCase().includes(q);
    };

    const allCombined = [...dbResults, ...osmResults].filter(passesBase);

    // Radius filter (client-side) when GPS is active
    let combined         = allCombined;
    let isRadiusFallback = false;

    if (hasGps && userLat !== null && userLng !== null) {
        const r        = parseFloat(radiusSlider.value);
        const inRadius = allCombined.filter(f => f.distance_km === null || f.distance_km <= r);

        if (inRadius.length === 0 && allCombined.length > 0) {
            isRadiusFallback = true;
            combined = allCombined;
        } else {
            combined = inRadius;
        }
    }

    // Sort by distance asc; null distance goes last
    combined.sort((a, b) => {
        if (a.distance_km === null && b.distance_km === null) return 0;
        if (a.distance_km === null) return 1;
        if (b.distance_km === null) return -1;
        return a.distance_km - b.distance_km;
    });

    // Limit to nearest 50
    const totalAll    = combined.length;
    const isTruncated = totalAll > MAX_NEARBY;
    if (isTruncated) combined = combined.slice(0, MAX_NEARBY);

    const shown = combined.length;

    // Results count line
    if (isTruncated) {
        resultsCount.textContent = 'Showing nearest ' + MAX_NEARBY + ' of ' + totalAll + ' results';
    } else {
        resultsCount.textContent = shown + ' result' + (shown !== 1 ? 's' : '');
    }

    // Status text
    if (isRadiusFallback) {
        const r = parseInt(radiusSlider.value, 10);
        statusText.style.color = '#d97706';
        statusText.textContent =
            'No facilities found within ' + r + ' km. Showing nearest available facilities.';
    } else if (!hasGps) {
        statusText.style.color = '#6b7280';
        statusText.textContent = shown === 0
            ? 'No facilities found. Try a different type filter.'
            : shown + (shown === 1 ? ' facility' : ' facilities') + ' from AfyaConnect database.';
    } else {
        const r = parseInt(radiusSlider.value, 10);
        statusText.style.color = '#6b7280';
        statusText.textContent = shown === 0
            ? 'No facilities found within ' + r + ' km. Try increasing the search radius.'
            : shown + (shown === 1 ? ' facility' : ' facilities') + ' within ' + r + ' km of your location.';
    }

    if (shown === 0) {
        resultsBox.innerHTML =
            '<div class="card" style="text-align:center;padding:28px;color:#6b7280;">' +
            (hasGps ? 'No facilities found. Try a different type or reset filters.' : 'No facilities found.') +
            '</div>';
        return;
    }

    combined.forEach(f => {
        if (!f.latitude || !f.longitude) return;

        const icon   = f.source === 'registered' ? iconReg : iconOSM;
        const marker = L.marker([parseFloat(f.latitude), parseFloat(f.longitude)], { icon })
            .addTo(lMap)
            .bindPopup(
                '<b>' + esc(f.name) + '</b>' +
                (f.address ? '<br><small>' + esc(f.address) + '</small>' : '')
            );
        facilityMarkers.push(marker);
        resultsBox.appendChild(buildCard(f, marker));
    });
}

// ─────────────────────────────────────────────────────────────────────────────
// Card builder (compact)
// ─────────────────────────────────────────────────────────────────────────────
function buildCard(f, marker) {
    const card = document.createElement('div');
    card.className = 'fac-card';

    const isReg     = f.source === 'registered';
    const srcBadge  = isReg
        ? '<span class="source-badge-reg">AfyaConnect</span>'
        : '<span class="source-badge-osm">Map Result</span>';
    const typeBadge = '<span class="type-badge">' + esc(ucFirst(f.type || 'facility')) + '</span>';
    const distText  = f.distance_km !== null
        ? '<span style="font-size:12.5px;font-weight:600;color:#374151;">' + f.distance_km + ' km away</span>'
        : '';
    const addrText  = f.address
        ? '<div style="font-size:12px;color:#6b7280;margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">' + esc(f.address) + '</div>'
        : '';

    // Action buttons
    let actions = '';
    if (isReg && f.slug) {
        actions += '<a class="btn-outline btn-sm" href="/patient/facilities/' + esc(f.slug) + '" onclick="event.stopPropagation()">View Details</a> ';
    } else if (isReg && f.entity_type === 'lab') {
        actions += '<a class="btn-outline btn-sm" href="{{ route('patient.lab-bookings.create') }}" onclick="event.stopPropagation()">Book Test</a> ';
    } else if (isReg && f.entity_type === 'pharmacy') {
        actions += '<a class="btn-outline btn-sm" href="{{ route('patient.medicine-requests.create') }}" onclick="event.stopPropagation()">Order Medicine</a> ';
    }
    actions += '<button class="btn-outline btn-sm _dir-btn">Start Directions</button>';
    if (f.phone) {
        actions += ' <a class="btn-outline btn-sm" href="tel:' + esc(f.phone) + '" onclick="event.stopPropagation()">Call</a>';
    }

    card.innerHTML =
        '<div style="display:flex;justify-content:space-between;align-items:flex-start;gap:6px;margin-bottom:5px;">' +
            '<div style="font-size:14.5px;font-weight:700;flex:1;line-height:1.3;">' + esc(f.name) + '</div>' +
            typeBadge +
        '</div>' +
        '<div style="display:flex;align-items:center;gap:6px;margin-bottom:4px;">' +
            srcBadge +
            (distText ? '<span style="color:#d1d5db;font-size:11px;">·</span>' + distText : '') +
        '</div>' +
        addrText +
        '<div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:8px;">' + actions + '</div>';

    // Wire direction button
    const dirBtn = card.querySelector('._dir-btn');
    dirBtn.addEventListener('click', e => {
        e.stopPropagation();
        AfyaDirs.go(parseFloat(f.latitude), parseFloat(f.longitude), f.name, card);
    });

    // Card click → zoom map
    card.addEventListener('click', e => {
        if (e.target.tagName === 'A' || e.target.tagName === 'BUTTON') return;
        lMap.setView([parseFloat(f.latitude), parseFloat(f.longitude)], 16);
        setTimeout(() => lMap.invalidateSize(), 100);
        marker.openPopup();
    });

    return card;
}

// ─────────────────────────────────────────────────────────────────────────────
// Geolocation
// ─────────────────────────────────────────────────────────────────────────────
function tryGeolocation() {
    if (!navigator.geolocation) {
        showGpsStatus('Geolocation not supported by your browser.', false);
        return;
    }

    navigator.geolocation.getCurrentPosition(
        function (pos) {
            userLat = pos.coords.latitude;
            userLng = pos.coords.longitude;
            hasGps  = true;

            lMap.setView([userLat, userLng], 14);
            setTimeout(() => lMap.invalidateSize(), 200);

            if (userMarker) lMap.removeLayer(userMarker);
            userMarker = L.marker([userLat, userLng], {
                icon: L.divIcon({
                    className: '',
                    html: '<div style="width:14px;height:14px;border-radius:50%;background:#18a258;border:2px solid #fff;box-shadow:0 0 0 4px rgba(24,162,88,.25);"></div>',
                    iconSize: [14, 14], iconAnchor: [7, 7],
                }),
            }).addTo(lMap).bindPopup('<b>You are here</b>').openPopup();

            showGpsStatus('Location found — showing facilities near you.', true);
            loadAll();
        },
        function (err) {
            const msg = err.code === 1
                ? 'Location access denied. Showing all facilities without distances.'
                : 'Could not detect location. Showing all facilities.';
            showGpsStatus(msg, false);
        },
        { timeout: 10000, maximumAge: 60000 }
    );
}

function showGpsStatus(msg, ok) {
    gpsStatus.textContent = msg;
    gpsStatus.className   = 'gps-status ' + (ok ? 'ok' : 'err');
    gpsStatus.style.display = 'block';
    if (ok) setTimeout(() => { gpsStatus.style.display = 'none'; }, 4000);
}

// ─────────────────────────────────────────────────────────────────────────────
// Events
// ─────────────────────────────────────────────────────────────────────────────
searchInput.addEventListener('input', renderAll);

typeSelect.addEventListener('change', loadAll);

radiusSlider.addEventListener('change', function () {
    if (hasGps) {
        loadAll();
    } else {
        renderAll();
    }
});

document.getElementById('reset-btn').addEventListener('click', () => {
    searchInput.value = '';
    typeSelect.value  = 'all';
    radiusSlider.value = '5';
    radiusDisplay.textContent = '5 km';
    updateSliderFill();
    // Reset source filter
    document.querySelectorAll('.src-btn').forEach(b => b.classList.remove('active'));
    document.querySelector('.src-btn[data-src="all"]').classList.add('active');
    selectedSource = 'all';
    loadAll();
    if (hasGps && userLat !== null) {
        lMap.setView([userLat, userLng], 14);
    } else {
        lMap.setView([-6.7924, 39.2083], 12);
        AfyaDirs.clear();
    }
});

// ─────────────────────────────────────────────────────────────────────────────
// Helpers
// ─────────────────────────────────────────────────────────────────────────────
function haversine(lat1, lng1, lat2, lng2) {
    const R = 6371;
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLng = (lng2 - lng1) * Math.PI / 180;
    const a = Math.sin(dLat / 2) ** 2
            + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180)
            * Math.sin(dLng / 2) ** 2;
    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
}

function esc(s) {
    const d = document.createElement('div');
    d.appendChild(document.createTextNode(s || ''));
    return d.innerHTML;
}

function ucFirst(s) {
    return s ? s.charAt(0).toUpperCase() + s.slice(1) : '';
}

// ─────────────────────────────────────────────────────────────────────────────
// Boot
// ─────────────────────────────────────────────────────────────────────────────
loadAll();        // shows DB facilities immediately — no GPS needed
tryGeolocation(); // async, non-blocking — enhances results if granted
</script>
@endsection
