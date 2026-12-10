
{{-- Tindakan workflow khusus admin --}}

@can('ubahStatus', [$permintaan, 'diverifikasi'])

    <div class="mb-4">

        <h6 class="fw-semibold">
            <i class="bi bi-check-circle text-success me-1"></i>
            Verifikasi Permintaan
        </h6>

        <p class="text-muted small">
            Pastikan informasi permintaan sudah lengkap
            dan sesuai sebelum melakukan verifikasi.
        </p>

        <form
            action="{{ route('permintaan.update-status', $permintaan) }}"
            method="POST"
            onsubmit="return confirm('Verifikasi permintaan ini?')"
        >
            @csrf
            @method('PATCH')

            <input
                type="hidden"
                name="status"
                value="diverifikasi"
            >

            <div class="mb-3">

                <label
                    for="catatan_verifikasi"
                    class="form-label"
                >
                    Catatan verifikasi
                    <span class="text-muted">(opsional)</span>
                </label>

                <textarea
                    name="catatan"
                    id="catatan_verifikasi"
                    rows="3"
                    maxlength="5000"
                    class="form-control {{ old('status') === 'diverifikasi' && $errors->has('catatan') ? 'is-invalid' : '' }}"
                    placeholder="Masukkan catatan verifikasi..."
                >{{ old('status') === 'diverifikasi' ? old('catatan') : '' }}</textarea>

                @if(old('status') === 'diverifikasi')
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
                Verifikasi Permintaan
            </button>

        </form>

    </div>

@endcan


@can('ubahStatus', [$permintaan, 'ditolak'])

    <hr>

    <div>

        <h6 class="fw-semibold text-danger">
            <i class="bi bi-x-circle me-1"></i>
            Tolak Permintaan
        </h6>

        <p class="text-muted small">
            Penolakan wajib disertai alasan yang jelas
            agar dapat diketahui oleh operator.
        </p>

        <form
            action="{{ route('permintaan.update-status', $permintaan) }}"
            method="POST"
            onsubmit="return confirm('Yakin ingin menolak permintaan ini? Status penolakan bersifat final.')"
        >
            @csrf
            @method('PATCH')

            <input
                type="hidden"
                name="status"
                value="ditolak"
            >

            <div class="mb-3">

                <label
                    for="catatan_penolakan"
                    class="form-label"
                >
                    Alasan penolakan
                    <span class="text-danger">*</span>
                </label>

                <textarea
                    name="catatan"
                    id="catatan_penolakan"
                    rows="3"
                    required
                    maxlength="5000"
                    class="form-control {{ old('status') === 'ditolak' && $errors->has('catatan') ? 'is-invalid' : '' }}"
                    placeholder="Masukkan alasan penolakan..."
                >{{ old('status') === 'ditolak' ? old('catatan') : '' }}</textarea>

                @if(old('status') === 'ditolak')
                    @error('catatan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                @endif

            </div>

            <button
                type="submit"
                class="btn btn-outline-danger w-100"
            >
                <i class="bi bi-x-circle me-1"></i>
                Tolak Permintaan
            </button>

        </form>

    </div>

@endcan


@can('ubahStatus', [$permintaan, 'disetujui'])

    <div>

        <h6 class="fw-semibold">
            <i class="bi bi-person-check text-primary me-1"></i>
            Persetujuan dan Penugasan
        </h6>

        <p class="text-muted small">
            Tentukan tingkat prioritas dan developer
            yang bertanggung jawab atas permintaan ini.
        </p>

        @if($daftarDeveloper->isEmpty())
            <div class="alert alert-warning small">
                Belum ada developer yang tersedia.
                Tambahkan pengguna dengan peran developer
                terlebih dahulu.
            </div>
        @endif

        <form
            action="{{ route('permintaan.update-status', $permintaan) }}"
            method="POST"
            onsubmit="return confirm('Setujui permintaan dan tugaskan developer yang dipilih?')"
        >
            @csrf
            @method('PATCH')

            <input
                type="hidden"
                name="status"
                value="disetujui"
            >

            {{-- Prioritas --}}
            <div class="mb-3">

                <label
                    for="prioritas"
                    class="form-label"
                >
                    Prioritas
                    <span class="text-danger">*</span>
                </label>

                <select
                    name="prioritas"
                    id="prioritas"
                    required
                    class="form-select @error('prioritas') is-invalid @enderror"
                >
                    <option value="">
                        Pilih prioritas
                    </option>

                    <option
                        value="rendah"
                        @selected(old('prioritas') === 'rendah')
                    >
                        Rendah
                    </option>

                    <option
                        value="sedang"
                        @selected(old('prioritas') === 'sedang')
                    >
                        Sedang
                    </option>

                    <option
                        value="tinggi"
                        @selected(old('prioritas') === 'tinggi')
                    >
                        Tinggi
                    </option>

                </select>

                @error('prioritas')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            {{-- Developer --}}
            <div class="mb-3">

                <label
                    for="developer_id"
                    class="form-label"
                >
                    Developer
                    <span class="text-danger">*</span>
                </label>

                <select
                    name="developer_id"
                    id="developer_id"
                    required
                    class="form-select @error('developer_id') is-invalid @enderror"
                >
                    <option value="">
                        Pilih developer
                    </option>

                    @foreach($daftarDeveloper as $developer)

                        <option
                            value="{{ $developer->id }}"
                            @selected(
                                (string) old('developer_id')
                                === (string) $developer->id
                            )
                        >
                            {{ $developer->name }}
                            ({{ $developer->username }})
                        </option>

                    @endforeach

                </select>

                @error('developer_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            {{-- Catatan persetujuan --}}
            <div class="mb-3">

                <label
                    for="catatan_persetujuan"
                    class="form-label"
                >
                    Catatan persetujuan
                    <span class="text-muted">(opsional)</span>
                </label>

                <textarea
                    name="catatan"
                    id="catatan_persetujuan"
                    rows="3"
                    maxlength="5000"
                    class="form-control @error('catatan') is-invalid @enderror"
                    placeholder="Masukkan arahan atau catatan..."
                >{{ old('status') === 'disetujui' ? old('catatan') : '' }}</textarea>

                @error('catatan')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <button
                type="submit"
                class="btn btn-primary w-100"
                @disabled($daftarDeveloper->isEmpty())
            >
                <i class="bi bi-person-check me-1"></i>
                Setujui dan Tugaskan Developer
            </button>

        </form>

    </div>

@endcan
