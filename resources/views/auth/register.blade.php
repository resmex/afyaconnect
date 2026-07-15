@extends('layouts.app')

@section('content')

<h2>Create your account</h2>
<p class="subtitle">Pick the role that matches you. You can switch later.</p>

<form method="POST" action="{{ route('register') }}">
    @csrf

    {{-- Hidden role value, updated by JS when a card is clicked --}}
    <input type="hidden" name="role" id="role-input" value="{{ old('role', 'patient') }}">

    {{-- ── Role cards ── --}}
    @php
        $roles = [
            'patient'          => ['label' => 'Patient',        'icon' => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>'],
            'doctor'           => ['label' => 'Doctor',         'icon' => '<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>'],
            'nurse'            => ['label' => 'Nurse',          'icon' => '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>'],
            'therapist'        => ['label' => 'Therapist',      'icon' => '<path d="M9 12h6m-3-3v6"/><circle cx="12" cy="12" r="10"/>'],
            'hospital_admin'   => ['label' => 'Hospital Admin', 'icon' => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>'],
            'lab_admin'        => ['label' => 'Lab Admin',      'icon' => '<path d="M6 2v6l-2 4v6h16v-6l-2-4V2"/><line x1="6" y1="2" x2="18" y2="2"/><line x1="9" y1="12" x2="15" y2="12"/>'],
            'pharmacy_admin'   => ['label' => 'Pharmacy Admin', 'icon' => '<path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/>'],
            'system_admin'     => ['label' => 'System Admin',   'icon' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>'],
        ];
        $hints = [
            'patient'          => 'Book care for yourself or family.',
            'doctor'           => 'Manage patients and consultations.',
            'nurse'            => 'Provide home or clinic nursing care.',
            'therapist'        => 'Offer therapy and wellness sessions.',
            'hospital_admin'   => 'Manage a hospital or clinic.',
            'lab_admin'        => 'Handle lab tests and results.',
            'pharmacy_admin'   => 'Manage prescriptions and medicines.',
            'system_admin'     => 'Manage the AfyaConnect platform.',
        ];
        $selected = old('role', 'patient');
    @endphp

    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:9px;margin-bottom:8px;">
        @foreach ($roles as $val => $info)
            <div class="role-card {{ $selected === $val ? 'role-active' : '' }}"
                 data-role="{{ $val }}"
                 onclick="pickRole('{{ $val }}')"
                 style="
                    border: 1.5px solid {{ $selected === $val ? '#18a258' : '#e5e7eb' }};
                    background: {{ $selected === $val ? '#f0faf5' : '#fff' }};
                    border-radius: 12px;
                    padding: 13px 8px 11px;
                    text-align: center;
                    cursor: pointer;
                    transition: border-color 0.15s, background 0.15s;
                 ">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="{{ $selected === $val ? '#18a258' : '#9ca3af' }}"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                     style="width:21px;height:21px;margin:0 auto 6px;display:block;">
                    {!! $info['icon'] !!}
                </svg>
                <span style="font-size:12px;font-weight:500;color:{{ $selected === $val ? '#18a258' : '#6b7280' }};">
                    {{ $info['label'] }}
                </span>
            </div>
        @endforeach
    </div>

    @error('role')
        <div class="error-msg" style="margin-bottom:8px;">{{ $message }}</div>
    @enderror

    {{-- Role hint text --}}
    <p id="role-hint" style="font-size:13px;color:#6b7280;margin-bottom:18px;min-height:18px;">
        {{ $hints[$selected] ?? '' }}
    </p>

    {{-- ── First & Last name ── --}}
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
        <div class="form-group">
            <label for="first_name">First name</label>
            <input
                type="text"
                id="first_name"
                name="first_name"
                placeholder=""
                value="{{ old('first_name') }}"
                autocomplete="given-name"
                class="{{ $errors->has('first_name') ? 'is-invalid' : '' }}"
            >
            @error('first_name') <div class="error-msg">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="last_name">Last name</label>
            <input
                type="text"
                id="last_name"
                name="last_name"
                placeholder=""
                value="{{ old('last_name') }}"
                autocomplete="family-name"
                class="{{ $errors->has('last_name') ? 'is-invalid' : '' }}"
            >
            @error('last_name') <div class="error-msg">{{ $message }}</div> @enderror
        </div>
    </div>

    {{-- ── Email ── --}}
    <div class="form-group">
        <label for="email">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            required
            placeholder="you@email.com"
            value="{{ old('email') }}"
            autocomplete="username"
            class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
        >
        @error('email') <div class="error-msg">{{ $message }}</div> @enderror
    </div>

    {{-- ── Phone ── --}}
    <div class="form-group">
        <label for="phone">Phone</label>
        <input
            type="tel"
            required
            id="phone"
            name="phone"
            pattern="^(\+255|0)[67][0-9]{8}$"
            placeholder="+255 7XX XXX XXX"
            value="{{ old('phone') }}"
            class="{{ $errors->has('phone') ? 'is-invalid' : '' }}"
        >
        @error('phone') <div class="error-msg">{{ $message }}</div> @enderror
    </div>

    {{-- ── Password ── --}}
    <div class="form-group">
        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            required
            name="password"
            minlength="8"
            placeholder="Min 8 chars, uppercase, number, symbol"
            autocomplete="new-password"
            class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
        >
        @error('password')
            <div class="error-msg">{{ $message }}</div>
        @else
            <div style="font-size:12px;color:#9ca3af;margin-top:4px;">
                Min 8 characters &middot; uppercase &middot; lowercase &middot; number &middot; symbol
            </div>
        @enderror
    </div>

    {{-- ── Confirm Password ── --}}
    <div class="form-group">
        <label for="password_confirmation">Confirm password</label>
        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            placeholder="Repeat your password"
            autocomplete="new-password"
        >
    </div>

    {{-- ── Terms ── --}}
    <div style="display:flex;align-items:flex-start;gap:9px;margin-bottom:6px;">
        <input
            type="checkbox"
            id="terms"
            name="terms"
            {{ old('terms') ? 'checked' : '' }}
            style="width:15px;height:15px;margin-top:2px;accent-color:#18a258;flex-shrink:0;cursor:pointer;"
        >
        <label for="terms" style="font-size:13px;font-weight:400;color:#4b5563;line-height:1.5;cursor:pointer;">
            I agree to the <a href="#" style="color:#18a258;text-decoration:none;">Terms</a>
            and acknowledge the <a href="#" style="color:#18a258;text-decoration:none;">Privacy Notice</a>.
        </label>
    </div>
    @error('terms')
        <div class="error-msg" style="margin-bottom:10px;">{{ $message }}</div>
    @enderror

    <button type="submit" class="btn-primary">Create account</button>

</form>

<p class="bottom-link">
    Already a member? <a href="{{ route('login') }}">Log in</a>
</p>

{{-- Role card interactivity --}}
<script>
    const hints = {
        patient:          'Book care for yourself or family.',
        doctor:           'Manage patients and consultations.',
        nurse:            'Provide home or clinic nursing care.',
        therapist:        'Offer therapy and wellness sessions.',
        hospital_admin:   'Manage a hospital or clinic.',
        lab_admin:        'Handle lab tests and results.',
        pharmacy_admin:   'Manage prescriptions and medicines.',
        system_admin:     'Manage the AfyaConnect platform.',
    };

    function pickRole(val) {
        // Update hidden input
        document.getElementById('role-input').value = val;

        // Update each card's appearance
        document.querySelectorAll('.role-card').forEach(card => {
            const active = card.dataset.role === val;
            card.style.border      = active ? '1.5px solid #18a258' : '1.5px solid #e5e7eb';
            card.style.background  = active ? '#f0faf5' : '#fff';
            card.querySelector('svg').setAttribute('stroke', active ? '#18a258' : '#9ca3af');
            card.querySelector('span').style.color = active ? '#18a258' : '#6b7280';
        });

        // Update hint
        document.getElementById('role-hint').textContent = hints[val] || '';
    }
</script>

@endsection