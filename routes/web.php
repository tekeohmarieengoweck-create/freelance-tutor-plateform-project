<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Tutor\TutorDashboardController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Student\BookingController;
use App\Http\Controllers\MessageController;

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

    Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])->name('student.dashboard');
    Route::get('/tutor/dashboard', [TutorDashboardController::class, 'index'])->name('tutor.dashboard');
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/student/tutors', [BookingController::class, 'tutors'])->name('student.tutors');
    Route::get('/student/book/{tutor}', [BookingController::class, 'book'])->name('student.book');
    Route::post('/student/book/{tutor}', [BookingController::class, 'store'])->name('student.book.store');

    Route::get('/profile', function() {
        return view('profile.edit');
    })->name('profile.edit');
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{user}', [MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{user}', [MessageController::class, 'send'])->name('messages.send');

});