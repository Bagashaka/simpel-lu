<?php

namespace App\Http\Controllers;

use App\Models\Permintaan;
use App\Models\PerangkatDaerah;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Permintaan::query();

        // Pembatasan data berdasarkan peran
        if ($user->isAdmin()) {

            // Admin dapat melihat seluruh permintaan.

        } elseif ($user->isDeveloper()) {

            $query->where('developer_id', $user->id);

        } elseif ($user->isOperator()) {

            abort_if(
                $user->perangkat_daerah_id === null,
                403,
                'Perangkat daerah belum ditentukan.'
            );

            $query->where(
                'perangkat_daerah_id',
                $user->perangkat_daerah_id
            );

        } else {

            abort(403, 'Anda tidak memiliki hak akses.');

        }

        // Total permintaan
        $totalPermintaan = (clone $query)->count();

        // Daftar status permintaan
        $daftarStatus = [
            'diajukan',
            'diverifikasi',
            'disetujui',
            'dikerjakan',
            'selesai',
            'ditolak',
        ];

        // Statistik berdasarkan status
        $statistikStatus = [];

        foreach ($daftarStatus as $status) {
            $statistikStatus[$status] = (clone $query)
                ->where('status', $status)
                ->count();
        }

        // Statistik khusus admin
        $statistikPrioritas = [];
        $statistikPerangkatDaerah = collect();

        if ($user->isAdmin()) {

            $daftarPrioritas = [
                'rendah',
                'sedang',
                'tinggi',
            ];

            foreach ($daftarPrioritas as $prioritas) {
                $statistikPrioritas[$prioritas] = (clone $query)
                    ->where('prioritas', $prioritas)
                    ->count();
            }

            $statistikPrioritas['belum_ditentukan'] = (clone $query)
                ->whereNull('prioritas')
                ->count();

            $statistikPerangkatDaerah = PerangkatDaerah::withCount(
                'permintaan'
            )
                ->orderByDesc('permintaan_count')
                ->orderBy('nama')
                ->get();
        }

        // Lima permintaan terbaru sesuai hak akses
        $permintaanTerbaru = (clone $query)
            ->with([
                'perangkatDaerah',
                'pemohon',
                'developer',
            ])
            ->latest('created_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        // Mengirim data ke halaman dashboard
        return view('dashboard', compact(
            'totalPermintaan',
            'statistikStatus',
            'statistikPrioritas',
            'statistikPerangkatDaerah',
            'permintaanTerbaru'
        ));
    }
}
