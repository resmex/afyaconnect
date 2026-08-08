@extends('layouts.patient')
@section('title', 'Nearby Facilities | AfyaConnect')

@section('extra-styles')
<style>
.nearby-layout{display:grid;grid-template-columns:350px minmax(0,1fr);gap:16px;align-items:start}.nearby-left{display:flex;flex-direction:column;gap:10px;max-height:calc(100vh - 100px);overflow-y:auto;scrollbar-width:thin}.nearby-map-wrap{position:sticky;top:14px;border:1px solid var(--border);border-radius:14px;overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,.05)}#nearby-map{height:72vh;min-height:500px;background:#f3f4f6}.map-search-area{position:absolute;z-index:3;top:10px;left:50%;transform:translateX(-50%);display:none;background:#fff;border:1px solid #d1d5db;border-radius:20px;padding:7px 13px;font:600 12px inherit;color:#166534;box-shadow:0 3px 12px rgba(0,0,0,.16);cursor:pointer}.map-legend{position:absolute;z-index:3;left:10px;bottom:24px;display:flex;gap:10px;align-items:center;background:rgba(255,255,255,.94);border:1px solid #e5e7eb;border-radius:16px;padding:5px 9px;font-size:10px;font-weight:600;color:#4b5563}.legend-item{display:flex;align-items:center;gap:4px}.legend-dot{width:9px;height:9px;border-radius:50%;border:2px solid #fff;box-shadow:0 0 0 1px rgba(0,0,0,.14)}.legend-dot.origin{background:#2563eb}.legend-dot.facility{background:#22c55e}.filter-card{position:sticky;top:0;z-index:12;padding:12px!important;background:#f0fdf4!important;border:1.5px solid #86efac!important;box-shadow:none!important}.filter-row{display:grid;gap:8px;align-items:end;margin-top:8px}.filter-row.row-two{grid-template-columns:minmax(0,1fr) auto}.filter-row.row-three{grid-template-columns:1.15fr .85fr}.filter-section{margin:0}.filter-label{font-size:11.5px;margin-bottom:4px;display:block;color:#166534;font-weight:700}.source-pills{display:flex;gap:4px;flex-wrap:nowrap}.source-btn{padding:4px 8px;border-radius:16px;border:1px solid #86efac;background:#fff;font:600 10.5px inherit;color:#4b5563;cursor:pointer}.source-btn.active{background:#16a34a;color:#fff;border-color:#16a34a}.search-wrap{position:relative;margin:0}.filter-card input:not([type=range]),.filter-card select,.filter-card button{outline:none!important}.search-wrap input,.filter-section select{width:100%;padding:7px 9px;font-size:12.5px;background:#fff;border:1.5px solid #86efac!important}.filter-card input:focus,.filter-card select:focus,.filter-card button:focus-visible{border-color:#15803d!important;box-shadow:0 0 0 2px rgba(22,163,74,.14)!important}.row-two #reset-btn{padding:7px 9px;font-size:10.5px;white-space:nowrap;background:#fff;border-color:#86efac}.suggestions{display:none;position:absolute;z-index:20;top:calc(100% + 4px);left:0;right:0;background:#fff;border:1px solid #86efac;border-radius:9px;box-shadow:0 8px 20px rgba(22,163,74,.10);overflow:hidden}.suggestion{display:block;width:100%;border:0;border-bottom:1px solid #dcfce7;background:#fff;padding:7px 9px;text-align:left;cursor:pointer}.suggestion:last-child{border:0}.suggestion.active,.suggestion:hover{background:#f0fdf4}.suggestion-title{font-size:12px;font-weight:700;color:#111827}.suggestion-meta{font-size:10.5px;color:#6b7280;margin-top:1px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.suggestion mark{background:#dcfce7;color:inherit;padding:0}.radius-row{display:flex;align-items:center;gap:7px}.radius-row input{flex:1;min-width:0;accent-color:#16a34a}.radius-value{font-size:11px;font-weight:700;color:#15803d;white-space:nowrap}.results-meta{font-size:11.5px;color:#6b7280;min-height:15px;padding:0 2px}.facility-results{display:flex;flex-direction:column;gap:7px;padding-bottom:6px}.fac-card{position:relative;background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:9px 11px;cursor:pointer;transition:.15s}.fac-card:hover,.fac-card.selected{border-color:#16a34a}.fac-card.selected{box-shadow:0 0 0 2px rgba(22,163,74,.10)}.fac-head{display:flex;gap:6px;align-items:flex-start}.fac-name{font-size:13px;font-weight:700;line-height:1.25;flex:1}.fac-type{font-size:9.5px;color:#4b5563;background:#f3f4f6;border-radius:10px;padding:2px 6px}.fac-trust{font-size:10px;font-weight:700;color:#15803d;white-space:nowrap}.fac-rating{color:#15803d}.fac-meta,.fac-address{font-size:10.5px;color:#6b7280;margin-top:3px}.fac-address{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.verified{color:#15803d;font-weight:700}.fac-actions{display:flex;gap:5px;margin-top:8px;align-items:center}.fac-actions .btn-outline{font-size:10px;padding:5px 7px;white-space:nowrap}.map-source{color:#1d4ed8;font-weight:600}.skeleton{height:96px;border-radius:10px;background:#f3f4f6;animation:pulse 1.2s ease-in-out infinite}@keyframes pulse{50%{opacity:.55}}.empty-state{background:#fff;border:1px dashed #d1d5db;border-radius:10px;text-align:center;padding:18px 12px;color:#6b7280;font-size:12px}.empty-state button{margin-top:9px}
.nearby-left{max-height:none;overflow:visible}.filter-card{top:76px}.skeleton{background:#f3f4f6;animation:pulse 1.2s ease-in-out infinite}@keyframes pulse{50%{opacity:.55}}html[data-theme="dark"] .filter-card{background:#111827!important;border-color:#28643d!important}html[data-theme="dark"] .fac-card,html[data-theme="dark"] .suggestion,html[data-theme="dark"] .suggestions,html[data-theme="dark"] .map-legend{background:#111827;color:#f8fafc;border-color:#334155}html[data-theme="dark"] .fac-name,html[data-theme="dark"] .suggestion-title{color:#f8fafc}html[data-theme="dark"] .fac-type{background:#1f2937;color:#cbd5e1}html[data-theme="dark"] .source-btn,html[data-theme="dark"] .row-two #reset-btn{background:#0f172a;color:#e5e7eb;border-color:#28643d}html[data-theme="dark"] .source-btn.active{background:#16a34a;color:#fff}
@media(max-width:900px){.nearby-layout{grid-template-columns:1fr}.nearby-map-wrap{position:relative;order:-1;top:0}#nearby-map{height:340px;min-height:340px}.filter-card{position:relative;top:auto}}@media(max-width:520px){.nearby-layout{gap:12px}.page-header{margin-bottom:14px}.fac-actions{flex-wrap:wrap}}
</style>
@endsection

@section('content')
<div class="page-header"><h1>Nearby Facilities</h1><p>Explore healthcare facilities in the current map area.</p></div>
<div class="nearby-layout">
    <div class="nearby-left">
        <div class="card filter-card">
            <div class="search-wrap">
                <input id="nearby-search" type="search" placeholder="Search by name or address..." autocomplete="off" aria-autocomplete="list" aria-controls="facility-suggestions">
                <div id="facility-suggestions" class="suggestions" role="listbox"></div>
            </div>
            <div class="filter-row row-two"><div class="filter-section">
                <label class="filter-label" for="type-select">Facility type</label>
                <select id="type-select" aria-label="Facility type"><option value="all">All facility types</option><option value="hospital">Hospitals</option><option value="clinic">Clinics</option><option value="pharmacy">Pharmacies</option><option value="laboratory">Laboratories</option><option value="dental">Dental</option><option value="eye">Eye care</option></select>
            </div><button id="reset-btn" type="button" class="btn-outline">Reset filters</button></div>
            <div class="filter-row row-three"><div class="filter-section"><span class="filter-label">Source</span><div class="source-pills"><button class="source-btn active" data-source="all" type="button">All</button><button class="source-btn" data-source="registered" type="button">AfyaConnect</button><button class="source-btn" data-source="google" type="button">Map</button></div></div><div class="filter-section"><div style="display:flex;justify-content:space-between"><label class="filter-label" for="radius-slider">Radius</label><span id="radius-display" class="radius-value">5 km</span></div><div class="radius-row"><input id="radius-slider" type="range" min="1" max="30" step="1" value="5"></div></div></div>
        </div>
        <div id="status-text" class="results-meta" aria-live="polite"></div>
        <div id="facility-results" class="facility-results"></div>
    </div>
    <div class="nearby-map-wrap">
        <button id="search-area-btn" class="map-search-area" type="button">Search this area</button>
        <div class="map-legend"><span class="legend-item"><i class="legend-dot origin"></i>Search centre</span><span class="legend-item"><i class="legend-dot facility"></i>Facility</span></div>
        <div id="nearby-map"></div>
    </div>
</div>
@endsection

@section('scripts')
@include('partials.google-maps')
<script src="{{ asset('js/afya-directions.js') }}"></script>
<script>
window.AfyaNearbyConfig = {
    searchUrl: @json(route('patient.nearby.search')),
    appointmentUrl: @json(route('patient.appointments')),
    defaultCenter: {lat: {{ $lat !== null ? (float)$lat : -6.7924 }}, lng: {{ $lng !== null ? (float)$lng : 39.2083 }}},
    csrf: @json(csrf_token())
};
</script>
<script src="{{ asset('js/nearby-facilities.js') }}"></script>
@endsection
