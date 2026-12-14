<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BehaviourRecord extends Model
{
    protected $fillable = ['mood', 'behaviour_category', 'observation_date',
                           'what_happened_before', 'what_happened_after', 'notes'];

    protected function casts(): array
    {
        return ['observation_date' => 'date'];
    }

    public function child() { return $this->belongsTo(Child::class); }
}
