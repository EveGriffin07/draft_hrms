<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Use your ERD primary key
    protected $primaryKey = 'user_id';


    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    // Hide password_hash, not "password"
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * IMPORTANT:
     * Override the method Laravel uses to validate passwords.
     * This tells Laravel to use password_hash instead of password.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

}
