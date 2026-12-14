<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'phone', 'role', 'address', 'city', 'postcode', 'state'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    public const STATES = ['Johor', 'Kedah', 'Kelantan', 'Melaka', 'Negeri Sembilan', 'Pahang', 'Perak', 'Perlis',
                           'Pulau Pinang', 'Sabah', 'Sarawak', 'Selangor', 'Terengganu', 'Kuala Lumpur', 'Labuan', 'Putrajaya'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function ngoAdmin()              { return $this->hasOne(NgoAdmin::class); }
    public function children()              { return $this->hasMany(Child::class, 'parent_id'); } // Parent Registers Child
    public function managedChildren()       { return $this->hasMany(Child::class, 'ngo_id'); }    // NGO Manages Child
    public function receivedNotifications() { return $this->hasMany(Notification::class); }      // User Receives Notification
    // Not called notifications(): Laravel's Notifiable trait already uses that name.

    public function isParent(): bool { return $this->role === 'parent'; }
    public function isNgo(): bool    { return $this->role === 'ngo'; }

    public function roleLabel(): string { return $this->isNgo() ? 'NGO Admin' : 'Parent'; }
}
