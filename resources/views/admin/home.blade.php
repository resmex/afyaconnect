@extends('layouts.admin')
@section('title', 'Admin Dashboard — AfyaConnect')

@section('content')

<div class="page-header">
    <h1>System Dashboard</h1>
    <p>Platform overview for AfyaConnect administrators.</p>
</div>

@if (session('success'))
    <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; padding:12px 16px; margin-bottom:16px; color:#166534; font-size:14px;">{{ session('success') }}</div>
@endif

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-val" style="color:#16a34a;">{{ number_format($stats['total_users']) }}</div>
        <div class="stat-label">Total users</div>
    </div>
    <div class="stat-card">
        <div class="stat-val" style="color:#2563eb;">{{ number_format($stats['patients']) }}</div>
        <div class="stat-label">Patients</div>
    </div>
    <div class="stat-card">
        <div class="stat-val" style="color:#7c3aed;">{{ number_format($stats['doctors']) }}</div>
        <div class="stat-label">Doctors</div>
    </div>
    <div class="stat-card">
        <div class="stat-val" style="color:#d97706;">{{ number_format($stats['nurses']) }}</div>
        <div class="stat-label">Nurses</div>
    </div>
    <div class="stat-card">
        <div class="stat-val" style="color:#0891b2;">{{ number_format($stats['therapists']) }}</div>
        <div class="stat-label">Therapists</div>
    </div>
    <div class="stat-card">
        <div class="stat-val">{{ number_format($stats['facilities']) }}</div>
        <div class="stat-label">Facilities</div>
    </div>
    <div class="stat-card">
        <div class="stat-val">{{ number_format($stats['appointments']) }}</div>
        <div class="stat-label">Appointments</div>
    </div>
    <div class="stat-card">
        <div class="stat-val">{{ number_format($stats['service_requests']) }}</div>
        <div class="stat-label">Service requests</div>
    </div>
    <div class="stat-card">
        <div class="stat-val">{{ number_format($stats['lab_bookings']) }}</div>
        <div class="stat-label">Lab bookings</div>
    </div>
    <div class="stat-card">
        <div class="stat-val">{{ number_format($stats['medicine_requests']) }}</div>
        <div class="stat-label">Medicine requests</div>
    </div>
    <div class="stat-card">
        <div class="stat-val" style="color:#dc2626;">{{ number_format($stats['pending_approvals']) }}</div>
        <div class="stat-label">Providers registered</div>
    </div>
</div>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">

    <div class="card" style="padding:0; overflow:hidden;">
        <div class="card-head" style="padding:16px 20px;">
            <h3>Recent users</h3>
            <a href="{{ route('admin.users') }}" style="font-size:13px; color:#16a34a; font-weight:600;">View all →</a>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Role</th>
                    <th>Joined</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentUsers as $u)
                    <tr>
                        <td style="font-weight:600;">{{ $u->first_name }} {{ $u->last_name }}</td>
                        <td><span class="badge badge-gray" style="text-transform:capitalize;">{{ str_replace('_',' ', $u->role) }}</span></td>
                        <td style="color:#6b7280; white-space:nowrap;">{{ $u->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" style="text-align:center; color:#6b7280; padding:24px;">No users yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card" style="padding:0; overflow:hidden;">
        <div class="card-head" style="padding:16px 20px;">
            <h3>Recent appointments</h3>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Facility</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentAppointments as $appt)
                    <tr>
                        <td style="font-weight:600;">{{ $appt->patient?->first_name }} {{ $appt->patient?->last_name }}</td>
                        <td style="color:#6b7280;">{{ $appt->facility?->name ?? '—' }}</td>
                        <td>
                            @php $cls = match($appt->status) { 'completed' => 'badge-green', 'cancelled' => 'badge-red', 'pending' => 'badge-gray', default => 'badge-blue' }; @endphp
                            <span class="badge {{ $cls }}">{{ ucfirst($appt->status) }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" style="text-align:center; color:#6b7280; padding:24px;">No appointments yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
