<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabTest extends Model
{
    protected $fillable = [
        'lab_id',
        'name',
        'description',
        'price',
        'turnaround_hours',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function lab()
    {
        return $this->belongsTo(Lab::class, 'lab_id');
    }

    public function bookings()
    {
        return $this->hasMany(LabBooking::class, 'lab_test_id');
    }
}
