@extends('layouts.patient')
@section('title', 'Home Nurse — AfyaConnect')

@section('content')

<div class="page-header">
    <h1>Request a home nurse</h1>
    <p>Verified nurses dispatched to your address.</p>
</div>

<div class="split-layout">

    <div class="card">

        <form id="nurse-form" method="POST" action="{{ route('patient.nurse.store') }}">
            @csrf

            <label style="margin-bottom:14px;">Service</label>

            <input type="hidden" name="service" id="service-input" value="{{ old('service', 'vitals_check') }}">

            @php
                $services = [
                    'vitals_check'   => ['label' => 'Vitals check',   'duration' => '30 min',  'price' => 'TSh 15,000'],
                    'wound_dressing' => ['label' => 'Wound dressing', 'duration' => '45 min',  'price' => 'TSh 25,000'],
                    'iv_injection'   => ['label' => 'IV / Injection', 'duration' => '30 min',  'price' => 'TSh 30,000'],
                    'elderly_care'   => ['label' => 'Elderly care',   'duration' => '2 hours', 'price' => 'TSh 50,000'],
                ];
                $selectedService = old('service', 'vitals_check');
            @endphp

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:20px;">
                @foreach ($services as $key => $s)
                    <div onclick="pickService('{{ $key }}')" data-service="{{ $key }}"
                         style="
                            border-radius:12px; padding:16px;
                            cursor:pointer;
                            {{ $selectedService === $key
                                ? 'border:1.5px solid #18a258; background:#eafaf0;'
                                : 'border:1.5px solid #e5e7eb; background:#fff;' }}
                         ">
                        <div style="display:flex; align-items:center; gap:8px; font-weight:600; font-size:14.5px; margin-bottom:8px; color:{{ $selectedService === $key ? '#0d6b3e' : '#111827' }};">
                            <svg viewBox="0 0 24 24" fill="none" stroke="{{ $selectedService === $key ? '#18a258' : '#374151' }}" stroke-width="2" style="width:16px;height:16px;">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                            </svg>
                            {{ $s['label'] }}
                        </div>
                        <div style="display:flex; justify-content:space-between; font-size:13px; color:#6b7280;">
                            <span style="display:flex; align-items:center; gap:4px;">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:12px;height:12px;">
                                    <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                                </svg>
                                {{ $s['duration'] }}
                            </span>
                            <span style="font-weight:600; color:#111827;">{{ $s['price'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            @error('service') <div class="error-msg" style="margin-bottom:16px;">{{ $message }}</div> @enderror

            <div class="form-group">
                <label for="appointment_id">Link a doctor appointment (optional)</label>
                <select id="appointment_id" name="appointment_id">
                    <option value="">No linked appointment</option>
                    @foreach($appointments as $appointment)
                        <option value="{{ $appointment->id }}" @selected(old('appointment_id') == $appointment->id)>Appointment #{{ $appointment->id }} · {{ $appointment->scheduled_at?->format('d M Y') }}</option>
                    @endforeach
                </select>
                <small style="color:#6b7280;">The assigned nurse can view the linked doctor summary, lab result summary and prescription.</small>
            </div>

            <div class="form-group">
                <label for="address">Service address</label>
                <input type="text" id="address" name="address"
                    placeholder="Where should the nurse come?"
                    value="{{ old('address') }}"
                    class="{{ $errors->has('address') ? 'is-invalid' : '' }}">
                @error('address') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <input type="hidden" name="latitude"  id="latitude"  value="{{ old('latitude') }}">
            <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">

            <div class="form-group">
                <label>Pick location on map</label>
                <x-map-location-picker lat-field="latitude" lng-field="longitude" address-field="address" height="260px" />
            </div>

            <div class="form-group">
                <label for="notes">Notes for nurse</label>
                <textarea id="notes" name="notes" placeholder="Patient is elderly, gate code 4421...">{{ old('notes') }}</textarea>
            </div>

        </form>
    </div>

    <div class="card">
        <h3 style="font-size:1.05rem; font-weight:700; margin-bottom:4px;">Total</h3>
        <div id="total-price" style="font-size:2rem; font-weight:700; margin-bottom:6px;">TSh 15,000</div>
        <div style="font-size:13.5px; color:#6b7280; margin-bottom:20px;">Estimated arrival: 25–35 min</div>

        <div style="border:1.5px solid #d1fae5; background:#f0fdf4; border-radius:10px; padding:12px 14px; margin-bottom:14px; font-size:13.5px;">The system assigns the nearest registered nurse who has saved coordinates. If none is located, the request stays pending.</div>

        <button type="submit" form="nurse-form" class="btn-primary full">Request nurse</button>
    </div>

</div>

@endsection

@section('scripts')
<script>
    const prices = {
        vitals_check:   'TSh 15,000',
        wound_dressing: 'TSh 25,000',
        iv_injection:   'TSh 30,000',
        elderly_care:   'TSh 50,000',
    };

    function pickService(key) {
        document.getElementById('service-input').value = key;
        document.getElementById('total-price').textContent = prices[key];

        document.querySelectorAll('[data-service]').forEach(card => {
            const active = card.dataset.service === key;
            card.style.border = active ? '1.5px solid #18a258' : '1.5px solid #e5e7eb';
            card.style.background = active ? '#eafaf0' : '#fff';
        });
    }
</script>
@endsection
