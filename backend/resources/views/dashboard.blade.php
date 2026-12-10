@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    .welcome-banner {
        background: linear-gradient(120deg, #12365b, #24598b);
        color: white;
        border-radius: 14px;
        padding: 26px;
    }

    .stat-card {
        height: 100%;
        transition: transform 0.2s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        flex-shrink: 0;
    }

    .stat-number {
        font-size: 30px;
        font-weight: 750;
        line-height: 1.2;
    }

    .stat-label {
        font-size: 13px;
        color: #64748b;
    }

    .section-title {
        font-size: 16px;
        font-weight: 700;
        color: #12365b;
    }

    .progress {
        height: 9px;
        background-color: #e2e8f0;
        border-radius: 10px;
    }

    .table th {
        font-size: 12px;
        white-space: nowrap;
        background: #f8fafc;
        color: #475569;
        padding: 14px;
    }

    .table td {
        padding: 14px;
        vertical-align: middle;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    @media (max-width: 480px) {
        .welcome-banner {
            padding: 20px;
        }

        .stat-number {
            font-size: 25px;
        }

        .stat-icon {
            width: 36px;
            height: 36px;
            font-size: 17px;
        }

        .stat-label {
            font-size: 11px;
        }
    }
</style>
@endpush

@section('content')

@php
    $user = auth()->user();

    $statusConfig = [
        'diajukan' => [
            'label' => 'Diajukan',
            'icon' => 'bi-send',
            'color' => '#64748b',
            'bg' => '#f1f5f9',
        ],
        'diverifikasi' => [
            'label' => 'Diverifikasi',
            'icon' => 'bi-shield-check',
            'color' => '#2563eb',
            'bg' => '#dbeafe',
        ],
        'disetujui' => [
            'label' => 'Disetujui',
            'icon' => 'bi-hand-thumbs-up',
            'color' => '#0891b2',
            'bg' => '#cffafe',
        ],
        'dikerjakan' => [
            'label' => 'Dikerjakan',
            'icon' => 'bi-gear',
            'color' => '#b45309',
            'bg' => '#fef3c7',
        ],
        'selesai' => [
            'label' => 'Selesai',
            'icon' => 'bi-check-circle',
            'color' => '#15803d',
            'bg' => '#dcfce7',
        ],
        'ditolak' => [
            'label' => 'Ditolak',
            'icon' => 'bi-x-circle',
            'color' => '#dc2626',
            'bg' => '#fee2e2',
        ],
    ];

    $prioritasConfig = [
        'tinggi' => [
            'label' => 'Tinggi',
            'color' => '#dc2626',
        ],
        'sedang' => [
            'label' => 'Sedang',
            'color' => '#d97706',
        ],
        'rendah' => [
            'label' => 'Rendah',
            'color' => '#16a34a',
        ],
        'belum_ditentukan' => [
            'label' => 'Belum ditentukan',
            'color' => '#94a3b8',
        ],
    ];
@endphp

<!-- Judul halaman -->
<div class="d-flex flex-wrap justify-content-between
            align-items-center gap-2 mb-4">

    <div>
        <h3 class="fw-bold mb-1" style="color: #12365b;">
            Dashboard
        </h3>

        <div class="text-secondary">
            Beranda / Dashboard
        </div>
    </div>

    <div class="text-secondary small">
        <i class="bi bi-calendar3 me-1"></i>
        {{ now()->locale('id')->translatedFormat('l, d F Y') }}
    </div>

</div>

<!-- Sambutan -->
<div class="welcome-banner mb-4">

    <div class="row align-items-center">

        <div class="col-md-9">

            <h4 class="fw-bold mb-2">
                Selamat datang, {{ $user->name }}!
            </h4>

            <p class="mb-3 opacity-75">
                Sistem Informasi Manajemen Pengembangan
                Layanan Lampung Utara.
            </p>

            <span class="badge bg-white text-dark me-1">
                {{ ucfirst($user->peran) }}
            </span>

            <span class="badge bg-white text-dark">
                {{ $user->perangkatDaerah?->nama ?? '-' }}
            </span>

        </div>

        <div class="col-md-3 text-end d-none d-md-block">
            <i class="bi bi-speedometer2"
               style="font-size: 70px; opacity: 0.25;">
            </i>
        </div>

    </div>

</div>

<!-- Total permintaan -->
<div class="card mb-4">

    <div class="card-body p-4">

        <div class="d-flex align-items-center gap-3">

            <div class="stat-icon"
                 style="background: #e8eff7; color: #12365b;">

                <i class="bi bi-clipboard-data"></i>

            </div>

            <div>

                <div class="stat-label">
                    Total Permintaan
                </div>

                <div class="stat-number"
                     style="color: #12365b;">

                    {{ $totalPermintaan }}

                </div>

                <small class="text-secondary">

                    @if ($user->isAdmin())
                        Seluruh perangkat daerah
                    @elseif ($user->isDeveloper())
                        Permintaan yang ditugaskan kepada Anda
                    @else
                        Permintaan dari perangkat daerah Anda
                    @endif

                </small>

            </div>

        </div>

    </div>

</div>

<!-- Statistik status -->
<div class="section-title mb-3">
    Statistik Status Permintaan
</div>

<div class="row g-3 mb-4">

    @foreach ($statusConfig as $status => $config)

        <div class="col-6 col-md-4 col-xl-2">

            <div class="card stat-card">

                <div class="card-body p-3">

                    <div class="stat-icon mb-3"
                         style="background: {{ $config['bg'] }};
                                color: {{ $config['color'] }};">

                        <i class="bi {{ $config['icon'] }}"></i>

                    </div>

                    <div class="stat-label mb-1">
                        {{ $config['label'] }}
                    </div>

                    <div class="stat-number"
                         style="color: {{ $config['color'] }};">

                        {{ $statistikStatus[$status] ?? 0 }}

                    </div>

                </div>

            </div>

        </div>

    @endforeach

</div>

<!-- Statistik khusus admin -->
@if ($user->isAdmin())

    <div class="row g-3 mb-4">

        <!-- Statistik prioritas -->
        <div class="col-lg-5">

            <div class="card h-100">

                <div class="card-body p-4">

                    <div class="section-title mb-4">

                        <i class="bi bi-bar-chart me-2"></i>
                        Statistik Prioritas

                    </div>

                    @foreach ($prioritasConfig as $prioritas => $config)

                        @php
                            $jumlah = $statistikPrioritas[$prioritas] ?? 0;

                            $persentase = $totalPermintaan > 0
                                ? ($jumlah / $totalPermintaan) * 100
                                : 0;
                        @endphp

                        <div class="mb-4">

                            <div class="d-flex justify-content-between mb-2">

                                <span class="text-secondary">
                                    {{ $config['label'] }}
                                </span>

                                <span class="fw-semibold">
                                    {{ $jumlah }}
                                </span>

                            </div>

                            <div class="progress"
                                 role="progressbar"
                                 aria-label="{{ $config['label'] }}"
                                 aria-valuenow="{{ round($persentase) }}"
                                 aria-valuemin="0"
                                 aria-valuemax="100">

                                <div class="progress-bar"
                                     style="width: {{ $persentase }}%;
                                            background: {{ $config['color'] }};">
                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>

        <!-- Statistik perangkat daerah -->
        <div class="col-lg-7">

            <div class="card h-100">

                <div class="card-body p-4">

                    <div class="section-title mb-4">

                        <i class="bi bi-building me-2"></i>
                        Statistik Perangkat Daerah

                    </div>

                    @forelse ($statistikPerangkatDaerah as $daerah)

                        @php
                            $jumlah = $daerah->permintaan_count;

                            $persentase = $totalPermintaan > 0
                                ? ($jumlah / $totalPermintaan) * 100
                                : 0;
                        @endphp

                        <div class="mb-3">

                            <div class="d-flex justify-content-between gap-2 mb-2">

                                <span class="text-secondary">
                                    {{ $daerah->nama }}
                                </span>

                                <span class="fw-semibold">
                                    {{ $jumlah }}
                                </span>

                            </div>

                            <div class="progress"
                                 role="progressbar"
                                 aria-label="{{ $daerah->nama }}"
                                 aria-valuenow="{{ round($persentase) }}"
                                 aria-valuemin="0"
                                 aria-valuemax="100">

                                <div class="progress-bar"
                                     style="width: {{ $persentase }}%;
                                            background: #12365b;">
                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="text-center text-secondary py-4">
                            Belum ada perangkat daerah.
                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

@endif

<!-- Permintaan terbaru -->
<div class="card mb-4">

    <div class="card-body p-4">

        <div class="d-flex flex-wrap justify-content-between
                    align-items-center gap-2 mb-3">

            <div class="section-title">

                <i class="bi bi-clock-history me-2"></i>
                Permintaan Terbaru

            </div>

            @if (\Illuminate\Support\Facades\Route::has('permintaan.index'))

                <a href="{{ route('permintaan.index') }}"
                   class="btn btn-outline-primary btn-sm">

                    Lihat Semua
                    <i class="bi bi-arrow-right ms-1"></i>

                </a>

            @endif

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead>

                    <tr>
                        <th>No.</th>
                        <th>Nomor Permintaan</th>
                        <th>Judul</th>
                        <th>Perangkat Daerah</th>
                        <th>Status</th>
                        <th>Prioritas</th>
                        <th>Developer</th>
                        <th>Tanggal Pengajuan</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($permintaanTerbaru as $item)

                        @php
                            $status = $statusConfig[$item->status] ?? [
                                'label' => ucfirst($item->status),
                                'color' => '#64748b',
                                'bg' => '#f1f5f9',
                            ];

                            $prioritas = $prioritasConfig[
                                $item->prioritas ?? 'belum_ditentukan'
                            ] ?? $prioritasConfig['belum_ditentukan'];
                        @endphp

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td class="fw-semibold text-nowrap"
                                style="color: #12365b;">

                                {{ $item->nomor }}

                            </td>

                            <td style="min-width: 200px;">
                                {{ $item->judul }}
                            </td>

                            <td>
                                {{ $item->perangkatDaerah?->nama ?? '-' }}
                            </td>

                            <td>

                                <span class="status-badge"
                                      style="color: {{ $status['color'] }};
                                             background: {{ $status['bg'] }};">

                                    {{ $status['label'] }}

                                </span>

                            </td>

                            <td>

                                <span class="fw-semibold"
                                      style="color: {{ $prioritas['color'] }};">

                                    {{ $item->prioritas
                                        ? $prioritas['label']
                                        : '-' }}

                                </span>

                            </td>

                            <td>
                                {{ $item->developer?->name ?? '-' }}
                            </td>

                            <td class="text-nowrap">
                                {{ $item->created_at->format('d/m/Y') }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8" class="text-center py-5">

                                <i class="bi bi-inbox text-secondary"
                                   style="font-size: 40px;">
                                </i>

                                <div class="text-secondary mt-2">
                                    Belum ada data permintaan.
                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
