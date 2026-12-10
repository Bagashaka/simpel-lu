@extends('layouts.app')

@section('title', 'Master Pengguna')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

    <div>
        <h4 class="fw-bold mb-1">Master Pengguna</h4>
        <p class="text-muted mb-0">
            Kelola akun dan hak akses pengguna SIMPEL-LU.
        </p>
    </div>

    <a href="{{ route('users.create') }}"
       class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i>
        Tambah Pengguna
    </a>

</div>

<div class="card border-0 shadow-sm">

    <div class="card-body p-3 p-md-4">

        <form method="GET"
              action="{{ route('users.index') }}"
              class="row g-2 mb-4">

            <div class="col-12 col-md-5">

                <input type="search"
                       name="search"
                       class="form-control"
                       maxlength="150"
                       value="{{ request('search') }}"
                       placeholder="Cari nama, username, atau email...">

            </div>

            <div class="col-12 col-md-3">

                <select name="peran" class="form-select">

                    <option value="">Semua Peran</option>

                    @foreach(['admin', 'developer', 'operator'] as $peran)

                        <option value="{{ $peran }}"
                            @selected(request('peran') === $peran)>
                            {{ ucfirst($peran) }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-auto">

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i>
                    Cari
                </button>

                <a href="{{ route('users.index') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>

            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Pengguna</th>
                        <th>Username</th>
                        <th>Peran</th>
                        <th>Perangkat Daerah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($users as $item)

                        @php
                            $warnaPeran = match($item->peran) {
                                'admin' => 'danger',
                                'developer' => 'primary',
                                'operator' => 'success',
                                default => 'secondary',
                            };

                            $memilikiRelasi =
                                $item->permintaan_diajukan_count > 0
                                || $item->permintaan_ditugaskan_count > 0
                                || $item->riwayat_status_count > 0;
                        @endphp

                        <tr>

                            <td>
                                {{ $users->firstItem() + $loop->index }}
                            </td>

                            <td>

                                <div class="fw-semibold">
                                    {{ $item->name }}
                                </div>

                                <div class="small text-muted">
                                    {{ $item->email }}
                                </div>

                                @if($item->id === auth()->id())
                                    <small class="text-primary">
                                        Akun Anda
                                    </small>
                                @endif

                            </td>

                            <td>{{ $item->username }}</td>

                            <td>
                                <span class="badge bg-{{ $warnaPeran }}">
                                    {{ ucfirst($item->peran) }}
                                </span>
                            </td>

                            <td>
                                {{ $item->perangkatDaerah?->nama ?? '-' }}
                            </td>

                            <td>

                                <div class="d-flex gap-2">

                                    <a href="{{ route('users.edit', $item) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Edit pengguna">

                                        <i class="bi bi-pencil-square"></i>

                                    </a>

                                    @if($item->id !== auth()->id() && !$memilikiRelasi)

                                        <form action="{{ route('users.destroy', $item) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Hapus pengguna">

                                                <i class="bi bi-trash"></i>

                                            </button>

                                        </form>

                                    @else

                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary"
                                                title="Pengguna dilindungi dari penghapusan"
                                                disabled>

                                            <i class="bi bi-lock"></i>

                                        </button>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6"
                                class="text-center text-muted py-5">

                                <i class="bi bi-people fs-2"></i>

                                <p class="mt-2 mb-0">
                                    Tidak ada pengguna ditemukan.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">

            <small class="text-muted">
                Total {{ $users->total() }} pengguna
            </small>

            {{ $users->links() }}

        </div>

    </div>

</div>

@endsection
