<?php
// ════════════════════════════════════════════════════════════════
// File: app/Http/Controllers/Student/StudentDashboardController.php
// ════════════════════════════════════════════════════════════════
namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\User;


class StudentDashboardController extends Controller
{
    public function index()
    {
        $student = auth()->user();

        $upcomingLessons = $student->lessonsAsStudent()
            ->with('tutor')
            ->upcoming()
            ->orderBy('scheduled_at')
            ->take(5)
            ->get();

        $totalLessons     = $student->lessonsAsStudent()->count();
        $completedLessons = $student->lessonsAsStudent()->completed()->count();
        $totalSpent       = $student->payments()->where('status', 'completed')->sum('amount');
        $unreadMessages   = $student->receivedMessages()->where('is_read', false)->count();

        $availableTutors = User::tutors()
            ->active()
            ->verified()
            ->with('tutorProfile')
            ->take(6)
            ->get();

        return view('dashboard.student', compact(
            'upcomingLessons', 'totalLessons',
            'completedLessons', 'totalSpent',
            'unreadMessages', 'availableTutors'
        ));
    }

    public function lessons()
    {
        $lessons = auth()->user()->lessonsAsStudent()
            ->with('tutor')
            ->when(request('status') && request('status') !== 'all', function($q) {
                $q->where('status', request('status'));
            })
            ->orderBy('scheduled_at', 'desc')
            ->paginate(10);

        return view('student.lessons', compact('lessons'));
    }

    public function tutors()  { return view('student.tutors');}
    public function payments(){ return view('student.payments');}
    public function messages(){ return view('student.messages');}
}