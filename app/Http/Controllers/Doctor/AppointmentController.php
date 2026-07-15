<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AppointmentController extends Controller
{
    public function index()
    {
        $doctor = auth()->user()->doctorProfile;

        $visits = Appointment::with(['patient', 'facility'])
            ->where('doctor_id', $doctor?->id)
            ->latest('scheduled_at')
            ->paginate(20);

        return view('doctor.appointments', compact('visits'));
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['patient', 'facility']);
        return view('doctor.appointment-show', compact('appointment'));
    }

    public function accept(Appointment $appointment)
    {
        try {
            $appointment->update(['status' => 'confirmed']);
            return back()->with('success', 'Appointment confirmed.');
        } catch (\Exception $e) {
            Log::error('Doctor accept appointment failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Could not confirm appointment.');
        }
    }

    public function reject(Appointment $appointment)
    {
        try {
            $appointment->update(['status' => 'cancelled']);
            return back()->with('success', 'Appointment rejected.');
        } catch (\Exception $e) {
            Log::error('Doctor reject appointment failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Could not reject appointment.');
        }
    }

    public function storeNotes(Request $request, Appointment $appointment)
    {
        $request->validate(['notes' => 'required|string|max:2000']);

        try {
            $appointment->update(['notes' => $request->notes]);
            return back()->with('success', 'Notes saved.');
        } catch (\Exception $e) {
            Log::error('Doctor notes save failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Could not save notes.');
        }
    }
}
