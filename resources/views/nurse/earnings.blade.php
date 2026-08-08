@extends('layouts.nurse')
@section('title', 'Earnings — AfyaConnect')

@section('content')

<div class="page-header">
    <h1>Earnings</h1>
    <p>Your income from completed home nurse jobs.</p>
</div>

<div class="stat-grid">

    <div class="stat-card">
        <div class="stat-head"><span class="stat-label">AfyaConnect wallet</span></div>
        <div class="stat-value">TSh {{ number_format($walletBalance) }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-head">
            <span class="stat-label">This week</span>
        </div>
        <div class="stat-value">TSh {{ number_format($thisWeek) }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-head">
            <span class="stat-label">Jobs done</span>
        </div>
        <div class="stat-value">{{ $jobsDone }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-head">
            <span class="stat-label">Rating</span>
        </div>
        <div class="stat-value">
            @if ($rating !== null)
                {{ $rating }} ★
            @else
                <span style="font-size:14px;color:#9ca3af;">Not rated yet</span>
            @endif
        </div>
    </div>

</div>

@if ($pendingPayout)
    <div class="info-banner">
        Next payout: <strong>{{ $pendingPayout->payout_date ? $pendingPayout->payout_date->format('D, d M Y') : 'TBD' }}</strong> ·
        TSh {{ number_format($pendingPayout->amount) }}
        @if ($pendingPayout->method) via {{ $pendingPayout->method }} @endif
    </div>
@else
    <div class="info-banner" style="background:#f9fafb; color:#6b7280; border-color:#e5e7eb;">
        No pending payout. Completed jobs will be processed on the next payout cycle.
    </div>
@endif

@endsection
