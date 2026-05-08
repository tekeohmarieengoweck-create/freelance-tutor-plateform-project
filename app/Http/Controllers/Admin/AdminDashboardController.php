<?php
// ════════════════════════════════════════════════════════════════
// File: app/Http/Controllers/Admin/AdminDashboardController.php
// ════════════════════════════════════════════════════════════════

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Payment;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUsers    = User::count();
        $totalStudents = User::students()->count();
        $totalTutors   = User::tutors()->count();
        $totalLessons  = Lesson::count();
        $totalRevenue  = Payment::completed()->sum('amount');
        $pendingTutors = User::tutors()->where('is_verified', false)->count();

        $recentUsers = User::latest()->take(5)->get();

        return view('dashboard.admin', compact(
            'totalUsers', 'totalStudents', 'totalTutors',
            'totalLessons', 'totalRevenue', 'pendingTutors',
            'recentUsers'
        ));
    }

    public function users()
    {
        $users = User::latest()->paginate(15);
        return view('admin.users', compact('users'));
    }

    public function verifyTutor(User $user)
    {
        $user->update(['is_verified' => true]);
        return back()->with('success', 'Tutor verified successfully.');
    }

    public function toggleActive(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', 'User status updated.');
    }

    public function destroyUser(User $user)
    {
        $user->delete();
        return back()->with('success', 'User deleted.');
    }

    public function reports()  { return view('admin.reports');  }
    public function settings() { return view('admin.settings'); }
}