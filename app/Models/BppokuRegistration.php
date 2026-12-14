<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** The BPPOKU form a parent fills in when registering a child. Saved in AESS only, not sent to JKM. */
class BppokuRegistration extends Model
{
    public const RELATIONSHIPS = ['Mother', 'Father', 'Guardian'];
    public const OKU_CATEGORIES = ['Learning Disability', 'Hearing', 'Visual', 'Speech', 'Physical', 'Mental', 'Multiple'];
    public const DOCUMENTS = ['Parent IC copy', 'Child birth certificate or MyKid', 'Medical report', 'Passport-size photo'];

    protected $fillable = ['parent_name', 'ic_number', 'relationship', 'phone', 'email', 'state', 'oku_category', 'documents'];

    public function child() { return $this->belongsTo(Child::class); }
}
