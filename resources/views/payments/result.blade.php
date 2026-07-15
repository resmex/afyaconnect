@extends('layouts.patient')

@section('title', 'Payment Result — AfyaConnect')

@section('extra-styles')
<style>
.result-wrap {
    max-width: 480px;
    margin: 60px auto;
    padding: 0 16px;
    text-align: center;
}
.result-icon {
    font-size: 3.5rem;
    margin-bottom: 16px;
    line-height: 1;
}
.result-title {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 8px;
}
.result-sub {
    color: #6b7280;
    font-size: 15px;
    margin-bottom: 28px;
    line-height: 1.55;
}
.result-ref {
    display: inline-block;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 10px 20px;
    font-family: monospace;
    font-size: 14px;
    color: #374151;
    margin-bottom: 28px;
}
.result-actions {
    display: flex;
    gap: 12px;
    justify-content: center;
    flex-wrap: wrap;
}
</style>
@endsection

@section('content')
<div class="result-wrap">

    @php
        $isSuccess  = in_array(strtolower($status), ['success', 'paid', 'completed']);
        $isCancelled = in_array(strtolower($status), ['cancelled', 'cancel']);
    @endphp

    @if ($isSuccess)
        <div class="result-icon">✅</div>
        <div class="result-title" style="color:#16a34a;">Payment Successful!</div>
        <div class="result-sub">
            Your payment has been received. You will receive a confirmation shortly.
        </div>
    @elseif ($isCancelled)
        <div class="result-icon">⚠️</div>
        <div class="result-title" style="color:#d97706;">Payment Cancelled</div>
        <div class="result-sub">
            You cancelled the payment. Your booking is still saved — you can complete payment anytime.
        </div>
    @else
        <div class="result-icon">❌</div>
        <div class="result-title" style="color:#dc2626;">Payment Failed</div>
        <div class="result-sub">
            Something went wrong with your payment. Please try again or use a different method.
        </div>
    @endif

    @if ($reference ?? $trxId ?? null)
        <div class="result-ref">
            Ref: {{ $reference ?? $trxId }}
        </div>
    @endif

    @if ($payment)
        <div class="result-actions">
            @if ($payment->status !== 'paid')
                <a href="{{ route('payments.show', $payment) }}" class="btn-primary">
                    Try Again
                </a>

                {{-- Verify button in case IPN already fired --}}
                <form method="POST" action="{{ route('payments.verify', $payment) }}">
                    @csrf
                    <button type="submit" class="btn-outline">Verify Payment</button>
                </form>
            @else
                <a href="{{ route($payment->getRedirectRoute()) }}" class="btn-primary">
                    View Booking
                </a>
            @endif
        </div>
    @else
        <div class="result-actions">
            <a href="{{ route('patient.dashboard') }}" class="btn-primary">Go to Dashboard</a>
        </div>
    @endif

</div>
@endsection
