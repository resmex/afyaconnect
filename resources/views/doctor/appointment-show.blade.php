@extends('layouts.doctor')
@section('title', 'Appointment #' . $appointment->id . ' — AfyaConnect')

@section('content')

<div class="page-header">
    <div>
        <h1>Appointment #{{ $appointment->id }}</h1>
        <a href="{{ route('doctor.appointments') }}" style="font-size:13px; color:#6b7280; text-decoration:none;">← Back to appointments</a>
    </div>
    @php $cls = match($appointment->status) { 'confirmed' => 'badge-green', 'cancelled' => 'badge-red', 'completed' => 'badge-blue', default => 'badge-gray' }; @endphp
    <span class="badge {{ $cls }}" style="font-size:14px; padding:8px 14px;">{{ ucfirst($appointment->status) }}</span>
</div>

@if (session('success'))
    <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; padding:12px 16px; margin-bottom:16px; color:#166534; font-size:14px;">{{ session('success') }}</div>
@endif

<div class="split-layout">

    <div>
        <div class="card" style="margin-bottom:20px;">
            <h3 style="font-size:1rem; font-weight:700; margin-bottom:16px;">Patient information</h3>
            <div style="display:grid; gap:12px;">
                <div>
                    <div style="font-size:12px; color:#9ca3af; margin-bottom:2px; text-transform:uppercase; letter-spacing:0.05em;">Name</div>
                    <div style="font-weight:600;">{{ $appointment->patient?->first_name }} {{ $appointment->patient?->last_name }}</div>
                </div>
                <div>
                    <div style="font-size:12px; color:#9ca3af; margin-bottom:2px; text-transform:uppercase; letter-spacing:0.05em;">Phone</div>
                    <div>{{ $appointment->patient?->phone ?? '—' }}</div>
                </div>
                <div>
                    <div style="font-size:12px; color:#9ca3af; margin-bottom:2px; text-transform:uppercase; letter-spacing:0.05em;">Email</div>
                    <div>{{ $appointment->patient?->email ?? '—' }}</div>
                </div>
            </div>
        </div>

        <div class="card">
            <h3 style="font-size:1rem; font-weight:700; margin-bottom:16px;">Appointment details</h3>
            <div style="display:grid; gap:12px;">
                <div>
                    <div style="font-size:12px; color:#9ca3af; margin-bottom:2px; text-transform:uppercase; letter-spacing:0.05em;">Facility</div>
                    <div>{{ $appointment->facility?->name ?? '—' }}</div>
                </div>
                <div>
                    <div style="font-size:12px; color:#9ca3af; margin-bottom:2px; text-transform:uppercase; letter-spacing:0.05em;">Scheduled</div>
                    <div>{{ $appointment->scheduled_at?->format('D, d M Y \a\t H:i') ?? '—' }}</div>
                </div>
                <div>
                    <div style="font-size:12px; color:#9ca3af; margin-bottom:2px; text-transform:uppercase; letter-spacing:0.05em;">Patient notes</div>
                    <div style="color:#6b7280;">{{ $appointment->notes ?? 'None provided.' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div>
        @if ($appointment->status === 'pending')
            <div class="card" style="margin-bottom:20px;">
                <h3 style="font-size:1rem; font-weight:700; margin-bottom:14px;">Actions</h3>
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    <form method="POST" action="{{ route('doctor.appointments.accept', $appointment) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn-primary">Accept appointment</button>
                    </form>
                    <form method="POST" action="{{ route('doctor.appointments.reject', $appointment) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn-outline" style="color:#dc2626; border-color:#fca5a5;">Reject</button>
                    </form>
                </div>
            </div>
        @endif

        <div class="card">
            <h3 style="font-size:1rem; font-weight:700; margin-bottom:14px;">Clinical record</h3>
            <form method="POST" action="{{ route('doctor.appointments.notes', $appointment) }}">
                @csrf
                <label>Clinical summary</label>
                <textarea name="clinical_summary" rows="3" placeholder="Symptoms, observations and history...">{{ old('clinical_summary', $appointment->clinical_summary) }}</textarea>
                <label style="margin-top:10px;">Diagnosis</label>
                <textarea name="diagnosis" rows="2" placeholder="Working or confirmed diagnosis...">{{ old('diagnosis', $appointment->diagnosis) }}</textarea>
                <label style="margin-top:10px;">Treatment plan</label>
                <textarea name="treatment_plan" rows="3" placeholder="Treatment, monitoring and follow-up...">{{ old('treatment_plan', $appointment->treatment_plan) }}</textarea>
                <button type="submit" class="btn-primary" style="margin-top:12px;">Save shared care record</button>
            </form>
        </div>
    </div>

</div>

<div class="split-layout" style="margin-top:20px;">
    <div class="card">
        <h3 style="margin-bottom:14px;">Send test to selected laboratory</h3>
        <form method="POST" action="{{ route('doctor.appointments.lab-orders', $appointment) }}">
            @csrf
            <label>Registered laboratory</label>
            <select name="lab_id" id="lab_id" required><option value="">Select laboratory</option>@foreach($labs as $lab)<option value="{{ $lab->id }}">{{ $lab->name }}</option>@endforeach</select>
            <label style="margin-top:10px;">Test</label>
            <select name="lab_test_id" id="lab_test_id" required><option value="">Select a laboratory first</option></select>
            <label style="margin-top:10px;">Schedule</label><input type="datetime-local" name="scheduled_at" required>
            <label style="margin-top:10px;">Order notes</label><textarea name="notes" rows="2"></textarea>
            <button class="btn-primary" style="margin-top:12px;">Send lab order</button>
        </form>
    </div>
    <div class="card">
        <h3 style="margin-bottom:14px;">Issue prescription</h3>
        <form method="POST" action="{{ route('doctor.scripts.store') }}">@csrf
            <input type="hidden" name="patient_id" value="{{ $appointment->patient_id }}"><input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
            <label>Medicine</label><input name="medicine" required>
            <label style="margin-top:10px;">Dosage</label><input name="dosage" required placeholder="e.g. 500 mg twice daily">
            <label style="margin-top:10px;">Duration</label><input name="duration" required placeholder="e.g. 7 days">
            <label style="margin-top:10px;">Instructions</label><textarea name="instructions" rows="2"></textarea>
            <button class="btn-primary" style="margin-top:12px;">Sign prescription</button>
        </form>
    </div>
</div>

<div class="card" style="margin-top:20px;"><h3>Linked laboratory results</h3>
@forelse($appointment->labBookings as $booking)
<div class="list-row"><div><strong>{{ $booking->test_name }}</strong><div class="list-row-sub">{{ $booking->lab?->name }} · {{ ucfirst($booking->status) }}</div>@if($booking->result_summary)<p>{{ $booking->result_summary }}</p>@endif</div>@if($booking->result_file_path)<a class="btn-outline small" href="{{ route('clinical.lab-results.download', $booking) }}">Download result</a>@endif</div>
@empty <p style="color:#6b7280;">No lab orders linked yet.</p> @endforelse
</div>

<script>
const labTests = @json($labs->mapWithKeys(fn($lab) => [$lab->id => $lab->tests->map(fn($test) => ['id'=>$test->id,'name'=>$test->name]) ]));
document.getElementById('lab_id').addEventListener('change', function(){const select=document.getElementById('lab_test_id');select.innerHTML='<option value="">Select test</option>';(labTests[this.value]||[]).forEach(t=>select.add(new Option(t.name,t.id)));});
</script>

@endsection
