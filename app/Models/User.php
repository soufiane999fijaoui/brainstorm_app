<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // ✅ Ajout du champ role
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Automatically hash the password when set.
     */
   public function setPasswordAttribute($value)
{
    if (\Illuminate\Support\Facades\Hash::needsRehash($value)) {
        $this->attributes['password'] = bcrypt($value);
    } else {
        $this->attributes['password'] = $value;
    }
}

   public function idea()
{
    return $this->hasOne(Idea::class);
}

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
