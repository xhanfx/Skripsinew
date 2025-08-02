<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            if (empty($user->username)) {
                $user->username = explode('@', $user->email)[0];
            }
        });
    }

    protected $fillable = [
        'username',
        'email',
        'password',
        'phone',
        'role'
    ];

    // cek role admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    //  cek role user
    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed', //hashing password setelah register
        ];
    }
}
