<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'user';

    protected $fillable = ['nama', 'email', 'role', 'status', 'password', 'hp'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'password' => 'hashed',
    ];

public function isAdmin(): bool
{
    return in_array((int) $this->role, [1, 2], true);
}

public function isSuperAdmin(): bool
{
    return (int) $this->role === 2;
}
}