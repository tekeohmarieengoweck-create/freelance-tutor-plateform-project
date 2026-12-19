<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Payment;
use App\Notifications\LessonUpdateNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;


class PaymentController extends Controller
{
    private $publicKey;
    private $privateKey;
    private $hashKey;
    private $adminPercent = 25;

    public function __construct()
    {
        $this->publicKey = config('services.notchpay.public_key');
        $this->privateKey = config('services.notchpay.private_key');
        $this->hashKey = config('services.notchpay.hash_key');
    }

    // Step 1: Student initiates payment for a lesson
    public function initiate(Request $request, $lessonId)
    {
        $lesson = Lesson::findOrFail($lessonId);
        $student = auth()->user();

        // Calculate escrow amounts
        $amount = $lesson->price;
        $adminAmount = ($amount * $this->adminPercent) / 100;
        $tutorAmount = $amount - $adminAmount;

        // Create pending payment record
        $payment = Payment::create([
            'user_id'       => $student->id,
            'tutor_id'      => $lesson->tutor_id,
            'lesson_id'     => $lesson->id,
            'amount'        => $amount,
            'admin_amount'  => $adminAmount,
            'tutor_amount'  => $tutorAmount,
            'method'        => 'mobile_money',
            'status'        => 'pending',
            'escrow_status' => 'holding',
        ]);

        // Initialize payment with Notchpay
        $response = Http::withHeaders([
            'Authorization' => $this->publicKey,
            'Content-Type'  => 'application/json',
        ])->post('https://api.notchpay.co/payments/initialize', [
            'email'     => $student->email,
            'amount'    => $amount,
            'currency'  => 'XAF',
            'reference' => 'learnhub-' . $payment->id . '-' . time(),
            'callback'  => route('payment.callback'),
            'description' => 'Payment for lesson: ' . $lesson->subject,
        ]);

        $data = $response->json();

        if ($response->successful() && isset($data['transaction']['reference'])) {
            $payment->update([
                'notchpay_reference' => $data['transaction']['reference'],
            ]);

            // Redirect student to Notchpay payment page
            return redirect($data['authorization_url']);
        }

        return back()->with('error', 'Payment initialization failed. Please try again.');
    }

    // Step 2: Notchpay redirects back after payment
    public function callback(Request $request)
    {
        $reference = $request->reference;

        $response = Http::withHeaders([
            'Authorization' => $this->privateKey,
        ])->get("https://api.notchpay.co/payments/{$reference}");

        $data = $response->json();

        if (isset($data['transaction']['status']) && $data['transaction']['status'] === 'complete') {
            $payment = Payment::where('notchpay_reference', $reference)->first();

            if ($payment) {
                $payment->update([
                    'status'         => 'completed',
                    'transaction_id' => $data['transaction']['id'],
                    'paid_at'        => now(),
                ]);

                // Payment confirmed — lesson moves to pending tutor acceptance
                // (Tutor must still accept it from their dashboard)

                return redirect()->route('student.dashboard')
                    ->with('success', 'Payment successful! Waiting for the tutor to confirm your lesson.');
            }
        }

        return redirect()->route('student.dashboard')
            ->with('error', 'Payment verification failed.');
    }

    // Step 3: Admin releases payment to tutor — only after the tutor has
    // marked the lesson as completed (post-call)
    public function release($paymentId)
    {
        // Only admin can release
        if (auth()->user()->role !== 'admin') {
            return back()->with('error', 'Unauthorized.');
        }

        $payment = Payment::with(['lesson', 'tutor'])->findOrFail($paymentId);

        if ($payment->escrow_status !== 'holding') {
            return back()->with('error', 'Payment already released or refunded.');
        }

        // The lesson itself must already be marked completed by the tutor
        if (!$payment->lesson || $payment->lesson->status !== 'completed') {
            return back()->with('error', 'This lesson has not been marked completed by the tutor yet. Payment cannot be released.');
        }

        // Here you would trigger a payout to the tutor via Notchpay
        // For now we update the escrow status
        $payment->update([
            'escrow_status' => 'released',
            'released_at'   => now(),
        ]);

        // Notify the tutor that their payment has been released
        $payment->tutor->notify(new LessonUpdateNotification(
            'Payment Released',
            'Your payment of XAF ' . number_format($payment->tutor_amount) . ' for "' . $payment->lesson->subject . '" has been released.',
            'bi-wallet2',
            route('tutor.earnings')
        ));

        return back()->with('success', 'Payment of XAF ' . number_format($payment->tutor_amount) . ' released to tutor.');
    }

    // Step 4: Webhook handler for Notchpay events
    public function webhook(Request $request)
    {
        $hash = hash_hmac('sha256', $request->getContent(), $this->hashKey);

        if ($hash !== $request->header('x-notch-signature')) {
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $payload = $request->all();

        if ($payload['event'] === 'payment.complete') {
            $reference = $payload['data']['reference'];
            $payment = Payment::where('notchpay_reference', $reference)->first();

            if ($payment && $payment->status !== 'completed') {
                $payment->update([
                    'status'  => 'completed',
                    'paid_at' => now(),
                ]);
                // Lesson stays 'pending' until the tutor accepts it from their dashboard
            }
        }

        return response()->json(['status' => 'ok']);
    }
}