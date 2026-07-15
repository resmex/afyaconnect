{{--
    Location Picker Component — Leaflet + OpenStreetMap + Nominatim
    Usage:
      <x-map-location-picker
          lat-field="service_latitude"
          lng-field="service_longitude"
          address-field="service_address"
          :default-lat="-6.7924"
          :default-lng="39.2083"
          :auto-detect="true"
          height="300px"
      />
--}}
@props([
    'latField'     => 'latitude',
    'lngField'     => 'longitude',
    'addressField' => 'formatted_address',
    'defaultLat'   => -6.7924,
    'defaultLng'   => 39.2083,
    'autoDetect'   => true,
    'height'       => '300px',
])

@php $mapId = 'lp_' . preg_replace('/[^a-z0-9]/', '_', strtolower($latField)); @endphp

@once
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
.lp-wrap { border: 1.5px solid #e5e7eb; border-radius: 14px; overflow: hidden; background: #fff; }
.lp-searchrow { padding: 10px 12px; border-bottom: 1px solid #f3f4f6; display: flex; gap: 8px; align-items: center; }
.lp-searchrow input { flex: 1; border: 1.5px solid #e5e7eb; border-radius: 9px; padding: 8px 12px; font-size: 13.5px; font-family: inherit; outline: none; min-width: 0; transition: border-color 0.15s; }
.lp-searchrow input:focus { border-color: #18a258; }
.lp-btn-search { background: #18a258; color: #fff; border: none; border-radius: 9px; padding: 8px 16px; font-family: inherit; font-size: 13px; font-weight: 600; cursor: pointer; white-space: nowrap; flex-shrink: 0; }
.lp-btn-gps { background: #fff; border: 1.5px solid #e5e7eb; border-radius: 9px; padding: 7px 10px; cursor: pointer; display: flex; align-items: center; flex-shrink: 0; transition: border-color 0.15s; }
.lp-btn-gps:hover { border-color: #18a258; }
.lp-results { display: none; border-bottom: 1px solid #f3f4f6; max-height: 180px; overflow-y: auto; }
.lp-result-item { display: block; width: 100%; text-align: left; padding: 9px 14px; border: none; border-bottom: 1px solid #f3f4f6; background: #fff; cursor: pointer; font-size: 13px; font-family: inherit; color: #374151; }
.lp-result-item:last-child { border-bottom: none; }
.lp-result-item:hover { background: #f9fafb; }
.lp-status { padding: 7px 14px; font-size: 12.5px; background: #fafafa; border-bottom: 1px solid #f3f4f6; display: none; }
.lp-addr { padding: 10px 14px; border-top: 1px solid #f3f4f6; font-size: 13px; background: #f9fafb; display: none; }
.lp-addr-label { font-size: 11px; font-weight: 600; letter-spacing: 0.06em; color: #9ca3af; text-transform: uppercase; display: block; margin-bottom: 3px; }
.lp-addr-text { color: #374151; font-weight: 500; line-height: 1.4; }
</style>
@endonce

<div class="lp-wrap">

    {{-- Search bar --}}
    <div class="lp-searchrow">
        <input
            type="text"
            id="{{ $mapId }}_search"
            placeholder="Search location (e.g. Kariakoo, Dodoma, Buguruni)..."
            autocomplete="off"
            onkeydown="if(event.key==='Enter'){event.preventDefault();{{ $mapId }}_doSearch();}"
        >
        <button type="button" class="lp-btn-search" onclick="{{ $mapId }}_doSearch()">Search</button>
        <button type="button" class="lp-btn-gps" onclick="{{ $mapId }}_useGPS()" title="Use my current location">
            <svg viewBox="0 0 24 24" fill="none" stroke="#374151" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px;">
                <circle cx="12" cy="12" r="3"/>
                <path d="M12 2v3M12 19v3M2 12h3M19 12h3"/>
            </svg>
        </button>
    </div>

    {{-- Search results --}}
    <div class="lp-results" id="{{ $mapId }}_results"></div>

    {{-- Status message --}}
    <div class="lp-status" id="{{ $mapId }}_status"></div>

    {{-- Map --}}
    <div id="{{ $mapId }}" style="height:{{ $height }};"></div>

    {{-- Address card --}}
    <div class="lp-addr" id="{{ $mapId }}_addr">
        <span class="lp-addr-label">Selected location</span>
        <span class="lp-addr-text" id="{{ $mapId }}_addrtext"></span>
    </div>

</div>

@once
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endonce

<script>
(function () {
    const MAPID = '{{ $mapId }}';
    const DEF   = { lat: {{ $defaultLat }}, lng: {{ $defaultLng }} };

    const latInput  = document.getElementById('{{ $latField }}');
    const lngInput  = document.getElementById('{{ $lngField }}');
    const addrInput = document.getElementById('{{ $addressField }}');

    const hasInit = !!(latInput?.value && lngInput?.value);
    const initLat = hasInit ? parseFloat(latInput.value) : DEF.lat;
    const initLng = hasInit ? parseFloat(lngInput.value) : DEF.lng;

    // Build map
    const map = L.map(MAPID, { zoomControl: true }).setView([initLat, initLng], hasInit ? 15 : 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank">OpenStreetMap</a> contributors',
        maxZoom: 19,
    }).addTo(map);

    // Draggable marker
    const marker = L.marker([initLat, initLng], { draggable: true }).addTo(map);

    if (hasInit && addrInput?.value) showAddr(addrInput.value);

    // Marker drag
    marker.on('dragend', function () {
        const ll = marker.getLatLng();
        setCoords(ll.lat, ll.lng);
        reverseGeocode(ll.lat, ll.lng);
    });

    // Click map
    map.on('click', function (e) {
        marker.setLatLng(e.latlng);
        setCoords(e.latlng.lat, e.latlng.lng);
        reverseGeocode(e.latlng.lat, e.latlng.lng);
    });

    // GPS button
    window[MAPID + '_useGPS'] = function () {
        if (!navigator.geolocation) { showStatus('Geolocation is not supported by your browser.', true); return; }
        showStatus('Detecting your location...');
        navigator.geolocation.getCurrentPosition(
            function (pos) {
                hideStatus();
                placeAt(pos.coords.latitude, pos.coords.longitude, 16);
            },
            function (err) {
                const msg = err.code === 1
                    ? 'Location access was denied. Please search for your location or pin it on the map.'
                    : 'Could not detect your location. Please search or pin it on the map.';
                showStatus(msg, true);
            }
        );
    };

    @if ($autoDetect)
    // Auto-detect GPS on page load (only when no value pre-filled)
    if (!hasInit && navigator.geolocation) {
        showStatus('Detecting your location...');
        navigator.geolocation.getCurrentPosition(
            function (pos) {
                hideStatus();
                placeAt(pos.coords.latitude, pos.coords.longitude, 16);
            },
            function () {
                showStatus('Location access not granted. Search for your address or pin it on the map.', false);
            }
        );
    }
    @endif

    // Nominatim search
    window[MAPID + '_doSearch'] = function () {
        const q = document.getElementById(MAPID + '_search').value.trim();
        if (!q) return;
        closeResults();
        showStatus('Searching...');
        fetch('https://nominatim.openstreetmap.org/search?format=json&limit=6&countrycodes=tz&addressdetails=0&q='
            + encodeURIComponent(q), { headers: { 'Accept-Language': 'en' } })
        .then(function (r) { return r.json(); })
        .then(function (results) {
            hideStatus();
            if (!results.length) { showStatus('No results found for "' + q + '". Try a different search.', true); return; }
            renderResults(results);
        })
        .catch(function () { showStatus('Search failed. Please check your connection and try again.', true); });
    };

    function renderResults(results) {
        const box = document.getElementById(MAPID + '_results');
        box.innerHTML = '';
        results.forEach(function (r) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'lp-result-item';
            btn.textContent = r.display_name;
            btn.onclick = function () {
                const lat = parseFloat(r.lat);
                const lng = parseFloat(r.lon);
                placeAt(lat, lng, 16);
                showAddr(r.display_name);
                if (addrInput) addrInput.value = r.display_name;
                closeResults();
                document.getElementById(MAPID + '_search').value = '';
            };
            box.appendChild(btn);
        });
        box.style.display = 'block';
    }

    // Reverse geocode with debounce
    let revTimer = null;
    function reverseGeocode(lat, lng) {
        clearTimeout(revTimer);
        showStatus('Getting address...');
        revTimer = setTimeout(function () {
            fetch('https://nominatim.openstreetmap.org/reverse?format=json&zoom=17&lat='
                + lat + '&lon=' + lng, { headers: { 'Accept-Language': 'en' } })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                hideStatus();
                const addr = data.display_name || coordLabel(lat, lng);
                showAddr(addr);
                if (addrInput) addrInput.value = addr;
            })
            .catch(function () {
                hideStatus();
                const fb = coordLabel(lat, lng);
                showAddr(fb);
                if (addrInput) addrInput.value = fb;
            });
        }, 600);
    }

    // Helpers
    function placeAt(lat, lng, zoom) {
        map.setView([lat, lng], zoom || 15);
        marker.setLatLng([lat, lng]);
        setCoords(lat, lng);
        reverseGeocode(lat, lng);
    }

    function setCoords(lat, lng) {
        if (latInput)  latInput.value  = lat.toFixed(7);
        if (lngInput)  lngInput.value  = lng.toFixed(7);
    }

    function showAddr(addr) {
        const card = document.getElementById(MAPID + '_addr');
        const text = document.getElementById(MAPID + '_addrtext');
        if (card && text) { text.textContent = addr; card.style.display = 'block'; }
    }

    function showStatus(msg, isErr) {
        const el = document.getElementById(MAPID + '_status');
        if (!el) return;
        el.textContent = msg;
        el.style.color = isErr ? '#dc2626' : '#6b7280';
        el.style.display = 'block';
    }

    function hideStatus() {
        const el = document.getElementById(MAPID + '_status');
        if (el) el.style.display = 'none';
    }

    function closeResults() {
        const box = document.getElementById(MAPID + '_results');
        if (box) { box.style.display = 'none'; box.innerHTML = ''; }
    }

    function coordLabel(lat, lng) {
        return lat.toFixed(5) + ', ' + lng.toFixed(5);
    }

    // Close results on outside click
    document.addEventListener('click', function (e) {
        const box = document.getElementById(MAPID + '_results');
        const row = document.querySelector('#' + MAPID + '_search')?.closest('.lp-searchrow');
        if (box && row && !row.contains(e.target) && !box.contains(e.target)) closeResults();
    });

    // Fix Leaflet size after layout renders
    setTimeout(function () { map.invalidateSize(); }, 250);

})();
</script>
