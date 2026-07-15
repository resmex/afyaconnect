@extends('layouts.nurse')
@section('title', 'My Jobs — AfyaConnect')

@section('content')

<div class="page-header">
    <h1>My jobs</h1>
    <p>Available, active and completed assignments.</p>
</div>

@if(session('status'))
    <div style="background:#eafaf0; border:1px solid #c6e8d5; color:#166534; padding:10px 14px; border-radius:8px; margin-bottom:18px; font-size:13.5px;">{{ session('status') }}</div>
@endif

<div class="card" style="padding:0; overflow:hidden; margin-bottom:20px;">
    <div class="card-head" style="padding:16px 20px;"><h3>Available jobs</h3></div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Task</th>
                <th>Address</th>
                <th>Pay (TZS)</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($availableJobs as $job)
                <tr>
                    <td style="font-weight:700;">{{ $job->task }}</td>
                    <td style="color:#6b7280;">{{ $job->address }}</td>
                    <td style="font-weight:600; color:#16a34a; white-space:nowrap;">{{ number_format($job->price ?? 0) }}</td>
                    <td style="text-align:right;">
                        <form method="POST" action="{{ route('nurse.jobs.accept', $job->id) }}">
                            @csrf
                            <button type="submit" class="btn-primary small">Accept</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" style="text-align:center; color:#6b7280; padding:32px;">No available jobs.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="card" style="padding:0; overflow:hidden;">
    <div class="card-head" style="padding:16px 20px;"><h3>My assigned jobs</h3></div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Task</th>
                <th>Address</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($myJobs as $job)
                <tr>
                    <td style="font-weight:700;">{{ $job->task }}</td>
                    <td style="color:#6b7280;">{{ $job->address }}</td>
                    <td>
                        <span class="badge {{ $job->status === 'completed' ? 'badge-green' : 'badge-blue' }}">
                            {{ ucfirst(str_replace('_', ' ', $job->status)) }}
                        </span>
                    </td>
                    <td style="text-align:right;">
                        @if($job->status !== 'completed')
                            <div style="display:flex; gap:6px; justify-content:flex-end;">
                                <a href="{{ route('nurse.map') }}" class="btn-outline small">Map</a>
                                <form method="POST" action="{{ route('nurse.jobs.complete', $job->id) }}">
                                    @csrf
                                    <button type="submit" class="btn-primary small">Complete</button>
                                </form>
                            </div>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" style="text-align:center; color:#6b7280; padding:32px;">No assigned jobs yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
