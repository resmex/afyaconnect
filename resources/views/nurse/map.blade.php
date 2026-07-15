@extends('layouts.nurse')
@section('title', 'Patient Location — AfyaConnect')

@section('extra-styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
    #nurse-map { width: 100%; height: 420px; border-radius: 12px; background: #f3f4f6; }
</style>
@endsection

@section('content')

<div class="page-header">
    <h1>Patient location</h1>
    <p>Navigate to your current job.</p>
</div>

@if ($job && $job->latitude && $job->longitude)

    <div class="card">
        <div class="card-head">
            <h3 style="font-size:1rem;">{{ $job->task }}</h3>
        </div>
        <p style="font-size:14px;color:#6b7280;margin-bottom:16px;">{{ $job->address }}</p>

        <div id="nurse-map"></div>

        <div style="margin-top:14px; display:flex; gap:10px;">
            <button type="button" id="nurse-dir-btn" class="btn-primary">
                Start Directions
            </button>
        </div>
    </div>

@else

    <div class="card">
        <p style="color:#6b7280;font-size:14px;">No active job location available.</p>
    </div>

@endif

@endsection

@section('scripts')
@if ($job && $job->latitude && $job->longitude)
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="{{ asset('js/afya-directions.js') }}"></script>
<script>
    const jobLat = {{ (float) $job->latitude }};
    const jobLng = {{ (float) $job->longitude }};
    let   nLat   = null, nLng = null;

    const map = L.map('nurse-map').setView([jobLat, jobLng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank">OpenStreetMap</a> contributors',
    }).addTo(map);

    L.marker([jobLat, jobLng]).addTo(map)
        .bindPopup('<b>Patient location</b><br>{{ addslashes($job->address ?? '') }}')
        .openPopup();

    AfyaDirs.configure(map, () => nLat, () => nLng);

    // Get nurse GPS — used both for "You are here" marker and directions start
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function (pos) {
            nLat = pos.coords.latitude;
            nLng = pos.coords.longitude;
            const icon = L.divIcon({
                className: '',
                html: '<div style="width:13px;height:13px;border-radius:50%;background:#18a258;border:2px solid #fff;box-shadow:0 0 0 3px rgba(24,162,88,0.3);"></div>',
                iconSize: [13, 13], iconAnchor: [6, 6],
            });
            L.marker([nLat, nLng], { icon: icon }).addTo(map).bindPopup('<b>You are here</b>');
        });
    }

    document.getElementById('nurse-dir-btn').addEventListener('click', function () {
        AfyaDirs.go(jobLat, jobLng, {{ json_encode($job->task ?? 'Patient location') }}, this);
    });

    window.addEventListener('load', function () { setTimeout(function () { map.invalidateSize(); }, 300); });
</script>
@endif
@endsection
