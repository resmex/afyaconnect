@extends('layouts.lab')
@section('title', 'Lab Dashboard — AfyaConnect')

@section('content')

<div class="page-header">
    <h1>Lab dashboard</h1>
    @if ($lab)
        <span style="font-size:14px; color:#6b7280;">{{ $lab->name }}</span>
    @endif
</div>

@if (session('success'))
    <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; padding:12px 16px; margin-bottom:16px; color:#166534; font-size:14px;">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:10px; padding:12px 16px; margin-bottom:16px; color:#991b1b; font-size:14px;">{{ session('error') }}</div>
@endif

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-head"><span class="stat-label">Pending</span></div>
        <div class="stat-value">{{ $stats['pending'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-head"><span class="stat-label">Processing</span></div>
        <div class="stat-value">{{ $stats['active'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-head"><span class="stat-label">Completed</span></div>
        <div class="stat-value">{{ $stats['completed'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-head"><span class="stat-label">Tests offered</span></div>
        <div class="stat-value">{{ $stats['tests'] }}</div>
    </div>
</div>

<div class="card" style="padding:0; overflow:hidden;">
    <div class="card-head" style="padding:16px 20px;">
        <h3>Lab bookings</h3>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Patient</th>
                <th>Test</th>
                <th>Mode</th>
                <th>Scheduled</th>
                <th>Payment</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bookings as $b)
                <tr>
                    <td style="font-weight:700; color:#6b7280;">{{ $b->id }}</td>
                    <td>{{ $b->patient?->first_name }} {{ $b->patient?->last_name }}</td>
                    <td style="color:#6b7280;">{{ $b->test_name }}</td>
                    <td style="text-transform:capitalize;">{{ str_replace('_',' ',$b->mode) }}</td>
                    <td style="color:#6b7280;">{{ $b->scheduled_at?->format('d M Y H:i') }}</td>
                    <td>
                        @php $bpay = $b->payment @endphp
                        @if (!$bpay)
                            <span class="badge badge-gray" style="font-size:11px;">N/A</span>
                        @elseif ($bpay->status === 'paid')
                            <span class="badge badge-green" style="font-size:11px;">Paid</span>
                        @elseif ($bpay->status === 'pending')
                            <span class="badge badge-gray" style="font-size:11px;">Unpaid</span>
                        @elseif ($bpay->status === 'failed')
                            <span class="badge badge-red" style="font-size:11px;">Failed</span>
                        @else
                            <span class="badge badge-gray" style="font-size:11px;">{{ ucfirst($bpay->status) }}</span>
                        @endif
                    </td>
                    <td>
                        @php $cls = match($b->status) { 'completed' => 'badge-green', 'rejected' => 'badge-red', 'accepted','sample_collected','processing' => 'badge-blue', default => 'badge-gray' }; @endphp
                        <span class="badge {{ $cls }}">{{ $b->status }}</span>
                    </td>
                    <td style="text-align:right; display:flex; gap:6px; justify-content:flex-end;">
                        <a href="{{ route('lab.tests.show', $b) }}" class="btn-outline" style="padding:5px 10px;font-size:12px;">Open</a>
                        @if ($b->status === 'pending')
                            <form method="POST" action="{{ route('lab.bookings.accept', $b) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn-primary" style="padding:5px 10px; font-size:12px;">Accept</button>
                            </form>
                            <form method="POST" action="{{ route('lab.bookings.reject', $b) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn-outline" style="padding:5px 10px; font-size:12px;">Reject</button>
                            </form>
                        @elseif (in_array($b->status, ['accepted', 'sample_collected', 'processing']))
                            <form method="POST" action="{{ route('lab.bookings.complete', $b) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn-primary" style="padding:5px 10px; font-size:12px;">Complete</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" style="text-align:center; color:#6b7280; padding:24px;">No bookings yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div style="padding:16px 20px;">{{ $bookings->links() }}</div>
</div>

@endsection
