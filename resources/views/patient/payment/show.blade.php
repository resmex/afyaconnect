@extends('layouts.patient')
@section('title', 'Complete Payment — AfyaConnect')

@section('content')

<div class="page-header">
    <div>
        <h1>Complete payment</h1>
        <p>Review and confirm your payment below.</p>
    </div>
</div>

<x-alerts />

<div style="max-width:520px; margin:0 auto;">

    {{-- Already paid --}}
    @if ($existingPayment)
        <div class="card" style="text-align:center; padding:40px 32px;">
            <div style="width:64px; height:64px; background:#f0fdf4; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 20px;">
                <svg viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.5" style="width:32px;height:32px;">
                    <path d="M20 6L9 17l-5-5"/>
                </svg>
            </div>
            <h2 style="font-size:1.3rem; font-weight:700; color:#15803d; margin-bottom:8px;">Already Paid</h2>
            <p style="color:#6b7280; font-size:14.5px; margin-bottom:4px;">{{ $description }}</p>
            <p style="font-size:1.6rem; font-weight:800; color:#111827; margin:12px 0;">
                TSh {{ number_format($amount) }}
            </p>
            <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; padding:14px 18px; margin-bottom:24px; text-align:left; font-size:13.5px;">
                <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
                    <span style="color:#6b7280;">Reference</span>
                    <span style="font-family:monospace; font-weight:700; color:#111;">{{ $existingPayment->reference }}</span>
                </div>
                <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
                    <span style="color:#6b7280;">Method</span>
                    <span style="font-weight:600;">{{ strtoupper($existingPayment->method) }}</span>
                </div>
                <div style="display:flex; justify-content:space-between;">
                    <span style="color:#6b7280;">Paid at</span>
                    <span>{{ $existingPayment->paid_at?->format('d M Y, H:i') }}</span>
                </div>
            </div>
            <a href="{{ route($type === 'lab-booking' ? 'patient.lab-bookings.index' : ($type === 'medicine-request' ? 'patient.medicine-requests.index' : ($type === 'service-request' ? 'patient.service-requests.index' : 'patient.appointments'))) }}"
               class="btn-outline" style="font-size:14px;">
                Back to requests
            </a>
        </div>

    {{-- Payment form --}}
    @else
        <div class="card">
            <div class="card-head">
                <h3>Payment summary</h3>
            </div>

            {{-- Summary --}}
            <div style="background:#f9fafb; border:1px solid #e5e7eb; border-radius:10px; padding:16px 20px; margin-bottom:24px;">
                <p style="font-size:13.5px; color:#6b7280; margin-bottom:6px;">{{ $description }}</p>
                <p style="font-size:2rem; font-weight:800; color:#111827; letter-spacing:-0.5px;">
                    TSh {{ number_format($amount) }}
                </p>
            </div>

            {{-- Form --}}
            <form method="POST" action="{{ route('patient.payment.pay', ['type' => $type, 'id' => $id]) }}">
                @csrf

                <label style="display:block; font-size:14px; font-weight:600; color:#111827; margin-bottom:12px;">
                    Choose payment method
                </label>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:28px;">
                    @foreach ([
                        'mpesa'  => ['label' => 'M-Pesa',       'color' => '#16a34a', 'icon' => 'M'],
                        'airtel' => ['label' => 'Airtel Money',  'color' => '#dc2626', 'icon' => 'A'],
                        'tigo'   => ['label' => 'Tigo Pesa',     'color' => '#2563eb', 'icon' => 'T'],
                        'cash'   => ['label' => 'Cash',          'color' => '#374151', 'icon' => '$'],
                    ] as $value => $info)
                        <label style="cursor:pointer;">
                            <input type="radio" name="method" value="{{ $value }}"
                                   {{ old('method') === $value || ($loop->first && !old('method')) ? 'checked' : '' }}
                                   style="display:none;" class="method-radio">
                            <div class="method-card" data-method="{{ $value }}"
                                 style="border:2px solid #e5e7eb; border-radius:12px; padding:14px 12px; display:flex; align-items:center; gap:10px; transition:all .15s; background:#fff;">
                                <div style="width:36px; height:36px; background:{{ $info['color'] }}1a; border-radius:8px; display:flex; align-items:center; justify-content:center; font-weight:800; color:{{ $info['color'] }}; font-size:14px; flex-shrink:0;">
                                    {{ $info['icon'] }}
                                </div>
                                <span style="font-weight:600; font-size:14px; color:#111827;">{{ $info['label'] }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>

                @error('method')
                    <p style="color:#dc2626; font-size:13px; margin-bottom:16px;">{{ $message }}</p>
                @enderror

                <button type="submit" class="btn-primary" style="width:100%; justify-content:center; font-size:16px; padding:14px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;margin-right:6px;">
                        <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/>
                    </svg>
                    Pay Now — TSh {{ number_format($amount) }}
                </button>

                <div style="text-align:center; margin-top:14px;">
                    <a href="javascript:history.back()" style="color:#6b7280; font-size:13.5px;">Cancel</a>
                </div>
            </form>
        </div>

        <p style="text-align:center; font-size:12.5px; color:#9ca3af; margin-top:16px;">
            This is a demo payment. No real money will be charged.
        </p>
    @endif

</div>

@endsection

@section('scripts')
<script>
    const radios = document.querySelectorAll('.method-radio');
    const cards  = document.querySelectorAll('.method-card');

    function updateCards() {
        radios.forEach((radio, i) => {
            const card = cards[i];
            if (radio.checked) {
                card.style.borderColor = '#16a34a';
                card.style.background  = '#f0fdf4';
            } else {
                card.style.borderColor = '#e5e7eb';
                card.style.background  = '#fff';
            }
        });
    }

    radios.forEach(r => r.addEventListener('change', updateCards));
    cards.forEach((card, i) => {
        card.addEventListener('click', () => {
            radios[i].checked = true;
            updateCards();
        });
    });

    updateCards();
</script>
@endsection
