<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerangkatDaerah extends Model
{
    use HasFactory;

    protected $table = 'perangkat_daerah';

    protected $fillable = [
        'nama',
        'kode',
        'jenis',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'perangkat_daerah_id');
    }

    public function permintaan()
    {
        return $this->hasMany(Permintaan::class, 'perangkat_daerah_id');
    }
}
