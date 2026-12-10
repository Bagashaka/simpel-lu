<?php

namespace Database\Seeders;

use App\Models\Permintaan;
use App\Models\RiwayatStatus;
use App\Models\User;
use Illuminate\Database\Seeder;

class RiwayatStatusSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('username', 'admin')
            ->firstOrFail();

        $alurStatus = [
            'diajukan' => [
                'diajukan',
            ],
            'diverifikasi' => [
                'diajukan',
                'diverifikasi',
            ],
            'disetujui' => [
                'diajukan',
                'diverifikasi',
                'disetujui',
            ],
            'dikerjakan' => [
                'diajukan',
                'diverifikasi',
                'disetujui',
                'dikerjakan',
            ],
            'selesai' => [
                'diajukan',
                'diverifikasi',
                'disetujui',
                'dikerjakan',
                'selesai',
            ],
            'ditolak' => [
                'diajukan',
                'ditolak',
            ],
        ];

        $nomorPermintaan = [];

        for ($i = 1; $i <= 15; $i++) {
            $nomorPermintaan[] = sprintf(
                'REQ-2026-%04d',
                $i
            );
        }

        $daftarPermintaan = Permintaan::whereIn(
            'nomor',
            $nomorPermintaan
        )->get();

        foreach ($daftarPermintaan as $permintaan) {
            $statusSebelumnya = null;

            $alur = $alurStatus[$permintaan->status];

            foreach ($alur as $index => $status) {
                $userId = match ($status) {
                    'diajukan' => $permintaan->pemohon_id,

                    'diverifikasi',
                    'disetujui',
                    'ditolak' => $admin->id,

                    'dikerjakan',
                    'selesai' => $permintaan->developer_id,
                };

                $catatan = match ($status) {
                    'diajukan' =>
                        'Permintaan diajukan oleh operator.',

                    'diverifikasi' =>
                        'Permintaan telah diperiksa dan diverifikasi.',

                    'disetujui' =>
                        'Permintaan disetujui dengan prioritas '
                        . $permintaan->prioritas
                        . ' dan developer telah ditugaskan.',

                    'dikerjakan' =>
                        'Developer mulai mengerjakan permintaan.',

                    'selesai' =>
                        'Pengembangan telah selesai dan hasil pekerjaan telah diuji.',

                    'ditolak' =>
                        'Permintaan ditolak karena kebutuhan dan ruang lingkup pengembangan belum lengkap.',
                };

                RiwayatStatus::firstOrCreate(
                    [
                        'permintaan_id' => $permintaan->id,
                        'status_ke' => $status,
                    ],
                    [
                        'status_dari' => $statusSebelumnya,
                        'user_id' => $userId,
                        'catatan' => $catatan,
                        'waktu' => $permintaan->created_at
                            ->copy()
                            ->addHours($index * 2),
                    ]
                );

                $statusSebelumnya = $status;
            }
        }
    }
}
