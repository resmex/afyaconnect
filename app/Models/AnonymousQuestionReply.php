<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnonymousQuestionReply extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_id',
        'doctor_id',
        'reply',
    ];

    public function question()
    {
        return $this->belongsTo(AnonymousQuestion::class, 'question_id');
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}