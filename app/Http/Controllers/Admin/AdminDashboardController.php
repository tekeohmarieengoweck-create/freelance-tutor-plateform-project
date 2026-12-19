<?php
// ════════════════════════════════════════════════════════════════
// File: app/Http/Controllers/Admin/AdminDashboardController.php
// ════════════════════════════════════════════════════════════════

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Payment;
use App\Models\TutorProfile;
use App\Models\User;
use App\Notifications\LessonUpdateNotification;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUsers    = User::count();
        $totalStudents = User::students()->count();
        $totalTutors   = User::tutors()->count();
        $totalLessons  = Lesson::count();
        $totalRevenue  = Payment::where('status', 'completed')->sum('amount');
        $pendingTutors = TutorProfile::where('status', 'pending')->count();

        $recentUsers = User::latest()->take(5)->get();

        return view('dashboard.admin', compact(
            'totalUsers', 'totalStudents', 'totalTutors',
            'totalLessons', 'totalRevenue', 'pendingTutors',
            'recentUsers'
        ));
    }

    public function payments()
    {
        $payments = Payment::with(['student', 'tutor', 'lesson'])
            ->when(request('status') && request('status') !== 'all', function($q) {
                if (in_array(request('status'), ['holding', 'released', 'refunded'])) {
                    $q->where('escrow_status', request('status'));
                }
            })
            ->latest()
            ->paginate(15);

        $totalCollected = Payment::where('status', 'completed')->sum('amount');
        $totalHolding   = Payment::where('escrow_status', 'holding')->sum('amount');
        $totalReleased  = Payment::where('escrow_status', 'released')->sum('tutor_amount');
        $adminEarnings  = Payment::where('escrow_status', 'released')->sum('admin_amount');

        return view('admin.payments', compact(
            'payments', 'totalCollected',
            'totalHolding', 'totalReleased', 'adminEarnings'
        ));
    }

    // List all users, filterable by role and search
    public function users()
    {
        $query = User::query();

        if (request('role') && request('role') !== 'all') {
            $query->where('role', request('role'));
        }

        if (request('search')) {
            $search = request('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        $totalUsers    = User::count();
        $totalStudents = User::students()->count();
        $totalTutors   = User::tutors()->count();
        $totalAdmins   = User::admins()->count();

        return view('admin.users', compact(
            'users', 'totalUsers', 'totalStudents', 'totalTutors', 'totalAdmins'
        ));
    }

    // List all tutors with their profile/CV status, filterable by status
    public function tutors()
    {
        $query = User::tutors()->with('tutorProfile');

        if (request('status') && request('status') !== 'all') {
            $query->whereHas('tutorProfile', function ($q) {
                $q->where('status', request('status'));
            });
        }

        $tutors = $query->latest()->paginate(12);

        $pendingCount  = TutorProfile::where('status', 'pending')->count();
        $approvedCount = TutorProfile::where('status', 'approved')->count();
        $rejectedCount = TutorProfile::where('status', 'rejected')->count();

        return view('admin.tutors', compact('tutors', 'pendingCount', 'approvedCount', 'rejectedCount'));
    }

    // Approve a tutor's profile so they appear to students
    public function approveTutor(User $user)
    {
        $profile = $user->tutorProfile;

        if (!$profile) {
            return back()->with('error', 'This tutor has not submitted a profile yet.');
        }

        $profile->update(['status' => 'approved']);
        $user->update(['is_verified' => true, 'is_active' => true]);

        $user->notify(new LessonUpdateNotification(
            'Profile Approved',
            'Congratulations! Your tutor profile has been approved. Students can now book lessons with you.',
            'bi-patch-check-fill',
            route('tutor.profile.edit')
        ));

        return back()->with('success', $user->name . "'s profile has been approved.");
    }

    // Reject a tutor's profile (e.g. incomplete CV, suspicious info)
    public function rejectTutor(User $user)
    {
        $profile = $user->tutorProfile;

        if (!$profile) {
            return back()->with('error', 'This tutor has not submitted a profile yet.');
        }

        $profile->update(['status' => 'rejected']);
        $user->update(['is_verified' => false, 'is_active' => false]);

        $user->notify(new LessonUpdateNotification(
            'Profile Needs Changes',
            'Your tutor profile was not approved. Please review your CV and details, then update your profile.',
            'bi-x-circle-fill',
            route('tutor.profile.edit')
        ));

        return back()->with('success', $user->name . "'s profile has been rejected.");
    }

    public function verifyTutor(User $user)
    {
        $user->update(['is_verified' => true]);
        return back()->with('success', 'Tutor verified successfully.');
    }

    public function toggleActive(User $user)
    {
        // Prevent admin from accidentally deactivating themselves
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->update(['is_active' => !$user->is_active]);

        return back()->with('success', $user->name . ($user->is_active ? ' has been activated.' : ' has been deactivated.'));
    }

    public function destroyUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $name = $user->name;
        $user->delete();

        return back()->with('success', $name . ' has been deleted.');
    }

    public function reports()  { return view('admin.reports');  }
    public function settings() { return view('admin.settings'); }
}