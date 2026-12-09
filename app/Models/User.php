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
        'school_name',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isPanitia(): bool
    {
        return $this->role === 'panitia';
    }

    public function canViewLiveResults(): bool
    {
        return in_array($this->role, ['superadmin', 'panitia'], true);
    }

    public function elections()
    {
        return $this->hasMany(Election::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function activeElection(): ?Election
    {
        return $this->elections()
            ->with('package')
            ->where('is_active', true)
            ->latest('id')
            ->first();
    }
}
