@extends('layouts.hospital')
@section('title', 'Hospital Dashboard — AfyaConnect')

@section('content')

<div class="page-header">
    <div>
        <h1>Hospital Dashboard</h1>
        <p>Overview for hospital administration.</p>
    </div>
</div>

@if (session('success'))
    <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; padding:12px 16px; margin-bottom:16px; color:#166534; font-size:14px;">{{ session('success') }}</div>
@endif

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-val">{{ $stats['total_appointments'] }}</div>
        <div class="stat-label">Total appointments</div>
    </div>
    <div class="stat-card">
        <div class="stat-val" style="color:#d97706;">{{ $stats['pending'] }}</div>
        <div class="stat-label">Pending</div>
    </div>
    <div class="stat-card">
        <div class="stat-val" style="color:#2563eb;">{{ $stats['confirmed'] }}</div>
        <div class="stat-label">Confirmed</div>
    </div>
    <div class="stat-card">
        <div class="stat-val" style="color:#16a34a;">{{ $stats['completed'] }}</div>
        <div class="stat-label">Completed</div>
    </div>
    <div class="stat-card">
        <div class="stat-val">{{ $stats['doctors'] }}</div>
        <div class="stat-label">Doctors</div>
    </div>
    <div class="stat-card">
        <div class="stat-val">{{ $stats['nurses'] }}</div>
        <div class="stat-label">Nurses</div>
    </div>
</div>

<div class="card" style="padding:0; overflow:hidden;">
    <div class="card-head" style="padding:16px 20px; margin-bottom:0;">
        <h3>Recent appointments</h3>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Patient</th>
                <th>Facility</th>
                <th>Service</th>
                <th>Scheduled</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($recentAppointments as $appt)
                <tr>
                    <td style="font-weight:600;">{{ $appt->patient?->first_name }} {{ $appt->patient?->last_name }}</td>
                    <td style="color:#6b7280;">{{ $appt->facility?->name ?? '—' }}</td>
                    <td style="color:#6b7280;">{{ $appt->service?->name ?? '—' }}</td>
                    <td style="color:#6b7280; white-space:nowrap;">{{ $appt->scheduled_at?->format('d M Y H:i') ?? '—' }}</td>
                    <td>
                        @php $cls = match($appt->status) { 'completed' => 'badge-green', 'cancelled' => 'badge-red', 'confirmed' => 'badge-blue', 'pending' => 'badge-gray', default => 'badge-blue' }; @endphp
                        <span class="badge {{ $cls }}">{{ ucfirst($appt->status) }}</span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center; color:#6b7280; padding:32px;">No appointments yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
