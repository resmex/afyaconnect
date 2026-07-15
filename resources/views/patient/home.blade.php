@extends('layouts.patient')
@section('title', 'Dashboard — AfyaConnect')

@section('content')

<x-alerts />

<div class="hero-banner">
    <div>
        <div class="eyebrow">KARIBU SANA</div>
        <h2>Hello, {{ $user->first_name }}</h2>
        <p>Find care, book a visit, or request help from home.</p>
    </div>
    <a href="{{ route('patient.nearby') }}" class="hero-cta">{{ __('messages.nearby_facilities') }}</a>
</div>

<div class="quick-grid">
    <a href="{{ route('patient.nearby') }}" class="quick-card">
        <div class="icon-circle c-green">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>
            </svg>
        </div>
        <div class="qc-title">{{ __('messages.nearby_facilities') }}</div>
    </a>
    <a href="{{ route('patient.appointments') }}" class="quick-card">
        <div class="icon-circle c-green">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
        </div>
        <div class="qc-title">{{ __('messages.appointments') }}</div>
    </a>
    <a href="{{ route('patient.service-requests.create') }}" class="quick-card">
        <div class="icon-circle c-blue">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
        </div>
        <div class="qc-title">{{ __('messages.request_service') }}</div>
    </a>
    <a href="{{ route('patient.lab-bookings.create') }}" class="quick-card">
        <div class="icon-circle c-amber">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 2v6l-3 8a2 2 0 0 0 2 3h8a2 2 0 0 0 2-3l-3-8V2"/><line x1="8" y1="2" x2="16" y2="2"/>
            </svg>
        </div>
        <div class="qc-title">{{ __('messages.book_lab_test') }}</div>
    </a>
    <a href="{{ route('patient.medicine-requests.create') }}" class="quick-card">
        <div class="icon-circle c-blue">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10.5 20.5L3.5 13.5a5 5 0 0 1 7-7l7 7a5 5 0 0 1-7 7z"/><line x1="8.5" y1="8.5" x2="15.5" y2="15.5"/>
            </svg>
        </div>
        <div class="qc-title">{{ __('messages.order_medicine') }}</div>
    </a>
    <a href="{{ route('patient.addresses.index') }}" class="quick-card">
        <div class="icon-circle c-green">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>
            </svg>
        </div>
        <div class="qc-title">{{ __('messages.my_addresses') }}</div>
    </a>
</div>

<div class="split-layout">

    <div class="card">
        <div class="card-head">
            <h3>Upcoming appointments</h3>
            <a href="{{ route('patient.appointments') }}" class="card-link">View all</a>
        </div>

        @forelse ($upcomingAppointments as $appt)
            <div class="list-row">
                <div>
                    <div class="list-row-title">{{ $appt->facility?->name ?? 'Appointment' }}</div>
                    <div class="list-row-sub">{{ $appt->service?->name ?? '' }}</div>
                    <div class="list-row-sub">{{ $appt->scheduled_at?->format('D, d M Y — H:i') }}</div>
                </div>
                <x-status-badge :status="$appt->status" />
            </div>
        @empty
            <x-empty-state message="No upcoming appointments." action="Book now" :action-url="route('patient.appointments')" />
        @endforelse
    </div>

    <div>
        <div class="card" style="margin-bottom:16px;">
            <div class="card-head">
                <h3>My stats</h3>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                <div style="text-align:center; padding:14px; background:#f9fafb; border-radius:10px;">
                    <div style="font-size:22px; font-weight:700; color:#16a34a;">{{ $stats['appointments'] }}</div>
                    <div style="font-size:12px; color:#6b7280; margin-top:2px;">Appointments</div>
                </div>
                <div style="text-align:center; padding:14px; background:#f9fafb; border-radius:10px;">
                    <div style="font-size:22px; font-weight:700; color:#2563eb;">{{ $stats['service_requests'] }}</div>
                    <div style="font-size:12px; color:#6b7280; margin-top:2px;">Service requests</div>
                </div>
                <div style="text-align:center; padding:14px; background:#f9fafb; border-radius:10px;">
                    <div style="font-size:22px; font-weight:700; color:#d97706;">{{ $stats['lab_bookings'] }}</div>
                    <div style="font-size:12px; color:#6b7280; margin-top:2px;">Lab bookings</div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-head">
                <h3>Recent service requests</h3>
                <a href="{{ route('patient.service-requests.index') }}" class="card-link">View all</a>
            </div>
            @forelse ($recentServiceRequests as $req)
                <div class="list-row">
                    <div>
                        <div class="list-row-title" style="text-transform:capitalize;">{{ str_replace('_', ' ', $req->service_type) }}</div>
                        <div class="list-row-sub">{{ $req->created_at->diffForHumans() }}</div>
                    </div>
                    <x-status-badge :status="$req->status" />
                </div>
            @empty
                <p style="color:#6b7280; font-size:13.5px;">No service requests yet.</p>
            @endforelse
        </div>
    </div>

</div>

@endsection
