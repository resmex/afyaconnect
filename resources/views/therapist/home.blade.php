@extends('layouts.therapist')
@section('title', 'Therapist Dashboard — AfyaConnect')

@section('content')

<div class="page-header">
    <div>
        <h1>Therapist Dashboard</h1>
        <p>Welcome back, {{ auth()->user()->first_name }}.</p>
    </div>
</div>

@if (session('success'))
    <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; padding:12px 16px; margin-bottom:16px; color:#166534; font-size:14px;">{{ session('success') }}</div>
@endif

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-head"><span class="stat-label">Completed sessions</span></div>
        <div class="stat-value" style="color:#16a34a;">{{ $stats['completed'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-head"><span class="stat-label">Active sessions</span></div>
        <div class="stat-value" style="color:#2563eb;">{{ $stats['active'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-head"><span class="stat-label">New requests</span></div>
        <div class="stat-value" style="color:#d97706;">{{ $stats['pending'] }}</div>
    </div>
</div>

<div class="split-layout">

    <div class="card">
        <div class="card-head">
            <h3>New therapy requests</h3>
            <a href="{{ route('therapist.jobs') }}" style="color:#18a258; font-size:13.5px; font-weight:600;">View all</a>
        </div>
        @forelse ($pendingRequests as $req)
            <div class="list-row">
                <div>
                    <div class="list-row-title" style="text-transform:capitalize;">{{ str_replace('_', ' ', $req->service_type) }}</div>
                    <div class="list-row-sub">{{ $req->client_name }}{{ $req->service_address ? ' · ' . $req->service_address : '' }}</div>
                    @if ($req->preferred_date)
                        <div style="font-size:12.5px; color:#374151; margin-top:3px;">{{ $req->preferred_date->format('D, d M') }}</div>
                    @endif
                    <div style="font-size:12px; color:#9ca3af; margin-top:4px;">{{ $req->created_at->diffForHumans() }}</div>
                </div>
                <span class="badge badge-gray">Pending</span>
            </div>
        @empty
            <p style="font-size:13.5px; color:#6b7280;">No pending requests.</p>
        @endforelse
    </div>

    <div class="card">
        <div class="card-head">
            <h3>My active sessions</h3>
        </div>
        @forelse ($myJobs as $job)
            <div class="list-row">
                <div>
                    <div class="list-row-title" style="text-transform:capitalize;">{{ str_replace('_', ' ', $job->service_type) }}</div>
                    <div class="list-row-sub">{{ $job->client_name }}</div>
                </div>
                <span class="badge badge-blue">{{ ucfirst(str_replace('_', ' ', $job->status)) }}</span>
            </div>
        @empty
            <p style="font-size:13.5px; color:#6b7280;">No active sessions.</p>
        @endforelse
    </div>

</div>

@endsection
