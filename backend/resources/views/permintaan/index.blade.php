
@extends('layouts.app')

@section('title', 'Daftar Permintaan')

@push('styles')
<style>
    .page-heading {
        color: #12365b;
        font-weight: 700;
    }

    .filter-card,
    .data-card {
        border: 0;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, .04);
    }

    .btn-primary-custom {
        background-color: #12365b;
        border-color: #12365b;
        color: #fff;
    }

    .btn-primary-custom:hover {
        background-color: #0b2847;
        border-color: #0b2847;
        color: #fff;
    }

    .table-permintaan {
        font-size: 13px;
        vertical-align: middle;
    }

    .table-permintaan th {
        background-color: #f8fafc;
        color: #475569;
        font-weight: 600;
        white-space: nowrap;
        padding: 14px 12px;
    }

    .table-permintaan td {
        padding: 14px 12px;
    }

    .nomor-permintaan {
        color: #12365b;
        font-weight: 600;
        white-space: nowrap;
    }

    .judul-permintaan {
        min-width: 200px;
        max-width: 300px;
        overflow-wrap: anywhere;
    }

    .status-label {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .action-btn {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .pagination {
        margin-bottom: 0;
        flex-wrap: wrap;
    }

    .page-link {
        color: #12365b;
    }

    .page-item.active .page-link {
        background-color: #12365b;
        border-color: #12365b;
    }

    .empty-state {
        padding: 45px 15px;
        text-align: center;
        color: #64748b;
    }

    .empty-state i {
        font-size: 48px;
        color: #94a3b8;
    }

    @media (max-width: 575.98px) {
        .page-heading {
            font-size: 22px;
        }

        .filter-card .card-body,
        .data-card .card-body {
            padding: 14px;
        }
    }
</style>
@endpush

@section('content')

@php
    $statusConfig = [
        'diajukan' => [
            'label' => 'Diajukan',
            'color' => '#64748b',
            'bg' => '#f1f5f9',
        ],
        'diverifikasi' => [
            'label' => 'Diverifikasi',
            'color' => '#2563eb',
            'bg' => '#dbeafe',
        ],
        'disetujui' => [
            'label' => 'Disetujui',
            'color' => '#0891b2',
            'bg' => '#cffafe',
        ],
        'dikerjakan' => [
            'label' => 'Dikerjakan',
            'color' => '#b45309',
            'bg' => '#fef3c7',
        ],
        'selesai' => [
            'label' => 'Selesai',
            'color' => '#15803d',
            'bg' => '#dcfce7',
        ],
        'ditolak' => [
            'label' => 'Ditolak',
            'color' => '#dc2626',
            'bg' => '#fee2e2',
        ],
    ];

    $jenisConfig = [
        'aplikasi_baru' => 'Aplikasi Baru',
        'pengembangan_fitur' => 'Pengembangan Fitur',
        'perbaikan_bug' => 'Perbaikan Bug',
    ];

    $prioritasConfig = [
        'tinggi' => '#dc2626',
        'sedang' => '#d97706',
        'rendah' => '#16a34a',
    ];
@endphp

{{-- Header halaman --}}
<div class="d-flex flex-column flex-sm-row
            justify-content-between align-items-sm-center
            gap-3 mb-4">

    <div>
        <div class="text-muted small mb-2">
            <a href="{{ route('dashboard') }}"
               class="text-decoration-none text-muted">
                Beranda
            </a>
            / Permintaan
        </div>

        <h1 class="h3 page-heading mb-1">
            Daftar Permintaan
        </h1>

        <p class="text-muted small mb-0">
            Kelola permintaan pengembangan layanan
            perangkat daerah.
        </p>
    </div>

    @can('create', \App\Models\Permintaan::class)
        <a href="{{ route('permintaan.create') }}"
           class="btn btn-primary-custom">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Permintaan
        </a>
    @endcan

</div>

{{-- Form pencarian dan filter --}}
<div class="card filter-card mb-4">

    <div class="card-body p-lg-4">

        <h2 class="h6 fw-bold mb-3">
            <i class="bi bi-funnel me-1"></i>
            Pencarian dan Filter
        </h2>

        <form action="{{ route('permintaan.index') }}"
              method="GET">

            <div class="row g-3">

                {{-- Pencarian --}}
                <div class="col-12 col-lg-4">

                    <label for="search"
                           class="form-label small fw-semibold">
                        Pencarian
                    </label>

                    <div class="input-group">

                        <span class="input-group-text bg-white">
                            <i class="bi bi-search"></i>
                        </span>

                        <input type="text"
                               name="search"
                               id="search"
                               class="form-control
                               @error('search') is-invalid @enderror"
                               placeholder="Cari nomor atau judul..."
                               value="{{ $search }}"
                               maxlength="200">

                    </div>

                    @error('search')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Filter status --}}
                <div class="col-6 col-lg-2">

                    <label for="status"
                           class="form-label small fw-semibold">
                        Status
                    </label>

                    <select name="status"
                            id="status"
                            class="form-select">

                        <option value="">
                            Semua Status
                        </option>

                        @foreach ($daftarStatus as $itemStatus)

                            <option value="{{ $itemStatus }}"
                                @selected($status === $itemStatus)>

                                {{ ucfirst($itemStatus) }}

                            </option>

                        @endforeach

                    </select>

                    @error('status')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Kolom sorting --}}
                <div class="col-6 col-lg-2">

                    <label for="sort"
                           class="form-label small fw-semibold">
                        Urutkan
                    </label>

                    <select name="sort"
                            id="sort"
                            class="form-select">

                        <option value="created_at"
                            @selected($sort === 'created_at')>
                            Tanggal Pengajuan
                        </option>

                        <option value="nomor"
                            @selected($sort === 'nomor')>
                            Nomor
                        </option>

                        <option value="judul"
                            @selected($sort === 'judul')>
                            Judul
                        </option>

                        <option value="status"
                            @selected($sort === 'status')>
                            Status
                        </option>

                        <option value="target_tanggal"
                            @selected($sort === 'target_tanggal')>
                            Target Tanggal
                        </option>

                        <option value="updated_at"
                            @selected($sort === 'updated_at')>
                            Terakhir Diperbarui
                        </option>

                    </select>

                    @error('sort')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Arah sorting --}}
                <div class="col-6 col-lg-2">

                    <label for="direction"
                           class="form-label small fw-semibold">
                        Urutan
                    </label>

                    <select name="direction"
                            id="direction"
                            class="form-select">

                        <option value="desc"
                            @selected($direction === 'desc')>
                            Menurun (DESC)
                        </option>

                        <option value="asc"
                            @selected($direction === 'asc')>
                            Menaik (ASC)
                        </option>

                    </select>

                    @error('direction')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Jumlah data per halaman --}}
                <div class="col-6 col-lg-2">

                    <label for="per_page"
                           class="form-label small fw-semibold">
                        Tampilkan
                    </label>

                    <select name="per_page"
                            id="per_page"
                            class="form-select">

                        @foreach ([5, 10, 15, 25, 50] as $jumlah)

                            <option value="{{ $jumlah }}"
                                @selected($perPage === $jumlah)>

                                {{ $jumlah }} data

                            </option>

                        @endforeach

                    </select>

                    @error('per_page')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Tombol filter --}}
                <div class="col-12">

                    <div class="d-flex flex-wrap gap-2">

                        <button type="submit"
                                class="btn btn-primary-custom">

                            <i class="bi bi-search me-1"></i>
                            Terapkan Filter

                        </button>

                        <a href="{{ route('permintaan.index') }}"
                           class="btn btn-outline-secondary">

                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset

                        </a>

                    </div>

                </div>

            </div>

        </form>

    </div>

