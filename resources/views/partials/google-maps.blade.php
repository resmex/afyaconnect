@once
@php($googleMapsKey = config('services.google_maps.key'))
@if ($googleMapsKey)
<script src="https://maps.googleapis.com/maps/api/js?key={{ urlencode($googleMapsKey) }}&libraries=places,marker&v=weekly"></script>
<script src="{{ asset('js/google-maps-compat.js') }}"></script>
@else
<script>console.error('Google Maps is not configured. Set GOOGLE_MAPS_API_KEY in .env.');</script>
@endif
@endonce
