<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $fillable = [
        'pharmacy_id',
        'name',
        'description',
        'category',
        'unit',
        'price',
        'stock',
        'requires_prescription',
        'is_active',
    ];

    protected $casts = [
        'requires_prescription' => 'boolean',
        'is_active'             => 'boolean',
    ];

    public function pharmacy()
    {
        return $this->belongsTo(Pharmacy::class, 'pharmacy_id');
    }

    public function requests()
    {
        return $this->hasMany(MedicineRequest::class, 'medicine_id');
    }
}
