<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScreeningResult extends Model
{
    protected $fillable = ['screening_date', 'age_months', 'total_score', 'risk_level', 'recommendation'];

    protected function casts(): array
    {
        return ['screening_date' => 'date:Y-m-d'];
    }

    /** Risk level and advice for a score out of 20 (same cut-offs as the old project). */
    public static function riskFor(int $score, int $ageMonths): array
    {
        if ($score <= 2) {
            return ['Low', $ageMonths < 24
                ? "Screen again after your child's second birthday, and keep monitoring development."
                : 'No further action is needed unless you or a doctor have concerns. Keep monitoring development.'];
        }
        if ($score <= 7) {
            return ['Medium', 'Please see a health professional for the M-CHAT-R Follow-Up interview.'];
        }
        return ['High', 'Please arrange a diagnostic evaluation and early intervention assessment soon.'];
    }

    public function label(): string    { return $this->risk_level . ' Risk'; }
    public function cssClass(): string { return strtolower($this->risk_level); }
    public function isPositive(): bool { return $this->total_score >= 3; }

    public function screeningRecord() { return $this->belongsTo(ScreeningRecord::class); }
}
