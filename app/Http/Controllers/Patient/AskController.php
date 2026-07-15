<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AskController extends Controller
{
    // Shows the Anonymous Health Q&A page
    public function index(Request $request)
    {
        // TODO: replace with Question::with('answer')->latest()->get()
        // once you build `questions` and `answers` tables.
        return view('patient.ask');
    }

    // Handles the "Ask" form submit
    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required|string|min:5|max:500',
        ], [
            'question.required' => 'Please type your question.',
            'question.min'      => 'Your question is too short.',
        ]);

        // TODO: save the question, e.g.
        // Question::create([
        //     'patient_id' => $request->boolean('anonymous') ? null : $request->user()->id,
        //     'body'       => $request->question,
        //     'anonymous'  => $request->boolean('anonymous'),
        // ]);

        return redirect()
            ->route('patient.ask')
            ->with('status', 'Your question has been posted. A verified doctor will respond soon.');
    }
}