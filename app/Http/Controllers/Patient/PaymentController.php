<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\LabBooking;
use App\Models\MedicineRequest;
use App\Models\Payment;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    private function findPayable(string $type, int $id, int $userId): mixed
    {
        return match ($type) {
            'lab-booking'      => LabBooking::where('id', $id)->where('patient_id', $userId)->firstOrFail(),
            'medicine-request' => MedicineRequest::where('id', $id)->where('patient_id', $userId)->firstOrFail(),
            'service-request'  => ServiceRequest::where('id', $id)->where('requester_id', $userId)->firstOrFail(),
            'appointment'      => Appointment::where('id', $id)->where('patient_id', $userId)->firstOrFail(),
            default            => abort(404),
        };
    }

    private function getAmount(mixed $payable, string $type): float
    {
        return match ($type) {
            'appointment' => (float) ($payable->consultation_fee ?? 0),
            default       => (float) ($payable->price ?? 0),
        };
    }

    private function getDescription(mixed $payable, string $type): string
    {
        return match ($type) {
            'lab-booking'      => 'Lab Test: ' . $payable->test_name,
            'medicine-request' => 'Medicine: ' . $payable->medicine_name . ' × ' . $payable->quantity,
            'service-request'  => 'Service: ' . ucwords(str_replace('_', ' ', $payable->service_type)),
            'appointment'      => 'Appointment: ' . ($payable->facility?->name ?? 'Hospital'),
            default            => 'Payment',
        };
    }

    private function getRedirectRoute(string $type): string
    {
        return match ($type) {
            'lab-booking'      => 'patient.lab-bookings.index',
            'medicine-request' => 'patient.medicine-requests.index',
            'service-request'  => 'patient.service-requests.index',
            'appointment'      => 'patient.appointments',
            default            => 'patient.dashboard',
        };
    }

    public function show(Request $request, string $type, int $id)
    {
        $user    = $request->user();
        $payable = $this->findPayable($type, $id, $user->id);
        $amount  = $this->getAmount($payable, $type);

        if ($amount <= 0) {
            return redirect()->route($this->getRedirectRoute($type))
                ->with('info', 'No payment required for this request.');
        }

        $existingPayment = Payment::where('payable_type', $type)
            ->where('payable_id', $id)
            ->where('status', 'paid')
            ->first();

        $description = $this->getDescription($payable, $type);

        return view('patient.payment.show', compact(
            'payable', 'type', 'id', 'amount', 'description', 'existingPayment'
        ));
    }

    public function pay(Request $request, string $type, int $id)
    {
        $request->validate([
            'method' => 'required|in:mpesa,airtel,tigo,cash',
        ]);

        $user    = $request->user();
        $payable = $this->findPayable($type, $id, $user->id);
        $amount  = $this->getAmount($payable, $type);

        if ($amount <= 0) {
            return redirect()->route($this->getRedirectRoute($type));
        }

        $alreadyPaid = Payment::where('payable_type', $type)
            ->where('payable_id', $id)
            ->where('status', 'paid')
            ->exists();

        if ($alreadyPaid) {
            return redirect()->route($this->getRedirectRoute($type))
                ->with('success', 'This request is already paid.');
        }

        $reference = 'PAY-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

        Payment::create([
            'user_id'      => $user->id,
            'payable_type' => $type,
            'payable_id'   => $id,
            'amount'       => $amount,
            'method'       => $request->input('method'),
            'status'       => 'paid',
            'reference'    => $reference,
            'paid_at'      => now(),
        ]);

        if ($type === 'appointment') {
            $payable->update(['payment_status' => 'paid']);
        }

        $methodLabels = [
            'mpesa'  => 'M-Pesa',
            'airtel' => 'Airtel Money',
            'tigo'   => 'Tigo Pesa',
            'cash'   => 'Cash',
        ];
        $label = $methodLabels[$request->input('method')] ?? strtoupper($request->input('method'));

        return redirect()->route($this->getRedirectRoute($type))
            ->with('success', 'Payment of TSh ' . number_format($amount) . ' via ' . $label . ' confirmed! Reference: ' . $reference);
    }
}
