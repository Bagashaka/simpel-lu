<?php

namespace Database\Seeders;

use App\Models\PerangkatDaerah;
use Illuminate\Database\Seeder;

class PerangkatDaerahSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama' => 'Diskominfo',
                'kode' => 'KOMINFO',
                'jenis' => 'dinas',
            ],
            [
                'nama' => 'Dinas Contoh A',
                'kode' => 'DCA',
                'jenis' => 'dinas',
            ],
            [
                'nama' => 'Kecamatan Contoh B',
                'kode' => 'KCB',
                'jenis' => 'kecamatan',
            ],
            [
                'nama' => 'Badan Contoh C',
                'kode' => 'BCC',
                'jenis' => 'badan',
            ],
            [
                'nama' => 'Dinas Contoh D',
                'kode' => 'DCD',
                'jenis' => 'dinas',
            ],
            [
                'nama' => 'Kecamatan Contoh E',
                'kode' => 'KCE',
                'jenis' => 'kecamatan',
            ],
        ];

        foreach ($data as $item) {
            PerangkatDaerah::updateOrCreate(
                ['kode' => $item['kode']],
                [
                    'nama' => $item['nama'],
                    'jenis' => $item['jenis'],
                ]
            );
        }
    }
}
