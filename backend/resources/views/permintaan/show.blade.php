
@extends('layouts.app')

@section('title', 'Detail Permintaan')

@push('styles')
<style>
    .detail-heading {
        color: #12365b;
        font-weight: 700;
    }

    .detail-card {
        border: 0;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, .04);
    }

    .detail-label {
        color: #64748b;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .detail-value {
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .status-label {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }

    .description-content {
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        line-height: 1.8;
        font-size: 14px;
    }

    .timeline {
        position: relative;
        margin-left: 10px;
        padding-left: 27px;
        border-left: 2px solid #e2e8f0;
    }

    .timeline-item {
        position: relative;
        padding-bottom: 25px;
    }

    .timeline-item:last-child {
        padding-bottom: 0;
    }

    .timeline-dot {
        position: absolute;
        left: -38px;
        top: 2px;
        width: 20px;
        height: 20px;
        border: 3px solid #fff;
        border-radius: 50%;
        box-shadow: 0 0 0 1px #e2e8f0;
    }

    .timeline-content {
        background-color: #f8fafc;
        border-radius: 8px;
        padding: 14px;
        overflow-wrap: anywhere;
    }

    .timeline-date {
        color: #64748b;
        font-size: 12px;
    }

    .attachment-item {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px;
        overflow-wrap: anywhere;
    }

    @media (max-width: 575.98px) {
        .detail-heading {
            font-size: 22px;
        }

        .detail-card .card-body {
            padding: 15px;
        }

        .timeline-content {
            padding: 12px;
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

    $statusAktif = $statusConfig[$permintaan->status]
        ?? [
            'label' => ucfirst($permintaan->status),
            'color' => '#64748b',
            'bg' => '#f1f5f9',
        ];
@endphp

{{-- Header halaman --}}
<div class="d-flex flex-column flex-lg-row
            justify-content-between align-items-lg-center
            gap-3 mb-4">

    <div>

        <div class="text-muted small mb-2">

            <a href="{{ route('dashboard') }}"
               class="text-decoration-none text-muted">
                Beranda
            </a>

            /

            <a href="{{ route('permintaan.index') }}"
               class="text-decoration-none text-muted">
                Permintaan
            </a>

            / Detail

        </div>

        <h1 class="h3 detail-heading mb-1">
            Detail Permintaan
        </h1>

        <p class="text-muted small mb-0">
            Informasi lengkap dan riwayat
            pengembangan layanan.
        </p>

    </div>

    <div class="d-flex flex-wrap gap-2">

        <a href="{{ route('permintaan.index') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            Kembali

        </a>

        @can('update', $permintaan)

            <a href="{{ route('permintaan.edit', $permintaan) }}"
               class="btn btn-outline-warning">

                <i class="bi bi-pencil-square me-1"></i>
                Edit

            </a>

        @endcan

        @can('delete', $permintaan)

            <form action="{{ route('permintaan.destroy', $permintaan) }}"
                  method="POST"
                  id="formHapusDetail">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="btn btn-outline-danger">

                    <i class="bi bi-trash me-1"></i>
                    Hapus

                </button>

            </form>

        @endcan

    </div>

</div>

<div class="row g-4">

    {{-- Kolom informasi utama --}}
    <div class="col-12 col-xl-8">

        <div class="card detail-card mb-4">

            <div class="card-body p-lg-4">

                <div class="d-flex flex-wrap
                            justify-content-between
                            align-items-center gap-2 mb-3">

                    <span class="text-muted small fw-semibold">
                        {{ $permintaan->nomor }}
                    </span>

                    <span class="status-label"
                          style="color: {{ $statusAktif['color'] }};
                          background-color: {{ $statusAktif['bg'] }};">

                        {{ $statusAktif['label'] }}

                    </span>

                </div>

                <h2 class="h4 fw-bold mb-3"
                    style="color: #12365b; overflow-wrap: anywhere;">

                    {{ $permintaan->judul }}

                </h2>

                <hr>

                <div class="row g-4 my-1">

                    <div class="col-12 col-sm-6">

                        <div class="detail-label">
                            Jenis Permintaan
                        </div>

                        <div class="detail-value">
                            {{ $jenisConfig[$permintaan->jenis] ?? $permintaan->jenis }}
                        </div>

                    </div>

                    <div class="col-12 col-sm-6">

                        <div class="detail-label">
                            Prioritas
                        </div>

                        <div class="detail-value">

                            @if ($permintaan->prioritas)

                                <span style="color: {{ $prioritasConfig[$permintaan->prioritas] ?? '#64748b' }}">

                                    <i class="bi bi-circle-fill me-1"
                                       style="font-size: 9px;"></i>

                                    {{ ucfirst($permintaan->prioritas) }}

                                </span>

                            @else

                                <span class="text-muted">
                                    Belum ditentukan
                                </span>

                            @endif

                        </div>

                    </div>

                    <div class="col-12 col-sm-6">

                        <div class="detail-label">
                            Perangkat Daerah
                        </div>

                        <div class="detail-value">
                            {{ $permintaan->perangkatDaerah?->nama ?? '-' }}
                        </div>

                    </div>

                    <div class="col-12 col-sm-6">

                        <div class="detail-label">
                            Nama Pemohon
                        </div>

                        <div class="detail-value">
                            {{ $permintaan->pemohon?->name ?? '-' }}
                        </div>

                    </div>

                    <div class="col-12 col-sm-6">

                        <div class="detail-label">
                            Developer
                        </div>

                        <div class="detail-value">
                            {{ $permintaan->developer?->name ?? 'Belum ditugaskan' }}
                        </div>

                    </div>

                    <div class="col-12 col-sm-6">

                        <div class="detail-label">
                            Target Tanggal
                        </div>

                        <div class="detail-value">

                            {{ $permintaan->target_tanggal?->locale('id')->translatedFormat('d F Y') ?? '-' }}

                        </div>

                    </div>

                    <div class="col-12 col-sm-6">

                        <div class="detail-label">
                            Tanggal Pengajuan
                        </div>

                        <div class="detail-value">

                            {{ $permintaan->created_at?->locale('id')->translatedFormat('d F Y, H:i') ?? '-' }}
                            WIB

                        </div>

                    </div>

                    <div class="col-12 col-sm-6">

                        <div class="detail-label">
                            Terakhir Diperbarui
                        </div>

                        <div class="detail-value">

                            {{ $permintaan->updated_at?->locale('id')->translatedFormat('d F Y, H:i') ?? '-' }}
                            WIB

                        </div>

                    </div>

                </div>

                <hr class="my-4">

                <h3 class="h6 fw-bold mb-3">

                    <i class="bi bi-file-text me-1"></i>
                    Deskripsi Permintaan

                </h3>

                <div class="description-content">{{ $permintaan->deskripsi }}</div>

            </div>

        </div>

        {{-- Lampiran --}}
        <div class="card detail-card mb-4">

            <div class="card-body p-lg-4">

                <div class="d-flex justify-content-between
                            align-items-center mb-3">

                    <h2 class="h6 fw-bold mb-0">

                        <i class="bi bi-paperclip me-1"></i>
                        Lampiran

                    </h2>

                    <span class="badge bg-light text-dark border">

                        {{ $permintaan->lampiran->count() }} file

                    </span>

                </div>

                @forelse ($permintaan->lampiran as $file)

                    <div class="attachment-item mb-2">

                        <div class="d-flex align-items-center gap-3">

                            <i class="bi bi-file-earmark-text fs-3 text-secondary"></i>

                            <div class="flex-grow-1"
                                 style="min-width: 0;">

                                <div class="fw-semibold small">
                                    {{ $file->nama_file }}
                                </div>

                                <div class="text-muted small">

                                    {{ number_format($file->ukuran / 1024, 2, ',', '.') }}
                                    KB

                                    &middot;

                                    {{ $file->tipe }}

                                </div>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="text-center text-muted py-4">

                        <i class="bi bi-file-earmark fs-1"></i>

                        <p class="small mt-2 mb-0">
                            Belum ada lampiran pada permintaan ini.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

        {{-- Tempat aksi workflow tahap berikutnya --}}
        <div class="card detail-card">

            <div class="card-body p-lg-4">

                <h2 class="h6 fw-bold mb-3">

                    <i class="bi bi-gear me-1"></i>
                    Tindakan Permintaan

                </h2>

                <div class="alert alert-light border small mb-0">

                    @if ($permintaan->status === 'selesai')

                        Permintaan ini telah selesai dikerjakan.

                    @elseif ($permintaan->status === 'ditolak')

                        Permintaan ini telah ditolak.
                        Alasan penolakan dapat dilihat
                        pada riwayat status.

                    @elseif (auth()->user()->isOperator())

                        Perubahan status permintaan dilakukan
                        oleh admin dan developer sesuai
                        tahapan pengerjaan.

                    @else

                        Status permintaan saat ini:
                        <strong>{{ $statusAktif['label'] }}</strong>.

                    @endif

                </div>

            </div>

        </div>

    </div>

    {{-- Kolom riwayat status --}}
    <div class="col-12 col-xl-4">

        <div class="card detail-card">

            <div class="card-body p-lg-4">

                <div class="d-flex justify-content-between
                            align-items-center mb-4">

                    <h2 class="h6 fw-bold mb-0">

                        <i class="bi bi-clock-history me-1"></i>
                        Riwayat Status

                    </h2>

                    <span class="badge bg-light text-dark border">

                        {{ $permintaan->riwayatStatus->count() }}

                    </span>

                </div>

                @if ($permintaan->riwayatStatus->isNotEmpty())

                    <div class="timeline">

                        @foreach ($permintaan->riwayatStatus as $riwayat)

                            @php
                                $statusRiwayat =
                                    $statusConfig[$riwayat->status_ke]
                                    ?? [
                                        'label' => ucfirst($riwayat->status_ke),
                                        'color' => '#64748b',
                                        'bg' => '#f1f5f9',
                                    ];
                            @endphp

                            <div class="timeline-item">

                                <div class="timeline-dot"
                                     style="background-color: {{ $statusRiwayat['color'] }};">
                                </div>

                                <div class="timeline-content">

                                    <div class="fw-bold mb-1"
                                         style="color: {{ $statusRiwayat['color'] }};">

                                        {{ $statusRiwayat['label'] }}

                                    </div>

                                    <div class="timeline-date mb-2">

                                        <i class="bi bi-calendar3 me-1"></i>

                                        {{ $riwayat->waktu?->locale('id')->translatedFormat('d F Y, H:i') ?? '-' }}
                                        WIB

                                    </div>

                                    <div class="small fw-semibold mb-2">

                                        <i class="bi bi-person me-1"></i>

                                        {{ $riwayat->user?->name ?? '-' }}

                                    </div>

                                    <div class="small text-muted mb-2">

                                        @if ($riwayat->status_dari)

                                            {{ $statusConfig[$riwayat->status_dari]['label'] ?? ucfirst($riwayat->status_dari) }}

                                            <i class="bi bi-arrow-right mx-1"></i>

                                            {{ $statusRiwayat['label'] }}

                                        @else

                                            Status awal permintaan

                                        @endif

                                    </div>

                                    @if ($riwayat->catatan)

                                        <div class="small border-top pt-2 mt-2"
                                             style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $riwayat->catatan }}</div>

                                    @endif

                                </div>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="text-center text-muted py-4">

                        <i class="bi bi-clock-history fs-1"></i>

                        <p class="small mt-2 mb-0">
                            Belum ada riwayat status.
                        </p>

                    </div>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
    const formHapusDetail =
        document.getElementById('formHapusDetail');

    if (formHapusDetail) {

        formHapusDetail.addEventListener(
            'submit',
            function (event) {

                const nomor = @json($permintaan->nomor);

                const konfirmasi = window.confirm(
                    'Apakah Anda yakin ingin menghapus permintaan '
                    + nomor
                    + '?\n\nData yang dihapus tidak dapat dikembalikan.'
                );

                if (!konfirmasi) {
                    event.preventDefault();
                }

            }
        );

    }
</script>
@endpush
