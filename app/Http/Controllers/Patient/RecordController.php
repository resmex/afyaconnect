<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Medicine;
use App\Models\MedicineRequest;
use App\Models\Pharmacy;
use App\Models\Prescription;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RecordController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $appointments = $user->appointments()->with(['facility', 'doctor.user', 'labBookings.lab', 'labBookings.payment', 'prescriptions.doctor.user', 'nurseRequests.provider'])->latest()->get();
        return view('patient.records', [
            'appointments' => $appointments,
            'pharmacies' => Pharmacy::where('is_active', true)->orderBy('name')->get(),
            'stats' => [
                'visits' => $appointments->count(),
                'prescriptions' => $user->prescriptions()->count(),
                'labResults' => $user->labBookings()->whereNotNull('result_file_path')->count(),
            ],
        ]);
    }

    public function sendPrescription(Request $request, Prescription $prescription)
    {
        abort_unless((int) $prescription->patient_id === (int) $request->user()->id, 403);
        $validated = $request->validate([
            'pharmacy_id' => ['required', 'exists:pharmacies,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'delivery_address' => ['required', 'string', 'max:255'],
        ]);
        $pharmacy = Pharmacy::whereKey($validated['pharmacy_id'])->where('is_active', true)->firstOrFail();
        $medicine = Medicine::where('pharmacy_id', $pharmacy->id)->where('name', 'like', $prescription->medicine)->first();
        $order = MedicineRequest::firstOrCreate(
            ['patient_id' => $request->user()->id, 'prescription_id' => $prescription->id, 'pharmacy_id' => $pharmacy->id],
            [
                'reference' => 'RX-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
                'appointment_id' => $prescription->appointment_id,
                'medicine_id' => $medicine?->id,
                'medicine_name' => $prescription->medicine,
                'quantity' => $validated['quantity'],
                'delivery_address' => $validated['delivery_address'],
                'notes' => trim(($prescription->dosage ? 'Dosage: '.$prescription->dosage.'. ' : '').($prescription->duration ? 'Duration: '.$prescription->duration.'. ' : '').($prescription->instructions ?? '')),
                'price' => $medicine ? $medicine->price * $validated['quantity'] : null,
                'status' => 'pending',
            ]
        );
        if ($pharmacy->admin_user_id) {
            AppNotification::create(['user_id' => $pharmacy->admin_user_id, 'title' => 'New linked prescription', 'body' => $request->user()->name.' selected your pharmacy for '.$prescription->medicine.'.', 'type' => 'prescription', 'data' => ['medicine_request_id' => $order->id, 'appointment_id' => $prescription->appointment_id]]);
        }
        if ($order->wasRecentlyCreated && ($order->price ?? 0) > 0) {
            $payment = Payment::create(['user_id' => $request->user()->id, 'payable_type' => 'medicine-request', 'payable_id' => $order->id, 'amount' => $order->price, 'currency' => 'TZS', 'status' => 'pending', 'reference' => Payment::generateReference()]);
            return redirect()->route('payments.show', $payment)->with('info', 'Prescription sent. Complete payment to confirm the pharmacy order.');
        }
        return back()->with('success', 'Prescription securely sent to '.$pharmacy->name.'.');
    }
}
