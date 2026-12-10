<?php

namespace App\Policies;

use App\Models\Permintaan;
use App\Models\User;

class PermintaanPolicy
{
    // Hak akses melihat daftar permintaan
    public function viewAny(User $user): bool
    {
        return $user->isAdmin()
            || $user->isDeveloper()
            || (
                $user->isOperator()
                && $user->perangkat_daerah_id !== null
            );
    }

    // Hak akses melihat detail permintaan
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

    // Hak akses membuat permintaan
    public function create(User $user): bool
    {
        return $user->isOperator()
            && $user->perangkat_daerah_id !== null;
    }

    // Hak akses mengubah permintaan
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

    // Hak akses menghapus permintaan
    public function delete(
        User $user,
        Permintaan $permintaan
    ): bool {

        return $this->update($user, $permintaan);
    }
}
