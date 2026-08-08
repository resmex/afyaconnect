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
.form-row input[type=tel], .form-row input[type=text], .form-row input[type=password], .form-row select {
    width: 100%;
    border: 1.5px solid #d1d5db;
    border-radius: 8px;
    padding: 10px 14px;
    font-size: 15px;
    font-family: inherit;
    transition: border-color .15s;
}
.form-row input[type=tel]:focus, .form-row input[type=text]:focus, .form-row input[type=password]:focus, .form-row select:focus {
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
.method-select-hidden { position:absolute!important; width:1px!important; height:1px!important; opacity:0!important; pointer-events:none!important; }
.method-picker { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
.method-option { display:flex; align-items:center; gap:11px; width:100%; padding:11px 12px; border:1.5px solid #e5e7eb; border-radius:12px; background:#fff; color:#1f2937; cursor:pointer; text-align:left; font:600 13px inherit; transition:.15s; }
.method-option:hover { border-color:#86efac; background:#f8fffa; transform:translateY(-1px); }
.method-option.active { border-color:#16a34a; background:#f0fdf4; box-shadow:0 0 0 2px rgba(22,163,74,.1); }
.method-icon { width:44px; height:34px; flex:0 0 44px; padding:4px; overflow:hidden; border-radius:10px; display:inline-flex; align-items:center; justify-content:center; font-size:11px; font-weight:800; }
.method-icon img { display:block; width:100%; height:100%; object-fit:contain; }
.method-icon.airtel { background:#fee2e2; color:#dc2626; }.method-icon.mixx { background:#e0f2fe; color:#0369a1; }.method-icon.mpesa { background:#dcfce7; color:#15803d; }.method-icon.halo { background:#fef3c7; color:#b45309; }.method-icon.bank { background:#ede9fe; color:#6d28d9; }
.method-arrow { margin-left:auto; color:#9ca3af; font-size:18px; line-height:1; }.method-option.active .method-arrow { color:#16a34a; transform:translateX(2px); }
@media(max-width:520px){.method-picker{grid-template-columns:1fr}}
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
                        <label for="method">Choose payment method <span style="color:#dc2626;">*</span></label>
                        <select id="method" name="method" class="method-select-hidden" required aria-label="Payment method">
                            <option value="">Select a method</option>
                            <option value="airtel_money" @selected(old('method') === 'airtel_money')>Airtel Money</option>
                            <option value="mixx_by_yas" @selected(old('method') === 'mixx_by_yas')>Mixx by Yas</option>
                            <option value="mpesa" @selected(old('method') === 'mpesa')>M-Pesa</option>
                            <option value="halopesa" @selected(old('method') === 'halopesa')>HaloPesa</option>
                            <option value="bank" @selected(old('method') === 'bank')>Bank payment</option>
                        </select>
                        <div class="method-picker">
                            <button type="button" class="method-option" data-method="airtel_money"><span class="method-icon airtel"><img src="{{ asset('logo/airtel-money.png') }}" alt="Airtel Money"></span><span>Airtel Money</span><span class="method-arrow">→</span></button>
                            <button type="button" class="method-option" data-method="mixx_by_yas"><span class="method-icon mixx"><img src="{{ asset('logo/Mixx_by_Yas.jpg') }}" alt="Mixx by Yas"></span><span>Mixx by Yas</span><span class="method-arrow">→</span></button>
                            <button type="button" class="method-option" data-method="mpesa"><span class="method-icon mpesa"><img src="{{ asset('logo/mpesa.png') }}" alt="M-Pesa"></span><span>M-Pesa</span><span class="method-arrow">→</span></button>
                            <button type="button" class="method-option" data-method="halopesa"><span class="method-icon halo"><img src="{{ asset('logo/Halopesa.png') }}" alt="HaloPesa"></span><span>HaloPesa</span><span class="method-arrow">→</span></button>
                            <button type="button" class="method-option" data-method="bank" style="grid-column:1/-1"><span class="method-icon bank">▣</span><span>Bank card</span><span class="method-arrow">→</span></button>
                        </div>
                    </div>

                    <div class="form-row" id="phoneRow">
                        <label for="phone">
                            Mobile-money phone number <span style="color:#dc2626;">*</span>
                        </label>
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            placeholder="e.g. 0712 345 678"
                            value="{{ old('phone', $user->phone) }}"
                            autocomplete="tel"
                        >
                    </div>

                    <div id="bankFields" style="display:none;">
                        <div class="form-row">
                            <label for="cardholder_name">Name on card <span style="color:#dc2626;">*</span></label>
                            <input type="text" id="cardholder_name" name="cardholder_name" value="{{ old('cardholder_name') }}" autocomplete="cc-name" maxlength="100" placeholder="As printed on the card">
                        </div>
                        <div class="form-row">
                            <label for="card_number">Card number <span style="color:#dc2626;">*</span></label>
                            <input type="text" id="card_number" name="card_number" value="{{ old('card_number') }}" autocomplete="cc-number" inputmode="numeric" maxlength="23" placeholder="1234 5678 9012 3456">
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                            <div class="form-row">
                                <label for="card_expiry">Expiry date <span style="color:#dc2626;">*</span></label>
                                <input type="text" id="card_expiry" name="card_expiry" value="{{ old('card_expiry') }}" autocomplete="cc-exp" inputmode="numeric" maxlength="5" placeholder="MM/YY">
                            </div>
                            <div class="form-row">
                                <label for="card_cvv">CVV <span style="color:#dc2626;">*</span></label>
                                <input type="password" id="card_cvv" name="card_cvv" autocomplete="cc-csc" inputmode="numeric" maxlength="4" placeholder="123">
                            </div>
                        </div>
                        <div style="font-size:12px;color:#6b7280;margin:-4px 0 16px;">Your card details are used only to authorize this payment and are not saved.</div>
                    </div>

                    <button type="submit" class="pay-btn" id="payBtn">
                        Pay TZS {{ number_format((float) $payment->amount, 0) }}
                    </button>
                </form>
            </div>
        </div>

    @endif

</div>
@endsection

@section('scripts')
<script>
const method = document.getElementById('method');
const phone = document.getElementById('phone');
const phoneRow = document.getElementById('phoneRow');
const bankFields = document.getElementById('bankFields');
const bankInputs = bankFields?.querySelectorAll('input') || [];
function updatePaymentFields() {
    const isBank = method?.value === 'bank';
    if (phoneRow) phoneRow.style.display = isBank ? 'none' : '';
    if (phone) phone.required = !isBank;
    if (bankFields) bankFields.style.display = isBank ? '' : 'none';
    bankInputs.forEach(input => input.required = isBank);
}
method?.addEventListener('change', updatePaymentFields);
document.querySelectorAll('.method-option').forEach(button => button.addEventListener('click', () => {
    method.value = button.dataset.method;
    document.querySelectorAll('.method-option').forEach(option => option.classList.toggle('active', option === button));
    updatePaymentFields();
}));
if (method?.value) document.querySelector(`.method-option[data-method="${method.value}"]`)?.classList.add('active');
updatePaymentFields();
document.getElementById('card_number')?.addEventListener('input', event => {
    event.target.value = event.target.value.replace(/\D/g, '').slice(0, 19).replace(/(.{4})/g, '$1 ').trim();
});
document.getElementById('card_expiry')?.addEventListener('input', event => {
    const digits = event.target.value.replace(/\D/g, '').slice(0, 4);
    event.target.value = digits.length > 2 ? `${digits.slice(0, 2)}/${digits.slice(2)}` : digits;
});
document.getElementById('card_cvv')?.addEventListener('input', event => {
    event.target.value = event.target.value.replace(/\D/g, '').slice(0, 4);
});
document.getElementById('payForm')?.addEventListener('submit', function () {
    const btn = document.getElementById('payBtn');
    btn.disabled = true;
    btn.textContent = method?.value === 'bank' ? 'Confirming demo bank payment…' : 'Connecting to BiasharaPay…';
});
</script>
@endsection
