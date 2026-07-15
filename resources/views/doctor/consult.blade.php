@extends('layouts.doctor')
@section('title', 'Consult — AfyaConnect')

@section('content')

@php
    $patient = $patient ?? [
        'name' => 'Neema P.',
        'age' => 32,
        'gender' => 'Female',
        'reason' => 'Hypertension follow-up · Vitals: BP 142/91',
    ];

    $demoMessages = $messages ?? [
        ['from' => 'patient', 'text' => "Hello daktari, I've been feeling dizzy in the mornings."],
        ['from' => 'doctor',  'text' => 'How long has this been going on?'],
        ['from' => 'patient', 'text' => "About a week. I've been taking the amlodipine."],
        ['from' => 'doctor',  'text' => "Let's check your readings. Have you logged BP this morning?"],
    ];
@endphp

<div class="consult-layout">

    {{-- ── Left: video stage + patient info ── --}}
    <div style="display:flex; flex-direction:column;">

        <div class="video-stage">
            <div class="live-badge">Live · 04:21</div>
            <div class="self-view"></div>

            <div class="video-controls">
                <button class="ctrl-btn" title="Mute">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/>
                    </svg>
                </button>
                <button class="ctrl-btn" title="Camera">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M23 7l-7 5 7 5V7z"/><rect x="1" y="5" width="15" height="14" rx="2"/>
                    </svg>
                </button>
                <button class="btn-danger" title="End call">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 2l6 6M22 2l-6 6"/><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.362 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="patient-info-bar">
            <div>
                <div style="font-weight:700; font-size:15px;">{{ $patient['name'] }} · {{ $patient['age'] }} · {{ $patient['gender'] }}</div>
                <div style="font-size:13.5px; color:#6b7280;">{{ $patient['reason'] }}</div>
            </div>
            <button class="btn-primary" onclick="document.getElementById('rx-modal').classList.add('open')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px;">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                </svg>
                Issue prescription
            </button>
        </div>

    </div>

    {{-- ── Right: chat panel ── --}}
    <div class="chat-panel">
        <div class="chat-panel-head">Chat</div>

        <div class="chat-messages" id="chat-messages">
            @foreach ($demoMessages as $msg)
                <div class="bubble {{ $msg['from'] === 'doctor' ? 'right' : 'left' }}">{{ $msg['text'] }}</div>
            @endforeach
        </div>

        <form class="chat-input-row" id="chat-form" onsubmit="return sendMessage(event)">
            <input type="text" id="chat-input" placeholder="Message...">
            <button type="submit" class="chat-send-btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>
                </svg>
            </button>
        </form>
    </div>

</div>

{{-- ── Issue e-prescription modal ── --}}
<div class="modal-overlay" id="rx-modal">
    <div class="modal-box">

        <div class="modal-head">
            <h3>Issue e-prescription</h3>
            <button class="modal-close" onclick="document.getElementById('rx-modal').classList.remove('open')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        <form method="POST" action="{{ route('doctor.scripts.store') }}">
            @csrf
            <input type="hidden" name="patient_name" value="{{ $patient['name'] }}">

            <div class="modal-body">

                <div class="form-group">
                    <label for="medication">Medication</label>
                    <input type="text" id="medication" name="medication" placeholder="e.g. Amlodipine 10mg"
                        value="{{ old('medication') }}" class="{{ $errors->has('medication') ? 'is-invalid' : '' }}">
                    @error('medication') <div class="error-msg">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="dosage">Dosage</label>
                    <input type="text" id="dosage" name="dosage" placeholder="e.g. 1 tablet daily, evening"
                        value="{{ old('dosage') }}" class="{{ $errors->has('dosage') ? 'is-invalid' : '' }}">
                    @error('dosage') <div class="error-msg">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="duration">Duration</label>
                    <input type="text" id="duration" name="duration" placeholder="e.g. 30 days"
                        value="{{ old('duration') }}" class="{{ $errors->has('duration') ? 'is-invalid' : '' }}">
                    @error('duration') <div class="error-msg">{{ $message }}</div> @enderror
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes" placeholder="e.g. Monitor BP daily.">{{ old('notes') }}</textarea>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn-outline" onclick="document.getElementById('rx-modal').classList.remove('open')">Cancel</button>
                <button type="submit" class="btn-primary">Sign &amp; send</button>
            </div>
        </form>

    </div>
</div>

@endsection

@section('scripts')
<script>
    // Simple front-end chat append (replace with real broadcast/AJAX later)
    function sendMessage(event) {
        event.preventDefault();
        const input = document.getElementById('chat-input');
        const text = input.value.trim();
        if (!text) return false;

        const bubble = document.createElement('div');
        bubble.className = 'bubble right';
        bubble.textContent = text;

        document.getElementById('chat-messages').appendChild(bubble);
        input.value = '';
        document.getElementById('chat-messages').scrollTop = 999999;
        return false;
    }
</script>
@endsection