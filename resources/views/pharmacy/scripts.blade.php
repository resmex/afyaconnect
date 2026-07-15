@extends('layouts.pharmacy')
@section('title', 'Scripts — AfyaConnect')

@section('content')

<div class="page-header">
    <div>
        <h1>Scripts</h1>
        <p>Medicine requests with prescriptions for {{ $pharmacy?->name ?? 'your pharmacy' }}.</p>
    </div>
</div>

<div class="card" style="padding:0; overflow:hidden;">
    <div class="card-head" style="padding:16px 20px;">
        <h3>Prescription requests</h3>
    </div>

    @forelse ($prescriptions as $req)
        @php
            $statusCls = match($req->status) {
                'completed'                                              => 'badge-green',
                'rejected', 'cancelled'                                  => 'badge-red',
                'accepted','processing','ready_for_pickup','out_for_delivery' => 'badge-blue',
                default                                                  => 'badge-gray',
            };
            $ref = $req->reference ?? $req->id;
        @endphp
        <a href="{{ route('pharmacy.scripts.show', $ref) }}" class="list-row" style="text-decoration:none; padding:16px 20px; display:flex;">
            <div style="flex:1;">
                <div class="list-row-title">{{ $req->medicine_name ?? 'Medicine request' }}</div>
                <div class="list-row-sub">
                    {{ $req->patient?->first_name }} {{ $req->patient?->last_name }}
                    &middot; <span style="font-family:monospace;">{{ $ref }}</span>
                </div>
                <div style="font-size:12px; color:#9ca3af; margin-top:2px;">{{ $req->created_at->format('d M Y') }}</div>
            </div>
            <span class="badge {{ $statusCls }}" style="align-self:center;">{{ $req->status_label }}</span>
        </a>
    @empty
        <div style="text-align:center; color:#6b7280; padding:32px; font-size:14px;">No prescription requests yet.</div>
    @endforelse
</div>

<div style="padding:16px 0;">{{ $prescriptions->links() }}</div>

@endsection
