<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PerangkatDaerah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $diskominfo = PerangkatDaerah::where('kode', 'KOMINFO')
            ->firstOrFail();

        $dinas = PerangkatDaerah::where('kode', 'DCA')
            ->firstOrFail();

        $kecamatan = PerangkatDaerah::where('kode', 'KCB')
            ->firstOrFail();

        $data = [
            [
                'name' => 'Admin Diskominfo',
                'username' => 'admin',
                'email' => 'admin@example.test',
                'password' => 'Admin#2026',
                'peran' => 'admin',
                'perangkat_daerah_id' => $diskominfo->id,
            ],
            [
                'name' => 'Developer 1',
                'username' => 'dev1',
                'email' => 'dev1@example.test',
                'password' => 'Dev#2026',
                'peran' => 'developer',
                'perangkat_daerah_id' => $diskominfo->id,
            ],
            [
                'name' => 'Developer 2',
                'username' => 'dev2',
                'email' => 'dev2@example.test',
                'password' => 'Dev#2026',
                'peran' => 'developer',
                'perangkat_daerah_id' => $diskominfo->id,
            ],
            [
                'name' => 'Operator Dinas',
                'username' => 'operator.dinas',
                'email' => 'operator.dinas@example.test',
                'password' => 'Operator#2026',
                'peran' => 'operator',
                'perangkat_daerah_id' => $dinas->id,
            ],
            [
                'name' => 'Operator Kecamatan',
                'username' => 'operator.kecamatan',
                'email' => 'operator.kecamatan@example.test',
                'password' => 'Operator#2026',
                'peran' => 'operator',
                'perangkat_daerah_id' => $kecamatan->id,
            ],
        ];

        foreach ($data as $item) {
            $item['password'] = Hash::make($item['password']);

            User::updateOrCreate(
                ['username' => $item['username']],
                $item
            );
        }
    }
}
