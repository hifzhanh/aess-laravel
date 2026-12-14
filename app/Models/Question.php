<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = ['question_number', 'question_text', 'risk_answer'];

    public function screeningRecords()
    {
        return $this->belongsToMany(ScreeningRecord::class, 'screening_answers')->withPivot('answer');
    }
}
