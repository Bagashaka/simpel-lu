<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permintaan extends Model
{
    use HasFactory;

    protected $table = 'permintaan';

    protected $fillable = [
        'nomor',
        'judul',
        'jenis',
        'deskripsi',
        'target_tanggal',
        'prioritas',
        'status',
        'perangkat_daerah_id',
        'pemohon_id',
        'developer_id',
    ];

    protected function casts(): array
    {
        return [
            'target_tanggal' => 'date',
        ];
    }

    // Relasi dengan perangkat daerah
    public function perangkatDaerah()
    {
        return $this->belongsTo(
            PerangkatDaerah::class,
            'perangkat_daerah_id'
        );
    }

    // Relasi dengan pengguna yang mengajukan
    public function pemohon()
    {
        return $this->belongsTo(
            User::class,
            'pemohon_id'
        );
    }

    // Relasi dengan developer yang ditugaskan
    public function developer()
    {
        return $this->belongsTo(
            User::class,
            'developer_id'
        );
    }

    // Relasi dengan riwayat perubahan status
    public function riwayatStatus()
    {
        return $this->hasMany(
            RiwayatStatus::class,
            'permintaan_id'
        )->orderBy('waktu')
         ->orderBy('id');
    }

    // Relasi dengan lampiran
    public function lampiran()
    {
        return $this->hasMany(
            Lampiran::class,
            'permintaan_id'
        );
    }

    // Pembatasan data berdasarkan hak akses pengguna
    public function scopeVisibleTo(
        Builder $query,
        User $user
    ): Builder {

        if ($user->isAdmin()) {
            return $query;
        }

        if ($user->isDeveloper()) {
            return $query->where(
                'developer_id',
                $user->id
            );
        }

        if (
            $user->isOperator() &&
            $user->perangkat_daerah_id !== null
        ) {
            return $query->where(
                'perangkat_daerah_id',
                $user->perangkat_daerah_id
            );
        }

        // Tolak seluruh data jika hak akses tidak valid
        return $query->whereRaw('1 = 0');
    }
}
