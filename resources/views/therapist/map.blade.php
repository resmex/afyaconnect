@extends('layouts.therapist')
@section('title', 'Map — AfyaConnect')

@section('extra-styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css">
<style>
    #therapist-map { width: 100%; height: 520px; border-radius: 14px; border: 1px solid var(--border); background: #f3f4f6; }
</style>
@endsection

@section('content')

<div class="page-header">
    <div>
        <h1>Session map</h1>
        <p>Your current location and active session addresses.</p>
    </div>
</div>

<div id="therapist-map"></div>

@if ($activeJob)
    <div class="info-banner" style="margin-top:16px;">
        Active session: <strong>{{ $activeJob->client_name }}</strong>
        @if ($activeJob->service_address) at {{ $activeJob->service_address }} @endif
    </div>
@else
    <div style="margin-top:16px; color:#6b7280; font-size:14px; text-align:center;">No active session at the moment.</div>
@endif

@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
    const map = L.map('therapist-map').setView([-6.7924, 39.2083], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    window.addEventListener('load', function () {
        setTimeout(function () { map.invalidateSize(); }, 300);
    });

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function (pos) {
            const lat = pos.coords.latitude;
            const lng = pos.coords.longitude;
            map.setView([lat, lng], 14);
            L.marker([lat, lng]).addTo(map).bindPopup('You are here').openPopup();
        });
    }

    @if ($activeJob && $activeJob->service_latitude && $activeJob->service_longitude)
    L.marker([{{ $activeJob->service_latitude }}, {{ $activeJob->service_longitude }}])
        .addTo(map)
        .bindPopup('<b>{{ addslashes($activeJob->client_name) }}</b><br>{{ addslashes($activeJob->service_address ?? '') }}')
        .openPopup();
    @endif
</script>
@endsection
