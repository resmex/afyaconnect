@extends('layouts.patient')
@section('title', 'Order Medicine — AfyaConnect')

@section('extra-styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
    input[type="range"] {
        -webkit-appearance:none;appearance:none;width:100%;height:6px;border-radius:4px;
        background:#e5e7eb;outline:none;cursor:pointer;
    }
    input[type="range"]::-webkit-slider-thumb {
        -webkit-appearance:none;width:18px;height:18px;border-radius:50%;
        background:#16a34a;cursor:pointer;border:2px solid #fff;box-shadow:0 1px 4px rgba(0,0,0,0.2);
    }
    .phm-layout { display:grid; grid-template-columns:360px 1fr; gap:20px; align-items:start; margin-bottom:24px; }
    .phm-list { max-height:60vh; overflow-y:auto; scrollbar-width:thin; display:flex; flex-direction:column; gap:10px; }
    #phm-map { width:100%; height:60vh; min-height:420px; border-radius:16px; background:#f3f4f6; }
    .source-badge-reg { display:inline-block;padding:2px 8px;border-radius:20px;font-size:11px;font-weight:700;background:#eafaf0;color:#0d6b3e; }
    .source-badge-osm { display:inline-block;padding:2px 8px;border-radius:20px;font-size:11px;font-weight:700;background:#eaf1ff;color:#1d4ed8; }
    .phm-card { border-radius:12px;border:1.5px solid #e5e7eb;padding:14px;cursor:pointer;background:#fff;transition:border-color 0.15s; }
    .phm-card:hover { border-color:#16a34a; }
    .phm-card.selected { border-color:#16a34a;background:#f0fdf4; }
    .btn-sm { font-size:12.5px !important;padding:6px 12px !important; }
    @media(max-width:900px) { .phm-layout { grid-template-columns:1fr; } #phm-map { height:300px;min-height:300px; } }
</style>
@endsection

@section('content')

<div class="page-header">
    <h1>Order medicine</h1>
    <p>Select a nearby pharmacy, then complete your request below.</p>
</div>

{{-- Controls --}}
<div class="card" style="padding:16px;margin-bottom:18px;display:flex;gap:20px;align-items:center;flex-wrap:wrap;">
    <div style="flex:1;min-width:200px;">
        <div style="font-size:13px;font-weight:600;margin-bottom:4px;color:#374151;">Search Radius</div>
        <div style="display:flex;align-items:center;gap:10px;">
            <input id="phm-radius" type="range" min="2" max="50" step="1" value="10" style="flex:1;">
            <span id="phm-radius-label" style="font-size:13px;font-weight:700;color:#16a34a;min-width:40px;">10 km</span>
        </div>
    </div>
    <div id="phm-status" style="font-size:13px;color:#6b7280;min-width:200px;">Loading nearby pharmacies...</div>
</div>

{{-- Map + Pharmacy list --}}
<div class="phm-layout">
    <div>
        <div style="font-size:13px;font-weight:700;color:#374151;margin-bottom:10px;letter-spacing:0.04em;">
            NEARBY PHARMACIES <span id="phm-count" style="color:#9ca3af;font-weight:400;"></span>
        </div>
        <div id="phm-list" class="phm-list"></div>
    </div>
    <div style="border-radius:16px;overflow:hidden;border:1px solid #e5e7eb;">
        <div id="phm-map"></div>
    </div>
</div>

{{-- Request form --}}
<div class="card" id="request-form-section">
    <div style="font-size:1rem;font-weight:700;margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid #e5e7eb;">
        Order Details
    </div>

    <x-validation-errors />
    <x-alerts />

    {{-- Selected pharmacy display --}}
    <div id="selected-phm-display" style="display:none;background:#f0fdf4;border:1.5px solid #16a34a;border-radius:12px;padding:14px;margin-bottom:18px;">
        <div style="font-size:13px;font-weight:600;color:#0d6b3e;margin-bottom:4px;">Selected Pharmacy</div>
        <div id="selected-phm-name" style="font-size:15px;font-weight:700;"></div>
        <div id="selected-phm-address" style="font-size:13px;color:#374151;"></div>
        <div id="selected-phm-type" style="font-size:12px;color:#6b7280;margin-top:2px;"></div>
        <button type="button" onclick="clearPharmacySelection()" style="margin-top:8px;font-size:12px;color:#dc2626;background:none;border:none;cursor:pointer;padding:0;">
            Clear selection
        </button>
    </div>

    <form method="POST" action="{{ route('patient.medicine-requests.store') }}" enctype="multipart/form-data">
        @csrf

        {{-- Hidden: DB pharmacy or external pharmacy --}}
        <input type="hidden" name="pharmacy_id"             id="pharmacy_id"             value="{{ old('pharmacy_id') }}">
        <input type="hidden" name="external_provider_name"  id="external_provider_name"  value="{{ old('external_provider_name') }}">
        <input type="hidden" name="external_provider_type"  id="external_provider_type"  value="pharmacy">
        <input type="hidden" name="external_latitude"        id="external_latitude"        value="{{ old('external_latitude') }}">
        <input type="hidden" name="external_longitude"       id="external_longitude"       value="{{ old('external_longitude') }}">

        {{-- Pharmacy fallback dropdown (shown if no map selection) --}}
        <div id="phm-dropdown-group" class="form-group">
            <label>Pharmacy (optional — or select from map above)</label>
            <select name="_phm_dropdown" id="phm_dropdown" onchange="selectFromDropdown(this)">
                <option value="">Any available pharmacy</option>
                @foreach ($pharmacies as $pharmacy)
                    <option value="{{ $pharmacy->id }}"
                            data-name="{{ $pharmacy->name }}"
                            data-address="{{ $pharmacy->address }}"
                            {{ old('pharmacy_id') == $pharmacy->id ? 'selected' : '' }}>
                        {{ $pharmacy->name }}{{ $pharmacy->address ? ' — ' . $pharmacy->address : '' }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Medicine catalog picker --}}
        <input type="hidden" name="medicine_id" id="medicine_id" value="{{ old('medicine_id') }}">

        @if ($medicines->isNotEmpty())
        <div class="form-group">
            <label>Select from catalog <span style="color:#6b7280;font-weight:400;">(optional — or type below)</span></label>
            <select id="medicine_catalog" onchange="onMedicineSelect(this)"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:10px 14px;font-size:14px;font-family:inherit;">
                <option value="">— Type your own medicine name —</option>
                @foreach ($medicines as $med)
                    <option
                        value="{{ $med->id }}"
                        data-name="{{ $med->name }}"
                        data-price="{{ (float) $med->price }}"
                        data-unit="{{ $med->unit }}"
                        {{ old('medicine_id') == $med->id ? 'selected' : '' }}>
                        {{ $med->name }}
                        @if ($med->price > 0)
                            — TZS {{ number_format($med->price) }}
                        @endif
                        ({{ $med->pharmacy?->name ?? 'catalog' }})
                    </option>
                @endforeach
            </select>
        </div>

        <div id="catalog-price-display" style="display:none;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:12px 16px;margin-bottom:16px;font-size:14px;">
            <strong id="catalog-price-text"></strong>
        </div>
        @endif

        <div class="form-group">
            <label>Medicine name <span style="color:#dc2626;">*</span></label>
            <input type="text" name="medicine_name" id="medicine_name_input" value="{{ old('medicine_name') }}"
                   placeholder="e.g. Amoxicillin 500mg, Panadol" required>
            @error('medicine_name') <div class="error-msg">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Quantity <span style="color:#dc2626;">*</span></label>
            <input type="number" name="quantity" id="quantity_input" value="{{ old('quantity', 1) }}" min="1" max="1000" required
                   onchange="updateCatalogPrice()">
            @error('quantity') <div class="error-msg">{{ $message }}</div> @enderror
        </div>

        <hr style="border:none;border-top:1px solid #e5e7eb;margin:16px 0;">
        <p style="font-size:13.5px;font-weight:600;margin-bottom:12px;">Delivery location</p>

        <div class="form-group">
            <label>Delivery address <span style="color:#dc2626;">*</span></label>
            <input type="text" name="delivery_address" id="delivery_address"
                   value="{{ old('delivery_address') }}" placeholder="Where should we deliver?" required>
            @error('delivery_address') <div class="error-msg">{{ $message }}</div> @enderror
        </div>

        <input type="hidden" name="delivery_latitude"  id="delivery_latitude"  value="{{ old('delivery_latitude', $sessionLat) }}">
        <input type="hidden" name="delivery_longitude" id="delivery_longitude" value="{{ old('delivery_longitude', $sessionLng) }}">

        <div class="form-group">
            <label>Pick location on map</label>
            <x-map-location-picker lat-field="delivery_latitude" lng-field="delivery_longitude"
                address-field="delivery_address"
                :default-lat="$sessionLat ?? -6.7924" :default-lng="$sessionLng ?? 39.2083" />
        </div>

        <div class="form-group">
            <label>Prescription (if required)</label>
            <input type="file" name="prescription" accept=".jpg,.jpeg,.png,.pdf"
                   style="padding:8px;border:1.5px solid #e5e7eb;border-radius:10px;width:100%;">
            <div style="font-size:12px;color:#6b7280;margin-top:4px;">JPG, PNG or PDF. Max 5MB.</div>
            @error('prescription') <div class="error-msg">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Notes</label>
            <textarea name="notes" rows="2" placeholder="Any special instructions...">{{ old('notes') }}</textarea>
        </div>

        <div style="display:flex;gap:10px;">
            <button type="submit" class="btn-primary">Submit request</button>
            <a href="{{ route('patient.medicine-requests.index') }}" class="btn-outline" style="text-decoration:none;">Cancel</a>
        </div>
    </form>
</div>

@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="{{ asset('js/afya-directions.js') }}"></script>
<script>
// ── Map ───────────────────────────────────────────────────────────────────────
const pharmMap = L.map('phm-map').setView([-6.7924, 39.2083], 12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank">OpenStreetMap</a>',
    maxZoom: 19,
}).addTo(pharmMap);
window.addEventListener('load', () => setTimeout(() => pharmMap.invalidateSize(), 300));

const phmMarkers = [];
let userLat = null, userLng = null;

AfyaDirs.configure(pharmMap, () => userLat, () => userLng);

function makePin(color, label) {
    return L.divIcon({
        className: '',
        html: `<div style="width:26px;height:26px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);background:${color};border:2px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,0.3);display:flex;align-items:center;justify-content:center;"><span style="transform:rotate(45deg);font-size:11px;font-weight:700;color:#fff;">${label}</span></div>`,
        iconSize:[26,26], iconAnchor:[13,26], popupAnchor:[0,-26],
    });
}
const iconPhm = makePin('#16a34a', 'P');
const iconOSM = makePin('#2563eb', 'M');

// ── Load pharmacies ───────────────────────────────────────────────────────────
function loadPharmacies(withOsm) {
    document.getElementById('phm-status').textContent = 'Loading nearby pharmacies...';

    const params = new URLSearchParams({ radius: document.getElementById('phm-radius').value });
    if (userLat !== null && userLng !== null) { params.set('lat', userLat); params.set('lng', userLng); }

    const dbP  = fetch('{{ route("patient.nearby.pharmacies") }}?' + params).then(r => r.json()).then(d => d.facilities || []).catch(() => []);
    const osmP = withOsm && userLat !== null ? loadPharmaciesOverpass() : Promise.resolve([]);

    Promise.all([dbP, osmP]).then(([db, osm]) => {
        const deduped = osm.filter(o => !db.some(d => haversine(o.latitude, o.longitude, d.latitude, d.longitude) < 0.1));
        renderPharmacies([...db, ...deduped]);
    });
}

async function loadPharmaciesOverpass() {
    if (userLat === null || userLng === null) return [];
    const radiusM = Math.round(parseFloat(document.getElementById('phm-radius').value) * 1000);
    const query   = `[out:json][timeout:12];\n(\n  node["amenity"="pharmacy"](around:${radiusM},${userLat},${userLng});\n  node["healthcare"="pharmacy"](around:${radiusM},${userLat},${userLng});\n);\nout body;`;
    const url     = 'https://overpass-api.de/api/interpreter?data=' + encodeURIComponent(query);
    try {
        const resp = await fetch(url); const data = await resp.json();
        return (data.elements || []).filter(e => e.tags?.name).map(e => ({
            id: 'osm-' + e.id, db_id: null, name: e.tags.name,
            type: 'pharmacy', address: buildOsmAddress(e.tags),
            phone: e.tags.phone || null,
            latitude: e.lat, longitude: e.lon,
            distance_km: Math.round(haversine(userLat,userLng,e.lat,e.lon)*10)/10,
            source: 'overpass', medicines: [],
        }));
    } catch { return []; }
}

function renderPharmacies(pharmacies) {
    phmMarkers.forEach(m => pharmMap.removeLayer(m)); phmMarkers.length = 0;
    const list = document.getElementById('phm-list');
    list.innerHTML = '';

    const r      = parseFloat(document.getElementById('phm-radius').value);
    const sorted = [...pharmacies]
        .filter(p => p.distance_km === null || p.distance_km <= r)
        .sort((a,b) => {
            if (a.distance_km===null&&b.distance_km===null) return 0;
            if (a.distance_km===null) return 1; if (b.distance_km===null) return -1;
            return a.distance_km-b.distance_km;
        });

    document.getElementById('phm-count').textContent = sorted.length ? `(${sorted.length})` : '';
    const status = document.getElementById('phm-status');

    if (!sorted.length) {
        status.textContent = userLat !== null
            ? `No pharmacies found within ${r} km. Try increasing the radius.`
            : 'Share your location to find nearby pharmacies.';
        list.innerHTML = `<div class="card" style="text-align:center;padding:20px;color:#6b7280;">No pharmacies found</div>`;
        return;
    }

    status.textContent = userLat !== null
        ? `${sorted.length} pharmacy${sorted.length!==1?'s':''} within ${r} km.`
        : `Showing ${sorted.length} pharmacy${sorted.length!==1?'s':''}.`;

    sorted.forEach(p => {
        if (!p.latitude || !p.longitude) return;

        const isDb   = p.source === 'registered';
        const marker = L.marker([parseFloat(p.latitude), parseFloat(p.longitude)], { icon: isDb ? iconPhm : iconOSM })
            .addTo(pharmMap)
            .bindPopup(`<b>${esc(p.name)}</b>${p.address ? '<br><small>' + esc(p.address) + '</small>' : ''}`);
        phmMarkers.push(marker);

        const card = document.createElement('div');
        card.className = 'phm-card';
        card.dataset.phmId = p.db_id || '';

        const srcBadge = isDb
            ? `<span class="source-badge-reg">AfyaConnect</span>`
            : `<span class="source-badge-osm">Map Result</span>`;

        const medList = p.medicines && p.medicines.length
            ? `<div style="font-size:12px;color:#6b7280;margin:5px 0;">${p.medicines.slice(0,3).map(m=>esc(m.name)).join(' · ')}${p.medicines.length>3?' +more':''}</div>`
            : '';

        const selectBtnClass = (isDb && p.db_id) ? '_sel-db-btn' : '_sel-osm-btn';

        card.innerHTML =
            `<div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px;margin-bottom:6px;">
                <div style="font-size:14.5px;font-weight:700;flex:1;">${esc(p.name)}</div>${srcBadge}</div>` +
            (p.address ? `<div style="font-size:12.5px;color:#6b7280;">${esc(p.address)}</div>` : '') +
            (p.distance_km !== null ? `<div style="font-size:13px;font-weight:600;color:#374151;margin-top:4px;">${p.distance_km} km away</div>` : '') +
            medList +
            `<div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:8px;">` +
            `<button class="btn-outline btn-sm ${selectBtnClass}">Order from here</button>` +
            `<button class="btn-outline btn-sm _dir-btn">Start Directions</button>` +
            (p.phone ? `<a class="btn-outline btn-sm" href="tel:${esc(p.phone)}">Call</a>` : '') +
            `</div>`;

        // Wire buttons after innerHTML — avoids double-quote escaping with pharmacy names
        const selDb  = card.querySelector('._sel-db-btn');
        if (selDb)  selDb.addEventListener('click',  e => { e.stopPropagation(); selectDbPharmacy(p.db_id, p.name, p.address || ''); });
        const selOsm = card.querySelector('._sel-osm-btn');
        if (selOsm) selOsm.addEventListener('click', e => { e.stopPropagation(); selectOsmPharmacy(p.name, p.latitude, p.longitude); });
        card.querySelector('._dir-btn').addEventListener('click', e => { e.stopPropagation(); AfyaDirs.go(p.latitude, p.longitude, p.name, e.currentTarget); });

        card.addEventListener('click', () => {
            pharmMap.setView([parseFloat(p.latitude), parseFloat(p.longitude)], 15);
            setTimeout(() => pharmMap.invalidateSize(), 100);
            marker.openPopup();
        });

        list.appendChild(card);
    });
}

// ── Pharmacy selection ────────────────────────────────────────────────────────
function selectDbPharmacy(id, name, address) {
    document.getElementById('pharmacy_id').value            = id;
    document.getElementById('external_provider_name').value = '';
    document.getElementById('external_latitude').value      = '';
    document.getElementById('external_longitude').value     = '';
    document.getElementById('phm_dropdown').value           = id;
    showSelectedPharmacy(name, address, 'AfyaConnect');
    scrollToForm();
}

function selectOsmPharmacy(name, lat, lng) {
    document.getElementById('pharmacy_id').value            = '';
    document.getElementById('external_provider_name').value = name;
    document.getElementById('external_provider_type').value = 'pharmacy';
    document.getElementById('external_latitude').value      = lat;
    document.getElementById('external_longitude').value     = lng;
    document.getElementById('phm_dropdown').value           = '';
    showSelectedPharmacy(name, null, 'Map Result');
    scrollToForm();
}

function selectFromDropdown(select) {
    const id  = select.value;
    if (!id) { clearPharmacySelection(); return; }
    const opt = select.options[select.selectedIndex];
    selectDbPharmacy(id, opt.dataset.name, opt.dataset.address || '');
}

function showSelectedPharmacy(name, address, source) {
    document.getElementById('selected-phm-name').textContent    = name;
    document.getElementById('selected-phm-address').textContent = address || '';
    document.getElementById('selected-phm-type').textContent    = source === 'AfyaConnect' ? 'AfyaConnect pharmacy' : 'Map result — not registered on AfyaConnect';
    document.getElementById('selected-phm-display').style.display = '';

    document.querySelectorAll('.phm-card').forEach(c => c.classList.remove('selected'));
}

function clearPharmacySelection() {
    document.getElementById('pharmacy_id').value            = '';
    document.getElementById('external_provider_name').value = '';
    document.getElementById('external_latitude').value      = '';
    document.getElementById('external_longitude').value     = '';
    document.getElementById('phm_dropdown').value           = '';
    document.getElementById('selected-phm-display').style.display = 'none';
    document.querySelectorAll('.phm-card').forEach(c => c.classList.remove('selected'));
}

function scrollToForm() {
    document.getElementById('request-form-section').scrollIntoView({ behavior:'smooth', block:'start' });
}

// ── Helpers ───────────────────────────────────────────────────────────────────
function haversine(lat1, lng1, lat2, lng2) {
    const R = 6371, dLat = (lat2-lat1)*Math.PI/180, dLng = (lng2-lng1)*Math.PI/180;
    const a = Math.sin(dLat/2)**2 + Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*Math.sin(dLng/2)**2;
    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
}
function buildOsmAddress(tags) {
    return [tags['addr:housenumber'],tags['addr:street'],tags['addr:suburb']||tags['addr:city']||tags['addr:town']].filter(Boolean).join(', ')||null;
}
function esc(s) { const d = document.createElement('div'); d.appendChild(document.createTextNode(s||'')); return d.innerHTML; }

// ── Init ──────────────────────────────────────────────────────────────────────
document.getElementById('phm-radius').addEventListener('input', function() {
    document.getElementById('phm-radius-label').textContent = this.value + ' km';
});
document.getElementById('phm-radius').addEventListener('change', () => loadPharmacies(true));

if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(pos => {
        userLat = pos.coords.latitude; userLng = pos.coords.longitude;
        pharmMap.setView([userLat, userLng], 13);
        setTimeout(() => pharmMap.invalidateSize(), 200);
        loadPharmacies(true);
    }, () => loadPharmacies(false));
} else {
    loadPharmacies(false);
}

// Restore selection if old values present (validation error return)
@if (old('pharmacy_id'))
    document.getElementById('pharmacy_id').value   = '{{ old('pharmacy_id') }}';
    document.getElementById('phm_dropdown').value  = '{{ old('pharmacy_id') }}';
@elseif (old('external_provider_name'))
    showSelectedPharmacy('{{ addslashes(old('external_provider_name')) }}', null, 'Map Result');
@endif

// ── Medicine catalog picker ───────────────────────────────────────────────────
function onMedicineSelect(select) {
    const val  = select.value;
    const opt  = select.options[select.selectedIndex];
    const mId  = document.getElementById('medicine_id');
    const mName = document.getElementById('medicine_name_input');
    const display = document.getElementById('catalog-price-display');
    const priceText = document.getElementById('catalog-price-text');

    if (!val) {
        mId.value = '';
        mName.value = '';
        mName.readOnly = false;
        if (display) display.style.display = 'none';
        return;
    }

    mId.value  = val;
    mName.value = opt.dataset.name;
    mName.readOnly = true;
    updateCatalogPrice();
}

function updateCatalogPrice() {
    const catalog = document.getElementById('medicine_catalog');
    if (!catalog) return;
    const opt = catalog.options[catalog.selectedIndex];
    const display = document.getElementById('catalog-price-display');
    const priceText = document.getElementById('catalog-price-text');
    if (!display || !priceText) return;

    if (!catalog.value || !opt.dataset.price || parseFloat(opt.dataset.price) <= 0) {
        display.style.display = 'none';
        return;
    }

    const price = parseFloat(opt.dataset.price);
    const qty   = parseInt(document.getElementById('quantity_input').value, 10) || 1;
    const total = price * qty;

    priceText.textContent = `Unit price: TZS ${price.toLocaleString()} × ${qty} = TZS ${total.toLocaleString()}`;
    display.style.display = '';
}

// Restore catalog selection on validation error
@if (old('medicine_id'))
    (function() {
        const cat = document.getElementById('medicine_catalog');
        if (cat) { cat.value = '{{ old('medicine_id') }}'; onMedicineSelect(cat); }
    })();
@endif
</script>
@endsection
