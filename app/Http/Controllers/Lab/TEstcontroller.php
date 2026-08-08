<?php

namespace App\Http\Controllers\Lab;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Lab;
use App\Models\LabBooking;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index(Request $request)
    {
        $lab = $this->labFor($request);
        $tests = LabBooking::where('lab_id', $lab->id)->with(['patient', 'appointment', 'orderedByDoctor.user'])->latest()->paginate(20);
        return view('lab.tests', compact('tests'));
    }

    public function show(Request $request, string $id)
    {
        $booking = $this->ownedBooking($request, $id);
        $booking->load(['patient', 'appointment', 'orderedByDoctor.user', 'labTest']);
        return view('lab.test-show', compact('booking'));
    }

    public function upload(Request $request, string $id)
    {
        $validated = $request->validate([
            'result_file' => ['required', 'file', 'mimes:pdf', 'max:10240'],
            'result_summary' => ['required', 'string', 'max:2000'],
        ]);
        $booking = $this->ownedBooking($request, $id);
        $path = $request->file('result_file')->store('lab-results', 'local');
        $booking->update(['result_file_path' => $path, 'result_summary' => $validated['result_summary'], 'resulted_at' => now(), 'status' => 'completed']);

        $recipients = collect([$booking->patient_id, $booking->orderedByDoctor?->user_id])->filter()->unique();
        foreach ($recipients as $userId) {
            AppNotification::create(['user_id' => $userId, 'title' => 'Lab result ready', 'body' => $booking->test_name.' result is available in the linked care case.', 'type' => 'lab_result', 'data' => ['lab_booking_id' => $booking->id, 'appointment_id' => $booking->appointment_id]]);
        }

        return redirect()->route('lab.tests.show', $id)->with('success', 'Result securely shared with the patient and appointment doctor.');
    }

    private function labFor(Request $request): Lab
    {
        return Lab::where('admin_user_id', $request->user()->id)->firstOrFail();
    }

    private function ownedBooking(Request $request, string $id): LabBooking
    {
        return LabBooking::whereKey($id)->where('lab_id', $this->labFor($request)->id)->firstOrFail();
    }
}
