<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Child extends Model
{
    use HasFactory;

    public const MCHAT_MIN_MONTHS = 18;
    public const MCHAT_MAX_MONTHS = 24;
    public const PROFILE_STATUSES = ['Pending', 'Active', 'Inactive'];
    public const BPPOKU_STATUSES = ['Not Submitted', 'Submitted', 'Under Review', 'Approved', 'Rejected'];

    // parent_id and ngo_id are left out on purpose: a form must never decide who owns or manages a child.
    protected $fillable = ['name', 'mykid_no', 'date_of_birth', 'gender',
                           'profile_status', 'bppoku_ref_no', 'bppoku_status'];

    protected function casts(): array
    {
        return ['date_of_birth' => 'date:Y-m-d'];
    }

    public function ageInMonths(): int
    {
        return (int) $this->date_of_birth->diffInMonths(now()->startOfDay());
    }

    /** "20 months" under 2 years, "2 yr 3 mo" after, as the old project showed it. */
    public function formatAge(): string
    {
        $m = $this->ageInMonths();
        if ($m < 24) {
            return $m . ($m === 1 ? ' month' : ' months');
        }
        $rest = $m % 12;
        return intdiv($m, 12) . ' yr' . ($rest > 0 ? " {$rest} mo" : '');
    }

    /** AESS offers screening at 18 to 24 months. */
    public function isMchatEligible(): bool
    {
        $m = $this->ageInMonths();
        return $m >= self::MCHAT_MIN_MONTHS && $m <= self::MCHAT_MAX_MONTHS;
    }

    /** The newest screening result, from the loaded screeningResults. */
    public function latestResult(): ?ScreeningResult
    {
        return $this->screeningResults->sortByDesc(fn ($r) => $r->screening_date->format('Ymd') . str_pad($r->id, 10, '0', STR_PAD_LEFT))->first();
    }

    public function parent()           { return $this->belongsTo(User::class, 'parent_id'); }   // Parent Registers Child
    public function ngo()              { return $this->belongsTo(User::class, 'ngo_id'); }      // NGO Admin Manages Child
    public function details()          { return $this->hasOne(ChildDetail::class); }
    public function nextOfKin()        { return $this->hasMany(NextOfKin::class); }
    public function behaviourRecords() { return $this->hasMany(BehaviourRecord::class); }
    public function screeningRecords() { return $this->hasMany(ScreeningRecord::class); }
    public function screeningResults() { return $this->hasManyThrough(ScreeningResult::class, ScreeningRecord::class); }
    public function notifications()    { return $this->hasMany(Notification::class); }
    public function documents()        { return $this->hasMany(BppokuDocument::class); }
    public function bppokuRegistrations() { return $this->hasMany(BppokuRegistration::class); }
    public function reminders()        { return $this->hasMany(Reminder::class); }
}
