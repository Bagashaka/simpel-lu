<?php

namespace App\Http\Controllers;

use App\Models\Permintaan;
use App\Http\Requests\StorePermintaanRequest;
use App\Http\Requests\UpdatePermintaanRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use App\Models\User;

class PermintaanController extends Controller
{
    // Menampilkan daftar permintaan
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Permintaan::class);

        $user = $request->user();

        // Daftar status yang diperbolehkan
        $daftarStatus = [
            'diajukan',
            'diverifikasi',
            'disetujui',
            'dikerjakan',
            'selesai',
            'ditolak',
        ];

        // Validasi parameter pencarian dan filter
        $filters = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:200',
            ],

            'status' => [
                'nullable',
                Rule::in($daftarStatus),
            ],

            'sort' => [
                'nullable',
                Rule::in([
                    'nomor',
                    'judul',
                    'status',
                    'target_tanggal',
                    'created_at',
                    'updated_at',
                ]),
            ],

            'direction' => [
                'nullable',
                Rule::in(['asc', 'desc']),
            ],

            'per_page' => [
                'nullable',
                'integer',
                Rule::in([5, 10, 15, 25, 50]),
            ],

            'page' => [
                'nullable',
                'integer',
                'min:1',
            ],
        ]);

        // Mengambil parameter atau nilai default
        $search = trim($filters['search'] ?? '');
        $status = $filters['status'] ?? '';
        $sort = $filters['sort'] ?? 'created_at';
        $direction = $filters['direction'] ?? 'desc';
        $perPage = (int) ($filters['per_page'] ?? 10);

        // Pembatasan data berdasarkan hak akses
        $query = Permintaan::visibleTo($user)
            ->with([
                'perangkatDaerah',
                'pemohon',
                'developer',
            ]);

        // Pencarian nomor dan judul permintaan
        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery
                    ->where('nomor', 'like', '%' . $search . '%')
                    ->orWhere('judul', 'like', '%' . $search . '%');
            });
        }

        // Filter berdasarkan status
        if ($status !== '') {
            $query->where('status', $status);
        }

        // Pengurutan dan pembagian halaman
        $permintaan = $query
            ->orderBy($sort, $direction)
            ->orderBy('id', $direction)
            ->paginate($perPage)
            ->withQueryString();

        // Mengirim data ke tampilan
        return view('permintaan.index', compact(
            'permintaan',
            'daftarStatus',
            'search',
            'status',
            'sort',
            'direction',
            'perPage'
        ));
    }

    // Menampilkan formulir tambah permintaan
   
    public function create()
    {
        Gate::authorize('create', Permintaan::class);

        $daftarJenis = [
            'aplikasi_baru' => 'Aplikasi Baru',
            'pengembangan_fitur' => 'Pengembangan Fitur',
            'perbaikan_bug' => 'Perbaikan Bug',
        ];

        return view('permintaan.create', compact(
            'daftarJenis'
        ));
    }


    // Menyimpan permintaan baru
   
    public function store(StorePermintaanRequest $request)
    {
        Gate::authorize('create', Permintaan::class);

        $user = $request->user();

        $data = $request->validated();

        $permintaan = DB::transaction(function () use ($data, $user) {

            // Membuat permintaan dengan nomor sementara
            $permintaan = Permintaan::create([
                'nomor' => 'TMP-' . (string) Str::ulid(),
                'judul' => $data['judul'],
                'jenis' => $data['jenis'],
                'deskripsi' => $data['deskripsi'],
                'target_tanggal' => $data['target_tanggal'],
                'status' => 'diajukan',
                'prioritas' => null,
                'perangkat_daerah_id' => $user->perangkat_daerah_id,
                'pemohon_id' => $user->id,
                'developer_id' => null,
            ]);

            // Membuat nomor permintaan permanen
            $permintaan->update([
                'nomor' => sprintf(
                    'REQ-%s-%04d',
                    $permintaan->created_at->format('Y'),
                    $permintaan->id
                ),
            ]);

            // Membuat riwayat status awal
            $permintaan->riwayatStatus()->create([
                'status_dari' => null,
                'status_ke' => 'diajukan',
                'user_id' => $user->id,
                'catatan' => 'Permintaan baru diajukan oleh operator.',
                'waktu' => now(),
            ]);

            return $permintaan;
        });

        return redirect()
            ->route('permintaan.show', $permintaan)
            ->with(
                'success',
                'Permintaan ' . $permintaan->nomor .
                ' berhasil diajukan.'
            );
    }

    // Menampilkan detail permintaan
    
    
    public function show(Permintaan $permintaan)
    {
        Gate::authorize('view', $permintaan);

        $permintaan->load([
            'perangkatDaerah',
            'pemohon',
            'developer',
            'riwayatStatus.user',
            'lampiran',
        ]);

        $daftarDeveloper = collect();

        // Daftar developer hanya diperlukan saat persetujuan.
        if (
            auth()->user()->isAdmin()
            && $permintaan->status === 'diverifikasi'
        ) {
            $daftarDeveloper = User::query()
                ->where('peran', 'developer')
                ->orderBy('name')
                ->get(['id', 'name', 'username']);
        }

        return view('permintaan.show', compact(
            'permintaan',
            'daftarDeveloper'
        ));
    }



    // Menampilkan formulir edit permintaan
 
    public function edit(Permintaan $permintaan)
    {
        // Memeriksa hak akses mengedit permintaan
        Gate::authorize('update', $permintaan);

        $daftarJenis = [
            'aplikasi_baru' => 'Aplikasi Baru',
            'pengembangan_fitur' => 'Pengembangan Fitur',
            'perbaikan_bug' => 'Perbaikan Bug',
        ];

        return view('permintaan.edit', compact(
            'permintaan',
            'daftarJenis'
        ));
    }

    // Menyimpan perubahan permintaan
    public function update(
        UpdatePermintaanRequest $request,
        Permintaan $permintaan
    ) {
        // Memeriksa hak akses pengguna
        Gate::authorize('update', $permintaan);

        // Mengambil data yang sudah divalidasi
        $data = $request->validated();

        DB::transaction(function () use ($data, $permintaan) {

            // Mengunci data selama proses perubahan
            $dataPermintaan = Permintaan::query()
                ->lockForUpdate()
                ->findOrFail($permintaan->id);

            // Memeriksa kembali hak akses dan status terbaru
            Gate::authorize('update', $dataPermintaan);

            // Memperbarui field yang diperbolehkan
            $dataPermintaan->update([
                'judul' => $data['judul'],
                'jenis' => $data['jenis'],
                'deskripsi' => $data['deskripsi'],
                'target_tanggal' => $data['target_tanggal'],
            ]);
        });

        return redirect()
            ->route('permintaan.show', $permintaan)
            ->with(
                'success',
                'Permintaan ' . $permintaan->nomor .
                ' berhasil diperbarui.'
            );
    }


    // Menghapus permintaan
   

public function destroy(Permintaan $permintaan)
{
    Gate::authorize('delete', $permintaan);

    $paths = DB::transaction(function () use ($permintaan) {

        $permintaan = Permintaan::query()
            ->lockForUpdate()
            ->findOrFail($permintaan->id);

        Gate::authorize('delete', $permintaan);

        $paths = $permintaan->lampiran()
            ->pluck('path')
            ->all();

        $permintaan->delete();

        return $paths;
    });

    foreach ($paths as $path) {

        try {

            if (!Storage::disk('local')->delete($path)) {

                Log::warning(
                    'File lampiran gagal dihapus.',
                    ['path' => $path]
                );
            }

        } catch (\Throwable $e) {

            Log::error(
                'Terjadi kesalahan penghapusan lampiran.',
                [
                    'path' => $path,
                    'error' => $e->getMessage(),
                ]
            );
        }
    }

    return redirect()
        ->route('permintaan.index')
        ->with('success', 'Permintaan berhasil dihapus.');
}


}
