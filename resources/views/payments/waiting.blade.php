@extends('layouts.patient')

@section('title', 'Waiting for Payment — AfyaConnect')

@section('extra-styles')
<style>
.wait-wrap {
    max-width: 460px;
    margin: 60px auto;
    padding: 0 16px;
    text-align: center;
}
.wait-icon { font-size: 3rem; margin-bottom: 16px; animation: pulse 2s infinite; }
@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.5} }
.wait-title { font-size: 1.4rem; font-weight: 700; margin-bottom: 10px; }
.wait-sub { color: #6b7280; font-size: 15px; line-height: 1.6; margin-bottom: 28px; }
.wait-ref {
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 10px 20px;
    font-family: monospace;
    font-size: 14px;
    color: #374151;
    margin-bottom: 28px;
    display: inline-block;
}
.wait-actions { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
</style>
@endsection

@section('content')
<div class="wait-wrap">
    <div class="wait-icon">📱</div>
    <div class="wait-title">Check Your Phone</div>
    <div class="wait-sub">
        An STK push has been sent to your mobile phone.<br>
        Enter your PIN to complete the payment of
        <strong>TZS {{ number_format((float) $payment->amount, 0) }}</strong>.
    </div>

    <div class="wait-ref">Ref: {{ $payment->reference }}</div>

    <div class="wait-actions">
        <form method="POST" action="{{ route('payments.verify', $payment) }}">
            @csrf
            <button type="submit" class="btn-primary">I've Paid — Verify</button>
        </form>
        <a href="{{ route('payments.show', $payment) }}" class="btn-outline">Go Back</a>
    </div>
</div>
@endsection
