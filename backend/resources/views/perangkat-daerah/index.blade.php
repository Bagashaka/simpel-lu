@extends('layouts.app')

@section('title', 'Master Perangkat Daerah')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Perangkat Daerah</h4>
        <p class="text-muted mb-0">
            Kelola data dinas, badan, dan kecamatan.
        </p>
    </div>

    <a href="{{ route('perangkat-daerah.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Tambah Perangkat Daerah
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-3 p-md-4">

        <form method="GET"
              action="{{ route('perangkat-daerah.index') }}"
              class="row g-2 mb-4">

            <div class="col-12 col-md-6">
                <input type="search"
                       name="search"
                       class="form-control"
                       maxlength="150"
                       value="{{ request('search') }}"
                       placeholder="Cari nama atau kode...">
            </div>

            <div class="col-auto">
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-search me-1"></i>
                    Cari
                </button>

                <a href="{{ route('perangkat-daerah.index') }}"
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
                        <th>Kode</th>
                        <th>Nama Perangkat Daerah</th>
                        <th>Jenis</th>
                        <th>Pengguna</th>
                        <th>Permintaan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($perangkatDaerah as $item)

                        <tr>
                            <td>
                                {{ $perangkatDaerah->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="fw-semibold">
                                    {{ $item->kode }}
                                </span>
                            </td>

                            <td>{{ $item->nama }}</td>

                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ ucfirst($item->jenis) }}
                                </span>
                            </td>

                            <td>{{ $item->users_count }}</td>
                            <td>{{ $item->permintaan_count }}</td>

                            <td>
                                <div class="d-flex gap-2">

                                    <a href="{{ route('perangkat-daerah.edit', $item) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    @if($item->users_count === 0 && $item->permintaan_count === 0)

                                        <form action="{{ route('perangkat-daerah.destroy', $item) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus perangkat daerah ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    @else

                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary"
                                                title="Data masih digunakan"
                                                disabled>
                                            <i class="bi bi-lock"></i>
                                        </button>

                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-building fs-2"></i>
                                <p class="mt-2 mb-0">
                                    Tidak ada perangkat daerah ditemukan.
                                </p>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">

            <small class="text-muted">
                Total {{ $perangkatDaerah->total() }} perangkat daerah
            </small>

            {{ $perangkatDaerah->links() }}

        </div>

    </div>
</div>

@endsection
