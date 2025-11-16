<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    // Show all notifications for the logged-in user
    public function index()
    {
        $notifications = Notification::where('user_id', auth()->id())
                                      ->latest()
                                      ->get();

        return view('notifications.index', compact('notifications'));
    }

    // Mark a specific notification as read
    public function markRead(Notification $notification)
    {
        // Ensure the notification belongs to the logged-in user
        if ($notification->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        // Mark as read
        $notification->update(['read_at' => now()]);

        return redirect()->route('notifications.index')
                         ->with('success', 'Notification marked as read.');
    }
}
