<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Check if user is IT Support.
     */
    public function isItSupport(): bool
    {
        return $this->role === 'it_support';
    }

    /**
     * Check if user is Employee.
     */
    public function isEmployee(): bool
    {
        return $this->role === 'employee';
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
