
{{-- Timeline riwayat permintaan --}}

@php
    $warnaStatus = [
        'diajukan' => '#64748b',
        'diverifikasi' => '#0ea5e9',
        'disetujui' => '#2563eb',
        'dikerjakan' => '#d97706',
        'selesai' => '#198754',
        'ditolak' => '#dc3545',
    ];

    $ikonStatus = [
        'diajukan' => 'bi-plus-circle',
        'diverifikasi' => 'bi-shield-check',
        'disetujui' => 'bi-person-check',
        'dikerjakan' => 'bi-play-circle',
        'selesai' => 'bi-check-circle',
        'ditolak' => 'bi-x-circle',
    ];
@endphp

<div class="card detail-card mb-4">

    <div class="card-body p-3 p-md-4">

        <h5 class="fw-semibold mb-1">
            <i class="bi bi-clock-history me-2"></i>
            Riwayat Permintaan
        </h5>

        <p class="text-muted small mb-4">
            Seluruh perubahan status dan catatan progres.
        </p>

        <div class="timeline">

            @forelse($permintaan->riwayatStatus as $riwayat)

                @php
                    $isProgres =
                        $riwayat->status_dari === 'dikerjakan'
                        && $riwayat->status_ke === 'dikerjakan';

                    $warna = $isProgres
                        ? '#7c3aed'
                        : ($warnaStatus[$riwayat->status_ke] ?? '#64748b');

                    $ikon = $isProgres
                        ? 'bi-chat-left-text'
                        : ($ikonStatus[$riwayat->status_ke] ?? 'bi-clock');

                    $judul = $isProgres
                        ? 'Catatan Progres'
                        : ucfirst($riwayat->status_ke);
                @endphp

                <div class="timeline-item">

                    <div
                        class="timeline-dot"
                        style="background-color: {{ $warna }};"
                    ></div>

                    <div class="timeline-content">

                        {{-- Judul riwayat --}}
                        <div
                            class="fw-semibold mb-1"
                            style="color: {{ $warna }};"
                        >
                            <i class="bi {{ $ikon }} me-1"></i>
                            {{ $judul }}
                        </div>

                        {{-- Waktu --}}
                        <div class="small text-muted mb-1">
                            <i class="bi bi-calendar3 me-1"></i>

                            {{ $riwayat->waktu
                                ->copy()
                                ->timezone('Asia/Jakarta')
                                ->locale('id')
                                ->translatedFormat('d F Y, H:i') }}

                            WIB
                        </div>

                        {{-- Pengguna --}}
                        <div class="small text-muted mb-2">
                            <i class="bi bi-person me-1"></i>

                            {{ $riwayat->user?->name ?? 'Pengguna tidak tersedia' }}

                            @if($riwayat->user)
                                <span>
                                    ({{ ucfirst($riwayat->user->peran) }})
                                </span>
                            @endif
                        </div>

                        {{-- Informasi perubahan status --}}
                        @if($isProgres)

                            <div class="small text-muted mb-2">
                                Status tetap Dikerjakan
                            </div>

                        @elseif($riwayat->status_dari)

                            <div class="small mb-2">

                                <span class="badge bg-light text-dark border">
                                    {{ ucfirst($riwayat->status_dari) }}
                                </span>

                                <i class="bi bi-arrow-right mx-1"></i>

                                <span
                                    class="badge text-white"
                                    style="background-color: {{ $warna }};"
                                >
                                    {{ ucfirst($riwayat->status_ke) }}
                                </span>

                            </div>

                        @else

                            <div class="small text-muted mb-2">
                                Pengajuan awal permintaan
                            </div>

                        @endif

                        {{-- Catatan --}}
                        @if(filled($riwayat->catatan))

                            <div
                                class="small bg-light border rounded p-2 mb-2"
                                style="white-space: pre-wrap; overflow-wrap: anywhere;"
                            >{{ $riwayat->catatan }}</div>

                        @endif

                    </div>

                </div>

            @empty

                <div class="text-center text-muted py-4">

                    <i class="bi bi-clock-history fs-2"></i>

                    <p class="small mt-2 mb-0">
                        Belum terdapat riwayat permintaan.
                    </p>

                </div>

            @endforelse

        </div>

        <div class="border-top pt-3 mt-3 small text-muted">

            <i class="bi bi-shield-lock me-1"></i>

            Riwayat tercatat secara otomatis dan tidak dapat
            diubah atau dihapus melalui fitur riwayat.

        </div>

    </div>

</div>
