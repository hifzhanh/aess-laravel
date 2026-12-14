<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NextOfKin extends Model
{
    public const RELATIONSHIPS = ['Mother', 'Father', 'Grandparent', 'Sibling', 'Uncle', 'Aunt', 'Guardian', 'Other'];

    protected $table = 'next_of_kin';   // Laravel would guess "next_of_kins"

    protected $fillable = ['full_name', 'relationship_to_child', 'identification_no', 'phone', 'address'];

    public function child() { return $this->belongsTo(Child::class); }
}
