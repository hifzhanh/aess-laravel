<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * The parent's notices, worked out from current records so they clear once the task is done
 * (ported from the old Notification::forParent and ReminderDAO::notices).
 */
class ParentNotices
{
    /** Things to do, worked out from the children's records. @return list<array{0:string,1:string}> message, link */
    public static function due(User $user): array
    {
        if (! $user->isParent()) {
            return [];
        }
        $children = $user->children()
            ->with(['screeningResults', 'behaviourRecords' => fn ($q) => $q->where('observation_date', '>=', now()->subDays(7)->toDateString())])
            ->get();

        $out = [];
        foreach ($children as $child) {
            $last = $child->latestResult();
            if (! $last && $child->isMchatEligible()) {
                $out[] = ["{$child->name} is due for a screening.", route('screening.index')];
            } elseif ($last && $last->isPositive()) {
                $out[] = ["Follow up on {$child->name}'s screening result with a health professional.",
                          route('screening.result', $last->screening_record_id)];
            } elseif ($last && $last->age_months < 24 && $child->ageInMonths() >= 24 && $child->isMchatEligible()) {
                $out[] = ["{$child->name} has turned 2. Please screen again.", route('screening.index')];
            }
            if ($child->behaviourRecords->isEmpty()) {
                $out[] = ["No behaviour record for {$child->name} in the last 7 days.", route('behaviour.index')];
            }
        }
        return $out;
    }

    /**
     * Everything on the Notifications tab, without deleted ones.
     * @return array<string, array{0:string,1:string,2:string,3:string,4:bool}> key => type, title, message, link, read
     */
    public static function all(User $user): array
    {
        $states = DB::table('notification_states')->where('user_id', $user->id)->pluck('state', 'nkey')->all();
        $list = [];

        // Reminders whose alert time has come
        $reminders = \App\Models\Reminder::with('child')->whereHas('child', fn ($q) => $q->where('parent_id', $user->id))->get();
        foreach ($reminders as $r) {
            if ($r->isDue()) {
                $list[] = ['Reminder', "{$r->type} due: {$r->child->name}", $r->remind_date->toDateString() . ' at ' . substr($r->remind_time, 0, 5),
                           route('notifications.index', ['tab' => 'reminders'])];
            }
        }

        foreach (self::due($user) as [$msg, $link]) {
            [$type, $title] = str_contains($link, '/result') ? ['Alert', 'Screening Result Follow-up']
                : (str_contains($link, '/screening') ? ['Reminder', 'Screening Due'] : ['Info', 'Behaviour Record']);
            $list[] = [$type, $title, $msg, $link];
        }

        // Updates written by the NGO admin who manages the child
        foreach ($user->receivedNotifications()->latest('time_sent')->limit(100)->get() as $n) {
            $msg = $n->notification_message . ($n->update_comment ? ' Comment: "' . $n->update_comment . '"' : '')
                 . ' · ' . $n->time_sent->format('j M Y, g:i A');
            $list[] = ['Message', $n->notification_title, $msg, ($n->child_id ? route('children.edit', $n->child_id) : route('profile.edit')), $n->status === 'read'];
        }

        $out = [];
        foreach ($list as $n) {
            $key = md5($n[1] . $n[2]);
            if (($states[$key] ?? '') !== 'deleted') {
                $out[$key] = [$n[0], $n[1], $n[2], $n[3], ($n[4] ?? false) || isset($states[$key])];
            }
        }
        return $out;
    }

    public static function unread(User $user): int
    {
        return count(array_filter(self::all($user), fn ($n) => ! $n[4]));
    }

    public static function setState(User $user, string $key, string $state): void
    {
        DB::table('notification_states')->updateOrInsert(['user_id' => $user->id, 'nkey' => $key], ['state' => $state]);
    }
}
