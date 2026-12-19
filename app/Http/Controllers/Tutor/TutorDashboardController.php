<?php
// ════════════════════════════════════════════════════════════════
// File: app/Http/Controllers/Tutor/TutorDashboardController.php
// ════════════════════════════════════════════════════════════════

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Payment;
use App\Notifications\LessonUpdateNotification;
use Illuminate\Http\Request;

class TutorDashboardController extends Controller
{
    public function index()
    {
        $tutor = auth()->user();

        $upcomingLessons   = $tutor->lessonsAsTutor()->with('student')->upcoming()->orderBy('scheduled_at')->take(5)->get();
        $pendingLessonList = $tutor->lessonsAsTutor()->with('student')->where('status', 'pending')->orderBy('scheduled_at')->get();
        $totalLessons      = $tutor->lessonsAsTutor()->count();
        $completedLessons  = $tutor->lessonsAsTutor()->completed()->count();
        $totalEarnings     = Payment::where('tutor_id', $tutor->id)->where('escrow_status', 'released')->sum('tutor_amount');
        $pendingEarnings   = Payment::where('tutor_id', $tutor->id)->where('escrow_status', 'holding')->sum('tutor_amount');
        $unreadMessages    = $tutor->receivedMessages()->where('is_read', false)->count();
        $pendingRequests   = $pendingLessonList->count();

        return view('dashboard.tutor', compact(
            'upcomingLessons', 'pendingLessonList', 'totalLessons',
            'completedLessons', 'totalEarnings',
            'pendingEarnings', 'unreadMessages', 'pendingRequests'
        ));
    }

    public function lessons(Request $request)
    {
        $tutor = auth()->user();

        $query = $tutor->lessonsAsTutor()->with('student')->orderBy('scheduled_at', 'desc');

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $lessons = $query->paginate(10);

        return view('tutor.lessons', compact('lessons'));
    }

   public function students()
    {
        $tutor = auth()->user();

        // Get all unique students who have booked lessons with this tutor
        $students = \App\Models\User::whereIn('id', function ($query) use ($tutor) {
            $query->select('student_id')
                ->from('lessons')
                ->where('tutor_id', $tutor->id);
        })->get();

        // For each student, attach lesson stats with this tutor
        $students = $students->map(function ($student) use ($tutor) {
            $lessonsWithTutor = \App\Models\Lesson::where('tutor_id', $tutor->id)
                ->where('student_id', $student->id)
                ->get();

            $student->total_lessons     = $lessonsWithTutor->count();
            $student->completed_lessons = $lessonsWithTutor->where('status', 'completed')->count();
            $student->last_lesson       = $lessonsWithTutor->sortByDesc('scheduled_at')->first();

            return $student;
        });

        return view('tutor.students', compact('students'));
    }

    public function earnings()
    {
        $tutor = auth()->user();

        $payments = Payment::where('tutor_id', $tutor->id)
            ->with(['student', 'lesson'])
            ->latest()
            ->paginate(10);

        $totalEarnings   = Payment::where('tutor_id', $tutor->id)->where('escrow_status', 'released')->sum('tutor_amount');
        $pendingEarnings = Payment::where('tutor_id', $tutor->id)->where('escrow_status', 'holding')->sum('tutor_amount');
        $totalLessons    = Payment::where('tutor_id', $tutor->id)->where('status', 'completed')->count();

        return view('tutor.earnings', compact(
            'payments', 'totalEarnings',
            'pendingEarnings', 'totalLessons'
        ));
    }

    public function profile()       { return view('tutor.profile');  }
    public function updateProfile() { return back();                 }

    // Accept a pending lesson request
    public function acceptLesson(Lesson $lesson)
    {
        if ($lesson->tutor_id !== auth()->id()) {
            abort(403);
        }

        $lesson->update(['status' => 'confirmed']);

        // Notify the student that their lesson was accepted
        $lesson->student->notify(new LessonUpdateNotification(
            'Lesson Confirmed',
            auth()->user()->name . ' confirmed your lesson: ' . $lesson->subject,
            'bi-check-circle-fill',
            route('student.lessons')
        ));

        return back()->with('success', 'Lesson confirmed! It will now appear in your upcoming lessons.');
    }

    // Decline a pending lesson request
    public function declineLesson(Lesson $lesson)
    {
        if ($lesson->tutor_id !== auth()->id()) {
            abort(403);
        }

        $lesson->update(['status' => 'cancelled']);

        // Notify the student that their lesson was declined
        $lesson->student->notify(new LessonUpdateNotification(
            'Lesson Declined',
            auth()->user()->name . ' declined your lesson request: ' . $lesson->subject,
            'bi-x-circle-fill',
            route('student.lessons')
        ));

        return back()->with('success', 'Lesson request declined.');
    }

    // Mark a confirmed/ongoing lesson as completed (after the call is done)
    public function completeLesson(Lesson $lesson)
    {
        if ($lesson->tutor_id !== auth()->id()) {
            abort(403);
        }

        if (!in_array($lesson->status, ['confirmed', 'ongoing'])) {
            return back()->with('error', 'Only confirmed lessons can be marked as completed.');
        }

        // Calculate when the lesson actually finishes
        $lessonEndsAt = $lesson->scheduled_at->copy()->addMinutes($lesson->duration_minutes);

        if (now()->lessThan($lessonEndsAt)) {
            $minutesLeft = now()->diffInMinutes($lessonEndsAt);
            return back()->with('error', "You can't mark this lesson as completed yet. Please wait until the full {$lesson->duration_minutes}-minute session has ended (about {$minutesLeft} more minute(s)).");
        }

        $lesson->update(['status' => 'completed']);

        return back()->with('success', 'Lesson marked as completed! The admin will now release your payment.');
    }
}