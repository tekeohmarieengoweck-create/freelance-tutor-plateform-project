<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutorProfile extends Model
{
    protected $fillable = [
        'user_id',
        'full_name',
        'bio',
        'hourly_rate',
        'experience_years',
        'education',
        'teaching_style',
        'profile_photo',
        'cv_file',
        'certifications',
        'languages',
        'subjects',
        'availability',
        'country',
        'city',
        'phone',
        'linkedin',
        'rating',
        'total_reviews',
        'total_lessons',
        'total_earnings',
        'status',
    ];

    protected $casts = [
        'subjects'       => 'array',
        'certifications' => 'array',
        'languages'      => 'array',
        'availability'   => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}