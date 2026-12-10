<?php

namespace App\Http\Controllers;

use App\Models\PerangkatDaerah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class PerangkatDaerahController extends Controller
{
    public function __construct()
    {
        // Keamanan tambahan selain middleware route.
        abort_unless(auth()->user()?->isAdmin(), 403);
    }

    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
        ]);

        $search = $request->input('search');

        $perangkatDaerah = PerangkatDaerah::query()
            ->withCount(['users', 'permintaan'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                        ->orWhere('kode', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('perangkat-daerah.index', compact(
            'perangkatDaerah'
        ));
    }

    public function create()
    {
        return view('perangkat-daerah.create');
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        PerangkatDaerah::create($data);

        return redirect()
            ->route('perangkat-daerah.index')
            ->with('success', 'Perangkat daerah berhasil ditambahkan.');
    }

    public function edit(PerangkatDaerah $perangkatDaerah)
    {
        return view('perangkat-daerah.edit', compact(
            'perangkatDaerah'
        ));
    }

    public function update(
        Request $request,
        PerangkatDaerah $perangkatDaerah
    ) {
        $data = $this->validasi($request, $perangkatDaerah);

        $perangkatDaerah->update($data);

        return redirect()
            ->route('perangkat-daerah.index')
            ->with('success', 'Perangkat daerah berhasil diperbarui.');
    }

    public function destroy(PerangkatDaerah $perangkatDaerah)
    {
        try {
            $berhasil = DB::transaction(function () use ($perangkatDaerah) {
                $data = PerangkatDaerah::query()
                    ->lockForUpdate()
                    ->findOrFail($perangkatDaerah->id);

                if (
                    $data->users()->exists()
                    || $data->permintaan()->exists()
                ) {
                    return false;
                }

                return $data->delete();
            });
        } catch (QueryException $e) {
            if (($e->errorInfo[1] ?? null) !== 1451) {
                throw $e;
            }

            $berhasil = false;
        }

        if (!$berhasil) {
            return back()->with(
                'error',
                'Perangkat daerah tidak dapat dihapus karena masih digunakan.'
            );
        }

        return redirect()
            ->route('perangkat-daerah.index')
            ->with('success', 'Perangkat daerah berhasil dihapus.');
    }

    private function validasi(
        Request $request,
        ?PerangkatDaerah $perangkatDaerah = null
    ): array {
        $request->merge([
            'kode' => is_string($request->kode)
                ? strtoupper(trim($request->kode))
                : $request->kode,
        ]);

        return $request->validate([
            'nama' => [
                'required',
                'string',
                'max:150',
            ],
            'kode' => [
                'required',
                'string',
                'max:30',
                'regex:/^[A-Z0-9_-]+$/',
                Rule::unique('perangkat_daerah', 'kode')
                    ->ignore($perangkatDaerah?->id),
            ],
            'jenis' => [
                'required',
                Rule::in(['dinas', 'badan', 'kecamatan']),
            ],
        ], [
            'nama.required' => 'Nama perangkat daerah wajib diisi.',
            'nama.max' => 'Nama maksimal 150 karakter.',
            'kode.required' => 'Kode wajib diisi.',
            'kode.max' => 'Kode maksimal 30 karakter.',
            'kode.unique' => 'Kode perangkat daerah sudah digunakan.',
            'kode.regex' => 'Kode hanya boleh berisi huruf, angka, garis bawah dan tanda hubung.',
            'jenis.required' => 'Jenis perangkat daerah wajib dipilih.',
            'jenis.in' => 'Jenis perangkat daerah tidak valid.',
        ]);
    }
}
