@extends('layouts.patient')
@section('title', 'Health Records — AfyaConnect')

@section('content')

<div class="page-header">
    <h1>Health records</h1>
    <p>View or download your visits, prescriptions and lab results.</p>
</div>

<div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:16px; margin-bottom:24px;">

    <div class="card">
        <svg viewBox="0 0 24 24" fill="none" stroke="#18a258" stroke-width="2" style="width:22px;height:22px; margin-bottom:14px;">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
            <line x1="9" y1="13" x2="15" y2="13"/>
            <line x1="9" y1="17" x2="15" y2="17"/>
        </svg>
        <div style="font-size:1.7rem; font-weight:700;">{{ $stats['visits'] ?? 12 }}</div>
        <div style="font-size:13.5px; color:#6b7280;">Visits</div>
    </div>

    <div class="card">
        <svg viewBox="0 0 24 24" fill="none" stroke="#18a258" stroke-width="2" style="width:22px;height:22px; margin-bottom:14px;">
            <path d="M10.5 20.5L3.5 13.5a5 5 0 0 1 7-7l7 7a5 5 0 0 1-7 7z"/>
            <line x1="8.5" y1="8.5" x2="15.5" y2="15.5"/>
        </svg>
        <div style="font-size:1.7rem; font-weight:700;">{{ $stats['prescriptions'] ?? 8 }}</div>
        <div style="font-size:13.5px; color:#6b7280;">Prescriptions</div>
    </div>

    <div class="card">
        <svg viewBox="0 0 24 24" fill="none" stroke="#18a258" stroke-width="2" style="width:22px;height:22px; margin-bottom:14px;">
            <path d="M9 2v6l-3 8a2 2 0 0 0 2 3h8a2 2 0 0 0 2-3l-3-8V2"/>
            <line x1="8" y1="2" x2="16" y2="2"/>
        </svg>
        <div style="font-size:1.7rem; font-weight:700;">{{ $stats['labResults'] ?? 5 }}</div>
        <div style="font-size:13.5px; color:#6b7280;">Lab results</div>
    </div>

</div>

<div class="card">
    <h3 style="font-size:1.05rem; font-weight:700; margin-bottom:16px;">Documents</h3>

    @php
        $demoTimeline = $timeline ?? [
            [
                'title' => 'Lab result · Full blood count',
                'sub' => '10 May 2026 · Lancet Lab',
                'status' => 'Normal',
                'badge' => 'badge-green',
                'file' => asset('sample-documents/full-blood-count.pdf'),
            ],
            [
                'title' => 'Prescription · Amoxicillin 500mg',
                'sub' => '08 May 2026 · Dr. Amina Kileo',
                'status' => 'Active',
                'badge' => 'badge-blue',
                'file' => asset('sample-documents/prescription-amoxicillin.pdf'),
            ],
            [
                'title' => 'Visit · GP consultation',
                'sub' => '02 Apr 2026 · Dr. Neema Lyimo',
                'status' => 'Closed',
                'badge' => 'badge-gray',
                'file' => asset('sample-documents/gp-consultation.pdf'),
            ],
            [
                'title' => 'Lab result · Malaria smear',
                'sub' => '15 Mar 2026 · Muhimbili Lab',
                'status' => 'Negative',
                'badge' => 'badge-green',
                'file' => asset('sample-documents/malaria-smear.pdf'),
            ],
        ];
    @endphp

    @foreach ($demoTimeline as $item)
        <div class="list-row">
            <div>
                <div class="list-row-title">{{ $item['title'] }}</div>
                <div class="list-row-sub">{{ $item['sub'] }}</div>
            </div>

            <div style="display:flex; align-items:center; gap:10px;">
                <span class="badge {{ $item['badge'] }}">{{ $item['status'] }}</span>

                <a href="{{ $item['file'] }}"
                   target="_blank"
                   class="btn-outline"
                   style="padding:8px 12px; display:flex; align-items:center; gap:6px; text-decoration:none;">
                    View
                </a>

                <a href="{{ $item['file'] }}"
                   download
                   class="btn-outline"
                   style="padding:8px; display:flex; align-items:center;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:15px;height:15px;">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="7 10 12 15 17 10"/>
                        <line x1="12" y1="15" x2="12" y2="3"/>
                    </svg>
                </a>
            </div>
        </div>
    @endforeach

</div>

@endsection