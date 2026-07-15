@php
$layout = match(auth()->user()->role ?? 'patient') {
    'doctor'         => 'layouts.doctor',
    'nurse'          => 'layouts.nurse',
    'therapist'      => 'layouts.therapist',
    'hospital_admin' => 'layouts.hospital',
    'lab_admin'      => 'layouts.lab',
    'pharmacy_admin' => 'layouts.pharmacy',
    'system_admin'   => 'layouts.admin',
    default          => 'layouts.patient',
};
@endphp
@extends($layout)
@section('title', 'Profile & Settings — AfyaConnect')

@section('extra-styles')
<style>
.profile-photo-wrap { position:relative; display:inline-block; }
.profile-photo-wrap img,
.profile-photo-avatar {
    width:80px; height:80px;
    border-radius:50%;
    object-fit:cover;
    display:block;
}
.profile-photo-avatar {
    background:#16a34a;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:2rem;
    font-weight:700;
}
.photo-change-btn {
    position:absolute; bottom:0; right:0;
    width:28px; height:28px;
    border-radius:50%;
    background:#16a34a;
    border:2px solid #fff;
    display:flex; align-items:center; justify-content:center;
    cursor:pointer;
    box-shadow:0 1px 4px rgba(0,0,0,.2);
}
.photo-change-btn svg { width:14px; height:14px; stroke:#fff; fill:none; stroke-width:2.5; stroke-linecap:round; stroke-linejoin:round; }
</style>
@endsection

@section('content')

<div class="page-header">
    <div>
        <h1>Profile &amp; Settings</h1>
        <p>Update your personal information and profile photo.</p>
    </div>
</div>

@if (session('status'))
<div style="background:#eafaf0;border:1px solid #c6e8d5;color:#166534;padding:10px 16px;border-radius:10px;margin-bottom:20px;font-size:13.5px;">
    {{ session('status') }}
</div>
@endif

<div class="card">

    {{-- Photo + name header --}}
    <div style="display:flex;align-items:center;gap:18px;margin-bottom:28px;padding-bottom:24px;border-bottom:1px solid #f3f4f6;">
        <label for="photo-input" class="profile-photo-wrap" style="cursor:pointer;" title="Click to change photo">
            @if ($user->profile_photo)
                <img src="{{ Storage::url('profile-photos/' . $user->profile_photo) }}"
                     alt="{{ $user->first_name }}" id="photo-preview">
            @else
                <div class="profile-photo-avatar" id="photo-preview-initials">
                    {{ strtoupper(substr($user->first_name ?? '?', 0, 1)) }}
                </div>
            @endif
            <span class="photo-change-btn">
                <svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
            </span>
        </label>
        <div>
            <div style="font-size:1.1rem;font-weight:700;">{{ $user->first_name }} {{ $user->last_name }}</div>
            <div style="font-size:13px;color:#6b7280;margin-top:2px;">{{ ucfirst(str_replace('_', ' ', $user->role ?? '')) }}</div>
            <div style="font-size:12px;color:#9ca3af;margin-top:2px;">Click photo to change</div>
        </div>
    </div>

    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <input type="file" id="photo-input" name="profile_photo"
               accept="image/jpeg,image/png,image/webp" style="display:none;">

        @error('profile_photo')
            <div style="color:#dc2626;font-size:13px;margin-bottom:14px;">{{ $message }}</div>
        @enderror

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">

            <div class="form-group">
                <label>First name <span style="color:#dc2626;">*</span></label>
                <input type="text" name="first_name"
                       value="{{ old('first_name', $user->first_name) }}"
                       class="{{ $errors->has('first_name') ? 'is-invalid' : '' }}" required>
                @error('first_name') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Last name <span style="color:#dc2626;">*</span></label>
                <input type="text" name="last_name"
                       value="{{ old('last_name', $user->last_name) }}"
                       class="{{ $errors->has('last_name') ? 'is-invalid' : '' }}" required>
                @error('last_name') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone"
                       value="{{ old('phone', $user->phone) }}"
                       placeholder="+255 7XX XXX XXX"
                       class="{{ $errors->has('phone') ? 'is-invalid' : '' }}">
                @error('phone') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Email <span style="color:#dc2626;">*</span></label>
                <input type="email" name="email"
                       value="{{ old('email', $user->email) }}"
                       class="{{ $errors->has('email') ? 'is-invalid' : '' }}" required>
                @error('email') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            @if (in_array($user->role, ['patient', null]))
            <div class="form-group">
                <label>Date of birth</label>
                <input type="date" name="date_of_birth"
                       max="{{ now()->subDay()->format('Y-m-d') }}"
                       value="{{ old('date_of_birth', optional($user->date_of_birth)->format('Y-m-d')) }}"
                       class="{{ $errors->has('date_of_birth') ? 'is-invalid' : '' }}">
                @error('date_of_birth') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Blood group</label>
                <input type="text" name="blood_group"
                       value="{{ old('blood_group', $user->blood_group) }}"
                       placeholder="e.g. O+"
                       class="{{ $errors->has('blood_group') ? 'is-invalid' : '' }}">
                @error('blood_group') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div class="form-group" style="grid-column:1/-1;">
                <label>Insurance</label>
                <input type="text" name="insurance_info"
                       value="{{ old('insurance_info', $user->insurance_info) }}"
                       placeholder="NHIF · 99887766"
                       class="{{ $errors->has('insurance_info') ? 'is-invalid' : '' }}">
                @error('insurance_info') <div class="error-msg">{{ $message }}</div> @enderror
            </div>
            @endif

        </div>

        <div style="margin-top:24px;">
            <button type="submit" class="btn-primary">Save changes</button>
        </div>

    </form>

</div>

@endsection

@section('scripts')
<script>
(function () {
    const input    = document.getElementById('photo-input');
    const preview  = document.getElementById('photo-preview');
    const initials = document.getElementById('photo-preview-initials');

    input.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            if (preview) {
                preview.src = e.target.result;
            } else if (initials) {
                const img = document.createElement('img');
                img.src   = e.target.result;
                img.id    = 'photo-preview';
                img.style.cssText = 'width:80px;height:80px;border-radius:50%;object-fit:cover;display:block;';
                initials.replaceWith(img);
            }
        };
        reader.readAsDataURL(file);
    });
})();
</script>
@endsection
