<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/** An appointment reminder a parent sets for one of their children. */
class Reminder extends Model
{
    public const TYPES = ['Follow-up Screening', 'ADOS-2 Assessment', 'Parent Meeting', 'Therapy Session', 'Developmental Review'];
    public const ALERT_BEFORE = [5 => '5 min', 10 => '10 min', 15 => '15 min', 30 => '30 min', 60 => '1 hour', 120 => '2 hours', 1440 => '1 day'];
    public const REPEAT_COUNT = [1 => '1×', 2 => '2×', 3 => '3×'];
    public const REPEAT_EVERY = [5 => '5 min', 10 => '10 min', 15 => '15 min', 30 => '30 min'];

    protected $fillable = ['child_id', 'type', 'remind_date', 'remind_time', 'alert_before', 'repeat_count', 'repeat_every', 'done'];

    protected function casts(): array
    {
        return ['remind_date' => 'date:Y-m-d', 'done' => 'boolean'];
    }

    public function child() { return $this->belongsTo(Child::class); }

    public function startsAt(): Carbon
    {
        return Carbon::parse($this->remind_date->toDateString() . ' ' . substr($this->remind_time, 0, 5));
    }

    /** Due once the alert time before the appointment has been reached. */
    public function isDue(): bool
    {
        return ! $this->done && now()->greaterThanOrEqualTo($this->startsAt()->subMinutes($this->alert_before));
    }
}
