<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use App\Services\ParentNotices;
use Illuminate\Http\Request;

/** Notifications & Reminders (old notifications.php). */
class NotificationController extends Controller
{
    public const TYPES = ['All', 'Alert', 'Reminder', 'Info', 'Message'];
    public const ICONS = ['Alert' => '⚠️', 'Reminder' => '🕒', 'Info' => 'ℹ️', 'Message' => '💬'];

    public function index(Request $request)
    {
        $user = $request->user();
        $tab = $request->query('tab') === 'reminders' ? 'reminders' : 'notices';
        $notices = ParentNotices::all($user);
        $reminders = Reminder::with('child')->whereHas('child', fn ($q) => $q->where('parent_id', $user->id))
            ->orderBy('done')->orderBy('remind_date')->orderBy('remind_time')->get();

        return view('notifications.index', [
            'tab' => $tab, 'notices' => $notices, 'reminders' => $reminders,
            'unread' => count(array_filter($notices, fn ($n) => ! $n[4])),
            'filter' => in_array($request->query('type'), self::TYPES, true) ? $request->query('type') : 'All',
            'kids' => $user->children()->orderBy('name')->pluck('name', 'id'),
            'edit' => $reminders->firstWhere('id', (int) $request->query('edit')),
        ]);
    }

    public function markAllRead(Request $request)
    {
        $user = $request->user();
        foreach (array_keys(ParentNotices::all($user)) as $key) {
            ParentNotices::setState($user, $key, 'read');
        }
        $user->receivedNotifications()->where('status', 'unread')->update(['status' => 'read']);   // the NGO sees "Read"

        return redirect()->route('notifications.index')->with('success', 'All notifications marked as read.');
    }

    public function dismiss(Request $request)
    {
        $key = substr((string) $request->input('key'), 0, 32);
        if (preg_match('/^[a-f0-9]{32}$/', $key)) {
            ParentNotices::setState($request->user(), $key, 'deleted');
        }

        return redirect()->route('notifications.index');
    }
}
