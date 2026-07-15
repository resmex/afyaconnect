/**
 * afya-directions.js — In-app OSRM routing for AfyaConnect
 *
 * Setup (after map is created):
 *   AfyaDirs.configure(leafletMapInstance, () => userLat, () => userLng)
 *
 * Start directions:
 *   AfyaDirs.go(destLat, destLng, destName, buttonElement)
 *
 * Clear route:
 *   AfyaDirs.clear()
 */
(function (w) {
    'use strict';

    // ── State ─────────────────────────────────────────────────────────────────
    let _map        = null;
    let _getULat    = null;
    let _getULng    = null;
    let _route      = null;     // active Leaflet polyline layer
    let _activeCard = null;     // currently highlighted card element

    const OSRM = 'https://router.project-osrm.org/route/v1/driving';

    // ── Inject shared CSS once ────────────────────────────────────────────────
    (function () {
        const s = document.createElement('style');
        s.textContent =
            '.route-active{' +
                'border-color:#16a34a!important;' +
                'box-shadow:0 0 0 3px rgba(22,163,74,.2)!important;' +
                'background:#f0fdf4!important;' +
            '}' +
            '#afya-dir-panel *{box-sizing:border-box;}';
        document.head.appendChild(s);
    })();

    // ── Helpers ───────────────────────────────────────────────────────────────
    function _esc(s) {
        const d = document.createElement('div');
        d.appendChild(document.createTextNode(s || ''));
        return d.innerHTML;
    }

    function _haversine(lat1, lng1, lat2, lng2) {
        const R = 6371, r = x => x * Math.PI / 180;
        const dL = r(lat2 - lat1), dG = r(lng2 - lng1);
        const a  = Math.sin(dL / 2) ** 2
                 + Math.cos(r(lat1)) * Math.cos(r(lat2)) * Math.sin(dG / 2) ** 2;
        return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    }

    // ── Panel ─────────────────────────────────────────────────────────────────
    function _panel() {
        let p = document.getElementById('afya-dir-panel');
        if (!p) {
            p = document.createElement('div');
            p.id = 'afya-dir-panel';
            p.style.cssText = [
                'position:fixed', 'bottom:24px', 'right:22px', 'z-index:9999',
                'background:#fff', 'border-radius:14px',
                'padding:16px 18px 14px',
                'box-shadow:0 4px 28px rgba(0,0,0,.18)',
                'min-width:240px', 'max-width:300px',
                'display:none', 'font-family:inherit',
            ].join(';');
            document.body.appendChild(p);
        }
        return p;
    }

    function _showLoading(destName) {
        const p = _panel();
        p.innerHTML =
            '<div style="font-size:11px;color:#6b7280;font-weight:700;letter-spacing:.06em;text-transform:uppercase;margin-bottom:4px;">Directions to</div>' +
            '<div style="font-size:15px;font-weight:700;line-height:1.35;margin-bottom:10px;word-break:break-word;">' + _esc(destName) + '</div>' +
            '<div style="font-size:13px;color:#6b7280;display:flex;align-items:center;gap:6px;">' +
                '<span style="display:inline-block;width:12px;height:12px;border:2px solid #16a34a;border-top-color:transparent;border-radius:50%;animation:spin .7s linear infinite;"></span>' +
                'Calculating route...' +
            '</div>' +
            '<style>@keyframes spin{to{transform:rotate(360deg)}}</style>' +
            '<button onclick="AfyaDirs.clear()" style="margin-top:12px;width:100%;padding:8px;border-radius:8px;border:1.5px solid #e5e7eb;background:#f9fafb;font-size:13px;font-weight:600;cursor:pointer;color:#374151;">✕ Cancel</button>';
        p.style.display = '';
    }

    function _showResult(destName, distKm, durMin, isFallback) {
        const p = _panel();
        const statusColor  = isFallback ? '#f59e0b' : '#16a34a';
        const statusText   = isFallback ? 'Estimated direction only' : 'Live route estimate';
        p.innerHTML =
            '<div style="font-size:11px;color:#6b7280;font-weight:700;letter-spacing:.06em;text-transform:uppercase;margin-bottom:4px;">Directions to</div>' +
            '<div style="font-size:15px;font-weight:700;line-height:1.35;margin-bottom:6px;word-break:break-word;">' + _esc(destName) + '</div>' +
            '<div style="font-size:18px;font-weight:800;color:#16a34a;margin-bottom:2px;">' + distKm + ' km</div>' +
            '<div style="font-size:13px;color:#374151;margin-bottom:6px;">~' + durMin + ' min driving</div>' +
            '<div style="font-size:11px;font-weight:600;color:' + statusColor + ';margin-bottom:10px;">' + (isFallback ? '⚠ ' : '✓ ') + statusText + '</div>' +
            (isFallback ? '<div style="font-size:11px;color:#9ca3af;margin-bottom:8px;">Route service unavailable. Showing estimated straight-line direction.</div>' : '') +
            '<button onclick="AfyaDirs.clear()" style="width:100%;padding:8px;border-radius:8px;border:1.5px solid #fca5a5;background:#fef2f2;font-size:13px;font-weight:600;cursor:pointer;color:#dc2626;">✕ Clear Route</button>';
        p.style.display = '';
    }

    function _showNoLocation(destName) {
        const p = _panel();
        p.innerHTML =
            '<div style="font-size:11px;color:#6b7280;font-weight:700;letter-spacing:.06em;text-transform:uppercase;margin-bottom:4px;">Directions to</div>' +
            '<div style="font-size:15px;font-weight:700;line-height:1.35;margin-bottom:8px;word-break:break-word;">' + _esc(destName) + '</div>' +
            '<div style="font-size:12.5px;color:#f59e0b;margin-bottom:10px;">⚠ Allow location access to get turn-by-turn directions.</div>' +
            '<button onclick="AfyaDirs.clear()" style="width:100%;padding:8px;border-radius:8px;border:1.5px solid #e5e7eb;background:#f9fafb;font-size:13px;font-weight:600;cursor:pointer;color:#374151;">✕ Close</button>';
        p.style.display = '';
    }

    function _hidePanel() {
        const p = document.getElementById('afya-dir-panel');
        if (p) p.style.display = 'none';
    }

    // ── Public API ────────────────────────────────────────────────────────────

    /** Call once after the Leaflet map is ready. latFn/lngFn are closures. */
    function configure(mapInst, latFn, lngFn) {
        _map     = mapInst;
        _getULat = latFn;
        _getULng = lngFn;
    }

    /**
     * Start in-app directions.
     * @param {number|string} destLat
     * @param {number|string} destLng
     * @param {string}        destName
     * @param {Element}       triggerEl  — the button that was clicked
     */
    async function go(destLat, destLng, destName, triggerEl) {
        if (!_map) { console.warn('AfyaDirs: call AfyaDirs.configure() first'); return; }

        // Clear previous
        if (_route)      { _map.removeLayer(_route); _route = null; }
        if (_activeCard) { _activeCard.classList.remove('route-active'); _activeCard = null; }

        // Highlight parent card
        if (triggerEl) {
            _activeCard = triggerEl.closest('.lab-card, .phm-card, .svc-provider-card, .fac-card, .card');
            if (!_activeCard && triggerEl.classList && triggerEl.classList.contains('fac-card')) {
                _activeCard = triggerEl;
            }
            if (_activeCard) _activeCard.classList.add('route-active');
        }

        destLat = parseFloat(destLat);
        destLng = parseFloat(destLng);

        // Show loading immediately
        _showLoading(destName);

        const uLat = _getULat ? parseFloat(_getULat()) : NaN;
        const uLng = _getULng ? parseFloat(_getULng()) : NaN;

        // No user location — pan to destination and notify
        if (isNaN(uLat) || isNaN(uLng) || uLat === 0 || uLng === 0) {
            _map.setView([destLat, destLng], 15);
            setTimeout(() => _map.invalidateSize(), 100);
            _showNoLocation(destName);
            return;
        }

        // ── Try OSRM (lng,lat order) ──────────────────────────────────────────
        const url = `${OSRM}/${uLng},${uLat};${destLng},${destLat}?overview=full&geometries=geojson`;
        try {
            const ctrl = new AbortController();
            const tid  = setTimeout(() => ctrl.abort(), 8000);
            const resp = await fetch(url, { signal: ctrl.signal });
            clearTimeout(tid);

            if (resp.ok) {
                const data  = await resp.json();
                const route = data.routes && data.routes[0];
                if (route) {
                    // GeoJSON coords are [lng,lat] — Leaflet needs [lat,lng]
                    const coords = route.geometry.coordinates.map(c => [c[1], c[0]]);
                    const distKm = (route.distance / 1000).toFixed(1);
                    const durMin = Math.max(1, Math.round(route.duration / 60));
                    _route = L.polyline(coords, { color: '#16a34a', weight: 5, opacity: 0.85 }).addTo(_map);
                    _map.fitBounds(_route.getBounds(), { padding: [30, 30] });
                    _showResult(destName, distKm, durMin, false);
                    return;
                }
            }
        } catch (_err) { /* fall through */ }

        // ── Fallback: straight dashed line ────────────────────────────────────
        const distKm = _haversine(uLat, uLng, destLat, destLng).toFixed(1);
        const durMin = Math.max(1, Math.round(parseFloat(distKm) / 40 * 60)); // ~40 km/h
        _route = L.polyline([[uLat, uLng], [destLat, destLng]], {
            color: '#16a34a', weight: 3, opacity: 0.65, dashArray: '10, 8',
        }).addTo(_map);
        _map.fitBounds(_route.getBounds(), { padding: [30, 30] });
        _showResult(destName, distKm, durMin, true);
    }

    /** Remove route, clear card highlight, hide panel. */
    function clear() {
        if (_route && _map) { _map.removeLayer(_route); _route = null; }
        if (_activeCard)    { _activeCard.classList.remove('route-active'); _activeCard = null; }
        _hidePanel();
    }

    w.AfyaDirs = { configure, go, clear };

    // ── Global helper for data-attribute buttons ───────────────────────────────
    /**
     * window.startDirections(destLat, destLng, destName, cardId)
     * Called from onclick attributes or delegated listener.
     */
    w.startDirections = function (destLat, destLng, destName, cardId) {
        var triggerEl = cardId ? document.querySelector('[data-card-id="' + cardId + '"]') : null;
        go(parseFloat(destLat), parseFloat(destLng), destName || 'Destination', triggerEl);
    };

    // Delegated click handler for data-attribute pattern:
    // <button class="start-directions-btn" data-dest-lat="..." data-dest-lng="..." data-dest-name="..." data-card-id="...">
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.start-directions-btn');
        if (!btn) return;
        e.stopPropagation();
        var lat    = parseFloat(btn.dataset.destLat);
        var lng    = parseFloat(btn.dataset.destLng);
        var name   = btn.dataset.destName || 'Destination';
        var cardId = btn.dataset.cardId || null;
        var card   = cardId ? document.querySelector('[data-card-id="' + cardId + '"]') : btn.closest('.card, .phm-card, .lab-card, .svc-provider-card');
        go(lat, lng, name, card || btn);
    });

})(window);
