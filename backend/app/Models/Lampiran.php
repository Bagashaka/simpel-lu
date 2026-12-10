<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lampiran extends Model
{
    use HasFactory;

    protected $table = 'lampiran';

    protected $fillable = [
        'permintaan_id',
        'nama_file',
        'path',
        'ukuran',
        'tipe',
    ];

    protected function casts(): array
    {
        return [
            'ukuran' => 'integer',
        ];
    }

    public function permintaan()
    {
        return $this->belongsTo(
            Permintaan::class,
            'permintaan_id'
        );
    }
}
