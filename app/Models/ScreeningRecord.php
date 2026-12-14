<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
}
