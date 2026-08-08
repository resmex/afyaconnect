<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_user_id',
        'name',
        'slug',
        'type',
        'description',
        'cover_image',
        'address',
        'latitude',
        'longitude',
        'phone',
        'opening_hours',
        'insurance_accepted',
        'consultation_fee',
        'rating',
        'reviews_count',
        'is_verified',
        'status',
        'is_approved',
    ];

    protected $casts = [
        'opening_hours'      => 'array',
        'insurance_accepted' => 'array',
        'is_verified'        => 'boolean',
        'is_approved'        => 'boolean',
        'latitude'           => 'decimal:7',
        'longitude'          => 'decimal:7',
    ];

    public function departments()
    {
        return $this->hasMany(Department::class);
    }

    public function admin() { return $this->belongsTo(User::class, 'admin_user_id'); }

    public function services()
    {
        return $this->hasMany(FacilityService::class);
    }

    public function doctors()
    {
        return $this->hasMany(Doctor::class);
    }

    public function labRequests()
    {
        return $this->hasMany(LabRequest::class);
    }

    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    // TODO: once opening_hours is populated, add an isOpenNow() helper here
    // that compares now() against today's entry in the opening_hours array.
}
