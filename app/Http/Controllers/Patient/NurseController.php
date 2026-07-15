<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NurseController extends Controller
{
    // Shows the "Request a home nurse" page
    public function index(Request $request)
    {
        return view('patient.nurse');
    }

    // Handles the "Request nurse" form submit
    public function store(Request $request)
    {
        $request->validate([
            'service' => 'required|in:vitals_check,wound_dressing,iv_injection,elderly_care',
            'address' => 'required|string|max:255',
            'notes'   => 'nullable|string|max:500',
        ], [
            'service.required' => 'Please choose a service.',
            'address.required' => 'Please enter your address.',
        ]);

        // TODO: create a nurse_requests table and save it here, e.g.
        // NurseRequest::create([
        //     'patient_id' => $request->user()->id,
        //     'service'    => $request->service,
        //     'address'    => $request->address,
        //     'notes'      => $request->notes,
        //     'status'     => 'pending',
        // ]);

        return redirect()
            ->route('patient.nurse')
            ->with('status', 'Nurse requested! Estimated arrival 25–35 min.');
    }
}