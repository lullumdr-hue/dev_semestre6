<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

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

    public function emprunts()
    {
        return $this->hasMany(Emprunt::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isBibliothecaire(): bool
    {
        return $this->role === 'bibliothecaire';
    }

    public function isEtudiant(): bool
    {
        return $this->role === 'etudiant';
    }
}
