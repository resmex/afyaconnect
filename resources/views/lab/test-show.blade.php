@extends('layouts.lab')
@section('title', 'Test ' . ($test['id'] ?? '') . ' — AfyaConnect')

@section('content')

@php
    // Demo data — replace with LabTest::where('id', $id)->firstOrFail()
    $test = $test ?? [
        'id'      => 'T-501',
        'patient' => 'Asha Mwakyusa',
        'type'    => 'Full blood count',
        'doctor'  => 'Dr. Amina Kileo',
        'sample_collected' => '12 May · 08:30',
        'status'  => 'Pending',
        'notes'   => 'Fasting since 22:00. Patient is on Amlodipine.',
        'has_result' => false,
    ];
@endphp

<div class="page-header">
    <div>
        <h1>Test {{ $test['id'] }}</h1>
        <p>Patient: {{ $test['patient'] }} · {{ $test['type'] }}</p>
    </div>
    <button class="btn-primary" onclick="document.getElementById('upload-modal').classList.add('open')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px;">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>
        </svg>
        Upload result
    </button>
</div>

<div class="split-layout">

    <div class="card">
        <div class="list-row">
            <span style="color:#6b7280;">Requested by</span>
            <span style="font-weight:700;">{{ $test['doctor'] }}</span>
        </div>
        <div class="list-row">
            <span style="color:#6b7280;">Sample collected</span>
            <span style="font-weight:700;">{{ $test['sample_collected'] }}</span>
        </div>
        <div class="list-row">
            <span style="color:#6b7280;">Status</span>
            <span class="badge badge-amber">{{ $test['status'] }}</span>
        </div>

        <div style="margin-top:16px; padding-top:16px; border-top:1px solid #e5e7eb; font-size:13.5px; color:#6b7280;">
            Notes: {{ $test['notes'] }}
        </div>
    </div>

    <div class="card" style="min-height:220px;">
        @if (!$test['has_result'])
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="15" y2="17"/>
                </svg>
                <p>No results uploaded yet.</p>
            </div>
        @else
            <div style="font-size:14px; color:#374151;">Result file attached.</div>
        @endif
    </div>

</div>

{{-- ── Upload lab result modal ── --}}
<div class="modal-overlay" id="upload-modal">
    <div class="modal-box">

        <div class="modal-head">
            <h3>Upload lab result</h3>
            <button class="modal-close" onclick="document.getElementById('upload-modal').classList.remove('open')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        <form method="POST" action="{{ route('lab.tests.upload', $test['id']) }}" enctype="multipart/form-data">
            @csrf

            <div class="modal-body">

                <label for="result_file">Result file</label>
                <div class="dropzone" onclick="document.getElementById('result_file').click()">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>
                    </svg>
                    <p id="dropzone-label">Drop PDF here, or click to select</p>
                </div>
                <input type="file" id="result_file" name="result_file" accept="application/pdf" style="display:none;"
                    onchange="document.getElementById('dropzone-label').textContent = this.files[0]?.name || 'Drop PDF here, or click to select'">
                @error('result_file') <div class="error-msg" style="color:#dc2626; font-size:12px; margin-bottom:10px;">{{ $message }}</div> @enderror

                <label for="notes">Doctor's notes</label>
                <textarea id="notes" name="notes" placeholder="Doctor's notes...">{{ old('notes') }}</textarea>

            </div>

            <div class="modal-footer">
                <button type="submit" class="btn-primary">Send to patient</button>
            </div>
        </form>

    </div>
</div>

@endsection