<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use Illuminate\Support\Facades\Auth;

class VideoCallController extends Controller
{
    public function join(Lesson $lesson)
    {
        $user = Auth::user();

        // Security check: only the student or tutor on this lesson can join
        if ($lesson->student_id !== $user->id && $lesson->tutor_id !== $user->id) {
            abort(403, 'You are not part of this lesson.');
        }

        // Make sure the lesson has a meeting link (older lessons might not)
        if (!$lesson->meeting_link) {
            $roomName = 'LearnHub-' . \Illuminate\Support\Str::random(12);
            $lesson->update(['meeting_link' => 'https://meet.jit.si/' . $roomName]);
        }

        $lesson->load('student', 'tutor');

        return view('lessons.video-call', compact('lesson'));
    }
}