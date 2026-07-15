@extends('layouts.doctor')
@section('title', 'Appointments — AfyaConnect')

@section('content')

<div class="page-header">
    <h1>Appointments</h1>
    <p>Today · {{ now()->format('D j M') }}</p>
</div>

@php
    $appointments = $visits ?? collect();

    $statusBadge = fn ($status) => match (strtolower($status)) {
        'confirmed' => 'badge-green',
        'pending' => 'badge-amber',
        'cancelled' => 'badge-red',
        'completed' => 'badge-gray',
        default => 'badge-gray',
    };
@endphp

<div class="card" style="padding:0; overflow:hidden;">
    <table class="data-table">
        <thead>
            <tr>
                <th>Time</th>
                <th>Patient</th>
                <th>Reason</th>
                <th>Type</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>

        <tbody>
            @forelse ($appointments as $appointment)
                <tr>
                    <td style="font-weight:700;">
                        {{ optional($appointment->scheduled_at)->format('H:i') ?? '—' }}
                    </td>

                    <td style="font-weight:600;">
                        {{ $appointment->patient->first_name ?? 'Patient' }}
                        {{ $appointment->patient->last_name ?? '' }}
                    </td>

                    <td style="color:#6b7280;">
                        {{ $appointment->notes ?? 'No reason added' }}
                    </td>

                    <td>
                        <span class="badge {{ $appointment->type === 'telemedicine' ? 'badge-blue' : 'badge-gray' }}">
                            {{ $appointment->type === 'telemedicine' ? 'Telemedicine' : 'In-person' }}
                        </span>
                    </td>

                    <td>
                        <span class="badge {{ $statusBadge($appointment->status) }}">
                            {{ ucfirst($appointment->status) }}
                        </span>
                    </td>

                    <td style="text-align:right;">
                        @if ($appointment->type === 'telemedicine' && $appointment->status !== 'cancelled')
                            <a href="{{ route('doctor.consult', $appointment->id) }}" class="btn-primary small">
                                Join
                            </a>
                        @else
                            <a href="{{ route('doctor.appointments.show', $appointment->id) }}" class="btn-outline small">
                                Notes
                            </a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding:28px; text-align:center; color:#6b7280;">
                        No appointments for today.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection