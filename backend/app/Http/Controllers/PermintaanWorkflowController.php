<?php

namespace App\Http\Controllers;

use App\Models\Permintaan;
use App\Http\Requests\UpdateStatusPermintaanRequest;
use App\Http\Requests\StoreCatatanProgresRequest;
use App\Services\PermintaanWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class PermintaanWorkflowController extends Controller
{
    /**
     * Service untuk mengelola workflow permintaan.
     */
    public function __construct(
        private readonly PermintaanWorkflowService $workflowService
    ) {
    }

    /**
     * Memproses perubahan status permintaan.
     */
    public function updateStatus(
        UpdateStatusPermintaanRequest $request,
        Permintaan $permintaan
    ): RedirectResponse {
        $data = $request->validated();

        // Memeriksa kewenangan terhadap status tujuan.
        Gate::authorize('ubahStatus', [
            $permintaan,
            $data['status'],
        ]);

        // Memproses perubahan melalui service.
        $permintaan = $this->workflowService->ubahStatus(
            $permintaan,
            $request->user(),
            $data['status'],
            [
                'prioritas' => $data['prioritas'] ?? null,
                'developer_id' => $data['developer_id'] ?? null,
                'catatan' => $data['catatan'] ?? null,
            ]
        );

        $pesan = match ($permintaan->status) {
            'diverifikasi' =>
                'Permintaan berhasil diverifikasi.',

            'ditolak' =>
                'Permintaan berhasil ditolak.',

            'disetujui' =>
                'Permintaan berhasil disetujui dan developer telah ditugaskan.',

            'dikerjakan' =>
                'Pengerjaan permintaan berhasil dimulai.',

            'selesai' =>
                'Permintaan berhasil diselesaikan.',

            default =>
                'Status permintaan berhasil diperbarui.',
        };

        return redirect()
            ->route('permintaan.show', $permintaan)
            ->with('success', $pesan);
    }

    /**
     * Menyimpan catatan progres developer.
     */
    public function storeCatatan(
        StoreCatatanProgresRequest $request,
        Permintaan $permintaan
    ): RedirectResponse {
        Gate::authorize('tambahCatatan', $permintaan);

        $data = $request->validated();

        $permintaan = $this->workflowService->tambahCatatan(
            $permintaan,
            $request->user(),
            $data['catatan']
        );

        return redirect()
            ->route('permintaan.show', $permintaan)
            ->with(
                'success',
                'Catatan progres berhasil ditambahkan.'
            );
    }
}
