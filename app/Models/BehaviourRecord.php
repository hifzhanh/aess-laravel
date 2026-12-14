<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BehaviourRecord extends Model
{
    public const CATEGORIES = ['Social Interaction', 'Communication', 'Repetitive', 'Sensory', 'Emotional', 'Motor'];
    public const SEVERITIES = ['Mild', 'Moderate', 'Severe', 'Positive'];

    // what_happened_before is the "Trigger" on the form
    protected $fillable = ['mood', 'behaviour_category', 'severity', 'observation_date', 'observation_time',
                           'duration', 'observer', 'what_happened_before', 'what_happened_after', 'notes'];

    protected function casts(): array
    {
        return ['observation_date' => 'date:Y-m-d'];
    }

    public function child() { return $this->belongsTo(Child::class); }
}
