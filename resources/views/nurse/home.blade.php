@extends('layouts.nurse')
@section('title', 'Nurse Dashboard — AfyaConnect')

@section('content')

<div class="page-header">
    <h1>Karibu, {{ $user->first_name }}</h1>
    <p>{{ $stats['new_jobs'] }} new service requests available.</p>
</div>

@if (session('success'))
    <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; padding:12px 16px; margin-bottom:16px; color:#166534; font-size:14px;">{{ session('success') }}</div>
@endif

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-head"><span class="stat-label">New jobs</span></div>
        <div class="stat-value">{{ $stats['new_jobs'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-head"><span class="stat-label">Active</span></div>
        <div class="stat-value">{{ $stats['active'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-head"><span class="stat-label">Completed</span></div>
        <div class="stat-value">{{ $stats['completed'] }}</div>
    </div>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-head">
        <h3>New requests nearby</h3>
    </div>

    @forelse ($pendingRequests as $req)
        <div class="list-row">
            <div>
                <div class="list-row-title" style="text-transform:capitalize;">{{ str_replace('_',' ',$req->service_type) }}</div>
                <div class="list-row-sub">{{ $req->client_name }} · {{ $req->service_address }}</div>
                @if ($req->preferred_date)
                    <div class="list-row-sub">📅 {{ $req->preferred_date->format('D, d M Y') }}</div>
                @endif
                <div class="list-row-sub">{{ $req->created_at->diffForHumans() }}</div>
            </div>
            <span class="badge badge-gray">Pending</span>
        </div>
    @empty
        <p style="color:#6b7280; font-size:14px;">No pending requests right now.</p>
    @endforelse
</div>

<div class="card">
    <div class="card-head">
        <h3>My active jobs</h3>
    </div>
    @forelse ($myJobs as $job)
        <div class="list-row">
            <div>
                <div class="list-row-title" style="text-transform:capitalize;">{{ str_replace('_',' ',$job->service_type) }}</div>
                <div class="list-row-sub">{{ $job->client_name }} · {{ $job->service_address }}</div>
                @if ($job->price > 0)
                    <div class="list-row-sub" style="margin-top:2px;">
                        <strong>TZS {{ number_format($job->price) }}</strong>
                        @php $jp = $job->payment @endphp
                        @if ($jp && $jp->status === 'paid')
                            <span class="badge badge-green" style="font-size:10px;padding:2px 7px;margin-left:4px;">Paid</span>
                        @elseif ($jp && $jp->status === 'pending')
                            <span class="badge badge-gray" style="font-size:10px;padding:2px 7px;margin-left:4px;">Unpaid</span>
                        @endif
                    </div>
                @endif
            </div>
            <span class="badge badge-blue">{{ $job->status }}</span>
        </div>
    @empty
        <p style="color:#6b7280; font-size:14px;">No active jobs.</p>
    @endforelse
</div>

@endsection
