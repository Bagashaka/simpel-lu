<?php

namespace App\Http\Requests;

use App\Models\Permintaan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStatusPermintaanRequest extends FormRequest
{
    /**
     * Memeriksa hak akses pengguna.
     */
    public function authorize(): bool
    {
        $permintaan = $this->route('permintaan');

        return $permintaan instanceof Permintaan
            && (
                $this->user()?->can(
                    'workflow',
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
     * Aturan validasi perubahan status.
     */
    public function rules(): array
    {
        return [
            'status' => [
                'required',
                'string',
                Rule::in([
                    'diverifikasi',
                    'ditolak',
                    'disetujui',
                    'dikerjakan',
                    'selesai',
                ]),
            ],

            'prioritas' => [
                'nullable',
                'required_if:status,disetujui',
                'prohibited_unless:status,disetujui',
                Rule::in([
                    'rendah',
                    'sedang',
                    'tinggi',
                ]),
            ],

            'developer_id' => [
                'nullable',
                'required_if:status,disetujui',
                'prohibited_unless:status,disetujui',
                'integer',
                Rule::exists('users', 'id')
                    ->where('peran', 'developer'),
            ],

            'catatan' => [
                'nullable',
                'required_if:status,ditolak,selesai',
                'string',
                'max:5000',
            ],

            'nomor' => ['prohibited'],
            'judul' => ['prohibited'],
            'jenis' => ['prohibited'],
            'deskripsi' => ['prohibited'],
            'target_tanggal' => ['prohibited'],
            'pemohon_id' => ['prohibited'],
            'perangkat_daerah_id' => ['prohibited'],
            'user_id' => ['prohibited'],
            'status_dari' => ['prohibited'],
            'waktu' => ['prohibited'],
        ];
    }

    /**
     * Pesan kesalahan validasi.
     */
    public function messages(): array
    {
        return [
            'status.required' =>
                'Status tujuan wajib dipilih.',

            'status.string' =>
                'Status harus berupa teks.',

            'status.in' =>
                'Status tujuan tidak valid.',

            'prioritas.required_if' =>
                'Prioritas wajib dipilih saat persetujuan.',

            'prioritas.prohibited_unless' =>
                'Prioritas hanya dapat ditentukan saat persetujuan.',

            'prioritas.in' =>
                'Prioritas yang dipilih tidak valid.',

            'developer_id.required_if' =>
                'Developer wajib dipilih saat persetujuan.',

            'developer_id.prohibited_unless' =>
                'Developer hanya dapat ditugaskan saat persetujuan.',

            'developer_id.integer' =>
                'Developer yang dipilih tidak valid.',

            'developer_id.exists' =>
                'Pengguna yang dipilih bukan developer yang valid.',

            'catatan.required_if' =>
                'Alasan penolakan atau catatan penyelesaian wajib diisi.',

            'catatan.string' =>
                'Catatan harus berupa teks.',

            'catatan.max' =>
                'Catatan maksimal 5000 karakter.',

            '*.prohibited' =>
                'Field :attribute tidak boleh diubah melalui workflow.',
        ];
    }

    /**
     * Nama field dalam bahasa Indonesia.
     */
    public function attributes(): array
    {
        return [
            'status' => 'status tujuan',
            'prioritas' => 'prioritas',
            'developer_id' => 'developer',
            'catatan' => 'catatan',
            'pemohon_id' => 'pemohon',
            'perangkat_daerah_id' => 'perangkat daerah',
            'user_id' => 'pengguna',
            'status_dari' => 'status sebelumnya',
            'target_tanggal' => 'target tanggal',
        ];
    }
}
