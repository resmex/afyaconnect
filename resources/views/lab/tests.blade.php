@extends('layouts.lab')
@section('title', 'Tests — AfyaConnect')

@section('content')

<div class="page-header">
    <h1>Tests</h1>
    <p>All lab tests in queue, processing, or ready.</p>
</div>

<div class="card" style="padding:0; overflow:hidden;">
    <table class="data-table">
        <thead>
            <tr>
                <th>Test ID</th>
                <th>Patient</th>
                <th>Test type</th>
                <th>Booked</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tests ?? [] as $t)
                @php
                    $statusCls = match(strtolower($t->status ?? '')) {
                        'pending'    => 'badge-gray',
                        'processing' => 'badge-blue',
                        'ready', 'completed' => 'badge-green',
                        'cancelled', 'rejected' => 'badge-red',
                        default => 'badge-gray',
                    };
                @endphp
                <tr>
                    <td style="font-weight:700; font-family:monospace;">{{ $t->id }}</td>
                    <td>{{ $t->patient?->first_name }} {{ $t->patient?->last_name }}</td>
                    <td style="color:#374151;">{{ $t->test_name ?? $t->test_type ?? $t->service_type ?? '—' }}</td>
                    <td style="color:#6b7280; white-space:nowrap;">{{ $t->created_at?->format('d M Y') ?? '—' }}</td>
                    <td><span class="badge {{ $statusCls }}">{{ ucfirst($t->status ?? 'Pending') }}</span></td>
                    <td style="text-align:right;">
                        <a href="{{ route('lab.tests.show', $t->id) }}" class="btn-outline small">Open</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center; color:#6b7280; padding:40px;">
                        No lab tests found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
