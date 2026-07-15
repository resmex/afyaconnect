@extends('layouts.pharmacy')
@section('title', 'Pharmacy Dashboard — AfyaConnect')

@section('content')

<div class="page-header">
    <div>
        <h1>Pharmacy dashboard</h1>
        @if ($pharmacy)
            <p style="font-size:14px; color:#6b7280; margin:2px 0 0;">{{ $pharmacy->name }} &middot; {{ $pharmacy->address }}</p>
        @else
            <p style="font-size:14px; color:#f59e0b; margin:2px 0 0;">No pharmacy is linked to your account. Contact the system administrator.</p>
        @endif
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="{{ route('pharmacy.orders') }}" class="btn-outline">All orders</a>
        <a href="{{ route('pharmacy.medicines') }}" class="btn-outline">Medicines</a>
        <a href="{{ route('pharmacy.scan') }}" class="btn-primary">Scan QR</a>
    </div>
</div>

@if (session('success'))
    <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; padding:12px 16px; margin-bottom:16px; color:#166534; font-size:14px;">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:10px; padding:12px 16px; margin-bottom:16px; color:#991b1b; font-size:14px;">{{ session('error') }}</div>
@endif

{{-- Stats --}}
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-head"><span class="stat-label">Pending</span></div>
        <div class="stat-value">{{ $stats['pending'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-head"><span class="stat-label">Active orders</span></div>
        <div class="stat-value">{{ $stats['active'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-head"><span class="stat-label">Completed</span></div>
        <div class="stat-value">{{ $stats['completed'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-head"><span class="stat-label">Medicines listed</span></div>
        <div class="stat-value">{{ $stats['medicines'] }}</div>
    </div>
</div>

{{-- Recent medicine requests --}}
<div class="card" style="padding:0; overflow:hidden;">
    <div class="card-head" style="padding:16px 20px; display:flex; justify-content:space-between; align-items:center;">
        <h3>Recent medicine requests</h3>
        <a href="{{ route('pharmacy.orders') }}" style="font-size:13px; color:#16a34a; text-decoration:none; font-weight:600;">View all</a>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Reference</th>
                <th>Patient</th>
                <th>Medicine</th>
                <th>Qty</th>
                <th>Payment</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($requests as $req)
                @php
                    $statusCls = match($req->status) {
                        'completed'                                              => 'badge-green',
                        'rejected', 'cancelled'                                  => 'badge-red',
                        'accepted','processing','ready_for_pickup','out_for_delivery' => 'badge-blue',
                        default                                                  => 'badge-gray',
                    };
                @endphp
                <tr>
                    <td style="font-weight:700; font-family:monospace; font-size:12.5px; color:#374151;">
                        {{ $req->reference ?? '#'.$req->id }}
                    </td>
                    <td>{{ $req->patient?->first_name }} {{ $req->patient?->last_name }}</td>
                    <td style="color:#6b7280;">{{ $req->medicine_name }}</td>
                    <td>{{ $req->quantity }}</td>
                    <td>
                        @php $pay = $req->payment @endphp
                        @if (!$pay)
                            <span class="badge badge-gray" style="font-size:11px;">N/A</span>
                        @elseif ($pay->status === 'paid')
                            <span class="badge badge-green" style="font-size:11px;">Paid</span>
                        @elseif ($pay->status === 'pending')
                            <span class="badge badge-gray" style="font-size:11px;">Unpaid</span>
                        @elseif ($pay->status === 'failed')
                            <span class="badge badge-red" style="font-size:11px;">Failed</span>
                        @else
                            <span class="badge badge-gray" style="font-size:11px;">{{ ucfirst($pay->status) }}</span>
                        @endif
                    </td>
                    <td><span class="badge {{ $statusCls }}">{{ $req->status_label }}</span></td>
                    <td style="text-align:right;">
                        @include('pharmacy._order-actions', ['req' => $req])
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center; color:#6b7280; padding:28px;">No medicine requests yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div style="padding:14px 20px;">{{ $requests->links() }}</div>
</div>

@endsection
