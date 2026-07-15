@extends('layouts.patient')
@section('title', 'Book Lab Test — AfyaConnect')

@section('extra-styles')
<link rel="stylesheet" href="{{ asset('css/leaflet.css') }}">
<style>
    input[type="range"] {
        -webkit-appearance:none;appearance:none;width:100%;height:6px;border-radius:4px;
        background:#e5e7eb;outline:none;cursor:pointer;
    }
    input[type="range"]::-webkit-slider-thumb {
        -webkit-appearance:none;width:18px;height:18px;border-radius:50%;
        background:#16a34a;cursor:pointer;border:2px solid #fff;box-shadow:0 1px 4px rgba(0,0,0,0.2);
    }
    .lab-layout { display:grid; grid-template-columns:360px 1fr; gap:20px; align-items:start; margin-bottom:24px; }
    .lab-list { max-height:60vh; overflow-y:auto; scrollbar-width:thin; display:flex; flex-direction:column; gap:10px; }
    #lab-map { width:100%; height:60vh; min-height:420px; border-radius:16px; background:#f3f4f6; }
    .source-badge-reg { display:inline-block; padding:2px 8px; border-radius:20px; font-size:11px; font-weight:700; background:#eafaf0; color:#0d6b3e; }
    .source-badge-osm { display:inline-block; padding:2px 8px; border-radius:20px; font-size:11px; font-weight:700; background:#eaf1ff; color:#1d4ed8; }
    .lab-card { border-radius:12px; border:1.5px solid #e5e7eb; padding:14px; cursor:pointer; background:#fff; transition:border-color 0.15s; }
    .lab-card:hover { border-color:#16a34a; }
    .lab-card.selected { border-color:#16a34a; background:#f0fdf4; }
    .btn-sm { font-size:12.5px !important; padding:6px 12px !important; }
    @media(max-width:900px) { .lab-layout { grid-template-columns:1fr; } #lab-map { height:300px; min-height:300px; } }
</style>
@endsection

@section('content')

<div class="page-header">
    <h1>Book a lab test</h1>
    <p>Select a nearby laboratory, then complete your booking below.</p>
</div>

{{-- Controls --}}
<div class="card" style="padding:16px; margin-bottom:18px; display:flex; gap:20px; align-items:center; flex-wrap:wrap;">
    <div style="flex:1; min-width:200px;">
        <div style="font-size:13px; font-weight:600; margin-bottom:4px; color:#374151;">Search Radius</div>
        <div style="display:flex; align-items:center; gap:10px;">
            <input id="lab-radius" type="range" min="2" max="50" step="1" value="10" style="flex:1;">
            <span id="lab-radius-label" style="font-size:13px; font-weight:700; color:#16a34a; min-width:40px;">10 km</span>
        </div>
    </div>
    <div id="lab-status" style="font-size:13px; color:#6b7280; min-width:200px;">Loading nearby labs...</div>
</div>

{{-- Map + Lab list --}}
<div class="lab-layout">
    <div>
        <div style="font-size:13px; font-weight:700; color:#374151; margin-bottom:10px; letter-spacing:0.04em;">
            NEARBY LABORATORIES <span id="lab-count" style="color:#9ca3af; font-weight:400;"></span>
        </div>
        <div id="lab-list" class="lab-list"></div>
    </div>
    <div style="border-radius:16px; overflow:hidden; border:1px solid #e5e7eb;">
        <div id="lab-map"></div>
    </div>
</div>

{{-- Booking form --}}
<div class="card" id="booking-form-section">
    <div style="font-size:1rem; font-weight:700; margin-bottom:18px; padding-bottom:12px; border-bottom:1px solid #e5e7eb;">
        Booking Details
    </div>

    <x-validation-errors />
    <x-alerts />

    {{-- Selected lab display --}}
    <div id="selected-lab-display" style="display:none; background:#f0fdf4; border:1.5px solid #16a34a; border-radius:12px; padding:14px; margin-bottom:18px;">
        <div style="font-size:13px; font-weight:600; color:#0d6b3e; margin-bottom:4px;">Selected Laboratory</div>
        <div id="selected-lab-name" style="font-size:15px; font-weight:700;"></div>
        <div id="selected-lab-address" style="font-size:13px; color:#374151;"></div>
        <button type="button" onclick="clearLabSelection()" style="margin-top:8px; font-size:12px; color:#dc2626; background:none; border:none; cursor:pointer; padding:0;">
            Clear selection
        </button>
    </div>

    <form method="POST" action="{{ route('patient.lab-bookings.store') }}">
        @csrf

        <div class="form-group">
            <label>Laboratory <span style="color:#dc2626;">*</span></label>
            <select name="lab_id" id="lab_id" required onchange="onLabDropdownChange(this)" class="{{ $errors->has('lab_id') ? 'is-invalid' : '' }}">
                <option value="">Select a lab or click on the map...</option>
                @foreach ($labs as $lab)
                    <option value="{{ $lab->id }}" {{ old('lab_id') == $lab->id ? 'selected' : '' }}>
                        {{ $lab->name }}{{ $lab->address ? ' — ' . $lab->address : '' }}
                    </option>
                @endforeach
            </select>
            @error('lab_id') <div class="error-msg">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Test <span style="color:#dc2626;">*</span></label>
            <select name="lab_test_id" id="lab_test_id" onchange="fillTestName(this)">
                <option value="">Select test or type below...</option>
                @foreach ($labs as $lab)
                    @foreach ($lab->tests as $test)
                        <option value="{{ $test->id }}" data-lab="{{ $lab->id }}" data-name="{{ $test->name }}"
                                data-price="{{ number_format($test->price) }}" style="display:none;">
                            {{ $test->name }} — TSh {{ number_format($test->price) }}
                        </option>
                    @endforeach
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Test name (if not listed) <span style="color:#dc2626;">*</span></label>
            <input type="text" name="test_name" id="test_name" value="{{ old('test_name') }}"
                   placeholder="e.g. Full Blood Count, Malaria RDT" required>
            @error('test_name') <div class="error-msg">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Preferred mode <span style="color:#dc2626;">*</span></label>
            <div style="display:flex; gap:16px;">
                <label style="display:flex; align-items:center; gap:6px; font-weight:400; cursor:pointer;">
                    <input type="radio" name="mode" value="visit" {{ old('mode', 'visit') === 'visit' ? 'checked' : '' }} onchange="toggleHomeCollection(false)">
                    I will visit the lab
                </label>
                <label style="display:flex; align-items:center; gap:6px; font-weight:400; cursor:pointer;">
                    <input type="radio" name="mode" value="home_collection" {{ old('mode') === 'home_collection' ? 'checked' : '' }} onchange="toggleHomeCollection(true)">
                    Home sample collection
                </label>
            </div>
        </div>

        <div id="home-collection-fields" style="{{ old('mode') === 'home_collection' ? '' : 'display:none;' }}">
            <div class="form-group">
                <label>Collection address <span style="color:#dc2626;">*</span></label>
                <input type="text" name="collection_address" id="collection_address"
                       value="{{ old('collection_address') }}" placeholder="Your home or service address">
            </div>
            <input type="hidden" name="collection_latitude"  id="collection_latitude"  value="{{ old('collection_latitude', $sessionLat) }}">
            <input type="hidden" name="collection_longitude" id="collection_longitude" value="{{ old('collection_longitude', $sessionLng) }}">
            <div class="form-group">
                <label>Pick collection location on map</label>
                <x-map-location-picker lat-field="collection_latitude" lng-field="collection_longitude"
                    address-field="collection_address"
                    :default-lat="$sessionLat ?? -6.7924" :default-lng="$sessionLng ?? 39.2083" />
            </div>
        </div>

        <div class="form-group">
            <label>Preferred date &amp; time <span style="color:#dc2626;">*</span></label>
            <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}"
                   min="{{ now()->format('Y-m-d\TH:i') }}" required>
            @error('scheduled_at') <div class="error-msg">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Notes</label>
            <textarea name="notes" rows="2" placeholder="Anything the lab should know...">{{ old('notes') }}</textarea>
        </div>

        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn-primary">Book test</button>
            <a href="{{ route('patient.lab-bookings.index') }}" class="btn-outline" style="text-decoration:none;">Cancel</a>
        </div>
    </form>
</div>

@endsection

@section('scripts')
<script src="{{ asset('js/leaflet.js') }}"></script>
<script src="{{ asset('js/afya-directions.js') }}"></script>
<script>
// ── Map ───────────────────────────────────────────────────────────────────────
const labMap = L.map('lab-map').setView([-6.7924, 39.2083], 12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank">OpenStreetMap</a>',
    maxZoom: 19,
}).addTo(labMap);
window.addEventListener('load', () => setTimeout(() => labMap.invalidateSize(), 300));

const labMarkers = [];
let userLat = null, userLng = null;

AfyaDirs.configure(labMap, () => userLat, () => userLng);

// Reposition directions panel inside map container when shown
(function() {
    const mapEl = document.getElementById('lab-map');
    const _orig = AfyaDirs.go.bind(AfyaDirs);
    AfyaDirs.go = function(lat, lng, name, btn) {
        _orig(lat, lng, name, btn);
        const panel = document.getElementById('afya-dir-panel');
        if (!panel || !mapEl) return;
        if (panel.parentElement !== mapEl) mapEl.appendChild(panel);
        Object.assign(panel.style, {
            position: 'absolute', bottom: '8px', right: '8px',
            top: 'auto', left: 'auto', minWidth: '170px', maxWidth: '200px',
            padding: '10px 12px',
        });
    };
})();

function makePin(color, label) {
    return L.divIcon({
        className: '',
        html: `<div style="width:26px;height:26px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);background:${color};border:2px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,0.3);display:flex;align-items:center;justify-content:center;"><span style="transform:rotate(45deg);font-size:11px;font-weight:700;color:#fff;">${label}</span></div>`,
        iconSize:[26,26], iconAnchor:[13,26], popupAnchor:[0,-26],
    });
}
const iconLab = makePin('#18a258', 'L');
const iconOSM = makePin('#2563eb', 'M');

// ── Load labs ─────────────────────────────────────────────────────────────────
function loadLabs(withOsm) {
    document.getElementById('lab-status').textContent = 'Loading nearby labs...';

    const params = new URLSearchParams({ radius: document.getElementById('lab-radius').value });
    if (userLat !== null && userLng !== null) { params.set('lat', userLat); params.set('lng', userLng); }

    const dbPromise  = fetch('{{ route("patient.nearby.labs") }}?' + params).then(r => r.json()).then(d => d.facilities || []).catch(() => []);
    const osmPromise = withOsm && userLat !== null ? loadLabsOverpass() : Promise.resolve([]);

    Promise.all([dbPromise, osmPromise]).then(([db, osm]) => {
        const deduped = osm.filter(o => !db.some(d =>
            d.latitude && d.longitude && haversine(o.latitude, o.longitude, d.latitude, d.longitude) < 0.1
        ));
        renderLabs([...db, ...deduped]);
    });
}

async function loadLabsOverpass() {
    if (userLat === null || userLng === null) return [];
    const radiusM = Math.round(parseFloat(document.getElementById('lab-radius').value) * 1000);
    const query   = `[out:json][timeout:12];\n(\n  node["healthcare"~"^(laboratory|sample_collection)$"](around:${radiusM},${userLat},${userLng});\n  node["amenity"="clinic"]["healthcare"="laboratory"](around:${radiusM},${userLat},${userLng});\n);\nout body;`;
    const url     = 'https://overpass-api.de/api/interpreter?data=' + encodeURIComponent(query);
    try {
        const resp = await fetch(url);
        const data = await resp.json();
        return (data.elements || []).filter(e => e.tags?.name).map(e => ({
            id: 'osm-' + e.id, db_id: null, name: e.tags.name,
            type: 'laboratory', category: 'Laboratory',
            address: buildOsmAddress(e.tags),
            phone: e.tags.phone || null,
            latitude: e.lat, longitude: e.lon,
            distance_km: userLat !== null ? Math.round(haversine(userLat,userLng,e.lat,e.lon)*10)/10 : null,
            source: 'overpass', tests: [],
        }));
    } catch { return []; }
}

function renderLabs(labs) {
    labMarkers.forEach(m => labMap.removeLayer(m)); labMarkers.length = 0;
    const list = document.getElementById('lab-list');
    list.innerHTML = '';

    const r = parseFloat(document.getElementById('lab-radius').value);
    const visibleLabs = labs.filter(l => l.distance_km === null || l.distance_km <= r);
    const sorted = [...visibleLabs].sort((a,b) => {
        if (a.distance_km===null&&b.distance_km===null) return 0;
        if (a.distance_km===null) return 1; if (b.distance_km===null) return -1;
        return a.distance_km-b.distance_km;
    });

    document.getElementById('lab-count').textContent = sorted.length ? `(${sorted.length})` : '';
    const status = document.getElementById('lab-status');

    if (!sorted.length) {
        status.textContent = userLat !== null
            ? `No labs found within ${r} km. Try increasing the radius.`
            : 'No labs found. Share your location to filter by distance.';
        list.innerHTML = `<div class="card" style="text-align:center;padding:20px;color:#6b7280;">No labs found</div>`;
        return;
    }

    if (userLat !== null) {
        status.textContent = `${sorted.length} lab${sorted.length!==1?'s':''} within ${r} km.`;
    } else {
        status.textContent = `Showing ${sorted.length} lab${sorted.length!==1?'s':''}. Share location to filter by distance.`;
    }

    sorted.forEach(lab => {
        if (!lab.latitude || !lab.longitude) return;

        const isDb = lab.source === 'registered';
        const icon = isDb ? iconLab : iconOSM;

        const marker = L.marker([parseFloat(lab.latitude), parseFloat(lab.longitude)], { icon })
            .addTo(labMap)
            .bindPopup(`<b>${esc(lab.name)}</b>${lab.address ? '<br><small>' + esc(lab.address) + '</small>' : ''}`);
        labMarkers.push(marker);

        const card = document.createElement('div');
        card.className = 'lab-card';
        card.dataset.labId = lab.db_id || '';

        const srcBadge = isDb
            ? `<span class="source-badge-reg">AfyaConnect</span>`
            : `<span class="source-badge-osm">Map Result</span>`;

        const testList = lab.tests && lab.tests.length
            ? `<div style="font-size:12px;color:#6b7280;margin:6px 0;">${lab.tests.slice(0,3).map(t=>esc(t.name)).join(' · ')}${lab.tests.length>3?' +more':''}</div>`
            : '';

        const actions = `<div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:8px;">` +
            (isDb && lab.db_id ? `<button class="btn-outline btn-sm _book-btn">Book at this lab</button>` : '') +
            `<button class="btn-outline btn-sm _dir-btn">Start Directions</button>` +
            (lab.phone ? `<a class="btn-outline btn-sm" href="tel:${esc(lab.phone)}">Call</a>` : '') +
            `</div>`;

        card.innerHTML =
            `<div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px;margin-bottom:6px;">
                <div style="font-size:14.5px;font-weight:700;flex:1;">${esc(lab.name)}</div>${srcBadge}</div>` +
            (lab.address ? `<div style="font-size:12.5px;color:#6b7280;">${esc(lab.address)}</div>` : '') +
            (lab.distance_km !== null ? `<div style="font-size:13px;font-weight:600;color:#374151;margin-top:4px;">${lab.distance_km} km away</div>` : '') +
            testList + actions;

        // Wire buttons after innerHTML — avoids double-quote escaping with lab names
        const bookBtn = card.querySelector('._book-btn');
        if (bookBtn) bookBtn.addEventListener('click', e => { e.stopPropagation(); selectLab(lab.db_id, lab.name, lab.address || ''); });
        card.querySelector('._dir-btn').addEventListener('click', e => { e.stopPropagation(); AfyaDirs.go(lab.latitude, lab.longitude, lab.name, e.currentTarget); });

        card.addEventListener('click', () => {
            labMap.setView([parseFloat(lab.latitude), parseFloat(lab.longitude)], 15);
            setTimeout(() => labMap.invalidateSize(), 100);
            marker.openPopup();
            if (isDb && lab.db_id) {
                selectLab(lab.db_id, lab.name, lab.address || '');
            }
        });

        list.appendChild(card);
    });
}

// ── Select lab for booking ────────────────────────────────────────────────────
function selectLab(labId, labName, labAddress) {
    document.getElementById('lab_id').value = labId;

    // Show tests for this lab
    const opts = document.querySelectorAll('#lab_test_id option[data-lab]');
    opts.forEach(o => { o.style.display = o.dataset.lab == labId ? '' : 'none'; });
    document.getElementById('lab_test_id').value = '';

    // Update selected display
    document.getElementById('selected-lab-name').textContent    = labName;
    document.getElementById('selected-lab-address').textContent = labAddress || '';
    document.getElementById('selected-lab-display').style.display = '';

    // Highlight card
    document.querySelectorAll('.lab-card').forEach(c => c.classList.remove('selected'));
    document.querySelector(`.lab-card[data-lab-id="${labId}"]`)?.classList.add('selected');

    // Scroll to form
    document.getElementById('booking-form-section').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function clearLabSelection() {
    document.getElementById('lab_id').value = '';
    document.getElementById('selected-lab-display').style.display = 'none';
    document.querySelectorAll('#lab_test_id option[data-lab]').forEach(o => o.style.display = 'none');
    document.getElementById('lab_test_id').value = '';
    document.querySelectorAll('.lab-card').forEach(c => c.classList.remove('selected'));
}

function onLabDropdownChange(select) {
    const labId = select.value;
    if (!labId) { clearLabSelection(); return; }
    const opt = select.options[select.selectedIndex];
    selectLab(labId, opt.text.split(' — ')[0], opt.text.split(' — ')[1] || '');
}

function fillTestName(select) {
    const name = select.options[select.selectedIndex]?.dataset?.name;
    if (name) document.getElementById('test_name').value = name;
}

function toggleHomeCollection(show) {
    document.getElementById('home-collection-fields').style.display = show ? '' : 'none';
}

// ── Helpers ───────────────────────────────────────────────────────────────────
function haversine(lat1, lng1, lat2, lng2) {
    const R = 6371, dLat = (lat2-lat1)*Math.PI/180, dLng = (lng2-lng1)*Math.PI/180;
    const a = Math.sin(dLat/2)**2 + Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*Math.sin(dLng/2)**2;
    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
}
function buildOsmAddress(tags) {
    return [tags['addr:housenumber'],tags['addr:street'],tags['addr:suburb']||tags['addr:city']||tags['addr:town']].filter(Boolean).join(', ') || null;
}
function esc(s) { const d = document.createElement('div'); d.appendChild(document.createTextNode(s||'')); return d.innerHTML; }

// ── Init ──────────────────────────────────────────────────────────────────────
function updateLabSliderFill() {
    const s = document.getElementById('lab-radius');
    const pct = ((parseFloat(s.value) - parseFloat(s.min)) / (parseFloat(s.max) - parseFloat(s.min))) * 100;
    s.style.background = `linear-gradient(to right,#16a34a 0%,#16a34a ${pct}%,#e5e7eb ${pct}%,#e5e7eb 100%)`;
}
document.getElementById('lab-radius').addEventListener('input', function() {
    document.getElementById('lab-radius-label').textContent = this.value + ' km';
    updateLabSliderFill();
});
updateLabSliderFill();
document.getElementById('lab-radius').addEventListener('change', () => loadLabs(true));

// Init old value
const savedLabId = document.getElementById('lab_id').value;
if (savedLabId) {
    document.querySelectorAll(`#lab_test_id option[data-lab="${savedLabId}"]`).forEach(o => o.style.display = '');
}

// Geolocation + initial load
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(pos => {
        userLat = pos.coords.latitude;
        userLng = pos.coords.longitude;
        labMap.setView([userLat, userLng], 13);
        setTimeout(() => labMap.invalidateSize(), 200);
        loadLabs(true);
    }, () => loadLabs(false));
} else {
    loadLabs(false);
}
</script>
@endsection
