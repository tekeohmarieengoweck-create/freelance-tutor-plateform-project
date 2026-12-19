<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\TutorProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TutorProfileController extends Controller
{
    public function edit()
    {
        $tutor = Auth::user();
        $profile = $tutor->tutorProfile ?? new TutorProfile();
        return view('tutor.profile', compact('profile'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'full_name'       => ['required', 'string', 'max:255'],
            'bio'             => ['nullable', 'string', 'max:2000'],
            'hourly_rate'     => ['required', 'numeric', 'min:0'],
            'experience_years'=> ['required', 'integer', 'min:0'],
            'education'       => ['nullable', 'string', 'max:500'],
            'teaching_style'  => ['nullable', 'string', 'max:1000'],
            'country'         => ['nullable', 'string', 'max:100'],
            'city'            => ['nullable', 'string', 'max:100'],
            'phone'           => ['nullable', 'string', 'max:20'],
            'linkedin'        => ['nullable', 'url', 'max:255'],
            'subjects'        => ['nullable', 'string'],
            'languages'       => ['nullable', 'string'],
            'profile_photo'   => ['nullable', 'image', 'max:2048'],
            'cv_file'         => ['nullable', 'mimes:pdf,doc,docx', 'max:5120'],
            'certifications.*'=> ['nullable', 'mimes:pdf,jpg,jpeg,png', 'max:3072'],
        ]);

        $tutor = Auth::user();
        $data = $request->only([
            'full_name', 'bio', 'hourly_rate', 'experience_years',
            'education', 'teaching_style', 'country', 'city',
            'phone', 'linkedin',
        ]);

        // Handle subjects (comma separated → array)
        if ($request->filled('subjects')) {
            $data['subjects'] = array_map('trim', explode(',', $request->subjects));
        }

        // Handle languages (comma separated → array)
        if ($request->filled('languages')) {
            $data['languages'] = array_map('trim', explode(',', $request->languages));
        }

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            if ($tutor->tutorProfile?->profile_photo) {
                Storage::disk('public')->delete($tutor->tutorProfile->profile_photo);
            }
            $data['profile_photo'] = $request->file('profile_photo')->store('tutor/photos', 'public');
        }

        // Handle CV upload
        if ($request->hasFile('cv_file')) {
            if ($tutor->tutorProfile?->cv_file) {
                Storage::disk('public')->delete($tutor->tutorProfile->cv_file);
            }
            $data['cv_file'] = $request->file('cv_file')->store('tutor/cvs', 'public');
        }

        // Handle certifications upload
        if ($request->hasFile('certifications')) {
            $certs = [];
            foreach ($request->file('certifications') as $cert) {
                $certs[] = $cert->store('tutor/certifications', 'public');
            }
            $data['certifications'] = $certs;
        }

        // Create or update profile
        TutorProfile::updateOrCreate(
            ['user_id' => $tutor->id],
            $data
        );

        // Also update user name
        $tutor->update(['name' => $request->full_name]);

        return back()->with('success', 'Profile updated successfully!');
    }
}