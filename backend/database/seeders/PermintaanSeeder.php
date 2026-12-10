<?php

namespace Database\Seeders;

use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Database\Seeder;

class PermintaanSeeder extends Seeder
{
    public function run(): void
    {
        $dinas = User::where('username', 'operator.dinas')
            ->firstOrFail();

        $kecamatan = User::where('username', 'operator.kecamatan')
            ->firstOrFail();

        $dev1 = User::where('username', 'dev1')
            ->firstOrFail();

        $dev2 = User::where('username', 'dev2')
            ->firstOrFail();

        $data = [
            [
                'judul' => 'Aplikasi inventaris barang',
                'jenis' => 'aplikasi_baru',
                'deskripsi' => 'Pembuatan aplikasi pencatatan inventaris dan kondisi barang.',
                'status' => 'diajukan',
                'prioritas' => null,
                'pemohon' => $dinas,
                'developer' => null,
            ],
            [
                'judul' => 'Pengembangan fitur arsip digital',
                'jenis' => 'pengembangan_fitur',
                'deskripsi' => 'Penambahan fitur pengelompokan arsip berdasarkan kategori.',
                'status' => 'diajukan',
                'prioritas' => null,
                'pemohon' => $dinas,
                'developer' => null,
            ],
            [
                'judul' => 'Perbaikan bug formulir pelayanan',
                'jenis' => 'perbaikan_bug',
                'deskripsi' => 'Memperbaiki kendala penyimpanan formulir pelayanan.',
                'status' => 'diajukan',
                'prioritas' => null,
                'pemohon' => $kecamatan,
                'developer' => null,
            ],
            [
                'judul' => 'Aplikasi antrean layanan kecamatan',
                'jenis' => 'aplikasi_baru',
                'deskripsi' => 'Pembuatan sistem antrean pelayanan administrasi kecamatan.',
                'status' => 'diverifikasi',
                'prioritas' => null,
                'pemohon' => $kecamatan,
                'developer' => null,
            ],
            [
                'judul' => 'Pengembangan fitur laporan bulanan',
                'jenis' => 'pengembangan_fitur',
                'deskripsi' => 'Penambahan fitur rekapitulasi laporan kegiatan bulanan.',
                'status' => 'diverifikasi',
                'prioritas' => null,
                'pemohon' => $dinas,
                'developer' => null,
            ],
            [
                'judul' => 'Perbaikan pencarian dokumen',
                'jenis' => 'perbaikan_bug',
                'deskripsi' => 'Memperbaiki hasil pencarian dokumen yang tidak sesuai.',
                'status' => 'diverifikasi',
                'prioritas' => null,
                'pemohon' => $kecamatan,
                'developer' => null,
            ],
            [
                'judul' => 'Aplikasi pengaduan masyarakat',
                'jenis' => 'aplikasi_baru',
                'deskripsi' => 'Pembuatan aplikasi pencatatan dan pemantauan pengaduan.',
                'status' => 'disetujui',
                'prioritas' => 'tinggi',
                'pemohon' => $kecamatan,
                'developer' => $dev1,
            ],
            [
                'judul' => 'Pengembangan fitur disposisi surat',
                'jenis' => 'pengembangan_fitur',
                'deskripsi' => 'Penambahan fitur disposisi surat secara elektronik.',
                'status' => 'disetujui',
                'prioritas' => 'sedang',
                'pemohon' => $dinas,
                'developer' => $dev2,
            ],
            [
                'judul' => 'Perbaikan tampilan dashboard',
                'jenis' => 'perbaikan_bug',
                'deskripsi' => 'Memperbaiki tampilan dashboard pada perangkat mobile.',
                'status' => 'disetujui',
                'prioritas' => 'rendah',
                'pemohon' => $dinas,
                'developer' => $dev1,
            ],
            [
                'judul' => 'Aplikasi pelayanan administrasi',
                'jenis' => 'aplikasi_baru',
                'deskripsi' => 'Digitalisasi proses pengajuan pelayanan administrasi.',
                'status' => 'dikerjakan',
                'prioritas' => 'tinggi',
                'pemohon' => $kecamatan,
                'developer' => $dev2,
            ],
            [
                'judul' => 'Pengembangan fitur notifikasi',
                'jenis' => 'pengembangan_fitur',
                'deskripsi' => 'Penambahan notifikasi perubahan status pelayanan.',
                'status' => 'dikerjakan',
                'prioritas' => 'sedang',
                'pemohon' => $dinas,
                'developer' => $dev1,
            ],
            [
                'judul' => 'Aplikasi buku tamu digital',
                'jenis' => 'aplikasi_baru',
                'deskripsi' => 'Pembuatan aplikasi pencatatan kunjungan tamu.',
                'status' => 'selesai',
                'prioritas' => 'rendah',
                'pemohon' => $kecamatan,
                'developer' => $dev2,
            ],
            [
                'judul' => 'Perbaikan bug autentikasi',
                'jenis' => 'perbaikan_bug',
                'deskripsi' => 'Memperbaiki kendala login pada aplikasi internal.',
                'status' => 'selesai',
                'prioritas' => 'tinggi',
                'pemohon' => $dinas,
                'developer' => $dev1,
            ],
            [
                'judul' => 'Aplikasi pendataan kegiatan',
                'jenis' => 'aplikasi_baru',
                'deskripsi' => 'Pembuatan aplikasi pencatatan kegiatan perangkat daerah.',
                'status' => 'ditolak',
                'prioritas' => null,
                'pemohon' => $dinas,
                'developer' => null,
            ],
            [
                'judul' => 'Pengembangan fitur ekspor data',
                'jenis' => 'pengembangan_fitur',
                'deskripsi' => 'Penambahan fitur ekspor data pelayanan ke Excel.',
                'status' => 'ditolak',
                'prioritas' => null,
                'pemohon' => $kecamatan,
                'developer' => null,
            ],
        ];

        foreach ($data as $index => $item) {
            $nomor = sprintf('REQ-2026-%04d', $index + 1);

            $tanggalDiajukan = now()
                ->subDays(15 - $index);

            Permintaan::updateOrCreate(
                ['nomor' => $nomor],
                [
                    'judul' => $item['judul'],
                    'jenis' => $item['jenis'],
                    'deskripsi' => $item['deskripsi'],
                    'target_tanggal' => now()
                        ->addDays(14 + $index)
                        ->toDateString(),
                    'prioritas' => $item['prioritas'],
                    'status' => $item['status'],
                    'perangkat_daerah_id' =>
                        $item['pemohon']->perangkat_daerah_id,
                    'pemohon_id' => $item['pemohon']->id,
                    'developer_id' => $item['developer']?->id,
                    'created_at' => $tanggalDiajukan,
                    'updated_at' => now(),
                ]
            );
        }
    }
}
