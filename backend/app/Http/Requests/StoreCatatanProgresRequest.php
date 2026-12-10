<?php

namespace App\Http\Requests;

use App\Models\Permintaan;
use Illuminate\Foundation\Http\FormRequest;

class StoreCatatanProgresRequest extends FormRequest
{
    /**
     * Memeriksa kewenangan developer.
     */
    public function authorize(): bool
    {
        $permintaan = $this->route('permintaan');

        return $permintaan instanceof Permintaan
            && (
                $this->user()?->can(
                    'tambahCatatan',
                    $permintaan
                ) ?? false
            );
    }

    /**
     * Membersihkan catatan sebelum validasi.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('catatan'))) {
            $this->merge([
                'catatan' => trim($this->input('catatan')),
            ]);
        }
    }

    /**
     * Aturan validasi catatan progres.
     */
    public function rules(): array
    {
        return [
            'catatan' => [
                'required',
                'string',
                'max:5000',
            ],

            'status' => ['prohibited'],
            'status_dari' => ['prohibited'],
            'status_ke' => ['prohibited'],
            'prioritas' => ['prohibited'],
            'developer_id' => ['prohibited'],
            'pemohon_id' => ['prohibited'],
            'perangkat_daerah_id' => ['prohibited'],
            'permintaan_id' => ['prohibited'],
            'user_id' => ['prohibited'],
            'waktu' => ['prohibited'],
        ];
    }

    /**
     * Pesan kesalahan validasi.
     */
    public function messages(): array
    {
        return [
            'catatan.required' =>
                'Catatan progres wajib diisi.',

            'catatan.string' =>
                'Catatan progres harus berupa teks.',

            'catatan.max' =>
                'Catatan progres maksimal 5000 karakter.',

            '*.prohibited' =>
                'Field :attribute tidak boleh dikirim melalui catatan progres.',
        ];
    }
}
