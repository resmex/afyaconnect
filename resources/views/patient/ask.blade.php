@extends('layouts.patient')
@section('title', 'Ask — AfyaConnect')

@section('content')

<div class="page-header">
    <h1>Ask privately</h1>
    <p>Describe how you feel, upload an image if needed, or request a doctor call.</p>
</div>

<div class="card" style="margin-bottom:20px;">
    <form method="POST" action="{{ route('patient.ask.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="category">What is this about?</label>
            <select id="category" name="category">
                <option value="general">General health</option>
                <option value="skin">Skin problem</option>
                <option value="stomach">Stomach pain</option>
                <option value="headache">Headache</option>
                <option value="sexual_health">Private / sexual health</option>
                <option value="mental_health">Stress or mental health</option>
                <option value="pregnancy">Pregnancy concern</option>
            </select>
        </div>

        <div class="form-group">
            <label for="question">Describe your symptoms</label>
            <textarea id="question" name="question" placeholder="Example: I have had stomach pain for 2 days, fever, and vomiting..." style="min-height:110px;">{{ old('question') }}</textarea>
            @error('question') <div class="error-msg">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="image">Upload image optional</label>
            <input type="file" id="image" name="image" accept="image/*">
            <small style="color:#6b7280;">Useful for skin, wound, swelling, prescription, or lab document.</small>
        </div>

        <div class="form-group">
            <label>What help do you want?</label>

            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:12px;">
                <label class="btn-outline" style="cursor:pointer; padding:14px; border-radius:12px;">
                    <input type="radio" name="request_type" value="doctor_reply" checked style="accent-color:#18a258;">
                    Doctor reply
                </label>

                <label class="btn-outline" style="cursor:pointer; padding:14px; border-radius:12px;">
                    <input type="radio" name="request_type" value="call" style="accent-color:#18a258;">
                    Request call
                </label>

                <label class="btn-outline" style="cursor:pointer; padding:14px; border-radius:12px;">
                    <input type="radio" name="request_type" value="visit" style="accent-color:#18a258;">
                    Book visit
                </label>
            </div>
        </div>

        <div style="background:#eafaf0; border:1px solid #c6e8d5; border-radius:12px; padding:14px 16px; margin-bottom:18px;">
            <div style="font-weight:700; color:#0d6b3e; margin-bottom:6px;">Suggested next step</div>
            <div id="suggestion-text" style="font-size:14px; color:#374151;">
                Describe your symptoms to get a basic suggestion.
            </div>
        </div>

        <div style="display:flex; align-items:center; justify-content:space-between;">
            <label style="display:flex; align-items:center; gap:8px; font-weight:400; font-size:14px; color:#374151; cursor:pointer; margin:0;">
                <input type="checkbox" name="anonymous" checked style="width:16px; height:16px; accent-color:#18a258;">
                Ask anonymously
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:15px;height:15px; color:#6b7280;">
                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                    <line x1="1" y1="1" x2="23" y2="23"/>
                </svg>
            </label>

            <button type="submit" class="btn-primary">Send request</button>
        </div>
    </form>
</div>

@php
    $demoQA = $questions ?? [
        [
            'tag' => 'Pregnancy',
            'question' => 'Is it safe to take paracetamol during pregnancy?',
            'answerer' => 'Dr. Amina K. · verified',
            'answer' => 'Generally yes, in recommended doses. Always consult your OB-GYN.',
        ],
        [
            'tag' => 'First aid',
            'question' => 'How can I tell if a wound is infected?',
            'answerer' => 'Nurse Grace M. · verified',
            'answer' => 'Watch for redness, warmth, pus, or fever — visit a clinic if any appear.',
        ],
        [
            'tag' => 'Diabetes',
            'question' => 'Best diet for type-2 diabetes in Tanzania?',
            'answerer' => 'Dr. John M. · verified',
            'answer' => 'Low-GI staples like beans, vegetables; reduce sugary drinks.',
        ],
    ];
@endphp

@foreach ($demoQA as $qa)
    <div class="card" style="margin-bottom:16px;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:10px;">
            <span class="badge badge-blue">{{ $qa['tag'] }}</span>
            <span style="display:flex; align-items:center; gap:5px; font-size:12.5px; color:#9ca3af;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:13px;height:13px;">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
                Anonymous
            </span>
        </div>

        <h4 style="font-size:15.5px; font-weight:700; margin-bottom:12px;">{{ $qa['question'] }}</h4>

        @if (($qa['status'] ?? 'answered') === 'answered')
            <div style="background:#eafaf0; border-radius:10px; padding:14px 16px; margin-bottom:12px;">
                <div style="font-size:12.5px; color:#0d6b3e; font-weight:600; margin-bottom:4px;">{{ $qa['answerer'] }}</div>
                <div style="font-size:14px; color:#1f2937;">{{ $qa['answer'] }}</div>
            </div>
        @else
            <div style="background:#fff7ed; border-radius:10px; padding:14px 16px; margin-bottom:12px; color:#9a3412; font-size:14px;">
                Pending — waiting for a verified provider response.
            </div>
        @endif

        <div style="display:flex; gap:18px;">
            <button style="background:none; border:none; cursor:pointer; display:flex; align-items:center; gap:6px; font-size:13px; color:#6b7280;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;">
                    <path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3z"/>
                </svg>
                Helpful
            </button>

            <button style="background:none; border:none; cursor:pointer; display:flex; align-items:center; gap:6px; font-size:13px; color:#6b7280;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;">
                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                </svg>
                Reply
            </button>
        </div>
    </div>
@endforeach

@endsection

@section('scripts')
<script>
    const questionInput = document.getElementById('question');
    const categoryInput = document.getElementById('category');
    const suggestionText = document.getElementById('suggestion-text');

    function updateSuggestion() {
        const text = questionInput.value.toLowerCase();
        const category = categoryInput.value;

        let suggestion = 'Describe your symptoms to get a basic suggestion.';

        if (text.includes('chest') || text.includes('breath')) {
            suggestion = 'This may need urgent medical attention. Consider booking a doctor visit or going to a nearby facility.';
        } else if (text.includes('fever') || text.includes('vomit') || text.includes('diarrhea')) {
            suggestion = 'You may need a general consultation and possible lab test if symptoms continue.';
        } else if (text.includes('skin') || text.includes('rash') || category === 'skin') {
            suggestion = 'Uploading an image can help the doctor understand the skin concern better.';
        } else if (category === 'sexual_health') {
            suggestion = 'You can ask anonymously. A doctor may suggest private consultation or lab testing.';
        } else if (category === 'mental_health') {
            suggestion = 'A private doctor reply or call may be helpful for this concern.';
        } else if (category === 'pregnancy') {
            suggestion = 'A doctor may recommend an antenatal clinic visit or pregnancy-related test.';
        }

        suggestionText.textContent = suggestion;
    }

    questionInput.addEventListener('input', updateSuggestion);
    categoryInput.addEventListener('change', updateSuggestion);
</script>
@endsection
