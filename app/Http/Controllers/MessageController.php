<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    // Show chat inbox
    public function index()
    {
        $userId = Auth::id();
        $user = Auth::user();

        // Get all conversations (unique users chatted with)
        $conversations = Message::where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->with(['sender', 'receiver'])
            ->latest()
            ->get()
            ->map(function ($message) use ($userId) {
                return $message->sender_id === $userId
                    ? $message->receiver
                    : $message->sender;
            })
            ->unique('id')
            ->values();

        // Get available chat partners based on role
        if ($user->role === 'student') {
            $chatPartners = User::where('role', 'tutor')->where('is_active', true)->get();
        } else {
            $chatPartners = User::where('role', 'student')->where('is_active', true)->get();
        }

        return view('messages.index', compact('conversations', 'chatPartners'));
    }

    // Show chat with specific user
    public function show(User $user)
    {
        $authUser = Auth::user();
        $userId = Auth::id();

        // Get all messages between the two users
        $messages = Message::between($userId, $user->id)
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark messages as read
        Message::where('sender_id', $user->id)
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        // Get conversations list
        $conversations = Message::where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->with(['sender', 'receiver'])
            ->latest()
            ->get()
            ->map(function ($message) use ($userId) {
                return $message->sender_id === $userId
                    ? $message->receiver
                    : $message->sender;
            })
            ->unique('id')
            ->values();

        // Get available chat partners
        if ($authUser->role === 'student') {
            $chatPartners = User::where('role', 'tutor')->where('is_active', true)->get();
        } else {
            $chatPartners = User::where('role', 'student')->where('is_active', true)->get();
        }

        return view('messages.index', compact('messages', 'user', 'conversations', 'chatPartners'));
    }

    // Send a message
    public function send(Request $request, User $user)
    {
        $request->validate([
            'content' => ['required', 'string', 'max:1000'],
        ]);

        $message = Message::create([
            'sender_id'   => Auth::id(),
            'receiver_id' => $user->id,
            'content'     => $request->content,
            'is_read'     => false,
        ]);

        $message->load('sender');

        // Broadcast the message
        broadcast(new MessageSent($message))->toOthers();

        return response()->json([
            'success'    => true,
            'message'    => [
                'id'         => $message->id,
                'content'    => $message->content,
                'sender_id'  => $message->sender_id,
                'sender'     => $message->sender->name,
                'created_at' => $message->created_at->format('g:i A'),
            ]
        ]);
    }
}