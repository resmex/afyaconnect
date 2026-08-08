/* Google Maps directions integration for AfyaConnect. */
(function (w) {
    'use strict';
    let map = null, latFn = null, lngFn = null, renderer = null, activeButton = null;
    function configure(mapInstance, getLat, getLng) { map = mapInstance; latFn = getLat; lngFn = getLng; }
    function clear() {
        if (renderer) renderer.setMap(null);
        renderer = null;
        if (activeButton) { activeButton.disabled = false; activeButton.textContent = 'Start directions'; }
        activeButton = null;
    }
    function go(destLat, destLng, name, button) {
        const destination = { lat: Number(destLat), lng: Number(destLng) };
        const lat = latFn && Number(latFn()), lng = lngFn && Number(lngFn());
        if (!map || !map._map || !Number.isFinite(lat) || !Number.isFinite(lng)) return;
        if (button) { activeButton = button; button.disabled = true; button.textContent = 'Loading route...'; }
        renderer && renderer.setMap(null);
        // Keep AfyaConnect's own selected marker visible; Google A/B markers add clutter.
        renderer = new google.maps.DirectionsRenderer({ map: map._map, suppressMarkers: true, preserveViewport: false });
        new google.maps.DirectionsService().route({ origin: { lat, lng }, destination, travelMode: google.maps.TravelMode.DRIVING }, (result, status) => {
            if (button) { button.disabled = false; button.textContent = 'Start directions'; }
            if (status === 'OK') renderer.setDirections(result);
            else if (button) button.textContent = 'Route unavailable';
        });
    }
    w.AfyaDirs = { configure, go, clear };
    w.startDirections = (lat, lng, name, cardId) => go(lat, lng, name, cardId ? document.getElementById(cardId) : null);
})(window);
