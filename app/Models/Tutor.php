<?php
// ════════════════════════════════════════════════════════════════
// File: app/Models/TutorProfile.php
// ════════════════════════════════════════════════════════════════

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TutorProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'subjects', 'hourly_rate', 'experience_years',
        'education', 'availability', 'rating',
        'total_reviews', 'total_lessons', 'total_earnings',
    ];

    protected $casts = [
        'subjects'       => 'array',
        'availability'   => 'array',
        'hourly_rate'    => 'decimal:2',
        'total_earnings' => 'decimal:2',
        'rating'         => 'decimal:2',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}