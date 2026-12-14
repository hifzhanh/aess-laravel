<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NgoAdmin extends Model
{
    protected $primaryKey = 'user_id';
    public $incrementing = false;

    protected $fillable = ['organisation', 'position', 'department', 'ngo_email', 'ngo_phone'];

    public function user() { return $this->belongsTo(User::class); }
}
