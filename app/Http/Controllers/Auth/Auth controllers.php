<?php 
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Tutor\TutorDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| File: routes/web.php
|--------------------------------------------------------------------------
*/

// ── Public Home ────────────────────────────────────────────────────────────
Route::get('/', function () {
    return view('welcome');
});

// ── Auth Routes (Breeze) ───────────────────────────────────────────────────
require __DIR__.'/auth.php';

// ── Authenticated Routes ───────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {

    // Central hub — redirects to role-specific dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── Student Routes ─────────────────────────────────────────────────────
    Route::middleware(['role:student'])->prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard',  [StudentDashboardController::class, 'index'])->name('dashboard');
        Route::get('/lessons',    [StudentDashboardController::class, 'lessons'])->name('lessons');
        Route::get('/tutors',     [StudentDashboardController::class, 'tutors'])->name('tutors');
        Route::get('/payments',   [StudentDashboardController::class, 'payments'])->name('payments');
        Route::get('/messages',   [StudentDashboardController::class, 'messages'])->name('messages');
    });

    // ── Tutor Routes ───────────────────────────────────────────────────────
    Route::middleware(['role:tutor'])->prefix('tutor')->name('tutor.')->group(function () {
        Route::get('/dashboard',  [TutorDashboardController::class, 'index'])->name('dashboard');
        Route::get('/lessons',    [TutorDashboardController::class, 'lessons'])->name('lessons');
        Route::get('/students',   [TutorDashboardController::class, 'students'])->name('students');
        Route::get('/earnings',   [TutorDashboardController::class, 'earnings'])->name('earnings');
        Route::get('/profile',    [TutorDashboardController::class, 'profile'])->name('profile');
        Route::put('/profile',    [TutorDashboardController::class, 'updateProfile'])->name('profile.update');
    });

    // ── Admin Routes ───────────────────────────────────────────────────────
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard',          [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/users',              [AdminDashboardController::class, 'users'])->name('users');
        Route::patch('/users/{user}/verify',  [AdminDashboardController::class, 'verifyTutor'])->name('users.verify');
        Route::patch('/users/{user}/toggle',  [AdminDashboardController::class, 'toggleActive'])->name('users.toggle');
        Route::delete('/users/{user}',    [AdminDashboardController::class, 'destroyUser'])->name('users.destroy');
        Route::get('/reports',            [AdminDashboardController::class, 'reports'])->name('reports');
        Route::get('/settings',           [AdminDashboardController::class, 'settings'])->name('settings');
    });

});