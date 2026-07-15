@extends('layouts.therapist')
@section('title', 'Sessions — AfyaConnect')

@section('content')

<div class="page-header">
    <div>
        <h1>My sessions</h1>
        <p>Available, active and completed therapy sessions.</p>
    </div>
</div>

@if (session('status'))
    <div style="background:#eafaf0; border:1px solid #c6e8d5; color:#166534; padding:10px 14px; border-radius:8px; margin-bottom:18px; font-size:13.5px;">{{ session('status') }}</div>
@endif

<div class="card" style="padding:0; overflow:hidden; margin-bottom:20px;">
    <div class="card-head" style="padding:16px 20px;"><h3>Available requests</h3></div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Service type</th>
                <th>Client</th>
                <th>Location</th>
                <th>Date</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($availableJobs as $job)
                <tr>
                    <td style="font-weight:700; text-transform:capitalize;">{{ str_replace('_', ' ', $job->service_type) }}</td>
                    <td>{{ $job->client_name }}</td>
                    <td style="color:#6b7280;">{{ $job->service_address ?? '—' }}</td>
                    <td style="color:#6b7280; white-space:nowrap;">{{ $job->preferred_date?->format('D, d M Y') ?? '—' }}</td>
                    <td style="text-align:right;">
                        <form method="POST" action="{{ route('therapist.jobs.accept', $job->id) }}">
                            @csrf
                            <button type="submit" class="btn-primary small">Accept</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center; color:#6b7280; padding:32px;">No available requests.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="card" style="padding:0; overflow:hidden;">
    <div class="card-head" style="padding:16px 20px;"><h3>My assigned sessions</h3></div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Service type</th>
                <th>Client</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($myJobs as $job)
                <tr>
                    <td style="font-weight:700; text-transform:capitalize;">{{ str_replace('_', ' ', $job->service_type) }}</td>
                    <td>{{ $job->client_name }}</td>
                    <td>
                        <span class="badge {{ $job->status === 'completed' ? 'badge-green' : 'badge-blue' }}">
                            {{ ucfirst(str_replace('_', ' ', $job->status)) }}
                        </span>
                    </td>
                    <td style="text-align:right;">
                        @if ($job->status !== 'completed' && $job->status !== 'cancelled')
                            <form method="POST" action="{{ route('therapist.jobs.complete', $job->id) }}">
                                @csrf
                                <button type="submit" class="btn-primary small">Complete</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" style="text-align:center; color:#6b7280; padding:32px;">No assigned sessions yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
