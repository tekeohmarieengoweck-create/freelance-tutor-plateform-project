<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Review;
use App\Notifications\LessonUpdateNotification;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Show the rating form for a completed lesson
    public function create(Lesson $lesson)
    {
        // Only the student on this lesson can rate it
        if ($lesson->student_id !== auth()->id()) {
            abort(403);
        }

        if ($lesson->status !== 'completed') {
            return back()->with('error', 'You can only rate completed lessons.');
        }

        if ($lesson->review) {
            return back()->with('error', 'You have already rated this lesson.');
        }

        return view('reviews.create', compact('lesson'));
    }

    // Store the rating
    public function store(Request $request, Lesson $lesson)
    {
        if ($lesson->student_id !== auth()->id()) {
            abort(403);
        }

        if ($lesson->status !== 'completed') {
            return back()->with('error', 'You can only rate completed lessons.');
        }

        if ($lesson->review) {
            return back()->with('error', 'You have already rated this lesson.');
        }

        $request->validate([
            'rating'  => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        Review::create([
            'lesson_id'  => $lesson->id,
            'student_id' => $lesson->student_id,
            'tutor_id'   => $lesson->tutor_id,
            'rating'     => $request->rating,
            'comment'    => $request->comment,
        ]);

        // Notify the tutor of the new review
        $lesson->tutor->notify(new LessonUpdateNotification(
            'New Review Received',
            auth()->user()->name . ' rated your lesson "' . $lesson->subject . '" ' . $request->rating . ' star(s).',
            'bi-star-fill',
            route('tutor.dashboard')
        ));

        return redirect()->route('student.lessons')->with('success', 'Thank you for your feedback!');
    }
}