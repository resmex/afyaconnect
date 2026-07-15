@extends('layouts.doctor')
@section('title', 'Appointment #' . $appointment->id . ' — AfyaConnect')

@section('content')

<div class="page-header">
    <div>
        <h1>Appointment #{{ $appointment->id }}</h1>
        <a href="{{ route('doctor.appointments') }}" style="font-size:13px; color:#6b7280; text-decoration:none;">← Back to appointments</a>
    </div>
    @php $cls = match($appointment->status) { 'confirmed' => 'badge-green', 'cancelled' => 'badge-red', 'completed' => 'badge-blue', default => 'badge-gray' }; @endphp
    <span class="badge {{ $cls }}" style="font-size:14px; padding:8px 14px;">{{ ucfirst($appointment->status) }}</span>
</div>

@if (session('success'))
    <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; padding:12px 16px; margin-bottom:16px; color:#166534; font-size:14px;">{{ session('success') }}</div>
@endif

<div class="split-layout">

    <div>
        <div class="card" style="margin-bottom:20px;">
            <h3 style="font-size:1rem; font-weight:700; margin-bottom:16px;">Patient information</h3>
            <div style="display:grid; gap:12px;">
                <div>
                    <div style="font-size:12px; color:#9ca3af; margin-bottom:2px; text-transform:uppercase; letter-spacing:0.05em;">Name</div>
                    <div style="font-weight:600;">{{ $appointment->patient?->first_name }} {{ $appointment->patient?->last_name }}</div>
                </div>
                <div>
                    <div style="font-size:12px; color:#9ca3af; margin-bottom:2px; text-transform:uppercase; letter-spacing:0.05em;">Phone</div>
                    <div>{{ $appointment->patient?->phone ?? '—' }}</div>
                </div>
                <div>
                    <div style="font-size:12px; color:#9ca3af; margin-bottom:2px; text-transform:uppercase; letter-spacing:0.05em;">Email</div>
                    <div>{{ $appointment->patient?->email ?? '—' }}</div>
                </div>
            </div>
        </div>

        <div class="card">
            <h3 style="font-size:1rem; font-weight:700; margin-bottom:16px;">Appointment details</h3>
            <div style="display:grid; gap:12px;">
                <div>
                    <div style="font-size:12px; color:#9ca3af; margin-bottom:2px; text-transform:uppercase; letter-spacing:0.05em;">Facility</div>
                    <div>{{ $appointment->facility?->name ?? '—' }}</div>
                </div>
                <div>
                    <div style="font-size:12px; color:#9ca3af; margin-bottom:2px; text-transform:uppercase; letter-spacing:0.05em;">Scheduled</div>
                    <div>{{ $appointment->scheduled_at?->format('D, d M Y \a\t H:i') ?? '—' }}</div>
                </div>
                <div>
                    <div style="font-size:12px; color:#9ca3af; margin-bottom:2px; text-transform:uppercase; letter-spacing:0.05em;">Patient notes</div>
                    <div style="color:#6b7280;">{{ $appointment->notes ?? 'None provided.' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div>
        @if ($appointment->status === 'pending')
            <div class="card" style="margin-bottom:20px;">
                <h3 style="font-size:1rem; font-weight:700; margin-bottom:14px;">Actions</h3>
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    <form method="POST" action="{{ route('doctor.appointments.accept', $appointment) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn-primary">Accept appointment</button>
                    </form>
                    <form method="POST" action="{{ route('doctor.appointments.reject', $appointment) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn-outline" style="color:#dc2626; border-color:#fca5a5;">Reject</button>
                    </form>
                </div>
            </div>
        @endif

        <div class="card">
            <h3 style="font-size:1rem; font-weight:700; margin-bottom:14px;">Doctor notes</h3>
            <form method="POST" action="{{ route('doctor.appointments.notes', $appointment) }}">
                @csrf
                <textarea name="notes" rows="6" placeholder="Write your clinical notes here..." style="width:100%; border:1.5px solid #e5e7eb; border-radius:8px; padding:10px 12px; font-size:14px; font-family:inherit; resize:vertical; outline:none;">{{ old('notes', $appointment->notes) }}</textarea>
                @error('notes') <div style="color:#dc2626; font-size:13px; margin-top:4px;">{{ $message }}</div> @enderror
                <button type="submit" class="btn-primary" style="margin-top:12px;">Save notes</button>
            </form>
        </div>
    </div>

</div>

@endsection
