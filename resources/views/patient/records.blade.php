@extends('layouts.patient')
@section('title', 'Health Records — AfyaConnect')
@section('content')
<div class="page-header"><h1>Connected health records</h1><p>Your appointments, doctor plans, laboratory results, nurses and prescriptions in one care flow.</p></div>
@if(session('success'))<div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:12px 16px;margin-bottom:16px;color:#166534;">{{ session('success') }}</div>@endif
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px;">
@foreach([['Visits',$stats['visits']],['Prescriptions',$stats['prescriptions']],['Lab results',$stats['labResults']]] as [$label,$count])<div class="card"><div style="font-size:1.7rem;font-weight:700;">{{ $count }}</div><div style="color:#6b7280;">{{ $label }}</div></div>@endforeach
</div>
@forelse($appointments as $appointment)
<div class="card" style="margin-bottom:18px;">
 <div style="display:flex;justify-content:space-between;gap:12px;"><div><h3>Care case · Appointment #{{ $appointment->id }}</h3><p style="color:#6b7280;">{{ $appointment->facility?->name }} · {{ $appointment->scheduled_at?->format('d M Y H:i') }}</p></div><span class="badge badge-blue">{{ ucfirst($appointment->status) }}</span></div>
 <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;margin:16px 0;">
  <div style="padding:12px;background:#f8fafc;border-radius:10px;"><b>Clinical summary</b><p>{{ $appointment->clinical_summary ?: 'Waiting for doctor' }}</p></div>
  <div style="padding:12px;background:#f8fafc;border-radius:10px;"><b>Diagnosis</b><p>{{ $appointment->diagnosis ?: 'Waiting for doctor' }}</p></div>
  <div style="padding:12px;background:#f8fafc;border-radius:10px;"><b>Treatment plan</b><p>{{ $appointment->treatment_plan ?: 'Waiting for doctor' }}</p></div>
 </div>
 <h4>Laboratory</h4>
 @forelse($appointment->labBookings as $lab)<div class="list-row"><div><b>{{ $lab->test_name }}</b><div class="list-row-sub">{{ $lab->lab?->name }} · {{ ucfirst($lab->status) }}</div>@if($lab->result_summary)<p>{{ $lab->result_summary }}</p>@endif</div><div style="display:flex;gap:6px;">@if($lab->payment?->status === 'pending')<a class="btn-primary small" href="{{ route('payments.show',$lab->payment) }}">Pay</a>@endif @if($lab->result_file_path)<a class="btn-outline small" href="{{ route('clinical.lab-results.download',$lab) }}">Download result</a>@endif</div></div>@empty<p style="color:#6b7280;">No linked tests.</p>@endforelse
 <h4 style="margin-top:15px;">Prescriptions and selected pharmacy</h4>
 @forelse($appointment->prescriptions as $rx)
 <div class="list-row" style="align-items:flex-start;"><div><b>{{ $rx->medicine }}</b><div class="list-row-sub">{{ $rx->dosage }} · {{ $rx->duration }} · {{ $rx->instructions }}</div></div>
 <form method="POST" action="{{ route('patient.prescriptions.send-to-pharmacy',$rx) }}" style="display:grid;grid-template-columns:1fr 70px 1fr auto;gap:6px;min-width:min(100%,620px);">@csrf<select name="pharmacy_id" required><option value="">Select pharmacy</option>@foreach($pharmacies as $pharmacy)<option value="{{ $pharmacy->id }}">{{ $pharmacy->name }}</option>@endforeach</select><input type="number" name="quantity" value="1" min="1" required><input name="delivery_address" placeholder="Delivery address" required><button class="btn-primary small">Send</button></form></div>
 @empty<p style="color:#6b7280;">No prescriptions.</p>@endforelse
 <h4 style="margin-top:15px;">Assigned nurse</h4>
 @forelse($appointment->nurseRequests as $job)<div class="list-row"><span>{{ $job->provider?->name ?? 'Waiting for nurse' }} · {{ $job->task }}</span><span class="badge badge-blue">{{ ucfirst($job->status) }}</span></div>@empty<p style="color:#6b7280;">No nurse linked. <a href="{{ route('patient.nurse') }}">Request one</a>.</p>@endforelse
</div>
@empty<div class="card"><p>No care cases yet. Book an appointment to start a connected patient journey.</p></div>@endforelse
@endsection
