@extends('layouts.patient')
@section('title', 'Dashboard — AfyaConnect')

@section('extra-styles')
<style>
.hero-banner{background:#257a5a!important;border-color:#257a5a!important}.hero-cta{background:#fff!important;border-color:#fff!important;color:#1f684d!important}.hero-cta:hover{background:#ecf7f1!important;border-color:#ecf7f1!important}.quick-grid{grid-template-columns:repeat(3,minmax(0,1fr))!important;gap:12px!important;margin:0!important}.quick-card{min-height:76px!important;border:1px solid var(--border)!important;border-radius:12px!important;padding:14px!important;display:flex!important;flex-direction:row!important;align-items:center!important;gap:11px!important}.quick-card:hover{background:var(--green-soft)!important;border-color:#b8ddcc!important;box-shadow:none!important}.quick-card .icon-circle{width:36px;height:36px;margin:0!important;border-radius:9px;flex:0 0 36px}.dashboard-services{margin-bottom:20px}.dashboard-services .card-head{margin-bottom:12px}.dashboard-lower{display:grid;grid-template-columns:1fr;gap:16px;align-items:start}.dashboard-lower>.card{width:100%}.stat-links{display:grid;grid-template-columns:1fr}.stat-link{display:flex;align-items:center;justify-content:space-between;padding:12px 4px;border-bottom:1px solid var(--border)}.stat-link:last-child{border-bottom:0}.stat-link:hover,.list-row-link:hover{background:var(--green-soft)}.stat-number{font-size:19px;font-weight:700;color:var(--green)}.list-row-link{color:inherit;text-decoration:none;border-radius:8px;padding-left:6px;padding-right:6px}@media(max-width:700px){.quick-grid{grid-template-columns:1fr!important}.hero-banner{align-items:flex-start;gap:18px;flex-direction:column}}
</style>
@endsection

@section('content')

<x-alerts />

<div class="hero-banner">
    <div>
        <div class="eyebrow">{{ strtoupper(__('messages.welcome')) }}</div>
        <h2>{{ __('messages.hello', ['name' => $user->first_name]) }}</h2>
        <p>{{ __('messages.welcome_message') }}</p>
    </div>
    <a href="{{ route('patient.nearby') }}" class="hero-cta">{{ __('messages.nearby_facilities') }}</a>
</div>

<div class="card dashboard-services">
<div class="card-head"><h3>{{ __('messages.care_services') }}</h3></div>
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
</div>

<div class="dashboard-lower">

    <div class="card">
        <div class="card-head">
            <h3>{{ __('messages.upcoming_appointments') }}</h3>
            <a href="{{ route('patient.appointments') }}" class="card-link">{{ __('messages.view_all') }}</a>
        </div>

        @forelse ($upcomingAppointments as $appt)
            <a href="{{ route('patient.appointments') }}" class="list-row list-row-link">
                <div>
                    <div class="list-row-title">{{ $appt->facility?->name ?? 'Appointment' }}</div>
                    <div class="list-row-sub">{{ $appt->service?->name ?? '' }}</div>
                    <div class="list-row-sub">{{ $appt->scheduled_at?->locale(app()->getLocale())->translatedFormat('D, d M Y — H:i') }}</div>
                </div>
                <x-status-badge :status="$appt->status" />
            </a>
        @empty
            <x-empty-state :message="__('messages.no_upcoming_appointments')" :action="__('messages.book_now')" :action-url="route('patient.appointments')" />
        @endforelse
    </div>

        <div class="card">
            <div class="card-head">
                <h3>{{ __('messages.my_stats') }}</h3>
            </div>
            <div class="stat-links">
                <a class="stat-link" href="{{ route('patient.appointments') }}"><span>{{ __('messages.appointments') }}</span><span class="stat-number">{{ $stats['appointments'] }}</span></a>
                <a class="stat-link" href="{{ route('patient.service-requests.index') }}"><span>{{ __('messages.service_requests') }}</span><span class="stat-number">{{ $stats['service_requests'] }}</span></a>
                <a class="stat-link" href="{{ route('patient.lab-bookings.index') }}"><span>{{ __('messages.lab_bookings') }}</span><span class="stat-number">{{ $stats['lab_bookings'] }}</span></a>
            </div>
        </div>
        <div class="card">
            <div class="card-head">
                <h3>{{ __('messages.recent_service_requests') }}</h3>
                <a href="{{ route('patient.service-requests.index') }}" class="card-link">{{ __('messages.view_all') }}</a>
            </div>
            @forelse ($recentServiceRequests as $req)
                <a href="{{ route('patient.service-requests.index') }}" class="list-row list-row-link">
                    <div>
                        <div class="list-row-title" style="text-transform:capitalize;">{{ str_replace('_', ' ', $req->service_type) }}</div>
                        <div class="list-row-sub">{{ $req->created_at->diffForHumans() }}</div>
                    </div>
                    <x-status-badge :status="$req->status" />
                </a>
            @empty
                <p style="color:#6b7280; font-size:13.5px;">{{ __('messages.no_service_requests') }}</p>
            @endforelse
        </div>
</div>

@endsection
