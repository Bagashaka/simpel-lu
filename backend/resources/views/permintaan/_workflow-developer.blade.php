
{{-- Tindakan workflow khusus developer --}}

{{-- Mulai pengerjaan --}}
@can('ubahStatus', [$permintaan, 'dikerjakan'])

    <div>

        <h6 class="fw-semibold">
            <i class="bi bi-play-circle text-primary me-1"></i>
            Mulai Pengerjaan
        </h6>

        <p class="text-muted small">
            Permintaan telah disetujui dan ditugaskan kepada Anda.
            Mulai pengerjaan untuk memperbarui status permintaan.
        </p>

        <form
            action="{{ route('permintaan.update-status', $permintaan) }}"
            method="POST"
            onsubmit="return confirm('Mulai mengerjakan permintaan ini?')"
        >
            @csrf
            @method('PATCH')

            <input
                type="hidden"
                name="status"
                value="dikerjakan"
            >

            <div class="mb-3">

                <label
                    for="catatan_mulai"
                    class="form-label"
                >
                    Catatan awal pengerjaan
                    <span class="text-muted">(opsional)</span>
                </label>

                <textarea
                    name="catatan"
                    id="catatan_mulai"
                    rows="3"
                    maxlength="5000"
                    class="form-control @error('catatan') is-invalid @enderror"
                    placeholder="Masukkan rencana awal pengerjaan..."
                >{{ old('status') === 'dikerjakan' ? old('catatan') : '' }}</textarea>

                @error('catatan')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <button
                type="submit"
                class="btn btn-primary w-100"
            >
                <i class="bi bi-play-circle me-1"></i>
                Mulai Pengerjaan
            </button>

        </form>

    </div>

@endcan


{{-- Tambahkan catatan progres --}}
@can('tambahCatatan', $permintaan)

    <div class="mb-4">

        <h6 class="fw-semibold">
            <i class="bi bi-journal-text text-primary me-1"></i>
            Catatan Progres
        </h6>

        <p class="text-muted small">
            Catat perkembangan, pekerjaan yang telah dilakukan,
            atau kendala selama proses pengerjaan.
        </p>

        <form
            action="{{ route('permintaan.store-catatan', $permintaan) }}"
            method="POST"
        >
            @csrf

            <div class="mb-3">

                <label
                    for="catatan_progres"
                    class="form-label"
                >
                    Catatan progres
                    <span class="text-danger">*</span>
                </label>

                <textarea
                    name="catatan"
                    id="catatan_progres"
                    rows="4"
                    required
                    maxlength="5000"
                    class="form-control {{ !old('status') && $errors->has('catatan') ? 'is-invalid' : '' }}"
                    placeholder="Contoh: Modul autentikasi telah selesai..."
                >{{ !old('status') ? old('catatan') : '' }}</textarea>

                @if(!old('status'))
                    @error('catatan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                @endif

                <div class="form-text">
                    Catatan akan disimpan dalam riwayat permintaan
                    tanpa mengubah status.
                </div>

            </div>

            <button
                type="submit"
                class="btn btn-primary w-100"
            >
                <i class="bi bi-plus-circle me-1"></i>
                Tambahkan Catatan Progres
            </button>

        </form>

    </div>

@endcan


{{-- Penyelesaian permintaan --}}
@can('ubahStatus', [$permintaan, 'selesai'])

    <hr>

    <div>

        <h6 class="fw-semibold text-success">
            <i class="bi bi-check-circle me-1"></i>
            Selesaikan Permintaan
        </h6>

        <p class="text-muted small">
            Pastikan seluruh pekerjaan telah selesai
            dan hasil pengerjaan telah diperiksa.
        </p>

        <form
            action="{{ route('permintaan.update-status', $permintaan) }}"
            method="POST"
            onsubmit="return confirm('Yakin ingin menyelesaikan permintaan ini? Status selesai bersifat final.')"
        >
            @csrf
            @method('PATCH')

            <input
                type="hidden"
                name="status"
                value="selesai"
            >

            <div class="mb-3">

                <label
                    for="catatan_penyelesaian"
                    class="form-label"
                >
                    Catatan penyelesaian
                    <span class="text-danger">*</span>
                </label>

                <textarea
                    name="catatan"
                    id="catatan_penyelesaian"
                    rows="4"
                    required
                    maxlength="5000"
                    class="form-control {{ old('status') === 'selesai' && $errors->has('catatan') ? 'is-invalid' : '' }}"
                    placeholder="Jelaskan hasil akhir pengerjaan..."
                >{{ old('status') === 'selesai' ? old('catatan') : '' }}</textarea>

                @if(old('status') === 'selesai')
                    @error('catatan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                @endif

            </div>

            <button
                type="submit"
                class="btn btn-success w-100"
            >
                <i class="bi bi-check-circle me-1"></i>
                Selesaikan Permintaan
            </button>

        </form>

    </div>

@endcan
