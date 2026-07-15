<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nurse extends Model
{
    protected $fillable = [
        'user_id',
        'facility_id',
        'bio',
        'years_experience',
        'hourly_rate',
        'rating',
        'reviews_count',
        'is_verified',
        'available',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'available'   => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function facility()
    {
        return $this->belongsTo(Facility::class, 'facility_id');
    }
}
