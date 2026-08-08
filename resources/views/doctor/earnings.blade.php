@extends('layouts.doctor')
@section('title', 'Earnings — AfyaConnect')

@section('content')

<div class="page-header">
    <h1>Earnings</h1>
    <p>Income from completed consultations.</p>
</div>

<div class="stat-grid" style="grid-template-columns: repeat(4, 1fr);">

    <div class="stat-card">
        <div class="stat-head"><span class="stat-label">AfyaConnect wallet</span></div>
        <div class="stat-value">TSh {{ number_format($walletBalance) }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-head">
            <span class="stat-label">This month</span>
            <span class="stat-icon c-green">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                    <line x1="12" y1="1" x2="12" y2="23"/>
                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                </svg>
            </span>
        </div>
        <div class="stat-value">TSh {{ number_format($thisMonth) }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-head">
            <span class="stat-label">Pending payout</span>
            <span class="stat-icon c-blue">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                    <rect x="2" y="5" width="20" height="14" rx="2"/>
                    <line x1="2" y1="10" x2="22" y2="10"/>
                </svg>
            </span>
        </div>
        <div class="stat-value">TSh {{ number_format($pendingPayout) }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-head">
            <span class="stat-label">Avg / consult</span>
            <span class="stat-icon c-green">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                    <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/>
                    <polyline points="17 6 23 6 23 12"/>
                </svg>
            </span>
        </div>
        <div class="stat-value">TSh {{ number_format($avgConsult) }}</div>
    </div>

</div>

<div class="card">
    <h3 style="font-size:1.05rem; font-weight:700; margin-bottom:18px;">
        Last 7 days
    </h3>

    @php
        $maxAmount = collect($dailyEarnings)->max('amount') ?: 1;
    @endphp

    <div class="bar-chart">
        @foreach ($dailyEarnings as $day)
            @php
                $heightPct = ($day['amount'] / $maxAmount) * 100;
            @endphp

            <div class="bar-col" title="TSh {{ number_format($day['amount']) }}">
                <div class="bar" style="height: {{ $heightPct }}%;"></div>
            </div>
        @endforeach
    </div>

    <div class="bar-day-labels">
        @foreach ($dailyEarnings as $day)
            <span>{{ $day['label'] }}</span>
        @endforeach
    </div>
</div>

@endsection
