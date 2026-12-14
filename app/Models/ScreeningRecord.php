<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One screening of a child. While is_draft is true the parent is still answering. */
class ScreeningRecord extends Model
{
    protected $fillable = ['is_draft'];

    protected function casts(): array
    {
        return ['is_draft' => 'boolean'];
    }

    public function child()     { return $this->belongsTo(Child::class); }
    public function questions() { return $this->belongsToMany(Question::class, 'screening_answers')->withPivot('answer'); }
    public function result()    { return $this->hasOne(ScreeningResult::class); }   // Produces

    /** question_number => 'Yes' / 'No' */
    public function answers(): array
    {
        return $this->questions->mapWithKeys(fn ($q) => [$q->question_number => $q->pivot->answer])->all();
    }
}
