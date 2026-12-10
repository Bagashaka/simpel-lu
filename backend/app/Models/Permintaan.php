<?php

namespace App\Models;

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

    public function perangkatDaerah()
    {
        return $this->belongsTo(
            PerangkatDaerah::class,
            'perangkat_daerah_id'
        );
    }

    public function pemohon()
    {
        return $this->belongsTo(
            User::class,
            'pemohon_id'
        );
    }

    public function developer()
    {
        return $this->belongsTo(
            User::class,
            'developer_id'
        );
    }

    public function riwayatStatus()
    {
        return $this->hasMany(
            RiwayatStatus::class,
            'permintaan_id'
        )->orderBy('waktu')->orderBy('id');
    }

    public function lampiran()
    {
        return $this->hasMany(
            Lampiran::class,
            'permintaan_id'
        );
    }
}
