<?php

namespace App\Services;

use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Validation\ValidationException;

class PermintaanWorkflowService
{
    /**
     * Daftar transisi status yang diperbolehkan.
     */
    public const TRANSISI = [
        'diajukan' => ['diverifikasi', 'ditolak'],
        'diverifikasi' => ['disetujui'],
        'disetujui' => ['dikerjakan'],
        'dikerjakan' => ['selesai'],
        'selesai' => [],
        'ditolak' => [],
    ];

    /**
     * Memeriksa kewenangan pengguna.
     */
    public function dapatMengubahStatus(
        User $user,
        Permintaan $permintaan,
        string $statusBaru
    ): bool {
        if ($user->isAdmin()) {
            return in_array(
                $statusBaru,
                ['diverifikasi', 'ditolak', 'disetujui'],
                true
            );
        }

        if ($user->isDeveloper()) {
            return $permintaan->developer_id === $user->id
                && in_array(
                    $statusBaru,
                    ['dikerjakan', 'selesai'],
                    true
                );
        }

        return false;
    }

    /**
     * Mendapatkan pilihan status berdasarkan
     * status saat ini dan kewenangan pengguna.
     */
    public function statusTersedia(
        User $user,
        Permintaan $permintaan
    ): array {
        $transisi = self::TRANSISI[$permintaan->status] ?? [];

        return array_values(array_filter(
            $transisi,
            fn ($status) => $this->dapatMengubahStatus(
                $user,
                $permintaan,
                $status
            )
        ));
    }

    /**
     * Memproses perubahan status permintaan.
     */
    public function ubahStatus(
        Permintaan $permintaan,
        User $user,
        string $statusBaru,
        array $data = []
    ): Permintaan {
        return DB::transaction(function () use (
            $permintaan,
            $user,
            $statusBaru,
            $data
        ) {
            // Mengunci data selama transaksi.
            $permintaan = Permintaan::query()
                ->lockForUpdate()
                ->findOrFail($permintaan->id);

            $statusLama = $permintaan->status;

            // Memastikan pengguna memiliki kewenangan.
            if (!$this->dapatMengubahStatus(
                $user,
                $permintaan,
                $statusBaru
            )) {
                throw new AuthorizationException(
                    'Anda tidak memiliki hak untuk mengubah status ini.'
                );
            }

            // Memastikan urutan perubahan status valid.
            $transisi = self::TRANSISI[$statusLama] ?? [];

            if (!in_array($statusBaru, $transisi, true)) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status tidak sesuai alur workflow.',
                ]);
            }

            $catatan = $data['catatan'] ?? null;

            if ($catatan !== null && !is_string($catatan)) {
                throw ValidationException::withMessages([
                    'catatan' => 'Catatan harus berupa teks.',
                ]);
            }

            $catatan = trim($catatan ?? '');

            if (mb_strlen($catatan) > 5000) {
                throw ValidationException::withMessages([
                    'catatan' => 'Catatan maksimal 5000 karakter.',
                ]);
            }

            // Alasan penolakan wajib diisi.
            if ($statusBaru === 'ditolak' && $catatan === '') {
                throw ValidationException::withMessages([
                    'catatan' => 'Alasan penolakan wajib diisi.',
                ]);
            }

            // Catatan penyelesaian wajib diisi.
            if ($statusBaru === 'selesai' && $catatan === '') {
                throw ValidationException::withMessages([
                    'catatan' => 'Catatan penyelesaian wajib diisi.',
                ]);
            }

            $perubahan = [
                'status' => $statusBaru,
            ];

            // Persetujuan wajib memiliki prioritas dan developer.
            if ($statusBaru === 'disetujui') {
                $prioritas = $data['prioritas'] ?? null;

                if (!in_array(
                    $prioritas,
                    ['rendah', 'sedang', 'tinggi'],
                    true
                )) {
                    throw ValidationException::withMessages([
                        'prioritas' => 'Prioritas wajib dipilih dengan benar.',
                    ]);
                }

                $developerId = filter_var(
                    $data['developer_id'] ?? null,
                    FILTER_VALIDATE_INT,
                    ['options' => ['min_range' => 1]]
                );

                if ($developerId === false) {
                    throw ValidationException::withMessages([
                        'developer_id' => 'Developer wajib dipilih.',
                    ]);
                }

                $developer = User::query()
                    ->where('id', $developerId)
                    ->where('peran', 'developer')
                    ->lockForUpdate()
                    ->first();

                if (!$developer) {
                    throw ValidationException::withMessages([
                        'developer_id' => 'Developer yang dipilih tidak valid.',
                    ]);
                }

                $perubahan['prioritas'] = $prioritas;
                $perubahan['developer_id'] = $developer->id;
            }

            // Catatan otomatis jika tidak diisi.
            if ($catatan === '') {
                $catatan = match ($statusBaru) {
                    'diverifikasi' =>
                        'Permintaan telah diverifikasi oleh admin.',

                    'disetujui' =>
                        'Permintaan disetujui dan developer telah ditugaskan.',

                    'dikerjakan' =>
                        'Developer mulai mengerjakan permintaan.',

                    default =>
                        'Status permintaan telah diperbarui.',
                };
            }

            // Memperbarui status permintaan.
            $permintaan->update($perubahan);

            // Mencatat riwayat perubahan status.
            $permintaan->riwayatStatus()->create([
                'status_dari' => $statusLama,
                'status_ke' => $statusBaru,
                'user_id' => $user->id,
                'catatan' => $catatan,
                'waktu' => now(),
            ]);

            return $permintaan->refresh();
        });
    }


    /**
     * Menambahkan catatan progres tanpa mengubah status.
     */
    public function tambahCatatan(
        Permintaan $permintaan,
        User $user,
        string $catatan
    ): Permintaan {
        return DB::transaction(function () use (
            $permintaan,
            $user,
            $catatan
        ) {
            $permintaan = Permintaan::query()
                ->lockForUpdate()
                ->findOrFail($permintaan->id);

            // Memastikan developer memiliki hak akses.
            if (!$user->can('tambahCatatan', $permintaan)) {
                throw new AuthorizationException(
                    'Anda tidak memiliki hak menambahkan catatan progres.'
                );
            }

            $catatan = trim($catatan);

            if ($catatan === '') {
                throw ValidationException::withMessages([
                    'catatan' => 'Catatan progres wajib diisi.',
                ]);
            }

            if (mb_strlen($catatan) > 5000) {
                throw ValidationException::withMessages([
                    'catatan' => 'Catatan progres maksimal 5000 karakter.',
                ]);
            }

            // Menyimpan catatan tanpa mengubah status.
            $permintaan->riwayatStatus()->create([
                'status_dari' => $permintaan->status,
                'status_ke' => $permintaan->status,
                'user_id' => $user->id,
                'catatan' => $catatan,
                'waktu' => now(),
            ]);

            // Memperbarui waktu aktivitas terakhir.
            $permintaan->touch();

            return $permintaan->refresh();
        });
    }
}
