<?php

namespace App\Http\Requests;

use App\Models\Permintaan;

class UpdatePermintaanRequest extends StorePermintaanRequest
{
    // Memeriksa hak akses mengubah permintaan
    public function authorize(): bool
    {
        $permintaan = $this->route('permintaan');

        return $permintaan instanceof Permintaan
            && (
                $this->user()?->can(
                    'update',
                    $permintaan
                ) ?? false
            );
    }

    // Aturan validasi perubahan permintaan
    public function rules(): array
    {
        $rules = parent::rules();

        $permintaan = $this->route('permintaan');

        // Target lama boleh dipertahankan meskipun
        // tanggal tersebut sudah terlewati.
        if (
            $permintaan instanceof Permintaan
            && $this->input('target_tanggal')
                === $permintaan->target_tanggal?->format('Y-m-d')
        ) {
            $rules['target_tanggal'] = [
                'required',
                'date_format:Y-m-d',
            ];
        }

        return $rules;
    }
}
