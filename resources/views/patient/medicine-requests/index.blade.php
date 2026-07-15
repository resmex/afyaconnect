@extends('layouts.patient')
@section('title', 'Medicine Requests — AfyaConnect')

@section('extra-styles')
<style>
.btn-sm {
    padding: 5px 12px !important;
    font-size: 12px !important;
    border-radius: 8px !important;
    white-space: nowrap;
    line-height: 1.4;
}
</style>
@endsection

@section('content')

<div class="page-header">
    <div>
        <h1>Medicine requests</h1>
        <p>Order medicine and get it delivered to your door.</p>
    </div>
    <a href="{{ route('patient.medicine-requests.create') }}" class="btn-primary" style="text-decoration:none;">+ Order medicine</a>
</div>

<x-alerts />

<div class="card" style="padding:0; overflow:hidden;">
    <div style="overflow-x:auto; -webkit-overflow-scrolling:touch;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Medicine</th>
                    <th>Qty</th>
                    <th>Pharmacy</th>
                    <th>Delivery address</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($requests as $req)
                    <tr>
                        <td style="font-family:monospace; font-size:12px; font-weight:700; white-space:nowrap;">
                            {{ $req->reference ?? '#'.$req->id }}
                        </td>
                        <td style="font-weight:700;">
                            {{ $req->medicine_name }}
                            @if ($req->prescription_path)
                                <span class="badge badge-blue" style="font-size:10px; padding:2px 6px; margin-left:4px;">Rx</span>
                            @endif
                        </td>
                        <td>{{ $req->quantity }}</td>
                        <td style="color:#6b7280;">
                            {{ $req->pharmacy?->name ?? $req->external_provider_name ?? '—' }}
                        </td>
                        <td style="color:#6b7280; max-width:140px;">{{ $req->delivery_address ?? '—' }}</td>
                        <td style="color:#6b7280; white-space:nowrap;">{{ $req->created_at->format('d M Y') }}</td>
                        <td><x-status-badge :status="$req->status" /></td>
                        <td style="white-space:nowrap; width:1%; padding:8px 12px;">
                            <div style="display:flex; gap:6px; align-items:center; justify-content:flex-end;">
                                @php $pay = $req->payment @endphp
                                @if ($pay)
                                    @if ($pay->status === 'paid')
                                        <span class="badge badge-green" style="font-size:11px; padding:3px 8px;">Paid</span>
                                    @elseif ($pay->status === 'pending')
                                        <a href="{{ route('payments.show', $pay) }}" class="btn-primary btn-sm" style="text-decoration:none;">Pay Now</a>
                                    @elseif ($pay->status === 'failed')
                                        <a href="{{ route('payments.show', $pay) }}" class="btn-outline btn-sm" style="color:#dc2626; border-color:#fca5a5; text-decoration:none;">Retry</a>
                                    @endif
                                @endif
                                @if (in_array($req->status, ['pending', 'accepted']))
                                    <form method="POST" action="{{ route('patient.medicine-requests.cancel', $req) }}" style="display:contents;">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn-outline btn-sm" style="color:#dc2626; border-color:#fca5a5;" onclick="return confirm('Cancel this request?')">Cancel</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center; padding:40px; color:#6b7280;">
                            No medicine requests yet.
                            <a href="{{ route('patient.medicine-requests.create') }}" style="color:#16a34a; font-weight:600;">Order medicine</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:14px 20px;">{{ $requests->links() }}</div>
</div>

@endsection
