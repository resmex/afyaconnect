@extends('layouts.patient')
@section('title', 'Request Service — AfyaConnect')

@section('extra-styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
    #svc-providers-map { width:100%; height:220px; background:#f3f4f6; }
    .svc-provider-card { border-radius:10px; border:1px solid #e5e7eb; padding:12px; margin-bottom:8px; cursor:pointer; background:#fff; }
    .svc-provider-card:hover { border-color:#16a34a; }
</style>
@endsection

@section('content')

<div class="page-header">
    <h1>Request a service</h1>
    <p>A nurse, doctor, or therapist will come to the service location.</p>
</div>

<div style="max-width:680px;">
    <div class="card">
        <x-validation-errors />
        <x-alerts />

        <form method="POST" action="{{ route('patient.service-requests.store') }}">
            @csrf

            <div class="form-group">
                <label>Service type <span style="color:#dc2626;">*</span></label>
                <select name="service_type" required class="{{ $errors->has('service_type') ? 'is-invalid' : '' }}">
                    <option value="">Select service...</option>
                    @foreach ([
                        'nurse'                 => 'Home Nurse',
                        'doctor'                => 'Home Doctor Visit',
                        'therapist'             => 'Therapist',
                        'physiotherapist'       => 'Physiotherapist',
                        'lab_sample_collection' => 'Lab Sample Collection',
                        'medicine_delivery'     => 'Medicine Delivery',
                        'emergency_support'     => 'Emergency Support',
                    ] as $val => $label)
                        <option value="{{ $val }}" {{ old('service_type') === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('service_type') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Who is this for? <span style="color:#dc2626;">*</span></label>
                <div style="display:flex; gap:16px;">
                    <label style="display:flex; align-items:center; gap:6px; font-weight:400; cursor:pointer;">
                        <input type="radio" name="request_for" value="self" {{ old('request_for', 'self') === 'self' ? 'checked' : '' }} onchange="toggleForOther(false)">
                        Myself
                    </label>
                    <label style="display:flex; align-items:center; gap:6px; font-weight:400; cursor:pointer;">
                        <input type="radio" name="request_for" value="other" {{ old('request_for') === 'other' ? 'checked' : '' }} onchange="toggleForOther(true)">
                        Someone else
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label>Client name <span style="color:#dc2626;">*</span></label>
                <input type="text" name="client_name" value="{{ old('client_name', auth()->user()->name) }}" required>
                @error('client_name') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div id="for-other-fields" style="{{ old('request_for') === 'other' ? '' : 'display:none;' }}">
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                    <div class="form-group">
                        <label>Client phone</label>
                        <input type="tel" name="client_phone" value="{{ old('client_phone') }}" placeholder="+255 7XX XXX XXX">
                    </div>
                    <div class="form-group">
                        <label>Relationship to you</label>
                        <select name="relationship">
                            <option value="">— Select —</option>
                            @foreach (['parent','child','sibling','spouse','friend','other'] as $rel)
                                <option value="{{ $rel }}" {{ old('relationship') === $rel ? 'selected' : '' }}>{{ ucfirst($rel) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <hr style="border:none; border-top:1px solid #e5e7eb; margin:16px 0;">
            <p style="font-size:13.5px; font-weight:600; margin-bottom:12px;">Service location — provider will go here</p>

            @if ($savedAddresses->count())
                <div class="form-group">
                    <label>Use saved address</label>
                    <select id="saved-addr-pick" onchange="fillFromSaved(this)">
                        <option value="">— Pick a saved address —</option>
                        @foreach ($savedAddresses as $addr)
                            <option value="{{ $addr->latitude }},{{ $addr->longitude }},{{ addslashes($addr->formatted_address) }}">
                                {{ $addr->label }} — {{ Str::limit($addr->formatted_address, 40) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="form-group">
                <label>Service address <span style="color:#dc2626;">*</span></label>
                <input type="text" name="service_address" id="service_address" value="{{ old('service_address') }}" placeholder="Full address where provider should go" required>
                @error('service_address') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <input type="hidden" name="service_latitude"  id="service_latitude"  value="{{ old('service_latitude', $sessionLat) }}">
            <input type="hidden" name="service_longitude" id="service_longitude" value="{{ old('service_longitude', $sessionLng) }}">

            <div class="form-group">
                <label>Pick location on map <span style="color:#dc2626;">*</span></label>
                <x-map-location-picker lat-field="service_latitude" lng-field="service_longitude" address-field="service_address"
                    :default-lat="$sessionLat ?? -6.7924" :default-lng="$sessionLng ?? 39.2083" />
                @error('service_latitude')  <div class="error-msg">{{ $message }}</div> @enderror
                @error('service_longitude') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            {{-- Nearby providers (Overpass, informational) --}}
            <div style="margin-bottom:18px;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                    <p id="providers-heading" style="font-size:13.5px; font-weight:600; margin:0;">Nearby providers</p>
                    <button type="button" onclick="refreshProviders()" class="btn-outline"
                            style="font-size:12.5px; padding:6px 14px;">
                        Find providers
                    </button>
                </div>
                <p id="providers-hint" style="font-size:13px; color:#6b7280; margin-bottom:8px;">
                    Pin your service location above, then click <strong>Find providers</strong> to see what is available nearby.
                </p>
                <div id="providers-map-wrap" style="display:none; border-radius:12px; overflow:hidden; border:1px solid #e5e7eb; margin-bottom:10px;">
                    <div id="svc-providers-map"></div>
                </div>
                <div id="providers-list"></div>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                <div class="form-group">
                    <label>Preferred date</label>
                    <input type="date" name="preferred_date" value="{{ old('preferred_date') }}" min="{{ date('Y-m-d') }}">
                </div>
                <div class="form-group">
                    <label>Preferred time</label>
                    <input type="time" name="preferred_time" value="{{ old('preferred_time') }}">
                </div>
            </div>

            <div class="form-group">
                <label>Additional notes</label>
                <textarea name="notes" rows="3" placeholder="Any special instructions for the provider...">{{ old('notes') }}</textarea>
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn-primary">Submit request</button>
                <a href="{{ route('patient.service-requests.index') }}" class="btn-outline" style="text-decoration:none;">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="{{ asset('js/afya-directions.js') }}"></script>
<script>
// ── Existing helpers ──────────────────────────────────────────────────────────
function toggleForOther(show) {
    document.getElementById('for-other-fields').style.display = show ? '' : 'none';
}

function fillFromSaved(select) {
    const val = select.value;
    if (!val) return;
    const [lat, lng, ...addrParts] = val.split(',');
    document.getElementById('service_latitude').value  = lat;
    document.getElementById('service_longitude').value = lng;
    document.getElementById('service_address').value   = addrParts.join(',');
}

// ── Nearby providers map ──────────────────────────────────────────────────────
let providersMap      = null;
let pageUserLat       = null;
let pageUserLng       = null;
const providerMarkers = [];

// Silently get GPS for directions start point
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(pos => {
        pageUserLat = pos.coords.latitude;
        pageUserLng = pos.coords.longitude;
    });
}

// Overpass tag sets by service type
const svcTags = {
    nurse:                 { amenity: 'clinic|hospital',         healthcare: 'home_care|nurse|clinic|hospital' },
    doctor:                { amenity: 'doctors|clinic|hospital', healthcare: 'doctor|clinic|hospital' },
    therapist:             { amenity: 'clinic',                  healthcare: 'physiotherapist|therapy|clinic' },
    physiotherapist:       { amenity: 'clinic',                  healthcare: 'physiotherapist|therapy|clinic' },
    lab_sample_collection: { amenity: 'clinic|hospital',         healthcare: 'laboratory|sample_collection|clinic' },
    medicine_delivery:     { amenity: 'pharmacy',                healthcare: 'pharmacy' },
    emergency_support:     { amenity: 'hospital',                healthcare: 'hospital' },
};

function initProvidersMap(lat, lng) {
    if (!providersMap) {
        providersMap = L.map('svc-providers-map').setView([lat, lng], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank">OpenStreetMap</a>',
            maxZoom: 19,
        }).addTo(providersMap);
        AfyaDirs.configure(providersMap, () => pageUserLat, () => pageUserLng);
    } else {
        providersMap.setView([lat, lng], 13);
    }
    setTimeout(() => providersMap.invalidateSize(), 200);
}

async function refreshProviders() {
    const lat  = parseFloat(document.getElementById('service_latitude').value);
    const lng  = parseFloat(document.getElementById('service_longitude').value);
    const type = document.querySelector('select[name="service_type"]').value;
    const hint = document.getElementById('providers-hint');

    if (!lat || !lng) {
        hint.textContent = 'Pin your service location on the map first, then click "Find providers".';
        return;
    }
    if (!type) {
        hint.textContent = 'Select a service type first.';
        return;
    }

    hint.textContent = 'Searching nearby...';
    document.getElementById('providers-map-wrap').style.display = '';
    initProvidersMap(lat, lng);

    const label = document.querySelector(`select[name="service_type"] option[value="${type}"]`)?.textContent?.trim() || type;
    document.getElementById('providers-heading').textContent = `Nearby providers — ${label}`;

    const results = await fetchOverpassProviders(lat, lng, type);
    renderProviders(results, lat, lng);
}

async function fetchOverpassProviders(lat, lng, type) {
    const tags    = svcTags[type] || { amenity: 'clinic|hospital', healthcare: 'clinic|hospital' };
    const radiusM = 5000;
    const query   = `[out:json][timeout:12];\n(\n  node["amenity"~"^(${tags.amenity})$"](around:${radiusM},${lat},${lng});\n  node["healthcare"~"^(${tags.healthcare})$"](around:${radiusM},${lat},${lng});\n);\nout body;`;
    const url     = 'https://overpass-api.de/api/interpreter?data=' + encodeURIComponent(query);

    try {
        const resp = await fetch(url);
        const data = await resp.json();
        return (data.elements || [])
            .filter(e => e.tags?.name)
            .map(e => ({
                name:    e.tags.name,
                address: buildAddr(e.tags),
                phone:   e.tags.phone || e.tags['contact:phone'] || null,
                lat: e.lat, lng: e.lon,
                dist: haversineKm(lat, lng, e.lat, e.lon),
            }))
            .sort((a, b) => a.dist - b.dist)
            .slice(0, 8);
    } catch { return []; }
}

function renderProviders(providers, fromLat, fromLng) {
    providerMarkers.forEach(m => providersMap.removeLayer(m));
    providerMarkers.length = 0;
    document.getElementById('providers-list').innerHTML = '';

    const hint = document.getElementById('providers-hint');

    if (!providers.length) {
        hint.textContent = 'No providers found within 5 km via OpenStreetMap. Your request will still be matched with the nearest available provider on AfyaConnect.';
        return;
    }

    hint.textContent = `${providers.length} provider${providers.length !== 1 ? 's' : ''} found nearby (from OpenStreetMap). Your request will be matched with the best available provider.`;

    const bounds = [];
    providers.forEach(p => {
        const marker = L.marker([p.lat, p.lng])
            .addTo(providersMap)
            .bindPopup(`<b>${esc(p.name)}</b>${p.address ? '<br><small>' + esc(p.address) + '</small>' : ''}`);
        providerMarkers.push(marker);
        bounds.push([p.lat, p.lng]);

        const card = document.createElement('div');
        card.className = 'svc-provider-card';
        card.innerHTML =
            `<div style="font-size:14px;font-weight:600;">${esc(p.name)}</div>` +
            (p.address ? `<div style="font-size:12.5px;color:#6b7280;">${esc(p.address)}</div>` : '') +
            `<div style="font-size:12.5px;color:#374151;margin-top:2px;">${p.dist.toFixed(1)} km away</div>` +
            (p.phone ? `<div style="margin-top:4px;"><a href="tel:${esc(p.phone)}" style="font-size:12px;color:#16a34a;">${esc(p.phone)}</a></div>` : '');

        const dirBtn = document.createElement('button');
        dirBtn.className = 'btn-outline';
        dirBtn.textContent = 'Start Directions';
        dirBtn.style.cssText = 'font-size:12.5px;padding:6px 12px;margin-top:8px;';
        dirBtn.addEventListener('click', e => { e.stopPropagation(); AfyaDirs.go(p.lat, p.lng, p.name, dirBtn); });
        card.appendChild(dirBtn);

        card.addEventListener('click', () => {
            providersMap.setView([p.lat, p.lng], 16);
            setTimeout(() => providersMap.invalidateSize(), 100);
            marker.openPopup();
        });
        document.getElementById('providers-list').appendChild(card);
    });

    if (bounds.length > 1) providersMap.fitBounds([[fromLat, fromLng], ...bounds], { padding: [20, 20] });
    else providersMap.setView([providers[0].lat, providers[0].lng], 15);
}

// ── Helpers ───────────────────────────────────────────────────────────────────
function haversineKm(lat1, lng1, lat2, lng2) {
    const R = 6371, dLat = (lat2-lat1)*Math.PI/180, dLng = (lng2-lng1)*Math.PI/180;
    const a = Math.sin(dLat/2)**2 + Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*Math.sin(dLng/2)**2;
    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
}
function buildAddr(t) {
    return [t['addr:housenumber'], t['addr:street'], t['addr:suburb'] || t['addr:city'] || t['addr:town']].filter(Boolean).join(', ') || null;
}
function esc(s) { const d = document.createElement('div'); d.appendChild(document.createTextNode(s || '')); return d.innerHTML; }

// Auto-refresh when service type changes (if location already set)
document.querySelector('select[name="service_type"]').addEventListener('change', () => {
    const lat = document.getElementById('service_latitude').value;
    const lng = document.getElementById('service_longitude').value;
    if (lat && lng) refreshProviders();
});
</script>
@endsection
