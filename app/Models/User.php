<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    // Allow these fields when creating or updating a user with an array.
    // The user's role must be assigned separately.
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
    ];

    // Keep the password hash and remember token out of array and JSON output.
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',

            // Hash plain-text passwords when they are assigned to the model.
            'password' => 'hashed',
        ];
    }
}