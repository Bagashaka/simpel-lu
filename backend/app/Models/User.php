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
        'username',
        'email',
        'password',
        'peran',
        'perangkat_daerah_id',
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

    public function perangkatDaerah()
    {
        return $this->belongsTo(
            PerangkatDaerah::class,
            'perangkat_daerah_id'
        );
    }

    public function permintaanDiajukan()
    {
        return $this->hasMany(
            Permintaan::class,
            'pemohon_id'
        );
    }

    public function permintaanDitugaskan()
    {
        return $this->hasMany(
            Permintaan::class,
            'developer_id'
        );
    }

    public function riwayatStatus()
    {
        return $this->hasMany(
            RiwayatStatus::class,
            'user_id'
        );
    }

    public function isAdmin(): bool
    {
        return $this->peran === 'admin';
    }

    public function isDeveloper(): bool
    {
        return $this->peran === 'developer';
    }

    public function isOperator(): bool
    {
        return $this->peran === 'operator';
    }
}
