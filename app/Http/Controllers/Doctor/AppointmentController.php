<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AppNotification;
use App\Models\Lab;
use App\Models\LabBooking;
use App\Models\LabTest;
use App\Models\Payment;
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
        $this->authorizeAppointment($appointment);
        $appointment->load(['patient', 'facility', 'labBookings.lab', 'labBookings.labTest', 'prescriptions']);
        $labs = Lab::where('is_active', true)->with('tests')->orderBy('name')->get();
        return view('doctor.appointment-show', compact('appointment', 'labs'));
    }

    public function accept(Appointment $appointment)
    {
        $this->authorizeAppointment($appointment);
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
        $this->authorizeAppointment($appointment);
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
        $this->authorizeAppointment($appointment);
        $validated = $request->validate([
            'clinical_summary' => ['nullable', 'string', 'max:4000'],
            'diagnosis' => ['nullable', 'string', 'max:2000'],
            'treatment_plan' => ['nullable', 'string', 'max:4000'],
        ]);

        try {
            $appointment->update($validated);
            AppNotification::create([
                'user_id' => $appointment->patient_id,
                'title' => 'Care plan updated',
                'body' => 'Your doctor updated appointment #'.$appointment->id.' clinical information.',
                'type' => 'clinical',
                'data' => ['appointment_id' => $appointment->id],
            ]);
            return back()->with('success', 'Clinical summary, diagnosis and treatment plan saved.');
        } catch (\Exception $e) {
            Log::error('Doctor notes save failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Could not save notes.');
        }
    }

    public function orderLab(Request $request, Appointment $appointment)
    {
        $this->authorizeAppointment($appointment);
        $validated = $request->validate([
            'lab_id' => ['required', 'exists:labs,id'],
            'lab_test_id' => ['required', 'exists:lab_tests,id'],
            'scheduled_at' => ['required', 'date', 'after_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $test = LabTest::whereKey($validated['lab_test_id'])->where('lab_id', $validated['lab_id'])->firstOrFail();
        $booking = LabBooking::create([
            'patient_id' => $appointment->patient_id,
            'appointment_id' => $appointment->id,
            'ordered_by_doctor_id' => auth()->user()->doctorProfile->id,
            'lab_id' => $validated['lab_id'],
            'lab_test_id' => $test->id,
            'test_name' => $test->name,
            'mode' => 'visit',
            'scheduled_at' => $validated['scheduled_at'],
            'notes' => $validated['notes'] ?? $appointment->clinical_summary,
            'price' => $test->price,
        ]);
        if (($booking->price ?? 0) > 0) {
            Payment::create(['user_id' => $appointment->patient_id, 'payable_type' => 'lab-booking', 'payable_id' => $booking->id, 'amount' => $booking->price, 'currency' => 'TZS', 'status' => 'pending', 'reference' => Payment::generateReference()]);
        }

        if ($booking->lab?->admin_user_id) {
            AppNotification::create(['user_id' => $booking->lab->admin_user_id, 'title' => 'New doctor lab order', 'body' => 'A doctor sent '.$test->name.' for '.$appointment->patient->name.'.', 'type' => 'lab', 'data' => ['lab_booking_id' => $booking->id]]);
        }
        AppNotification::create(['user_id' => $appointment->patient_id, 'title' => 'Laboratory test ordered', 'body' => 'Your doctor selected '.$booking->lab->name.' for '.$test->name.'.', 'type' => 'lab', 'data' => ['lab_booking_id' => $booking->id]]);

        return back()->with('success', 'Lab order securely shared with the selected laboratory and patient.');
    }

    private function authorizeAppointment(Appointment $appointment): void
    {
        $doctorId = auth()->user()->doctorProfile?->id;
        abort_unless($doctorId && (int) $appointment->doctor_id === (int) $doctorId, 403);
    }
}
