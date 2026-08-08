<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabBooking extends Model
{
    protected $fillable = [
        'patient_id',
        'appointment_id',
        'ordered_by_doctor_id',
        'lab_id',
        'lab_test_id',
        'test_name',
        'mode',
        'collection_latitude',
        'collection_longitude',
        'collection_address',
        'scheduled_at',
        'status',
        'result_file_path',
        'result_summary',
        'resulted_at',
        'notes',
        'price',
    ];

    protected $casts = [
        'collection_latitude'  => 'float',
        'collection_longitude' => 'float',
        'scheduled_at'         => 'datetime',
        'resulted_at'           => 'datetime',
    ];

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function lab()
    {
        return $this->belongsTo(Lab::class, 'lab_id');
    }

    public function labTest()
    {
        return $this->belongsTo(LabTest::class, 'lab_test_id');
    }

    public function appointment() { return $this->belongsTo(Appointment::class); }
    public function orderedByDoctor() { return $this->belongsTo(Doctor::class, 'ordered_by_doctor_id'); }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'payable_id')
            ->where('payable_type', 'lab-booking');
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending'          => 'badge-gray',
            'accepted'         => 'badge-blue',
            'sample_collected' => 'badge-blue',
            'processing'       => 'badge-blue',
            'completed'        => 'badge-green',
            'rejected',
            'cancelled'        => 'badge-red',
            default            => 'badge-gray',
        };
    }
}
