<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'facility_id',
        'name',
        'icon',
    ];

    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }

    public function services()
    {
        return $this->hasMany(FacilityService::class);
    }

    public function doctors()
    {
        return $this->hasMany(Doctor::class);
    }
}