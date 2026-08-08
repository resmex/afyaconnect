<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicineRequest extends Model
{
    protected $fillable = [
        'reference',
        'patient_id',
        'appointment_id',
        'prescription_id',
        'pharmacy_id',
        'external_provider_name',
        'external_provider_type',
        'external_latitude',
        'external_longitude',
        'medicine_id',
        'medicine_name',
        'quantity',
        'delivery_latitude',
        'delivery_longitude',
        'delivery_address',
        'prescription_path',
        'notes',
        'status',
        'price',
    ];

    protected $casts = [
        'delivery_latitude'  => 'float',
        'delivery_longitude' => 'float',
        'external_latitude'  => 'float',
        'external_longitude' => 'float',
    ];

    // ── Relationships ─────────────────────────────────────────────────────────

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function pharmacy()
    {
        return $this->belongsTo(Pharmacy::class, 'pharmacy_id');
    }

    public function medicine()
    {
        return $this->belongsTo(Medicine::class, 'medicine_id');
    }

    public function appointment() { return $this->belongsTo(Appointment::class); }
    public function prescription() { return $this->belongsTo(Prescription::class); }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'payable_id')
            ->where('payable_type', 'medicine-request');
    }

    // ── Accessors ─────────────────────────────────────────────────────────────

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending'          => 'badge-gray',
            'accepted'         => 'badge-blue',
            'processing'       => 'badge-blue',
            'ready_for_pickup' => 'badge-blue',
            'out_for_delivery' => 'badge-blue',
            'completed'        => 'badge-green',
            'rejected',
            'cancelled'        => 'badge-red',
            default            => 'badge-gray',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending'          => 'Pending',
            'accepted'         => 'Accepted',
            'processing'       => 'Processing',
            'ready_for_pickup' => 'Ready for pickup',
            'out_for_delivery' => 'Out for delivery',
            'completed'        => 'Completed',
            'rejected'         => 'Rejected',
            'cancelled'        => 'Cancelled',
            default            => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }

    /** Human-readable display name for the pharmacy (DB or external). */
    public function getPharmacyDisplayNameAttribute(): string
    {
        return $this->pharmacy?->name ?? $this->external_provider_name ?? 'Unknown pharmacy';
    }
}
