<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Tutor\TutorDashboardController;
use App\Http\Controllers\Tutor\TutorProfileController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Student\BookingController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\VideoCallController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReviewController;


Route::get('/', function () {
    return view('welcome');
});

require __DIR__.'/auth.php';

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        $role = auth()->user()->role;
        if ($role === 'tutor') {
            return redirect()->route('tutor.dashboard');
        } elseif ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('student.dashboard');
    })->name('dashboard');

    // Student routes
    Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])->name('student.dashboard');
    Route::get('/student/lessons', [StudentDashboardController::class, 'lessons'])->name('student.lessons');

    // Tutor routes
    Route::get('/tutor/dashboard', [TutorDashboardController::class, 'index'])->name('tutor.dashboard');
    Route::get('/tutor/lessons', [TutorDashboardController::class, 'lessons'])->name('tutor.lessons');
    Route::get('/tutor/students', [TutorDashboardController::class, 'students'])->name('tutor.students');
    Route::get('/tutor/earnings', [TutorDashboardController::class, 'earnings'])->name('tutor.earnings');
    Route::get('/tutor/profile/edit', [TutorProfileController::class, 'edit'])->name('tutor.profile.edit');
    Route::post('/tutor/profile/update', [TutorProfileController::class, 'update'])->name('tutor.profile.update');

    // Tutor lesson actions
    Route::post('/tutor/lesson/{lesson}/accept', [TutorDashboardController::class, 'acceptLesson'])->name('tutor.lesson.accept');
    Route::post('/tutor/lesson/{lesson}/decline', [TutorDashboardController::class, 'declineLesson'])->name('tutor.lesson.decline');
    Route::post('/tutor/lesson/{lesson}/complete', [TutorDashboardController::class, 'completeLesson'])->name('tutor.lesson.complete');

    // Admin routes
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/payments', [AdminDashboardController::class, 'payments'])->name('admin.payments');
    Route::get('/admin/tutors', [AdminDashboardController::class, 'tutors'])->name('admin.tutors');
    Route::post('/admin/tutors/{user}/approve', [AdminDashboardController::class, 'approveTutor'])->name('admin.tutors.approve');
    Route::post('/admin/tutors/{user}/reject', [AdminDashboardController::class, 'rejectTutor'])->name('admin.tutors.reject');
    Route::get('/admin/users', [AdminDashboardController::class, 'users'])->name('admin.users');
    Route::post('/admin/users/{user}/toggle', [AdminDashboardController::class, 'toggleActive'])->name('admin.users.toggle');
    Route::delete('/admin/users/{user}', [AdminDashboardController::class, 'destroyUser'])->name('admin.users.destroy');

    // Booking routes
    Route::get('/student/tutors', [BookingController::class, 'tutors'])->name('student.tutors');
    Route::get('/student/book/{tutor}', [BookingController::class, 'book'])->name('student.book');
    Route::post('/student/book/{tutor}', [BookingController::class, 'store'])->name('student.book.store');

    Route::get('/profile', function() {
        return view('profile.edit');
    })->name('profile.edit');

    // Message routes
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{user}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{user}/send', [MessageController::class, 'send'])->name('messages.send');

    // Payment routes
    Route::post('/payment/initiate/{lesson}', [PaymentController::class, 'initiate'])->name('payment.initiate');
    Route::get('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');
    Route::post('/payment/release/{payment}', [PaymentController::class, 'release'])->name('payment.release');

    // Video call route
    Route::get('/lesson/{lesson}/join', [VideoCallController::class, 'join'])->name('lesson.join');

    // Notification routes
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');

    // Review routes
    Route::get('/lesson/{lesson}/review', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/lesson/{lesson}/review', [ReviewController::class, 'store'])->name('reviews.store');

});

// Webhook (no auth needed - Notchpay calls this directly)
Route::post('/payment/webhook', [PaymentController::class, 'webhook'])->name('payment.webhook');