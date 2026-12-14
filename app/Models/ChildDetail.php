<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Guardian contact on file for one child. */
class ChildDetail extends Model
{
    protected $primaryKey = 'child_id';
    public $incrementing = false;

    protected $fillable = ['guardian_name', 'phone', 'address'];

    public function child() { return $this->belongsTo(Child::class); }
}
