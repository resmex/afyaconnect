@extends('layouts.pharmacy')
@section('title', 'Prescription — AfyaConnect')

@section('content')

@if ($notFound ?? false)

    <div class="page-header">
        <h1>Request not found</h1>
    </div>
    <div class="card" style="text-align:center; padding:48px 32px; max-width:480px; margin:0 auto;">
        <div style="font-size:36px; font-weight:800; color:#e5e7eb; letter-spacing:.05em; margin-bottom:12px; font-family:monospace;">{{ $ref }}</div>
        <p style="color:#6b7280; font-size:14px; margin-bottom:24px;">
            No medicine request was found with this reference.<br>
            Check the reference and try again.
        </p>
        <div style="display:flex; gap:10px; justify-content:center;">
            <a href="{{ route('pharmacy.scan') }}" class="btn-primary">Try again</a>
            <a href="{{ route('pharmacy.scripts') }}" class="btn-outline">All scripts</a>
        </div>
    </div>

@else

    @php $ref = $prescription->reference ?? '#'.$prescription->id; @endphp

    <div class="page-header">
        <div>
            <h1 style="font-family:monospace;">{{ $ref }}</h1>
            <p style="font-size:14px; color:#6b7280; margin:2px 0 0;">
                Submitted {{ $prescription->created_at->format('d M Y, g:i A') }}
            </p>
        </div>
        @if ($prescription->status === 'completed')
            <span class="badge badge-green" style="padding:8px 14px;">Dispensed</span>
        @else
            <span class="badge {{ $prescription->status_color }}" style="padding:8px 14px;">{{ $prescription->status_label }}</span>
        @endif
    </div>

    @if (session('success'))
        <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; padding:12px 16px; margin-bottom:16px; color:#166534; font-size:14px;">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:10px; padding:12px 16px; margin-bottom:16px; color:#991b1b; font-size:14px;">{{ session('error') }}</div>
    @endif

    <div class="split-layout">

        <div class="card">
            <div class="list-row">
                <span style="color:#6b7280;">Patient</span>
                <span style="font-weight:700;">{{ $prescription->patient?->first_name }} {{ $prescription->patient?->last_name }}</span>
            </div>
            <div class="list-row">
                <span style="color:#6b7280;">Phone</span>
                <span>{{ $prescription->patient?->phone ?? '—' }}</span>
            </div>
            <div class="list-row">
                <span style="color:#6b7280;">Medicine</span>
                <span style="font-weight:700;">{{ $prescription->medicine_name }}</span>
            </div>
            @if($prescription->prescription)
                <div class="list-row"><span style="color:#6b7280;">Prescribed by</span><span>{{ $prescription->prescription->doctor?->user?->name ?? 'Doctor' }}</span></div>
                <div class="list-row"><span style="color:#6b7280;">Dosage</span><span>{{ $prescription->prescription->dosage }} · {{ $prescription->prescription->duration }}</span></div>
                <div class="list-row"><span style="color:#6b7280;">Instructions</span><span>{{ $prescription->prescription->instructions ?: 'None' }}</span></div>
            @endif
            <div class="list-row">
                <span style="color:#6b7280;">Quantity</span>
                <span style="font-weight:700;">{{ $prescription->quantity }}</span>
            </div>
            <div class="list-row">
                <span style="color:#6b7280;">Status</span>
                <span class="badge {{ $prescription->status_color }}">{{ $prescription->status_label }}</span>
            </div>
            @if ($prescription->delivery_address)
                <div class="list-row">
                    <span style="color:#6b7280;">Delivery address</span>
                    <span>{{ $prescription->delivery_address }}</span>
                </div>
            @endif
            @if ($prescription->notes)
                <div class="list-row">
                    <span style="color:#6b7280;">Notes</span>
                    <span>{{ $prescription->notes }}</span>
                </div>
            @endif
            @if($prescription->appointment_id)
                <div style="margin-top:16px;padding:12px;background:#f8fafc;border-radius:10px;"><b>Verified care case #{{ $prescription->appointment_id }}</b><p style="font-size:13px;color:#6b7280;">Only the signed medicine instructions are shared with the pharmacy.</p></div>
            @endif
            @if ($prescription->prescription_path)
                <div class="list-row">
                    <span style="color:#6b7280;">Prescription file</span>
                    <a href="{{ Storage::url($prescription->prescription_path) }}" target="_blank" style="color:#2563eb; font-size:13px;">View file</a>
                </div>
            @endif

            {{-- Status actions --}}
            <div style="margin-top:18px;">
                @include('pharmacy._order-actions', ['req' => $prescription])

                @if (! in_array($prescription->status, ['completed', 'cancelled', 'rejected']))
                    <form method="POST" action="{{ route('pharmacy.scripts.dispense', $ref) }}" style="margin-top:8px;">
                        @csrf
                        <button type="submit" class="btn-primary full">Mark as dispensed / completed</button>
                    </form>
                @else
                    <div class="badge badge-gray" style="display:block; text-align:center; padding:13px; margin-top:8px;">
                        {{ $prescription->status === 'completed' ? 'Already dispensed' : 'Request '.str_replace('_',' ',$prescription->status) }}
                    </div>
                @endif
            </div>
        </div>

        {{-- QR placeholder (real QR can be added later with a package) --}}
        <div class="card" style="text-align:center;">
            <div style="
                width:100%; aspect-ratio:1; max-width:200px; margin:0 auto 16px; border-radius:10px;
                background-image:linear-gradient(45deg,#111 25%,transparent 25%),linear-gradient(-45deg,#111 25%,transparent 25%),linear-gradient(45deg,transparent 75%,#111 75%),linear-gradient(-45deg,transparent 75%,#111 75%);
                background-size:20px 20px;
                background-position:0 0,0 10px,10px -10px,-10px 0;
            "></div>
            <div style="font-family:monospace; font-size:1rem; font-weight:700; color:#374151;">{{ $ref }}</div>
            <div style="font-size:12px; color:#9ca3af; margin-top:4px;">QR code placeholder</div>
        </div>

    </div>

@endif

@endsection
