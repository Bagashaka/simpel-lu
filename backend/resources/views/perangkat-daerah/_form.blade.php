<div class="mb-3">

    <label for="nama" class="form-label">
        Nama Perangkat Daerah
        <span class="text-danger">*</span>
    </label>

    <input type="text"
           name="nama"
           id="nama"
           class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $perangkatDaerah->nama ?? '') }}"
           placeholder="Contoh: Dinas Contoh A"
           maxlength="150"
           required>

    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="mb-3">

    <label for="kode" class="form-label">
        Kode Perangkat Daerah
        <span class="text-danger">*</span>
    </label>

    <input type="text"
           name="kode"
           id="kode"
           class="form-control @error('kode') is-invalid @enderror"
           value="{{ old('kode', $perangkatDaerah->kode ?? '') }}"
           placeholder="Contoh: DCA"
           maxlength="30"
           pattern="[A-Za-z0-9_\-]+"
           style="text-transform: uppercase;"
           oninput="this.value = this.value.toUpperCase()"
           required>

    @error('kode')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <div class="form-text">
        Kode harus unik dan tidak mengandung spasi.
    </div>

</div>

<div class="mb-4">

    <label for="jenis" class="form-label">
        Jenis Perangkat Daerah
        <span class="text-danger">*</span>
    </label>

    <select name="jenis"
            id="jenis"
            class="form-select @error('jenis') is-invalid @enderror"
            required>

        <option value="">-- Pilih Jenis --</option>

        @foreach(['dinas', 'badan', 'kecamatan'] as $jenis)

            <option value="{{ $jenis }}"
                @selected(old('jenis', $perangkatDaerah->jenis ?? '') === $jenis)>
                {{ ucfirst($jenis) }}
            </option>

        @endforeach

    </select>

    @error('jenis')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="d-flex flex-wrap gap-2">

    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save me-1"></i>
        Simpan Data
    </button>

    <a href="{{ route('perangkat-daerah.index') }}"
       class="btn btn-outline-secondary">
        Batal
    </a>

</div>
