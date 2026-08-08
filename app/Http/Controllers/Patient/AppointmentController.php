<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\AppointmentRequest;
use App\Models\Appointment;
use App\Models\Facility;
use App\Models\Payment;
use App\Models\Doctor;
use App\Models\AppNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $upcoming = $user->appointments()
            ->with(['facility', 'service', 'payment'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')
            ->get();

        $past = $user->appointments()
            ->with(['facility', 'service', 'payment'])
            ->where('status', 'completed')
            ->latest('scheduled_at')
            ->get();

        $cancelled = $user->appointments()
            ->with(['facility', 'service', 'payment'])
            ->where('status', 'cancelled')
            ->latest('scheduled_at')
            ->get();

        $facilities = Facility::where('is_verified', true)->orderBy('name')->get();

        return view('patient.appointments', compact('upcoming', 'past', 'cancelled', 'facilities'));
    }

    public function store(AppointmentRequest $request)
    {
        try {
            $facility = Facility::find($request->facility_id);
            $consultationFee = ($facility->consultation_fee ?? 0) > 0
                ? $facility->consultation_fee
                : 0;
            $doctor = Doctor::where('facility_id', $facility->id)
                ->where('is_verified', true)
                ->withCount(['appointments as active_appointments_count' => fn ($q) => $q->whereIn('status', ['pending', 'confirmed'])])
                ->orderBy('active_appointments_count')
                ->first();

            $appointment = Appointment::create([
                'patient_id'       => $request->user()->id,
                'facility_id'      => $request->facility_id,
                'service_id'       => $request->service_id,
                'doctor_id'        => $doctor?->id,
                'provider_id'      => $doctor?->user_id,
                'scheduled_at'     => $request->scheduled_at,
                'notes'            => $request->notes,
                'status'           => 'pending',
                'consultation_fee' => $consultationFee,
                'payment_status'   => 'pending',
            ]);

            if ($doctor?->user_id) {
                AppNotification::create(['user_id' => $doctor->user_id, 'title' => 'New patient appointment', 'body' => $request->user()->name.' booked appointment #'.$appointment->id.'.', 'type' => 'appointment', 'data' => ['appointment_id' => $appointment->id]]);
            }

            if ($consultationFee > 0) {
                $payment = Payment::create([
                    'user_id'      => $request->user()->id,
                    'payable_type' => 'appointment',
                    'payable_id'   => $appointment->id,
                    'amount'       => $consultationFee,
                    'currency'     => 'TZS',
                    'status'       => 'pending',
                    'reference'    => Payment::generateReference(),
                ]);

                return redirect()->route('payments.show', $payment)
                    ->with('info', 'Appointment booked! Please complete the consultation fee payment.');
            }

            return redirect()->route('patient.appointments')
                ->with('success', 'Appointment booked successfully. You will be notified when confirmed.');
        } catch (\Exception $e) {
            Log::error('Appointment booking failed', ['error' => $e->getMessage(), 'user_id' => $request->user()->id]);
            return back()->with('error', 'Booking failed. Please try again.')->withInput();
        }
    }

    public function cancel(Appointment $appointment, Request $request)
    {
        if ($appointment->patient_id !== $request->user()->id) {
            abort(403);
        }

        try {
            $appointment->update(['status' => 'cancelled']);
            return redirect()->route('patient.appointments')->with('success', 'Appointment cancelled.');
        } catch (\Exception $e) {
            Log::error('Appointment cancellation failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Could not cancel appointment.');
        }
    }
}
