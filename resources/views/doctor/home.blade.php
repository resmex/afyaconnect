@extends('layouts.doctor')
@section('title', 'Doctor Dashboard — AfyaConnect')

@section('extra-styles')
<style>
    .doctor-dashboard .stat-card { min-height:148px; display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center; padding:22px 18px; }
    .doctor-dashboard .stat-head { display:flex; justify-content:center; width:100%; margin-bottom:9px; text-align:center; }
    .doctor-dashboard .stat-label, .doctor-dashboard .stat-value, .doctor-dashboard .stat-sub { display:block; width:100%; text-align:center; }
    .doctor-dashboard .stat-value { font-size:2rem; line-height:1.1; margin-bottom:7px; }
    .doctor-dashboard .rating-value { color:#d99a00; }
    .doctor-dashboard .schedule-stack { display:flex; flex-direction:column; gap:20px; }
    .doctor-dashboard .schedule-card { width:100%; padding:22px 24px; }
    .doctor-dashboard .schedule-card .card-head { padding-bottom:14px; margin-bottom:2px; border-bottom:1px solid var(--border); }
    .doctor-dashboard .schedule-card .card-head h3 { font-size:1.08rem; }
    .doctor-dashboard .appointment-row { min-height:72px; gap:20px; }
    .doctor-dashboard .appointment-actions { display:flex; align-items:center; gap:8px; flex-shrink:0; }
    .doctor-dashboard .appointment-actions .btn-primary,
    .doctor-dashboard .appointment-actions .btn-outline { min-width:78px; padding:8px 14px; font-size:12.5px; }
    .doctor-dashboard .empty-schedule { margin:0; padding:28px 12px 12px; color:#6b7280; font-size:14px; text-align:center; }
    @media (max-width:640px) {
        .doctor-dashboard .schedule-card { padding:18px; }
        .doctor-dashboard .appointment-row { align-items:flex-start; flex-direction:column; }
        .doctor-dashboard .appointment-actions { width:100%; }
        .doctor-dashboard .appointment-actions form { flex:1; }
        .doctor-dashboard .appointment-actions button { width:100%; }
    }
</style>
@endsection

@section('content')

<div class="doctor-dashboard">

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
        <div class="stat-value rating-value">{{ $doctor?->rating !== null ? number_format((float) $doctor->rating, 1) : '—' }}</div>
    </div>
</div>

<div class="schedule-stack">

    <div class="card schedule-card">
        <div class="card-head">
            <h3>Today's schedule</h3>
            <a href="{{ route('doctor.appointments') }}" class="card-link">All →</a>
        </div>

        @forelse ($todayAppointments as $appt)
            <div class="list-row appointment-row">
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
            <p class="empty-schedule">No appointments today.</p>
        @endforelse
    </div>

    <div class="card schedule-card">
        <div class="card-head">
            <h3>Pending appointments</h3>
            <a href="{{ route('doctor.appointments') }}" class="card-link">All →</a>
        </div>

        @forelse ($pendingAppointments as $appt)
            <div class="list-row appointment-row">
                <div>
                    <div class="list-row-title">{{ $appt->patient?->name ?? 'Patient' }}</div>
                    <div class="list-row-sub">{{ $appt->scheduled_at?->format('D, d M Y') }}</div>
                </div>
                <div class="appointment-actions">
                    <form method="POST" action="{{ route('doctor.appointments.accept', $appt) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn-primary">Accept</button>
                    </form>
                    <form method="POST" action="{{ route('doctor.appointments.reject', $appt) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn-outline" style="color:#dc2626; border-color:#fca5a5;">Reject</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="empty-schedule">No pending appointments.</p>
        @endforelse
    </div>

</div>

</div>

@endsection
