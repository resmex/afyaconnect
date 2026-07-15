@extends('layouts.pharmacy')
@section('title', 'Orders — AfyaConnect')

@section('content')

<div class="page-header">
    <div>
        <h1>Orders</h1>
        @if ($pharmacy)
            <p style="font-size:14px; color:#6b7280; margin:2px 0 0;">{{ $pharmacy->name }}</p>
        @endif
    </div>
</div>

@if (session('success'))
    <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; padding:12px 16px; margin-bottom:16px; color:#166534; font-size:14px;">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:10px; padding:12px 16px; margin-bottom:16px; color:#991b1b; font-size:14px;">{{ session('error') }}</div>
@endif

{{-- Status filter tabs --}}
@php
    $tabs = [
        ''               => 'All',
        'pending'        => 'Pending',
        'accepted'       => 'Accepted',
        'processing'     => 'Processing',
        'ready_for_pickup' => 'Ready',
        'out_for_delivery' => 'Out for delivery',
        'completed'      => 'Completed',
        'rejected'       => 'Rejected',
        'cancelled'      => 'Cancelled',
    ];
@endphp
<div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:20px;">
    @foreach ($tabs as $val => $label)
        @php
            $isActive = ($status ?? '') === $val;
            $cnt = $val === '' ? $orders->total() : ($counts[$val] ?? 0);
        @endphp
        <a href="{{ route('pharmacy.orders', $val ? ['status' => $val] : []) }}"
           style="padding:7px 14px; border-radius:20px; font-size:13px; font-weight:600; text-decoration:none;
                  {{ $isActive ? 'background:#16a34a; color:#fff;' : 'background:#f3f4f6; color:#374151;' }}">
            {{ $label }}
            @if ($cnt > 0)<span style="opacity:.75; font-size:11px;">({{ $cnt }})</span>@endif
        </a>
    @endforeach
</div>

<div class="card" style="padding:0; overflow:hidden;">
    <table class="data-table">
        <thead>
            <tr>
                <th>Reference</th>
                <th>Patient</th>
                <th>Medicine</th>
                <th>Qty</th>
                <th>Delivery address</th>
                <th>Date</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $req)
                @php
                    $statusCls = match($req->status) {
                        'completed'                                              => 'badge-green',
                        'rejected', 'cancelled'                                  => 'badge-red',
                        'accepted','processing','ready_for_pickup','out_for_delivery' => 'badge-blue',
                        default                                                  => 'badge-gray',
                    };
                @endphp
                <tr>
                    <td style="font-weight:700; font-family:monospace; font-size:12.5px;">
                        {{ $req->reference ?? '#'.$req->id }}
                        @if ($req->prescription_path)
                            <span class="badge badge-blue" style="font-size:10px; padding:2px 6px; margin-left:4px;">Rx</span>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight:600;">{{ $req->patient?->first_name }} {{ $req->patient?->last_name }}</div>
                        @if ($req->patient?->phone)
                            <div style="font-size:12px; color:#6b7280;">{{ $req->patient->phone }}</div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight:500;">{{ $req->medicine_name }}</div>
                        @if ($req->notes)
                            <div style="font-size:12px; color:#6b7280; max-width:180px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="{{ $req->notes }}">{{ $req->notes }}</div>
                        @endif
                    </td>
                    <td>{{ $req->quantity }}</td>
                    <td style="font-size:13px; color:#374151; max-width:160px;">{{ $req->delivery_address ?? '—' }}</td>
                    <td style="font-size:12px; color:#6b7280; white-space:nowrap;">{{ $req->created_at->format('d M Y') }}</td>
                    <td><span class="badge {{ $statusCls }}">{{ $req->status_label }}</span></td>
                    <td style="min-width:150px;">
                        @include('pharmacy._order-actions', ['req' => $req])
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center; color:#6b7280; padding:40px;">
                        {{ $status ? 'No '.str_replace('_',' ',$status).' orders.' : 'No orders yet.' }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div style="padding:14px 20px;">{{ $orders->links() }}</div>
</div>

@endsection
