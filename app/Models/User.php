<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_OWNER = 'owner';
    public const ROLE_USER = 'user';

    protected $fillable = [
        'name', 'email', 'password', 'role',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function umkm()
    {
        return $this->hasOne(Umkm::class);
    }

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class);
    }

    public function isAdmin()
    {
        return $this->hasFullAccess();
    }

    public function isOwner()
    {
        return $this->role === self::ROLE_OWNER || $this->role === 'admin';
    }

    public function isCustomer()
    {
        return $this->role === self::ROLE_USER;
    }

    public function hasFullAccess()
    {
        return $this->isOwner();
    }
}
