<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Permintaan;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PermintaanController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', Permintaan::class);

        $validated = $request->validate([
            'status' => [
                'nullable',
                'in:diajukan,diverifikasi,disetujui,dikerjakan,selesai,ditolak',
            ],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ], [
            'status.in' => 'Status permintaan tidak valid.',
            'page.integer' => 'Halaman harus berupa bilangan bulat.',
            'page.min' => 'Halaman minimal 1.',
            'per_page.integer' => 'Jumlah data harus berupa bilangan bulat.',
            'per_page.min' => 'Jumlah data minimal 1.',
            'per_page.max' => 'Jumlah data maksimal 100.',
        ]);

        $query = Permintaan::query()
            ->visibleTo($request->user())
            ->with('perangkatDaerah');

        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        $permintaan = $query
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(
                (int) ($validated['per_page'] ?? 10),
                ['*'],
                'page',
                (int) ($validated['page'] ?? 1)
            );

        $data = $permintaan->getCollection()
            ->map(fn (Permintaan $item) => $this->formatPermintaan($item))
            ->values();

        return $this->successResponse(
            $data,
            'Data permintaan berhasil diambil',
            200,
            [
                'page' => $permintaan->currentPage(),
                'per_page' => $permintaan->perPage(),
                'total' => $permintaan->total(),
            ]
        );
    }


    public function show(Request $request, int $id): JsonResponse
    {
        $permintaan = Permintaan::findOrFail($id);

        Gate::authorize('view', $permintaan);

        $permintaan->load([
            'perangkatDaerah',
            'pemohon',
            'developer',
            'riwayatStatus.user',
        ]);

        $data = array_merge(
            $this->formatPermintaan($permintaan),
            [
                'deskripsi' => $permintaan->deskripsi,
                'pemohon' => $permintaan->pemohon?->name,
                'developer' => $permintaan->developer?->name,

                'created_at' => $permintaan->created_at
                    ?->timezone('Asia/Jakarta')
                    ->toIso8601String(),

                'riwayat_status' => $permintaan->riwayatStatus
                    ->map(function ($riwayat) {
                        return [
                            'id' => $riwayat->id,
                            'status_dari' => $riwayat->status_dari,
                            'status_ke' => $riwayat->status_ke,
                            'user' => $riwayat->user?->name,
                            'catatan' => $riwayat->catatan,
                            'waktu' => $riwayat->waktu
                                ?->timezone('Asia/Jakarta')
                                ->toIso8601String(),
                        ];
                    })
                    ->values(),
            ]
        );

        return $this->successResponse(
            $data,
            'Detail permintaan berhasil diambil'
        );
    }

    
    private function formatPermintaan(Permintaan $permintaan): array
    {
        return [
            'id' => $permintaan->id,
            'nomor' => $permintaan->nomor,
            'judul' => $permintaan->judul,
            'jenis' => $permintaan->jenis,
            'status' => $permintaan->status,
            'prioritas' => $permintaan->prioritas,
            'perangkat_daerah' => $permintaan->perangkatDaerah?->nama,
            'target_tanggal' => $permintaan->target_tanggal?->format('Y-m-d'),
            'updated_at' => $permintaan->updated_at
                ?->timezone('Asia/Jakarta')
                ->toIso8601String(),
        ];
    }
}