</div>

{{-- Tabel daftar permintaan --}}
<div class="card data-card">

    <div class="card-body p-lg-4">

        <div class="d-flex flex-wrap
                    justify-content-between
                    align-items-center gap-2 mb-3">

            <h2 class="h6 fw-bold mb-0">
                <i class="bi bi-clipboard-data me-1"></i>
                Data Permintaan
            </h2>

            <span class="badge bg-light text-dark border">
                Total: {{ $permintaan->total() }} permintaan
            </span>

        </div>

        @if ($errors->any())
            <div class="alert alert-danger small">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="table-responsive">

            <table class="table table-hover
                          table-permintaan mb-0">

                <thead>

                    <tr>
                        <th>No.</th>
                        <th>Nomor Permintaan</th>
                        <th>Judul Permintaan</th>
                        <th>Jenis</th>
                        <th>Perangkat Daerah</th>
                        <th>Status</th>
                        <th>Prioritas</th>
                        <th>Developer</th>
                        <th>Target Tanggal</th>
                        <th class="text-center">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($permintaan as $item)

                        @php
                            $statusItem = $statusConfig[$item->status]
                                ?? [
                                    'label' => ucfirst($item->status),
                                    'color' => '#64748b',
                                    'bg' => '#f1f5f9',
                                ];
                        @endphp

                        <tr>

                            <td>
                                {{ $permintaan->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="nomor-permintaan">
                                    {{ $item->nomor }}
                                </span>
                            </td>

                            <td class="judul-permintaan">
                                <span class="fw-semibold">
                                    {{ $item->judul }}
                                </span>

                                <div class="text-muted small mt-1">
                                    Diajukan:
                                    {{ $item->created_at->format('d/m/Y') }}
                                </div>
                            </td>

                            <td>
                                {{ $jenisConfig[$item->jenis] ?? $item->jenis }}
                            </td>

                            <td>
                                {{ $item->perangkatDaerah?->nama ?? '-' }}
                            </td>

                            <td>

                                <span class="status-label"
                                      style="color: {{ $statusItem['color'] }};
                                      background: {{ $statusItem['bg'] }};">

                                    {{ $statusItem['label'] }}

                                </span>

                            </td>

                            <td>

                                @if ($item->prioritas)

                                    <span class="fw-semibold"
                                          style="color: {{ $prioritasConfig[$item->prioritas] ?? '#64748b' }}">

                                        <i class="bi bi-circle-fill me-1"
                                           style="font-size: 8px;"></i>

                                        {{ ucfirst($item->prioritas) }}

                                    </span>

                                @else

                                    <span class="text-muted">
                                        -
                                    </span>

                                @endif

                            </td>

                            <td>
                                {{ $item->developer?->name ?? '-' }}
                            </td>

                            <td class="text-nowrap">
                                {{ $item->target_tanggal?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td>

                                <div class="d-flex
                                            justify-content-center gap-1">

                                    {{-- Detail --}}
                                    @can('view', $item)

                                        <a href="{{ route('permintaan.show', $item) }}"
                                           class="btn btn-sm
                                           btn-outline-primary action-btn"
                                           title="Lihat detail"
                                           aria-label="Lihat detail">

                                            <i class="bi bi-eye"></i>

                                        </a>

                                    @endcan

                                    {{-- Edit --}}
                                    @can('update', $item)

                                        <a href="{{ route('permintaan.edit', $item) }}"
                                           class="btn btn-sm
                                           btn-outline-warning action-btn"
                                           title="Edit permintaan"
                                           aria-label="Edit permintaan">

                                            <i class="bi bi-pencil-square"></i>

                                        </a>

                                    @endcan

                                    {{-- Hapus --}}
                                    @can('delete', $item)

                                        <form action="{{ route('permintaan.destroy', $item) }}"
                                              method="POST"
                                              class="m-0 form-hapus"
                                              data-nomor="{{ $item->nomor }}">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm
                                                    btn-outline-danger action-btn"
                                                    title="Hapus permintaan"
                                                    aria-label="Hapus permintaan">

                                                <i class="bi bi-trash"></i>

                                            </button>

                                        </form>

                                    @endcan

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="10">

                                <div class="empty-state">

                                    <i class="bi bi-inbox"></i>

                                    <h3 class="h6 fw-bold mt-3">
                                        Tidak ada permintaan
                                    </h3>

                                    <p class="small mb-3">
                                        Data belum tersedia atau
                                        tidak sesuai dengan pencarian.
                                    </p>

                                    <a href="{{ route('permintaan.index') }}"
                                       class="btn btn-sm btn-outline-secondary">
                                        Reset Filter
                                    </a>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Informasi dan pagination --}}
        <div class="d-flex flex-column
                    flex-md-row justify-content-between
                    align-items-md-center gap-3
                    mt-4">

            <div class="text-muted small">

                Menampilkan
                {{ $permintaan->firstItem() ?? 0 }}
                sampai
                {{ $permintaan->lastItem() ?? 0 }}
                dari
                {{ $permintaan->total() }}
                permintaan.

            </div>

            @if ($permintaan->hasPages())

                <div>
                    {{ $permintaan->onEachSide(1)->links() }}
                </div>

            @endif

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('.form-hapus').forEach(function (form) {

        form.addEventListener('submit', function (event) {

            const nomor = form.dataset.nomor;

            const konfirmasi = window.confirm(
                'Apakah Anda yakin ingin menghapus permintaan '
                + nomor
                + '?\n\nData yang dihapus tidak dapat dikembalikan.'
            );

            if (!konfirmasi) {
                event.preventDefault();
            }

        });

    });
</script>
@endpush
