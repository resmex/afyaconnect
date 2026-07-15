<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavedAddress extends Model
{
    protected $fillable = [
        'user_id',
        'label',
        'recipient_name',
        'recipient_phone',
        'relationship',
        'formatted_address',
        'region',
        'district',
        'ward',
        'street',
        'landmark',
        'latitude',
        'longitude',
        'is_default',
        'is_favourite',
        'usage_count',
        'last_used_at',
        'medical_notes',
    ];

    protected $casts = [
        'latitude'     => 'float',
        'longitude'    => 'float',
        'is_default'   => 'boolean',
        'is_favourite' => 'boolean',
        'last_used_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function markUsed(): void
    {
        $this->increment('usage_count');
        $this->update(['last_used_at' => now()]);
    }
}
