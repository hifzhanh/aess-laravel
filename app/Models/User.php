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

    public function firstName(): string { return explode(' ', trim($this->name))[0]; }

    public function fullAddress(): string
    {
        return collect([$this->address, trim($this->postcode . ' ' . $this->city), $this->state])->filter()->implode(', ');
    }

    /** "a***h@gmail.com": shown when telling the user where a link was sent. */
    public function maskedEmail(): string
    {
        [$local, $domain] = explode('@', $this->email, 2) + [1 => ''];
        $shown = mb_strlen($local) <= 2 ? mb_substr($local, 0, 1) . '*' : mb_substr($local, 0, 1) . str_repeat('*', 3) . mb_substr($local, -1);
        return $shown . '@' . $domain;
    }

    public function isNgoProfileComplete(): bool
    {
        return $this->ngoAdmin && $this->ngoAdmin->position && $this->ngoAdmin->department;
    }
}
