<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\AnonymousQuestion;
use Illuminate\Http\Request;

class AskController extends Controller
{
    // Shows the Anonymous Health Q&A page
    public function index(Request $request)
    {
        $questions = AnonymousQuestion::where('patient_id', $request->user()->id)
            ->latest()
            ->get()
            ->map(fn (AnonymousQuestion $question) => [
                'tag' => $question->category,
                'question' => $question->question,
                'status' => $question->status,
                'answerer' => $question->status === 'answered' ? 'Verified AfyaConnect provider' : null,
                'answer' => $question->status === 'answered'
                    ? 'This question has been reviewed. Contact a provider if symptoms continue or become urgent.'
                    : null,
            ]);

        return view('patient.ask', compact('questions'));
    }

    // Handles the "Ask" form submit
    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required|string|max:100',
            'question' => 'required|string|min:5|max:500',
        ], [
            'question.required' => 'Please type your question.',
            'question.min'      => 'Your question is too short.',
        ]);

        AnonymousQuestion::create([
            'patient_id' => $request->user()->id,
            'category' => str_replace('_', ' ', $request->string('category')->toString()),
            'question' => $request->string('question')->toString(),
            'is_anonymous' => $request->boolean('anonymous'),
            'status' => 'open',
        ]);

        return redirect()
            ->route('patient.ask')
            ->with('status', 'Your question has been posted. A verified doctor will respond soon.');
    }
}
