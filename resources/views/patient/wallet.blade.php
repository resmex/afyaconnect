@extends('layouts.patient')
@section('title', 'Wallet — AfyaConnect')

@section('content')

<div class="page-header">
    <h1>Wallet &amp; payments</h1>
    <p>Top up via M-Pesa and view your transactions.</p>
</div>

{{-- ── Top 3 stat cards ── --}}
<div style="display:grid; grid-template-columns: 1.2fr 1fr 1fr; gap:16px; margin-bottom:24px;">

    {{-- Balance card (gradient) --}}
    <div style="background:linear-gradient(135deg,#18a258,#0d6b6b); border-radius:16px; padding:24px; color:#fff;">
        <div style="font-size:11px; font-weight:600; letter-spacing:0.06em; opacity:0.85; margin-bottom:10px;">WALLET BALANCE</div>
        <div style="font-size:1.9rem; font-weight:700; margin-bottom:4px;">TSh {{ number_format($balance ?? 23500) }}</div>
        <div style="font-size:13px; opacity:0.8; margin-bottom:18px;">{{ $phone ?? '+255 712 345 678' }}</div>
        <button class="hero-cta" style="padding:9px 16px;" onclick="document.getElementById('topup-modal').style.display='flex'">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;">
                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Top up
        </button>
    </div>

    <div class="card">
        <div style="font-size:11px; font-weight:600; letter-spacing:0.06em; color:#9ca3af; margin-bottom:10px;">THIS MONTH</div>
        <div style="font-size:1.6rem; font-weight:700; margin-bottom:4px;">TSh {{ number_format($spentThisMonth ?? 16500) }}</div>
        <div style="font-size:13px; color:#6b7280;">Spent on health services</div>
    </div>

    <div class="card">
        <div style="font-size:11px; font-weight:600; letter-spacing:0.06em; color:#9ca3af; margin-bottom:10px;">SAVED WITH INSURANCE</div>
        <div style="font-size:1.6rem; font-weight:700; color:#18a258; margin-bottom:4px;">TSh {{ number_format($savedWithInsurance ?? 38000) }}</div>
        <div style="font-size:13px; color:#6b7280;">NHIF coverage applied</div>
    </div>

</div>

{{-- ── Recent transactions ── --}}
<div class="card">
    <h3 style="font-size:1.05rem; font-weight:700; margin-bottom:6px;">Recent transactions</h3>

    @forelse ($transactions as $tx)
        @php($positive = $tx->type === 'credit')
        <div class="list-row">
            <div style="display:flex; align-items:center; gap:14px;">
                <div style="
                    width:38px; height:38px; border-radius:50%;
                    background:{{ $positive ? '#eafaf0' : '#eaf1ff' }};
                    display:flex; align-items:center; justify-content:center;
                ">
                    <svg viewBox="0 0 24 24" fill="none" stroke="{{ $positive ? '#18a258' : '#2563eb' }}" stroke-width="2" style="width:16px;height:16px;">
                        @if ($positive)
                            <line x1="17" y1="7" x2="7" y2="17"/><polyline points="17 17 7 17 7 7"/>
                        @else
                            <line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/>
                        @endif
                    </svg>
                </div>
                <div>
                    <div class="list-row-title">{{ $tx->description }}</div>
                    <div class="list-row-sub">{{ $tx->created_at->format('d M · H:i') }} · {{ $tx->reference }}</div>
                </div>
            </div>

            <div style="text-align:right;">
                <div style="font-weight:700; font-size:14.5px; color:{{ $positive ? '#18a258' : '#111827' }};">
                    TSh {{ $positive ? '+' : '-' }}{{ number_format((float) $tx->amount) }}
                </div>
                <span class="badge badge-green" style="margin-top:4px;">completed</span>
            </div>
        </div>
    @empty
        <div style="padding:22px 0;color:#6b7280;">No wallet transactions yet.</div>
    @endforelse

</div>

{{-- ── Top-up modal ── --}}
<div id="topup-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); align-items:center; justify-content:center; z-index:100;">
    <div class="card" style="max-width:380px; width:90%;">
        <h3 style="font-size:1.15rem; font-weight:700; margin-bottom:16px;">Top up wallet</h3>

        <form method="POST" action="{{ route('patient.wallet.topup') }}">
            @csrf
            <div class="form-group">
                <label for="amount">Amount (TSh)</label>
                <input type="number" id="amount" name="amount" placeholder="e.g. 20000" min="1000">
            </div>
            <div class="form-group">
                <label for="mpesa_phone">M-Pesa number</label>
                <input type="tel" id="mpesa_phone" name="mpesa_phone" placeholder="+255 7XX XXX XXX" value="{{ $phone ?? '' }}">
            </div>

            <div style="display:flex; gap:10px; margin-top:10px;">
                <button type="button" class="btn-outline" style="flex:1;" onclick="document.getElementById('topup-modal').style.display='none'">Cancel</button>
                <button type="submit" class="btn-primary" style="flex:1;">Confirm top-up</button>
            </div>
        </form>
    </div>
</div>

@endsection
