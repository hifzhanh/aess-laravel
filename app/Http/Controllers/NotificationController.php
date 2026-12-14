<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/** Updates the NGO sent to this parent (User Receives Notification). */
class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = $request->user()->receivedNotifications()->with('child')->latest('time_sent')->get();

        return view('notifications.index', compact('notifications'));
    }

    public function markAllRead(Request $request)
    {
        $request->user()->receivedNotifications()->where('status', 'unread')->update(['status' => 'read']);

        return back()->with('success', 'All notifications marked as read.');
    }
}
