<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutorProfile extends Model
{
    protected $fillable = [
        'user_id',
        'subject',
        'bio',
        'hourly_rate',
        'total_earnings',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}