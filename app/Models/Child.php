<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Child extends Model
{
    use HasFactory;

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
        return (int) $this->date_of_birth->diffInMonths(now());
    }

    /** "1 year 8 months" style age, as the old project showed it. */
    public function formatAge(): string
    {
        $m = $this->ageInMonths();
        $parts = [];
        if (intdiv($m, 12) > 0) { $parts[] = intdiv($m, 12) . ' year' . (intdiv($m, 12) > 1 ? 's' : ''); }
        if ($m % 12 > 0 || $m === 0) { $parts[] = ($m % 12) . ' month' . ($m % 12 === 1 ? '' : 's'); }
        return implode(' ', $parts);
    }

    /** The newest screening result, from the eager-loaded screeningResults. */
    public function latestResult(): ?ScreeningResult
    {
        return $this->screeningResults->sortByDesc('screening_date')->first();
    }

    public function parent()           { return $this->belongsTo(User::class, 'parent_id'); }   // Parent Registers Child
    public function ngo()              { return $this->belongsTo(User::class, 'ngo_id'); }      // NGO Admin Manages Child
    public function nextOfKin()        { return $this->hasMany(NextOfKin::class); }
    public function behaviourRecords() { return $this->hasMany(BehaviourRecord::class); }
    public function screeningRecords() { return $this->hasMany(ScreeningRecord::class); }
    public function screeningResults() { return $this->hasManyThrough(ScreeningResult::class, ScreeningRecord::class); }
    public function notifications()    { return $this->hasMany(Notification::class); }
    public function documents()        { return $this->hasMany(BppokuDocument::class); }
}
