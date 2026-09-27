<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $fillable = [
        'role_id', 'nama', 'username', 'email', 'password', 'is_active', 'last_login',
        'failed_login_attempts', 'locked_until',
    ];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = [
        'last_login'   => 'datetime',
        'locked_until' => 'datetime',
        'is_active'    => 'boolean',
    ];

    public function isLocked(): bool
    {
        return $this->locked_until !== null && $this->locked_until->isFuture();
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function guru()
    {
        return $this->hasOne(Guru::class);
    }

    // Helper hak akses, dipakai di middleware/Blade @can
    public function hasRole(string $namaRole): bool
    {
        return $this->role?->nama_role === $namaRole;
    }
}
