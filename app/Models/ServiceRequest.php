<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    protected $fillable = [
        'requester_id',
        'provider_id',
        'provider_role',
        'service_type',
        'request_for',
        'client_name',
        'client_phone',
        'relationship',
        'service_latitude',
        'service_longitude',
        'service_address',
        'preferred_date',
        'preferred_time',
        'notes',
        'price',
        'status',
    ];

    protected $casts = [
        'service_latitude'  => 'float',
        'service_longitude' => 'float',
        'preferred_date'    => 'date',
    ];

    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'payable_id')
            ->where('payable_type', 'service-request');
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending'    => 'badge-gray',
            'accepted'   => 'badge-blue',
            'on_the_way' => 'badge-blue',
            'arrived'    => 'badge-blue',
            'completed'  => 'badge-green',
            'rejected',
            'cancelled'  => 'badge-red',
            default      => 'badge-gray',
        };
    }
}
