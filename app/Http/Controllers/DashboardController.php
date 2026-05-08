<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * File: app/Http/Controllers/Auth/AuthenticatedSessionController.php
 * Replace the Breeze-generated version with this.
 */
class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }
public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect($this->redirectTo(auth()->user()));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

    return redirect('/');
}

/**
 * Redirect after login based on role.
 */
private function redirectTo(User $user): string
    {
        return match ($user->role) {
            'admin'   => route('admin.dashboard'),
            'tutor'   => route('tutor.dashboard'),
            'student' => route('student.dashboard'),
            default   => route('dashboard'),
        };
    }
}