@php
    $isEdit = isset($user);
@endphp

<div class="row g-3">

    {{-- Nama lengkap --}}
    <div class="col-12 col-md-6">

        <label for="name" class="form-label">
            Nama Lengkap
            <span class="text-danger">*</span>
        </label>

        <input type="text"
               name="name"
               id="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $user->name ?? '') }}"
               maxlength="150"
               placeholder="Masukkan nama lengkap"
               required>

        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

    {{-- Username --}}
    <div class="col-12 col-md-6">

        <label for="username" class="form-label">
            Username
            <span class="text-danger">*</span>
        </label>

        <input type="text"
               name="username"
               id="username"
               class="form-control @error('username') is-invalid @enderror"
               value="{{ old('username', $user->username ?? '') }}"
               maxlength="50"
               pattern="[a-zA-Z0-9._\-]+"
               autocomplete="off"
               placeholder="Contoh: operator.dinas"
               required>

        @error('username')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

    {{-- Email --}}
    <div class="col-12">

        <label for="email" class="form-label">
            Email
            <span class="text-danger">*</span>
        </label>

        <input type="email"
               name="email"
               id="email"
               class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $user->email ?? '') }}"
               maxlength="255"
               placeholder="pengguna@example.test"
               required>

        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

    {{-- Peran --}}
    <div class="col-12 col-md-6">

        <label for="peran" class="form-label">
            Peran Pengguna
            <span class="text-danger">*</span>
        </label>

        <select name="peran"
                id="peran"
                class="form-select @error('peran') is-invalid @enderror"
                required>

            <option value="">-- Pilih Peran --</option>

            @foreach(['admin', 'developer', 'operator'] as $peran)

                <option value="{{ $peran }}"
                    @selected(old('peran', $user->peran ?? '') === $peran)>

                    {{ ucfirst($peran) }}

                </option>

            @endforeach

        </select>

        @error('peran')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

    {{-- Perangkat daerah --}}
    <div class="col-12 col-md-6">

        <label for="perangkat_daerah_id" class="form-label">
            Perangkat Daerah
            <span id="wajib_perangkat"
                  class="text-danger d-none">*</span>
        </label>

        <select name="perangkat_daerah_id"
                id="perangkat_daerah_id"
                class="form-select @error('perangkat_daerah_id') is-invalid @enderror">

            <option value="">-- Pilih Perangkat Daerah --</option>

            @foreach($daftarPerangkatDaerah as $item)

                <option value="{{ $item->id }}"
                    @selected((string) old('perangkat_daerah_id', $user->perangkat_daerah_id ?? '') === (string) $item->id)>

                    {{ $item->nama }}

                </option>

            @endforeach

        </select>

        @error('perangkat_daerah_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <div class="form-text">
            Wajib dipilih untuk pengguna dengan peran operator.
        </div>

    </div>

    <div class="col-12">
        <hr>
        <h6 class="fw-semibold">
            <i class="bi bi-shield-lock me-1"></i>
            Keamanan Akun
        </h6>
    </div>

    @if($isEdit)

        <div class="col-12">
            <div class="alert alert-info small mb-0">
                Kosongkan password dan konfirmasi password
                apabila tidak ingin mengubah password pengguna.
            </div>
        </div>

    @endif

    {{-- Password --}}
    <div class="col-12 col-md-6">

        <label for="password" class="form-label">
            Password

            @unless($isEdit)
                <span class="text-danger">*</span>
            @endunless

        </label>

        <input type="password"
               name="password"
               id="password"
               class="form-control @error('password') is-invalid @enderror"
               minlength="8"
               maxlength="72"
               autocomplete="new-password"
               placeholder="Minimal 8 karakter"
               @required(!$isEdit)>

        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

    {{-- Konfirmasi password --}}
    <div class="col-12 col-md-6">

        <label for="password_confirmation" class="form-label">
            Konfirmasi Password

            @unless($isEdit)
                <span class="text-danger">*</span>
            @endunless

        </label>

        <input type="password"
               name="password_confirmation"
               id="password_confirmation"
               class="form-control"
               minlength="8"
               maxlength="72"
               autocomplete="new-password"
               placeholder="Ulangi password"
               @required(!$isEdit)>

    </div>

    <div class="col-12">

        <div class="form-check">

            <input type="checkbox"
                   id="tampilkan_password"
                   class="form-check-input">

            <label for="tampilkan_password"
                   class="form-check-label small">
                Tampilkan password
            </label>

        </div>

    </div>

    <div class="col-12 mt-4">

        <div class="d-flex flex-wrap gap-2">

            <button type="submit" class="btn btn-primary">

                <i class="bi bi-save me-1"></i>
                Simpan Pengguna

            </button>

            <a href="{{ route('users.index') }}"
               class="btn btn-outline-secondary">

                Batal

            </a>

        </div>

    </div>

</div>

@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const peran = document.getElementById('peran');
    const perangkat = document.getElementById('perangkat_daerah_id');
    const tandaWajib = document.getElementById('wajib_perangkat');

    const password = document.getElementById('password');
    const konfirmasi = document.getElementById('password_confirmation');
    const tampilkan = document.getElementById('tampilkan_password');

    function aturPerangkatDaerah() {

        const wajib = peran.value === 'operator';

        perangkat.required = wajib;

        tandaWajib.classList.toggle('d-none', !wajib);
    }

    function validasiPassword() {

        if (password.value !== konfirmasi.value) {

            konfirmasi.setCustomValidity(
                'Konfirmasi password tidak cocok.'
            );

        } else {

            konfirmasi.setCustomValidity('');

        }
    }

    peran.addEventListener('change', aturPerangkatDaerah);

    password.addEventListener('input', validasiPassword);
    konfirmasi.addEventListener('input', validasiPassword);

    tampilkan.addEventListener('change', function () {

        const tipe = this.checked ? 'text' : 'password';

        password.type = tipe;
        konfirmasi.type = tipe;

    });

    aturPerangkatDaerah();
    validasiPassword();

});
</script>

@endpush
