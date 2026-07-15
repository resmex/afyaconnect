@extends('layouts.doctor')
@section('title', 'Doctor Dashboard — AfyaConnect')

@section('content')

<div class="page-header">
    <h1>Good morning, Dr. {{ $user->first_name }}</h1>
    <p>You have {{ $stats['today'] }} appointments today.</p>
</div>

@if (session('success'))
    <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; padding:12px 16px; margin-bottom:16px; color:#166534; font-size:14px;">{{ session('success') }}</div>
@endif

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-head"><span class="stat-label">Today</span></div>
        <div class="stat-value">{{ $stats['today'] }}</div>
        <div class="stat-sub">Appointments</div>
    </div>
    <div class="stat-card">
        <div class="stat-head"><span class="stat-label">This week</span></div>
        <div class="stat-value">{{ $stats['week'] }}</div>
        <div class="stat-sub">Total</div>
    </div>
    <div class="stat-card">
        <div class="stat-head"><span class="stat-label">Pending</span></div>
        <div class="stat-value">{{ $stats['pending'] }}</div>
        <div class="stat-sub">To confirm</div>
    </div>
    <div class="stat-card">
        <div class="stat-head"><span class="stat-label">Rating</span></div>
        <div class="stat-value">{{ $doctor?->rating ?? '—' }} ★</div>
        <div class="stat-sub">{{ $doctor?->reviews_count ?? 0 }} reviews</div>
    </div>
</div>

<div class="split-layout">

    <div class="card">
        <div class="card-head">
            <h3>Today's schedule</h3>
            <a href="{{ route('doctor.appointments') }}" class="card-link">All →</a>
        </div>

        @forelse ($todayAppointments as $appt)
            <div class="list-row">
                <div>
                    <div class="list-row-title">
                        {{ $appt->patient?->name ?? 'Patient' }}
                    </div>
                    <div class="list-row-sub">
                        {{ $appt->scheduled_at?->format('H:i') ?? 'Time TBD' }}
                        @if ($appt->facility) · {{ $appt->facility->name }} @endif
                    </div>
                    @if ($appt->notes)
                        <div class="list-row-sub">{{ Str::limit($appt->notes, 50) }}</div>
                    @endif
                </div>
                @php $cls = match($appt->status) { 'confirmed' => 'badge-green', 'pending' => 'badge-gray', 'completed' => 'badge-blue', default => 'badge-gray' }; @endphp
                <span class="badge {{ $cls }}">{{ ucfirst($appt->status) }}</span>
            </div>
        @empty
            <p style="color:#6b7280; font-size:14px;">No appointments today.</p>
        @endforelse
    </div>

    <div class="card">
        <div class="card-head">
            <h3>Pending appointments</h3>
            <a href="{{ route('doctor.appointments') }}" class="card-link">All →</a>
        </div>

        @forelse ($pendingAppointments as $appt)
            <div class="list-row">
                <div>
                    <div class="list-row-title">{{ $appt->patient?->name ?? 'Patient' }}</div>
                    <div class="list-row-sub">{{ $appt->scheduled_at?->format('D, d M Y') }}</div>
                </div>
                <div style="display:flex; gap:6px;">
                    <form method="POST" action="{{ route('doctor.appointments.accept', $appt) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn-primary" style="padding:6px 12px; font-size:12.5px;">Accept</button>
                    </form>
                    <form method="POST" action="{{ route('doctor.appointments.reject', $appt) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn-outline" style="padding:6px 12px; font-size:12.5px; color:#dc2626; border-color:#fca5a5;">Reject</button>
                    </form>
                </div>
            </div>
        @empty
            <p style="color:#6b7280; font-size:14px;">No pending appointments.</p>
        @endforelse
    </div>

</div>

@endsection
