<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnonymousQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'category',
        'question',
        'is_anonymous',
        'status',
    ];

    protected $casts = [
        'is_anonymous' => 'boolean',
    ];

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function replies()
    {
        return $this->hasMany(AnonymousQuestionReply::class, 'question_id');
    }
}