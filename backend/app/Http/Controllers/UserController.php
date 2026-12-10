<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PerangkatDaerah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'peran' => [
                'nullable',
                Rule::in(['admin', 'developer', 'operator']),
            ],
        ]);

        $search = $request->input('search');
        $peran = $request->input('peran');

        $users = User::query()
            ->with('perangkatDaerah')
            ->withCount([
                'permintaanDiajukan',
                'permintaanDitugaskan',
                'riwayatStatus',
            ])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($peran, fn ($query) =>
                $query->where('peran', $peran)
            )
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $daftarPerangkatDaerah = PerangkatDaerah::query()
            ->orderBy('nama')
            ->get();

        return view('users.create', compact(
            'daftarPerangkatDaerah'
        ));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $daftarPerangkatDaerah = PerangkatDaerah::query()
            ->orderBy('nama')
            ->get();

        return view('users.edit', compact(
            'user',
            'daftarPerangkatDaerah'
        ));
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validasi($request, $user);

        DB::transaction(function () use ($request, $user, $data) {
            $user = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            // Admin tidak boleh menurunkan perannya sendiri.
            if (
                $user->id === $request->user()->id
                && $data['peran'] !== 'admin'
            ) {
                throw ValidationException::withMessages([
                    'peran' => 'Anda tidak dapat mengubah peran akun sendiri.',
                ]);
            }

            // Lindungi konsistensi pengguna yang memiliki riwayat.
            $memilikiRelasi = $user->permintaanDiajukan()->exists()
                || $user->permintaanDitugaskan()->exists()
                || $user->riwayatStatus()->exists();

            if ($memilikiRelasi) {
                if ($user->peran !== $data['peran']) {
                    throw ValidationException::withMessages([
                        'peran' => 'Peran tidak dapat diubah karena pengguna memiliki riwayat aktivitas.',
                    ]);
                }

                if (
                    (int) $user->perangkat_daerah_id
                    !== (int) ($data['perangkat_daerah_id'] ?? null)
                ) {
                    throw ValidationException::withMessages([
                        'perangkat_daerah_id' => 'Perangkat daerah tidak dapat diubah karena pengguna memiliki riwayat aktivitas.',
                    ]);
                }
            }

            if (filled($data['password'] ?? null)) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }

            $user->update($data);
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with(
                'error',
                'Anda tidak dapat menghapus akun sendiri.'
            );
        }

        try {
            $berhasil = DB::transaction(function () use ($user) {
                $data = User::query()
                    ->lockForUpdate()
                    ->findOrFail($user->id);

                if (
                    $data->permintaanDiajukan()->exists()
                    || $data->permintaanDitugaskan()->exists()
                    || $data->riwayatStatus()->exists()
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
                'Pengguna tidak dapat dihapus karena memiliki riwayat aktivitas.'
            );
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }

    private function validasi(
        Request $request,
        ?User $user = null
    ): array {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
            ],
            'username' => [
                'required',
                'string',
                'max:50',
                'regex:/^[a-zA-Z0-9._-]+$/',
                Rule::unique('users', 'username')
                    ->ignore($user?->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($user?->id),
            ],
            'password' => [
                $user ? 'nullable' : 'required',
                'string',
                'min:8',
                'max:72',
                'confirmed',
            ],
            'peran' => [
                'required',
                Rule::in(['admin', 'developer', 'operator']),
            ],
            'perangkat_daerah_id' => [
                'nullable',
                'required_if:peran,operator',
                'integer',
                'exists:perangkat_daerah,id',
            ],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'username.regex' => 'Format username tidak valid.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.max' => 'Password maksimal 72 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'peran.required' => 'Peran wajib dipilih.',
            'peran.in' => 'Peran tidak valid.',
            'perangkat_daerah_id.required_if' => 'Operator wajib memiliki perangkat daerah.',
            'perangkat_daerah_id.exists' => 'Perangkat daerah tidak ditemukan.',
        ]);
    }
}
