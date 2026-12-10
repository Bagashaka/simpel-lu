<?php

namespace App\Http\Requests;

use App\Models\Permintaan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePermintaanRequest extends FormRequest
{
    // Memeriksa hak akses membuat permintaan
    public function authorize(): bool
    {
        return $this->user()?->can(
            'create',
            Permintaan::class
        ) ?? false;
    }

    // Aturan validasi data permintaan
    public function rules(): array
    {
        return [
            'judul' => [
                'required',
                'string',
                'max:200',
            ],

            'jenis' => [
                'required',
                Rule::in([
                    'aplikasi_baru',
                    'pengembangan_fitur',
                    'perbaikan_bug',
                ]),
            ],

            'deskripsi' => [
                'required',
                'string',
                'max:10000',
            ],

            'target_tanggal' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:today',
            ],

            // Field yang tidak boleh ditentukan operator
            'nomor' => ['prohibited'],
            'status' => ['prohibited'],
            'prioritas' => ['prohibited'],
            'pemohon_id' => ['prohibited'],
            'perangkat_daerah_id' => ['prohibited'],
            'developer_id' => ['prohibited'],
        ];
    }

    // Pesan validasi dalam bahasa Indonesia
    public function messages(): array
    {
        return [
            'judul.required' =>
                'Judul permintaan wajib diisi.',

            'judul.string' =>
                'Judul permintaan harus berupa teks.',

            'judul.max' =>
                'Judul maksimal 200 karakter.',

            'jenis.required' =>
                'Jenis permintaan wajib dipilih.',

            'jenis.in' =>
                'Jenis permintaan tidak valid.',

            'deskripsi.required' =>
                'Deskripsi permintaan wajib diisi.',

            'deskripsi.string' =>
                'Deskripsi harus berupa teks.',

            'deskripsi.max' =>
                'Deskripsi maksimal 10.000 karakter.',

            'target_tanggal.required' =>
                'Target tanggal wajib diisi.',

            'target_tanggal.date_format' =>
                'Format target tanggal tidak valid.',

            'target_tanggal.after_or_equal' =>
                'Target tanggal tidak boleh sebelum hari ini.',

            'prohibited' =>
                'Field :attribute tidak boleh ditentukan sendiri.',
        ];
    }

    // Nama field pada pesan validasi
    public function attributes(): array
    {
        return [
            'judul' => 'judul permintaan',
            'jenis' => 'jenis permintaan',
            'deskripsi' => 'deskripsi permintaan',
            'target_tanggal' => 'target tanggal',
            'nomor' => 'nomor permintaan',
            'status' => 'status permintaan',
            'prioritas' => 'prioritas',
            'pemohon_id' => 'pemohon',
            'perangkat_daerah_id' => 'perangkat daerah',
            'developer_id' => 'developer',
        ];
    }
}
