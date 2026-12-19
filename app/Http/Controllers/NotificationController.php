<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Return the latest notifications as JSON (used by the bell dropdown)
    public function index()
    {
        $notifications = auth()->user()->notifications()->latest()->take(10)->get();
        $unreadCount   = auth()->user()->unreadNotifications()->count();

        return response()->json([
            'notifications' => $notifications->map(function ($n) {
                return [
                    'id'         => $n->id,
                    'title'      => $n->data['title'] ?? '',
                    'message'    => $n->data['message'] ?? '',
                    'icon'       => $n->data['icon'] ?? 'bi-bell-fill',
                    'url'        => $n->data['url'] ?? '#',
                    'read'       => !is_null($n->read_at),
                    'created_at' => $n->created_at->diffForHumans(),
                ];
            }),
            'unread_count' => $unreadCount,
        ]);
    }

    // Mark a single notification as read, then redirect to its URL
    public function markRead($id)
    {
        $notification = auth()->user()->notifications()->where('id', $id)->first();

        if ($notification) {
            $notification->markAsRead();
            return redirect($notification->data['url'] ?? '/dashboard');
        }

        return redirect('/dashboard');
    }

    // Mark all as read (used by a "Mark all read" button)
    public function markAllRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
        return response()->json(['status' => 'ok']);
    }
}