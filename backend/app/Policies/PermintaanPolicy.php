<?php

namespace App\Policies;

use App\Models\Permintaan;
use App\Models\User;
use App\Services\PermintaanWorkflowService;

class PermintaanPolicy
{
    /**
     * Hak akses daftar permintaan.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin()
            || $user->isDeveloper()
            || (
                $user->isOperator()
                && $user->perangkat_daerah_id !== null
            );
    }

    /**
     * Hak akses detail permintaan.
     */
    public function view(
        User $user,
        Permintaan $permintaan
    ): bool {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isDeveloper()) {
            return $permintaan->developer_id === $user->id;
        }

        if ($user->isOperator()) {
            return $user->perangkat_daerah_id !== null
                && $permintaan->perangkat_daerah_id
                    === $user->perangkat_daerah_id;
        }

        return false;
    }

    /**
     * Hak akses tambah permintaan.
     */
    public function create(User $user): bool
    {
        return $user->isOperator()
            && $user->perangkat_daerah_id !== null;
    }

    /**
     * Hak akses edit permintaan.
     */
    public function update(
        User $user,
        Permintaan $permintaan
    ): bool {
        return $user->isOperator()
            && $user->perangkat_daerah_id !== null
            && $permintaan->perangkat_daerah_id
                === $user->perangkat_daerah_id
            && $permintaan->pemohon_id === $user->id
            && $permintaan->status === 'diajukan';
    }

    /**
     * Hak akses hapus permintaan.
     */
    public function delete(
        User $user,
        Permintaan $permintaan
    ): bool {
        return $this->update($user, $permintaan);
    }

    /**
     * Hak akses tindakan workflow.
     */
    public function workflow(
        User $user,
        Permintaan $permintaan
    ): bool {
        if (!$this->view($user, $permintaan)) {
            return false;
        }

        return !empty(
            app(PermintaanWorkflowService::class)
                ->statusTersedia($user, $permintaan)
        );
    }

    /**
     * Hak akses perubahan ke status tertentu.
     */
    public function ubahStatus(
        User $user,
        Permintaan $permintaan,
        string $statusBaru
    ): bool {
        if (!$this->view($user, $permintaan)) {
            return false;
        }

        return in_array(
            $statusBaru,
            app(PermintaanWorkflowService::class)
                ->statusTersedia($user, $permintaan),
            true
        );
    }

    /**
     * Hak akses penambahan catatan progres.
     */
    public function tambahCatatan(
        User $user,
        Permintaan $permintaan
    ): bool {
        return $user->isDeveloper()
            && $permintaan->developer_id === $user->id
            && $permintaan->status === 'dikerjakan';
    }
}
