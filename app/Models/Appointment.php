<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'patient_id',
        'facility_id',
        'service_id',
        'provider_id',
        'doctor_id',
        'department_id',
        'scheduled_at',
        'status',
        'notes',
        'clinical_summary',
        'diagnosis',
        'treatment_plan',
        'type',
        'consultation_fee',
        'payment_status',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id');
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function facility()
    {
        return $this->belongsTo(Facility::class, 'facility_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function service()
    {
        return $this->belongsTo(FacilityService::class, 'service_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'payable_id')
            ->where('payable_type', 'appointment');
    }

    public function labBookings() { return $this->hasMany(LabBooking::class); }
    public function prescriptions() { return $this->hasMany(Prescription::class); }
    public function nurseRequests() { return $this->hasMany(HomeServiceRequest::class); }
}
