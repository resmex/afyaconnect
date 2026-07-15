@extends('layouts.patient')

@section('title', 'Complete Payment — AfyaConnect')

@section('extra-styles')
<style>
.pay-wrap {
    max-width: 560px;
    margin: 32px auto;
    padding: 0 16px 60px;
}
.back-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #6b7280;
    font-size: 13px;
    margin-bottom: 18px;
    text-decoration: none;
}
.back-link:hover { color: #111; }
.pay-title {
    font-size: 1.25rem;
    font-weight: 700;
    margin-bottom: 20px;
    color: #111827;
}
.invoice-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 16px;
}
.invoice-section-title {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .7px;
    color: #6b7280;
    padding: 12px 20px 8px;
    background: #f9fafb;
    border-bottom: 1px solid #e5e7eb;
}
.invoice-table {
    width: 100%;
    border-collapse: collapse;
}
.invoice-table tr td {
    padding: 11px 20px;
    font-size: 14px;
    border-bottom: 1px solid #f3f4f6;
    vertical-align: middle;
}
.invoice-table tr:last-child td { border-bottom: none; }
.invoice-table .lbl { color: #6b7280; width: 45%; }
.invoice-table .val { font-weight: 600; color: #111827; text-align: right; }
.invoice-table .val.mono { font-family: monospace; font-weight: 500; font-size: 13px; }
.invoice-table .val.amount { font-size: 1.15rem; color: #16a34a; }
.pay-status-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}
.ps-paid      { background: #f0fdf4; color: #16a34a; }
.ps-pending   { background: #fefce8; color: #a16207; }
.ps-failed    { background: #fef2f2; color: #dc2626; }
.ps-cancelled { background: #f3f4f6; color: #4b5563; }
.pay-form-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 16px;
}
.pay-form-body { padding: 20px; }
.form-row { margin-bottom: 16px; }
.form-row label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #374151;
    margin-bottom: 6px;
}
.form-row label .hint { color: #9ca3af; font-weight: 400; }
.form-row input[type=tel] {
    width: 100%;
    border: 1.5px solid #d1d5db;
    border-radius: 8px;
    padding: 10px 14px;
    font-size: 15px;
    font-family: inherit;
    transition: border-color .15s;
}
.form-row input[type=tel]:focus {
    outline: none;
    border-color: #16a34a;
    box-shadow: 0 0 0 3px rgba(22,163,74,.1);
}
.hint-box {
    background: #f9fafb;
    border-radius: 8px;
    padding: 11px 14px;
    font-size: 13px;
    color: #6b7280;
    line-height: 1.55;
    margin-top: 8px;
}
.pay-btn {
    display: block;
    width: 100%;
    background: #16a34a;
    color: #fff;
    border: none;
    border-radius: 10px;
    padding: 13px 0;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: background .15s;
    font-family: inherit;
    margin-top: 18px;
}
.pay-btn:hover { background: #166534; }
.pay-btn:disabled { opacity: .55; cursor: not-allowed; }
.paid-box {
    text-align: center;
    padding: 28px 20px;
}
.paid-icon { font-size: 2.5rem; margin-bottom: 10px; }
.paid-title { font-size: 1.1rem; font-weight: 700; color: #16a34a; margin-bottom: 4px; }
.paid-sub { color: #6b7280; font-size: 13px; margin-bottom: 20px; }
.alert-box {
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 14px;
    margin-bottom: 16px;
}
.alert-info    { background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; }
.alert-error   { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }
.alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; }
</style>
@endsection

@section('content')
<div class="pay-wrap">

    <a href="{{ url()->previous(route($payment->getRedirectRoute())) }}" class="back-link">← Back</a>

    <div class="pay-title">Complete Your Payment</div>

    {{-- Alerts --}}
    @if (session('info'))
        <div class="alert-box alert-info">{{ session('info') }}</div>
    @endif
    @if (session('success'))
        <div class="alert-box alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert-box alert-error">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert-box alert-error">
            @foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach
        </div>
    @endif

    {{-- Payment Details --}}
    <div class="invoice-card">
        <div class="invoice-section-title">Payment Details</div>
        <table class="invoice-table">
            <tr>
                <td class="lbl">Reference</td>
                <td class="val mono">{{ $payment->reference }}</td>
            </tr>
            <tr>
                <td class="lbl">Amount</td>
                <td class="val amount">TZS {{ number_format((float) $payment->amount, 0) }}</td>
            </tr>
            <tr>
                <td class="lbl">Currency</td>
                <td class="val">{{ $payment->currency ?? 'TZS' }}</td>
            </tr>
            <tr>
                <td class="lbl">Status</td>
                <td class="val">
                    @php
                        $statusClass = match($payment->status) {
                            'paid'      => 'ps-paid',
                            'failed'    => 'ps-failed',
                            'cancelled' => 'ps-cancelled',
                            default     => 'ps-pending',
                        };
                        $statusLabel = match($payment->status) {
                            'paid'      => '✓ Paid',
                            'failed'    => '✗ Failed',
                            'cancelled' => 'Cancelled',
                            default     => 'Awaiting Payment',
                        };
                    @endphp
                    <span class="pay-status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
                </td>
            </tr>
        </table>
    </div>

    {{-- Item Details --}}
    <div class="invoice-card">
        <div class="invoice-section-title">Item Details</div>
        <table class="invoice-table">
            <tr>
                <td class="lbl">Item</td>
                <td class="val">{{ $payment->getDescription() }}</td>
            </tr>
            @if ($payable && isset($payable->price) && $payable->price > 0)
            <tr>
                <td class="lbl">Unit price</td>
                <td class="val">TZS {{ number_format((float) $payable->price, 0) }}</td>
            </tr>
            @endif
        </table>
    </div>

    {{-- Patient Details --}}
    <div class="invoice-card">
        <div class="invoice-section-title">Patient Details</div>
        <table class="invoice-table">
            <tr>
                <td class="lbl">Name</td>
                <td class="val">{{ $user->name }}</td>
            </tr>
            <tr>
                <td class="lbl">Email</td>
                <td class="val">{{ $user->email }}</td>
            </tr>
            @if ($user->phone)
            <tr>
                <td class="lbl">Phone</td>
                <td class="val">{{ $user->phone }}</td>
            </tr>
            @endif
        </table>
    </div>

    {{-- Paid state --}}
    @if ($payment->status === 'paid')
        <div class="invoice-card">
            <div class="paid-box">
                <div class="paid-icon">✅</div>
                <div class="paid-title">Payment Confirmed</div>
                @if ($payment->paid_at)
                    <div class="paid-sub">Paid on {{ $payment->paid_at->format('d M Y, H:i') }}</div>
                @endif
                <a href="{{ route($payment->getRedirectRoute()) }}" class="btn-primary" style="display:inline-flex;">
                    View Booking →
                </a>
            </div>
        </div>

    {{-- Pay form --}}
    @else
        <div class="pay-form-card">
            <div class="invoice-section-title">Payment Method</div>
            <div class="pay-form-body">
                <form method="POST" action="{{ route('payments.pay', $payment) }}" id="payForm">
                    @csrf

                    <div class="form-row">
                        <label for="phone">
                            Phone Number <span style="color:#dc2626;">*</span>
                        </label>
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            placeholder="e.g. 0712 345 678"
                            value="{{ old('phone', $user->phone) }}"
                            autocomplete="tel"
                            required
                        >
                    </div>

                    <button type="submit" class="pay-btn" id="payBtn">
                        Pay TZS {{ number_format((float) $payment->amount, 0) }}
                    </button>
                </form>
            </div>
        </div>

        @if ($payment->trx_id)
            <div style="text-align:center;margin-top:8px;">
                <p style="font-size:13px;color:#6b7280;margin-bottom:10px;">
                    Already paid? Verify the payment status:
                </p>
                <form method="POST" action="{{ route('payments.verify', $payment) }}">
                    @csrf
                    <button type="submit" class="btn-outline" style="font-size:13px;">
                        Verify Payment Status
                    </button>
                </form>
            </div>
        @endif
    @endif

</div>
@endsection

@section('scripts')
<script>
document.getElementById('payForm')?.addEventListener('submit', function () {
    const btn = document.getElementById('payBtn');
    btn.disabled = true;
    btn.textContent = 'Redirecting to payment…';
});
</script>
@endsection
