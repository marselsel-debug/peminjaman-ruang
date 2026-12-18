<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const PERAN = [
        'admin' => 'Admin',
        'operator' => 'Operator',
        'pimpinan' => 'Pimpinan',
    ];

    protected $fillable = ['name', 'email', 'password', 'role', 'aktif'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'aktif' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** Admin dan operator boleh menyetujui / menolak pengajuan. Pimpinan hanya melihat. */
    public function bisaMemproses(): bool
    {
        return in_array($this->role, ['admin', 'operator'], true);
    }

    public function getPeranLabelAttribute(): string
    {
        return self::PERAN[$this->role] ?? ucfirst((string) $this->role);
    }
}
