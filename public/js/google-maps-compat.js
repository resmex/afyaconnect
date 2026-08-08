/* Google Maps compatibility helpers for legacy AfyaConnect map screens. */
(function (w) {
    'use strict';
    if (!w.google || !google.maps) return;

    function latLng(value) {
        if (Array.isArray(value)) return { lat: Number(value[0]), lng: Number(value[1]) };
        return { lat: Number(typeof value.lat === 'function' ? value.lat() : value.lat), lng: Number(typeof value.lng === 'function' ? value.lng() : value.lng) };
    }

    function CompatMap(id, options) {
        this._map = new google.maps.Map(document.getElementById(id), Object.assign({ center: { lat: -6.7924, lng: 39.2083 }, zoom: 12, mapTypeControl: false }, options || {}));
    }
    CompatMap.prototype.setView = function (center, zoom) { this._map.setCenter(latLng(center)); if (zoom != null) this._map.setZoom(zoom); return this; };
    CompatMap.prototype.panTo = function (center) { this._map.panTo(latLng(center)); return this; };
    CompatMap.prototype.setZoom = function (zoom) { this._map.setZoom(zoom); return this; };
    CompatMap.prototype.invalidateSize = function () { google.maps.event.trigger(this._map, 'resize'); return this; };
    CompatMap.prototype.fitBounds = function (bounds) { this._map.fitBounds(bounds._bounds || bounds); return this; };
    CompatMap.prototype.removeLayer = function (layer) { if (layer && layer.remove) layer.remove(); return this; };
    CompatMap.prototype.on = function (event, fn) { this._map.addListener(event === 'click' ? 'click' : event, function (e) { fn({ latlng: e.latLng, originalEvent: e }); }); return this; };

    function Marker(position, options) { this._position = latLng(position); this._options = options || {}; this._marker = null; this._info = null; }
    Marker.prototype.addTo = function (map) { this._map = map; this._marker = new google.maps.Marker({ map: map._map, position: this._position, draggable: !!this._options.draggable, title: this._options.title || '' }); return this; };
    Marker.prototype.bindPopup = function (html) { this._info = new google.maps.InfoWindow({ content: html }); if (this._marker) this._marker.addListener('click', () => this._info.open({ map: this._map._map, anchor: this._marker })); return this; };
    Marker.prototype.openPopup = function () { if (this._info && this._marker) this._info.open({ map: this._map._map, anchor: this._marker }); return this; };
    Marker.prototype.setLatLng = function (position) { this._position = latLng(position); if (this._marker) this._marker.setPosition(this._position); return this; };
    Marker.prototype.getLatLng = function () { const p = this._marker ? this._marker.getPosition() : this._position; return { lat: typeof p.lat === 'function' ? p.lat() : p.lat, lng: typeof p.lng === 'function' ? p.lng() : p.lng }; };
    Marker.prototype.on = function (event, fn) { if (this._marker) this._marker.addListener(event === 'dragend' ? 'dragend' : event, () => fn({ target: this, latlng: this.getLatLng() })); return this; };
    Marker.prototype.remove = function () { if (this._marker) this._marker.setMap(null); };

    function LayerGroup() { this._layers = []; }
    LayerGroup.prototype.addTo = function (map) { this._map = map; return this; };
    LayerGroup.prototype.addLayer = function (layer) { this._layers.push(layer); if (this._map && layer.addTo) layer.addTo(this._map); return this; };
    LayerGroup.prototype.clearLayers = function () { this._layers.forEach(l => l.remove && l.remove()); this._layers = []; return this; };

    w.L = {
        map: (id, options) => new CompatMap(id, options),
        tileLayer: () => ({ addTo: () => ({}) }),
        marker: (position, options) => new Marker(position, options),
        divIcon: options => options,
        layerGroup: () => new LayerGroup(),
        latLngBounds: () => { const b = new google.maps.LatLngBounds(); return { _bounds: b, extend: p => b.extend(latLng(p)) }; }
    };

    w.AfyaGoogleMaps = {
        placeSearch(map, request) {
            return new Promise((resolve, reject) => {
                new google.maps.places.PlacesService(map._map || map).nearbySearch(request, (results, status) => {
                    status === google.maps.places.PlacesServiceStatus.OK || status === google.maps.places.PlacesServiceStatus.ZERO_RESULTS ? resolve(results || []) : reject(new Error(status));
                });
            });
        },
        openDirections(destination, origin) {
            const dest = latLng(destination);
            if (origin) {
                const start = latLng(origin);
                w.open(`https://www.google.com/maps/dir/?api=1&origin=${start.lat},${start.lng}&destination=${dest.lat},${dest.lng}&travelmode=driving`, '_blank', 'noopener');
            } else {
                w.open(`https://www.google.com/maps/dir/?api=1&destination=${dest.lat},${dest.lng}&travelmode=driving`, '_blank', 'noopener');
            }
        }
    };
})(window);
