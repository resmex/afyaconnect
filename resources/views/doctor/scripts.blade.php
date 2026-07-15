@extends('layouts.doctor')
@section('title', 'Scripts — AfyaConnect')

@section('content')

<div class="page-header">
    <h1>E-prescriptions</h1>
    <p>Prescriptions signed by you and available for pharmacy use.</p>
</div>

@if (session('status'))
    <div style="background:#eafaf0; border:1px solid #c6e8d5; color:#166534; padding:10px 14px; border-radius:8px; margin-bottom:18px; font-size:13.5px;">
        {{ session('status') }}
    </div>
@endif

<div class="split-layout">

    <div>
        @forelse ($scripts as $s)
            <div class="card" style="margin-bottom:14px; display:flex; align-items:center; justify-content:space-between;">
                <div>
                    <div style="font-size:15px; font-weight:700; margin-bottom:4px;">
                        {{ $s->medicine }}
                    </div>

                    <div style="font-size:13.5px; color:#6b7280;">
                        {{ $s->patient->first_name ?? 'Patient' }}
                        {{ $s->patient->last_name ?? '' }}
                        · #{{ $s->ref }}
                        · {{ $s->created_at->format('d M Y') }}
                    </div>

                    @if($s->instructions)
                        <div style="font-size:13px; color:#6b7280; margin-top:5px;">
                            {{ $s->instructions }}
                        </div>
                    @endif
                </div>

                <span class="badge {{ $s->status === 'dispensed' ? 'badge-green' : 'badge-blue' }}">
                    {{ ucfirst($s->status) }}
                </span>
            </div>
        @empty
            <div class="card">
                <p style="color:#6b7280; font-size:14px;">
                    No prescriptions created yet.
                </p>
            </div>
        @endforelse
    </div>

    <div class="card" style="text-align:center;">
        @if($qrScript)

            <div style="
                width:100%; aspect-ratio:1; max-width:280px; margin:0 auto 16px; border-radius:10px;
                background:#f3f4f6;
                display:flex;
                align-items:center;
                justify-content:center;
                font-weight:700;
                color:#111827;
                border:1px solid #e5e7eb;
            ">
                QR: {{ $qrScript->ref }}
            </div>

            <div style="font-size:1.15rem; font-weight:700; margin-bottom:6px;">
                {{ $qrScript->ref }}
            </div>

            <div style="font-size:13.5px; color:#6b7280; margin-bottom:14px;">
                Show this reference at a partner pharmacy.
            </div>

            <div style="display:flex; align-items:center; justify-content:center; gap:6px; font-size:13px; color:#18a258; font-weight:600;">
                Signed by Dr. {{ $user->first_name }} {{ $user->last_name }}
            </div>

        @else
            <p style="color:#6b7280; font-size:14px;">
                No active prescription to display.
            </p>
        @endif
    </div>

</div>

@endsection