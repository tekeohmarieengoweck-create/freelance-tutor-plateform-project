<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'tutor_id',
        'lesson_id',
        'amount',
        'admin_amount',
        'tutor_amount',
        'method',
        'status',
        'escrow_status',
        'transaction_id',
        'notchpay_reference',
        'notes',
        'paid_at',
        'released_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'released_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tutor()
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
}