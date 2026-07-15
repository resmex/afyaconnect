@extends('layouts.patient')
@section('title', 'Lab Bookings — AfyaConnect')

@section('content')

<div class="page-header">
    <div>
        <h1>Lab bookings</h1>
        <p>Book lab tests — visit the lab or request home sample collection.</p>
    </div>
    <a href="{{ route('patient.lab-bookings.create') }}" class="btn-primary" style="text-decoration:none;">+ Book a test</a>
</div>

<x-alerts />

<div class="card" style="padding:0; overflow:hidden;">
    <table class="data-table">
        <thead>
            <tr>
                <th>Test</th>
                <th>Lab</th>
                <th>Mode</th>
                <th>Scheduled</th>
                <th>Price</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bookings as $booking)
                <tr>
                    <td style="font-weight:700;">{{ $booking->test_name }}</td>
                    <td style="color:#6b7280;">{{ $booking->lab?->name ?? '—' }}</td>
                    <td style="font-size:13px;">
                        {{ $booking->mode === 'home_collection' ? 'Home collection' : 'Visit lab' }}
                    </td>
                    <td style="color:#6b7280; white-space:nowrap;">
                        {{ $booking->scheduled_at?->format('D, d M Y') ?? '—' }}
                    </td>
                    <td style="color:#16a34a; white-space:nowrap;">
                        {{ $booking->price ? 'TZS '.number_format($booking->price) : '—' }}
                    </td>
                    <td><x-status-badge :status="$booking->status" /></td>
                    <td style="text-align:right;">
                        <div style="display:flex; gap:6px; justify-content:flex-end; align-items:center;">
                            @if ($booking->result_file_path)
                                <a href="{{ asset('storage/' . $booking->result_file_path) }}" target="_blank" class="btn-outline small" style="font-size:12px;">Results</a>
                            @endif
                            @php $pay = $booking->payment @endphp
                            @if ($pay)
                                @if ($pay->status === 'paid')
                                    <span class="badge badge-green" style="font-size:11px;padding:3px 8px;">Paid</span>
                                @elseif ($pay->status === 'pending')
                                    <a href="{{ route('payments.show', $pay) }}" class="btn-primary small" style="font-size:12px;padding:5px 12px;">Pay Now</a>
                                @elseif ($pay->status === 'failed')
                                    <a href="{{ route('payments.show', $pay) }}" class="btn-outline small" style="font-size:12px;color:#dc2626;">Retry</a>
                                @endif
                            @endif
                            @if (in_array($booking->status, ['pending']))
                                <form method="POST" action="{{ route('patient.lab-bookings.cancel', $booking) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn-outline small" style="color:#dc2626; border-color:#fca5a5; font-size:12px;" onclick="return confirm('Cancel this booking?')">Cancel</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center; padding:40px; color:#6b7280;">
                        No lab bookings yet.
                        <a href="{{ route('patient.lab-bookings.create') }}" style="color:#16a34a; font-weight:600;">Book a test</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div style="padding:14px 20px;">{{ $bookings->links() }}</div>
</div>

@endsection
