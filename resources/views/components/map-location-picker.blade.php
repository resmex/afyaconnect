@props([
    'latField' => 'latitude', 'lngField' => 'longitude',
    'addressField' => 'formatted_address', 'defaultLat' => -6.7924,
    'defaultLng' => 39.2083, 'autoDetect' => true, 'height' => '300px',
])
@php($mapId = 'lp_' . preg_replace('/[^a-z0-9]/', '_', strtolower($latField)))

@once
<style>
.lp-wrap{border:1.5px solid #e5e7eb;border-radius:14px;overflow:hidden;background:#fff}.lp-searchrow{padding:10px 12px;border-bottom:1px solid #f3f4f6;display:flex;gap:8px;align-items:center}.lp-searchrow input{flex:1;border:1.5px solid #e5e7eb;border-radius:9px;padding:8px 12px;font-size:13.5px;min-width:0}.lp-searchrow input:focus{border-color:#18a258;outline:none}.lp-btn-gps{background:#fff;border:1.5px solid #e5e7eb;border-radius:9px;padding:8px 11px;cursor:pointer}.lp-status{padding:7px 14px;font-size:12.5px;background:#fafafa;display:none}.lp-addr{padding:10px 14px;border-top:1px solid #f3f4f6;font-size:13px;background:#f9fafb;display:none}.lp-addr-label{font-size:11px;font-weight:600;letter-spacing:.06em;color:#9ca3af;text-transform:uppercase;display:block;margin-bottom:3px}.lp-addr-text{color:#374151;font-weight:500}.pac-container{z-index:100000!important;font-family:inherit}
</style>
@endonce

<div class="lp-wrap">
    <div class="lp-searchrow">
        <input type="text" id="{{ $mapId }}_search" placeholder="Search a place or address..." autocomplete="off">
        <button type="button" class="lp-btn-gps" id="{{ $mapId }}_gps" title="Use my current location">Use my location</button>
    </div>
    <div class="lp-status" id="{{ $mapId }}_status"></div>
    <div id="{{ $mapId }}" style="height:{{ $height }}"></div>
    <div class="lp-addr" id="{{ $mapId }}_addr"><span class="lp-addr-label">Selected location</span><span class="lp-addr-text" id="{{ $mapId }}_addrtext"></span></div>
</div>

@include('partials.google-maps')
<script>
(function () {
    if (!window.google?.maps) return;
    const id = @json($mapId), latInput = document.getElementById(@json($latField));
    const lngInput = document.getElementById(@json($lngField)), addressInput = document.getElementById(@json($addressField));
    const search = document.getElementById(id + '_search'), status = document.getElementById(id + '_status');
    const initial = latInput?.value && lngInput?.value
        ? {lat: Number(latInput.value), lng: Number(lngInput.value)}
        : {lat: Number(@json($defaultLat)), lng: Number(@json($defaultLng))};
    const map = new google.maps.Map(document.getElementById(id), {center: initial, zoom: latInput?.value ? 16 : 12, mapTypeControl: false, streetViewControl: false});
    const marker = new google.maps.Marker({map, position: initial, draggable: true});
    const geocoder = new google.maps.Geocoder();
    const autocomplete = new google.maps.places.Autocomplete(search, {fields: ['formatted_address','geometry','name'], componentRestrictions: {country: 'tz'}});
    autocomplete.bindTo('bounds', map);

    function message(text, error) { status.textContent = text; status.style.color = error ? '#dc2626' : '#6b7280'; status.style.display = text ? 'block' : 'none'; }
    function select(position, address, zoom = 17) {
        const lat = typeof position.lat === 'function' ? position.lat() : position.lat;
        const lng = typeof position.lng === 'function' ? position.lng() : position.lng;
        marker.setPosition({lat, lng}); map.setCenter({lat, lng}); map.setZoom(zoom);
        if (latInput) { latInput.value = lat.toFixed(7); latInput.dispatchEvent(new Event('change', {bubbles:true})); }
        if (lngInput) { lngInput.value = lng.toFixed(7); lngInput.dispatchEvent(new Event('change', {bubbles:true})); }
        if (address) {
            if (addressInput) addressInput.value = address;
            document.getElementById(id + '_addrtext').textContent = address;
            document.getElementById(id + '_addr').style.display = 'block'; search.value = address;
        }
        message('');
    }
    function reverse(position) {
        message('Finding address...');
        geocoder.geocode({location: position}, (results, code) => code === 'OK' && results[0] ? select(position, results[0].formatted_address) : select(position, `${position.lat.toFixed(6)}, ${position.lng.toFixed(6)}`));
    }
    autocomplete.addListener('place_changed', () => {
        const place = autocomplete.getPlace();
        if (!place.geometry?.location) return message('Choose one of the Google place suggestions.', true);
        select(place.geometry.location, place.formatted_address || place.name);
    });
    map.addListener('click', e => reverse({lat:e.latLng.lat(), lng:e.latLng.lng()}));
    marker.addListener('dragend', e => reverse({lat:e.latLng.lat(), lng:e.latLng.lng()}));
    document.getElementById(id + '_gps').addEventListener('click', () => {
        if (!navigator.geolocation) return message('Location is not supported by this browser.', true);
        message('Getting your location...');
        navigator.geolocation.getCurrentPosition(p => reverse({lat:p.coords.latitude,lng:p.coords.longitude}), () => message('Could not access your location.', true), {enableHighAccuracy:true,timeout:12000});
    });
    if (latInput?.value && addressInput?.value) select(initial, addressInput.value, 16);
    else if (@json((bool) $autoDetect) && navigator.geolocation) navigator.geolocation.getCurrentPosition(p => reverse({lat:p.coords.latitude,lng:p.coords.longitude}), () => {}, {timeout:7000});
})();
</script>
