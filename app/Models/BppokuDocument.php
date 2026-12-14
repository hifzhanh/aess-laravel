<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BppokuDocument extends Model
{
    public const TYPES = ['Parent IC copy', 'Birth certificate / MyKid', 'Medical report', 'Photo'];

    protected $fillable = ['document_type', 'path', 'original_name'];

    public function child() { return $this->belongsTo(Child::class); }
}
