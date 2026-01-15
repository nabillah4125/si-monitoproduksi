<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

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

    // ===== ROLE CHECK =====
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isProduksi()
    {
        return $this->role === 'produksi';
    }

    public function isQC()
    {
        return $this->role === 'qc';
    }

    public function isManager()
    {
        return $this->role === 'manager';
    }
}
