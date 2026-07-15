<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FacilityService extends Model
{
    use HasFactory;

    protected $fillable = [
        'facility_id',
        'department_id',
        'name',
        'price',
        'duration_minutes',
    ];

    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}