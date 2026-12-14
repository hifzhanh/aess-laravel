<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/** A parent's appointment reminders. */
class ReminderController extends Controller
{
    public function store(Request $request)
    {
        Reminder::create($this->validated($request));

        return $this->back('Reminder saved.');
    }

    public function update(Request $request, Reminder $reminder)
    {
        Gate::authorize('update', $reminder->child);
        $reminder->update($this->validated($request) + ['done' => false]);

        return $this->back('Reminder saved.');
    }

    public function done(Reminder $reminder)
    {
        Gate::authorize('update', $reminder->child);
        $reminder->update(['done' => true]);

        return $this->back();
    }

    public function destroy(Reminder $reminder)
    {
        Gate::authorize('update', $reminder->child);
        $reminder->delete();

        return $this->back('Reminder deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validateWithBag('reminder', [
            'child_id' => ['required', Rule::exists('children', 'id')->where('parent_id', $request->user()->id)],
            'type' => ['required', Rule::in(Reminder::TYPES)],
            'remind_date' => ['required', 'date'],
            'remind_time' => ['required', 'date_format:H:i'],
            'alert_before' => ['required', Rule::in(array_keys(Reminder::ALERT_BEFORE))],
            'repeat_count' => ['required', Rule::in(array_keys(Reminder::REPEAT_COUNT))],
            'repeat_every' => ['required', Rule::in(array_keys(Reminder::REPEAT_EVERY))],
        ], ['child_id.*' => 'Choose one of your children.']);
    }

    private function back(?string $message = null)
    {
        $to = redirect()->route('notifications.index', ['tab' => 'reminders']);
        return $message ? $to->with('success', $message) : $to;
    }
}
