@extends('layouts.patient')
@section('title', 'Service Requests — AfyaConnect')

@section('content')

<div class="page-header">
    <div>
        <h1>Service requests</h1>
        <p>Request a nurse, doctor, therapist, or emergency support.</p>
    </div>
    <a href="{{ route('patient.service-requests.create') }}" class="btn-primary" style="text-decoration:none;">+ New request</a>
</div>

<x-alerts />

<div class="card" style="padding:0; overflow:hidden;">
    <table class="data-table">
        <thead>
            <tr>
                <th>Service</th>
                <th>Client</th>
                <th>Location</th>
                <th>Date</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($requests as $req)
                <tr>
                    <td style="font-weight:700; text-transform:capitalize;">{{ str_replace('_', ' ', $req->service_type) }}</td>
                    <td>
                        {{ $req->client_name }}
                        @if ($req->request_for === 'other')
                            <span style="color:#9ca3af; font-size:12px;">({{ $req->relationship }})</span>
                        @endif
                    </td>
                    <td style="color:#6b7280; max-width:150px;">{{ $req->service_address ?? '—' }}</td>
                    <td style="color:#6b7280; white-space:nowrap;">
                        @if ($req->preferred_date)
                            {{ $req->preferred_date->format('D, d M Y') }}
                            @if ($req->preferred_time)
                                <br><span style="font-size:12px;">{{ $req->preferred_time }}</span>
                            @endif
                        @else
                            {{ $req->created_at->format('d M Y') }}
                        @endif
                    </td>
                    <td><x-status-badge :status="$req->status" /></td>
                    <td style="text-align:right;">
                        <div style="display:flex; gap:6px; justify-content:flex-end; align-items:center;">
                            @php $pay = $req->payment @endphp
                            @if ($pay)
                                @if ($pay->status === 'paid')
                                    <span class="badge badge-green" style="font-size:11px;padding:3px 8px;">Paid</span>
                                @elseif ($pay->status === 'pending')
                                    <a href="{{ route('payments.show', $pay) }}" class="btn-primary small" style="font-size:12px;padding:5px 12px;">Pay Now</a>
                                @elseif ($pay->status === 'failed')
                                    <a href="{{ route('payments.show', $pay) }}" class="btn-outline small" style="font-size:12px;color:#dc2626;">Retry</a>
                                @endif
                            @endif
                            @if (in_array($req->status, ['pending','accepted']))
                                <form method="POST" action="{{ route('patient.service-requests.cancel', $req) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn-outline small" style="color:#dc2626; border-color:#fca5a5; font-size:12px;" onclick="return confirm('Cancel this request?')">Cancel</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding:40px; color:#6b7280;">
                        No service requests yet.
                        <a href="{{ route('patient.service-requests.create') }}" style="color:#16a34a; font-weight:600;">Make a request</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div style="padding:14px 20px;">{{ $requests->links() }}</div>
</div>

@endsection
