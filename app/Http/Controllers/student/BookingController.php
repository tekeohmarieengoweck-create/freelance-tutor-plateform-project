<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\User;
use App\Notifications\LessonUpdateNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    // Show list of available tutors
    public function tutors(Request $request)
    {
        $tutors = User::where('role', 'tutor')
            ->where('is_active', true)
            ->with('tutorProfile')
            ->paginate(12);

        return view('student.tutors', compact('tutors'));
    }

    // Show booking form for a specific tutor
    public function book(User $tutor)
    {
        if ($tutor->role !== 'tutor') {
            abort(404);
        }

        return view('student.book', compact('tutor'));
    }

    // Store the booking and redirect to Notchpay
    public function store(Request $request, User $tutor)
    {
        $request->validate([
            'subject'          => ['required', 'string', 'max:255'],
            'description'      => ['nullable', 'string', 'max:1000'],
            'scheduled_at'     => ['required', 'date', 'after:now'],
            'duration_minutes' => ['required', 'integer', 'in:30,60,90,120'],
        ]);

        $hourlyRate = $tutor->tutorProfile?->hourly_rate ?? 20;
        $priceUSD   = ($hourlyRate / 60) * $request->duration_minutes;
        $priceXAF   = round($priceUSD * 600); // Convert to XAF

        // Calculate escrow split (75% tutor, 25% admin)
        $adminAmount = round($priceXAF * 0.25);
        $tutorAmount = $priceXAF - $adminAmount;

        // Generate a unique, private Jitsi video call room for this lesson
        $roomName = 'LearnHub-' . Str::random(12);
        $meetingLink = 'https://meet.jit.si/' . $roomName;

        // Create the lesson
        $lesson = Lesson::create([
            'student_id'       => Auth::id(),
            'tutor_id'         => $tutor->id,
            'subject'          => $request->subject,
            'description'      => $request->description,
            'scheduled_at'     => $request->scheduled_at,
            'duration_minutes' => $request->duration_minutes,
            'price'            => $priceXAF,
            'status'           => 'pending',
            'meeting_link'     => $meetingLink,
        ]);

        // Initialize payment with Notchpay
        $reference = 'learnhub-' . $lesson->id . '-' . time();

        $response = Http::withHeaders([
            'Authorization' => config('services.notchpay.public_key'),
            'Content-Type'  => 'application/json',
        ])->post('https://api.notchpay.co/payments/initialize', [
            'email'       => Auth::user()->email,
            'amount'      => $priceXAF,
            'currency'    => 'XAF',
            'reference'   => $reference,
            'callback'    => route('payment.callback'),
            'description' => 'Payment for lesson: ' . $request->subject,
        ]);

        $data = $response->json();

        if ($response->successful() && isset($data['authorization_url'])) {
            // Create pending payment record
            \App\Models\Payment::create([
                'user_id'            => Auth::id(),
                'tutor_id'           => $tutor->id,
                'lesson_id'          => $lesson->id,
                'amount'             => $priceXAF,
                'admin_amount'       => $adminAmount,
                'tutor_amount'       => $tutorAmount,
                'method'             => 'mobile_money',
                'status'             => 'pending',
                'escrow_status'      => 'holding',
                'notchpay_reference' => $reference,
            ]);

            // Notify the tutor that a new lesson request has come in
            $tutor->notify(new LessonUpdateNotification(
                'New Booking Request',
                Auth::user()->name . ' booked a lesson: ' . $request->subject,
                'bi-calendar-plus',
                route('tutor.dashboard')
            ));

            // Redirect student to Notchpay payment page
            return redirect($data['authorization_url']);
        }

        // If Notchpay fails, delete the lesson and show error
        $lesson->delete();

        return back()->with('error', 'Payment initialization failed. Please try again.');
    }
}