<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'user_id', 'recipient_user_id', 'payable_type', 'payable_id',
        'amount', 'currency', 'method', 'status',
        'reference', 'provider_reference', 'trx_id',
        'payment_url', 'raw_response', 'paid_at', 'wallet_credited_at',
    ];

    protected $casts = [
        'paid_at'      => 'datetime',
        'wallet_credited_at' => 'datetime',
        'amount'       => 'decimal:2',
        'raw_response' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function hasPaid(string $type, int $id): bool
    {
        return static::where('payable_type', $type)
            ->where('payable_id', $id)
            ->where('status', 'paid')
            ->exists();
    }

    public static function generateReference(): string
    {
        return 'PAY-' . date('Ymd') . '-' . strtoupper(substr(uniqid('', true), -8));
    }

    public function getPayable(): mixed
    {
        return match ($this->payable_type) {
            'lab-booking'      => LabBooking::find($this->payable_id),
            'medicine-request' => MedicineRequest::find($this->payable_id),
            'service-request'  => ServiceRequest::find($this->payable_id),
            'appointment'      => Appointment::find($this->payable_id),
            default            => null,
        };
    }

    public function getDescription(): string
    {
        $payable = $this->getPayable();

        return match ($this->payable_type) {
            'lab-booking'      => 'Lab Test: ' . ($payable?->test_name ?? 'Lab Booking'),
            'medicine-request' => 'Medicine: ' . ($payable?->medicine_name ?? 'Medicine Request'),
            'service-request'  => 'Service: ' . ($payable?->service_type ?? 'Service Request'),
            'appointment'      => 'Appointment: ' . ($payable?->facility?->name ?? 'Consultation'),
            default            => 'AfyaConnect Payment',
        };
    }

    public function getRedirectRoute(): string
    {
        return match ($this->payable_type) {
            'lab-booking'      => 'patient.lab-bookings.index',
            'medicine-request' => 'patient.medicine-requests.index',
            'service-request'  => 'patient.service-requests.index',
            'appointment'      => 'patient.appointments',
            default            => 'patient.dashboard',
        };
    }
}
