<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // Show list of available tutors
    public function tutors(Request $request)
    {
        $tutors = User::where('role', 'tutor')
            ->where('is_active', true)
            ->with('tutorProfile')
            ->paginate(12);

        return view('student.tutors', compact('tutors'));
    }

    // Show booking form for a specific tutor
    public function book(User $tutor)
    {
        if ($tutor->role !== 'tutor') {
            abort(404);
        }

        return view('student.book', compact('tutor'));
    }

    // Store the booking
    public function store(Request $request, User $tutor)
    {
        $request->validate([
            'subject'          => ['required', 'string', 'max:255'],
            'description'      => ['nullable', 'string', 'max:1000'],
            'scheduled_at'     => ['required', 'date', 'after:now'],
            'duration_minutes' => ['required', 'integer', 'in:30,60,90,120'],
        ]);

        $hourlyRate = $tutor->tutorProfile?->hourly_rate ?? 20;
        $price = ($hourlyRate / 60) * $request->duration_minutes;

        // Create the lesson
        $lesson = Lesson::create([
            'student_id'       => Auth::id(),
            'tutor_id'         => $tutor->id,
            'subject'          => $request->subject,
            'description'      => $request->description,
            'scheduled_at'     => $request->scheduled_at,
            'duration_minutes' => $request->duration_minutes,
            'price'            => $price,
            'status'           => 'pending',
        ]);

        // Create payment record
        Payment::create([
            'user_id'        => Auth::id(),
            'lesson_id'      => $lesson->id,
            'amount'         => $price,
            'method'         => 'card',
            'status'         => 'completed',
            'transaction_id' => 'TXN-' . strtoupper(uniqid()),
            'paid_at'        => now(),
        ]);

        return redirect()->route('student.dashboard')
            ->with('success', 'Lesson booked successfully! Waiting for tutor confirmation.');
    }
}