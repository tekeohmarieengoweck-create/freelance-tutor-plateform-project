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

        $totalLessons    = $student->lessonsAsStudent()->count();
        $completedLessons= $student->lessonsAsStudent()->completed()->count();
        $totalSpent      = $student->payments()->completed()->sum('amount');
        $unreadMessages  = $student->receivedMessages()->unread()->count();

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

    public function lessons() { return view('student.lessons'); }
    public function tutors()  { return view('student.tutors');  }
    public function payments(){ return view('student.payments');}
    public function messages(){ return view('student.messages');}
}
