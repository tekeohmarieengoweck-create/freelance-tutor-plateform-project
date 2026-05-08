<?php
// ════════════════════════════════════════════════════════════════
// File: app/Http/Controllers/Tutor/TutorDashboardController.php
// ════════════════════════════════════════════════════════════════

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;

class TutorDashboardController extends Controller
{
    public function index()
    {
        $tutor = auth()->user();

        $upcomingLessons  = $tutor->lessonsAsTutor()->with('student')->upcoming()->orderBy('scheduled_at')->take(5)->get();
        $totalLessons     = $tutor->lessonsAsTutor()->count();
        $completedLessons = $tutor->lessonsAsTutor()->completed()->count();
        $totalEarnings    = $tutor->tutorProfile?->total_earnings ?? 0;
        $unreadMessages   = $tutor->receivedMessages()->unread()->count();
        $pendingRequests  = $tutor->lessonsAsTutor()->where('status', 'pending')->count();

        return view('dashboard.tutor', compact(
            'upcomingLessons', 'totalLessons',
            'completedLessons', 'totalEarnings',
            'unreadMessages', 'pendingRequests'
        ));
    }

    public function lessons()       { return view('tutor.lessons');  }
    public function students()      { return view('tutor.students'); }
    public function earnings()      { return view('tutor.earnings'); }
    public function profile()       { return view('tutor.profile');  }
    public function updateProfile() { return back();                 }
}



