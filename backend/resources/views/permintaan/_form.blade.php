
@php
    $isEdit = isset($permintaan);

    $targetLama = $isEdit
        ? $permintaan->target_tanggal?->format('Y-m-d')
        : null;

    $hariIni = now()->format('Y-m-d');

    $minTanggal = $targetLama && $targetLama < $hariIni
        ? $targetLama
        : $hariIni;
@endphp

<div class="card border-0 shadow-sm mb-4">

    <div class="card-body p-3 p-lg-4">

        <h2 class="h6 fw-bold mb-3">
            <i class="bi bi-person-circle me-1"></i>
            Informasi Pemohon
        </h2>

        <div class="row g-3">

            <div class="col-12 col-md-6">

                <label class="form-label small fw-semibold">
                    Nama Pemohon
                </label>

                <div class="form-control bg-light">
                    {{ auth()->user()->name }}
                </div>

            </div>

            <div class="col-12 col-md-6">

                <label class="form-label small fw-semibold">
                    Perangkat Daerah
                </label>

                <div class="form-control bg-light">
                    {{ auth()->user()->perangkatDaerah?->nama ?? '-' }}
                </div>

            </div>

            <div class="col-12">

                <span class="badge bg-secondary">
                    Status: Diajukan
                </span>

                @if ($isEdit)
                    <span class="badge bg-light text-dark border">
                        {{ $permintaan->nomor }}
                    </span>
                @endif

            </div>

        </div>

    </div>

</div>

<div class="card border-0 shadow-sm mb-4">

    <div class="card-body p-3 p-lg-4">

        <h2 class="h6 fw-bold mb-3">
            <i class="bi bi-clipboard-data me-1"></i>
            Informasi Permintaan
        </h2>

        <p class="text-muted small">
            Kolom bertanda
            <span class="text-danger">*</span>
            wajib diisi.
        </p>

        @if ($errors->any())

            <div class="alert alert-danger small" role="alert">

                <strong>Periksa kembali data berikut:</strong>

                <ul class="mb-0 mt-2">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif

        {{-- Judul permintaan --}}
        <div class="mb-4">

            <label for="judul"
                   class="form-label fw-semibold">

                Judul Permintaan
                <span class="text-danger">*</span>

            </label>

            <input type="text"
                   name="judul"
                   id="judul"
                   class="form-control
                   @error('judul') is-invalid @enderror"
                   value="{{ old('judul', $permintaan->judul ?? '') }}"
                   placeholder="Contoh: Aplikasi pelayanan digital"
                   maxlength="200"
                   required>

            @error('judul')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

            <div class="form-text text-end">
                <span id="judulCounter">0</span>/200 karakter
            </div>

        </div>

        {{-- Jenis permintaan --}}
        <div class="mb-4">

            <label for="jenis"
                   class="form-label fw-semibold">

                Jenis Permintaan
                <span class="text-danger">*</span>

            </label>

            <select name="jenis"
                    id="jenis"
                    class="form-select
                    @error('jenis') is-invalid @enderror"
                    required>

                <option value="">
                    Pilih jenis permintaan
                </option>

                @foreach ($daftarJenis as $value => $label)

                    <option value="{{ $value }}"
                        @selected(old('jenis', $permintaan->jenis ?? '') === $value)>

                        {{ $label }}

                    </option>

                @endforeach

            </select>

            @error('jenis')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

        {{-- Deskripsi --}}
        <div class="mb-4">

            <label for="deskripsi"
                   class="form-label fw-semibold">

                Deskripsi Permintaan
                <span class="text-danger">*</span>

            </label>

            <textarea name="deskripsi"
                      id="deskripsi"
                      class="form-control
                      @error('deskripsi') is-invalid @enderror"
                      rows="6"
                      maxlength="10000"
                      placeholder="Jelaskan latar belakang, kebutuhan, dan hasil yang diharapkan..."
                      required>{{ old('deskripsi', $permintaan->deskripsi ?? '') }}</textarea>

            @error('deskripsi')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

            <div class="form-text text-end">
                <span id="deskripsiCounter">0</span>/10000 karakter
            </div>

        </div>

        {{-- Target tanggal --}}
        <div class="mb-4">

            <label for="target_tanggal"
                   class="form-label fw-semibold">

                Target Tanggal
                <span class="text-danger">*</span>

            </label>

            <input type="date"
                   name="target_tanggal"
                   id="target_tanggal"
                   class="form-control
                   @error('target_tanggal') is-invalid @enderror"
                   value="{{ old('target_tanggal', $targetLama) }}"
                   min="{{ $minTanggal }}"
                   data-today="{{ $hariIni }}"
                   data-original="{{ $targetLama }}"
                   required>

            @error('target_tanggal')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

            <div class="form-text">
                Target tanggal baru tidak boleh sebelum hari ini.
                @if ($targetLama && $targetLama < $hariIni)
                    Target tanggal lama boleh dipertahankan.
                @endif
            </div>

        </div>

        <div class="alert alert-light border small">

            <i class="bi bi-info-circle me-1"></i>

            @if ($isEdit)

                Perubahan hanya dapat dilakukan selama
                permintaan masih berstatus Diajukan.

            @else

                Permintaan baru akan mendapatkan nomor
                otomatis dan status Diajukan.
                Prioritas dan developer ditentukan oleh admin.

            @endif

        </div>

        <hr>

        <div class="d-flex flex-column flex-sm-row
                    justify-content-end gap-2">

            <a href="{{ route('permintaan.index') }}"
               class="btn btn-outline-secondary">

                <i class="bi bi-arrow-left me-1"></i>
                Batal

            </a>

            <button type="submit"
                    id="submitButton"
                    class="btn text-white"
                    style="background-color: #12365b;">

                <i class="bi bi-save me-1"></i>

                {{ $isEdit ? 'Simpan Perubahan' : 'Ajukan Permintaan' }}

            </button>

        </div>

    </div>

</div>

@push('scripts')
<script>
    const judulInput = document.getElementById('judul');
    const deskripsiInput = document.getElementById('deskripsi');
    const targetInput = document.getElementById('target_tanggal');
    const submitButton = document.getElementById('submitButton');

    function updateCounter() {
        document.getElementById('judulCounter').textContent =
            judulInput.value.length;

        document.getElementById('deskripsiCounter').textContent =
            deskripsiInput.value.length;
    }

    function validateTarget() {
        const value = targetInput.value;
        const today = targetInput.dataset.today;
        const original = targetInput.dataset.original;

        if (value && value < today && value !== original) {
            targetInput.setCustomValidity(
                'Target tanggal baru tidak boleh sebelum hari ini.'
            );
        } else {
            targetInput.setCustomValidity('');
        }
    }

    judulInput.addEventListener('input', updateCounter);
    deskripsiInput.addEventListener('input', updateCounter);
    targetInput.addEventListener('input', validateTarget);
    targetInput.addEventListener('change', validateTarget);

    updateCounter();
    validateTarget();

    document.getElementById('formPermintaan')
        .addEventListener('submit', function (event) {

            validateTarget();

            if (!this.checkValidity()) {
                event.preventDefault();
                this.reportValidity();
                return;
            }

            submitButton.disabled = true;

            submitButton.innerHTML =
                '<span class="spinner-border spinner-border-sm me-1"></span>'
                + 'Menyimpan...';
        });

    window.addEventListener('pageshow', function () {
        submitButton.disabled = false;

        submitButton.innerHTML =
            '<i class="bi bi-save me-1"></i>'
            + @json($isEdit ? 'Simpan Perubahan' : 'Ajukan Permintaan');
    });
</script>
@endpush
