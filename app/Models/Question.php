<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One of the 20 screening questions. DEMO wording, not the M-CHAT-R and not clinically validated. */
class Question extends Model
{
    public const TOTAL = 20;

    protected $fillable = ['question_number', 'question_text', 'domain', 'risk_answer'];

    /** Does this answer count towards the score? */
    public function isRisk(string $answer): bool
    {
        return $answer === $this->risk_answer;
    }

    public function screeningRecords()
    {
        return $this->belongsToMany(ScreeningRecord::class, 'screening_answers')->withPivot('answer');
    }
}
