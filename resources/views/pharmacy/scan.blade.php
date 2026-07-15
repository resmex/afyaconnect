@extends('layouts.pharmacy')
@section('title', 'Scan Medicine Request — AfyaConnect')

@section('content')

<div class="page-header">
    <h1>Verify Medicine Request</h1>
    <p>Look up a request by reference to verify pickup or delivery.</p>
</div>

<div class="card" style="max-width:520px;">

    {{-- Camera placeholder --}}
    <div style="background:#f3f4f6; border-radius:12px; padding:40px 24px; text-align:center; margin-bottom:20px; border:2px dashed #e5e7eb;">
        <svg viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
             style="width:48px; height:48px; margin:0 auto 12px; display:block;">
            <path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/>
            <path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/>
            <rect x="7" y="7" width="3" height="3"/><rect x="14" y="7" width="3" height="3"/>
            <rect x="7" y="14" width="3" height="3"/><rect x="14" y="14" width="3" height="3"/>
        </svg>
        <p style="color:#6b7280; font-size:14px; margin:0;">
            Camera scanning is not yet available.<br>
            Enter the reference manually below.
        </p>
    </div>

    {{-- Manual reference entry --}}
    <form method="POST" action="{{ route('pharmacy.scan.lookup') }}">
        @csrf

        @if (session('error'))
            <div style="background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; padding:10px 14px; border-radius:8px; margin-bottom:14px; font-size:13px;">
                {{ session('error') }}
            </div>
        @endif

        <div class="form-group" style="margin-bottom:14px;">
            <label for="request-ref" style="font-size:13.5px;">Request reference</label>
            <input
                type="text"
                id="request-ref"
                name="ref"
                value="{{ old('ref') }}"
                placeholder="e.g. RX-20260701-0001"
                autocomplete="off"
                autofocus
                style="font-size:14.5px; letter-spacing:0.05em; text-transform:uppercase;"
            >
            <div style="font-size:12px; color:#9ca3af; margin-top:4px;">
                Enter the RX reference from the patient's order, or enter the order ID number.
            </div>
        </div>

        <button type="submit" class="btn-primary full">Look up request</button>
    </form>

</div>

@endsection
