<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = ['user_id', 'child_id', 'notification_type', 'notification_title',
                           'notification_message', 'update_comment'];

    protected function casts(): array
    {
        return ['time_sent' => 'datetime'];
    }

    public function user()  { return $this->belongsTo(User::class); }
    public function child() { return $this->belongsTo(Child::class); }
}
