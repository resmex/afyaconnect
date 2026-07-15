<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProviderPayout extends Model
{
    protected $fillable = [
        'provider_id',
        'provider_role',
        'amount',
        'method',
        'status',
        'payout_date',
        'paid_at',
        'notes',
    ];

    protected $casts = [
        'amount'      => 'decimal:2',
        'payout_date' => 'date',
        'paid_at'     => 'datetime',
    ];

    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id');
    }
}
