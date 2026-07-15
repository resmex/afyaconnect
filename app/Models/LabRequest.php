<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'facility_id',
        'test_type',
        'mode',
        'address',
        'status',
        'result_file_path',
        'result_notes',
        'price',
    ];

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }
}