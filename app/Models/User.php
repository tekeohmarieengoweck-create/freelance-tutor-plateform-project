<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Payment;
use App\Models\Lesson;
use App\Models\Message;
use App\Models\TutorProfile;
use App\Models\Review;

/**
 * File: app/Models/User.php
 * Replace the default User model with this version.
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
        'bio',
        'phone',
        'is_active',
        'is_verified',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
            'is_verified'       => 'boolean',
        ];
    }

    // ─── Role Helper───────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isTutor(): bool
    {
        return $this->role === 'tutor';
    }

    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    /** Lessons where this user is the student */
    public function lessonsAsStudent()
    {
        return $this->hasMany(Lesson::class, 'student_id');
    }

    /** Lessons where this user is the tutor */
    public function lessonsAsTutor()
    {
        return $this->hasMany(Lesson::class, 'tutor_id');
    }

    /** Payments made by this user */
    public function payments()
    {
        return $this->hasMany(Payment::class, 'user_id');
    }

    /** Messages sent by this user */
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    /** Messages received by this user */
    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    /** Tutor profile (only for tutors) */
    public function tutorProfile()
    {
        return $this->hasOne(TutorProfile::class, 'user_id');
    }

    /** Reviews this user wrote as a student */
    public function reviewsGiven()
    {
        return $this->hasMany(Review::class, 'student_id');
    }

    /** Reviews this user received as a tutor */
    public function reviewsReceived()
    {
        return $this->hasMany(Review::class, 'tutor_id');
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeStudents($query)
    {
        return $query->where('role', 'student');
    }

    public function scopeTutors($query)
    {
        return $query->where('role', 'tutor');
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }
}