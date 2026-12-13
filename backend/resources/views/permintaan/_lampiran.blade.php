
<div class="card detail-card mb-4" id="lampiran-card">

    <div class="card-body p-3 p-md-4">

        <h5 class="fw-semibold mb-3">
            <i class="bi bi-paperclip me-2"></i>
            Lampiran
            <span class="badge bg-secondary"
                  id="jumlah-lampiran">
                {{ $permintaan->lampiran->count() }}
            </span>
        </h5>

        <div id="lampiran-feedback"></div>

        {{-- Daftar lampiran --}}
        <div id="daftar-lampiran">

            @forelse($permintaan->lampiran as $item)

                <div class="attachment-item border rounded p-3 mb-2"
                     data-lampiran-id="{{ $item->id }}">

                    <div class="d-flex flex-wrap align-items-center gap-3">

                        <div class="fs-3 text-primary">

                            @if($item->tipe === 'application/pdf')
                                <i class="bi bi-file-earmark-pdf"></i>
                            @else
                                <i class="bi bi-file-earmark-image"></i>
                            @endif

                        </div>

                        <div class="flex-grow-1"
                             style="min-width: 0; overflow-wrap: anywhere;">

                            <div class="fw-semibold">
                                {{ $item->nama_file }}
                            </div>

                            <small class="text-muted">
                                {{ number_format($item->ukuran / 1024, 1, ',', '.') }} KB
                            </small>

                        </div>

                        <div class="d-flex gap-2">

                            <a href="{{ route('lampiran.download', [$permintaan, $item]) }}"
                               class="btn btn-sm btn-outline-primary"
                               title="Unduh lampiran">

                                <i class="bi bi-download"></i>

                            </a>

                            @can('update', $permintaan)

                               <form action="{{ route('lampiran.destroy', [$permintaan, $item]) }}"
                                method="POST"
                                class="form-hapus-lampiran">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus lampiran">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            @endcan

                        </div>

                    </div>

                </div>

            @empty

                <div class="text-center text-muted py-4"
                     id="lampiran-kosong">

                    <i class="bi bi-folder2-open fs-2"></i>

                    <p class="mb-0 mt-2 small">
                        Belum ada lampiran.
                    </p>

                </div>

            @endforelse

        </div>

        {{-- Form upload khusus operator yang berhak --}}
        @can('update', $permintaan)

            <hr>

            <form action="{{ route('lampiran.store', $permintaan) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  id="form-upload-lampiran">

                @csrf

                <div class="mb-3">

                    <label for="file-lampiran"
                           class="form-label fw-semibold">

                        Tambah Lampiran

                    </label>

                    <input type="file"
                           name="file"
                           id="file-lampiran"
                           class="form-control @error('file') is-invalid @enderror"
                           accept=".pdf,.jpg,.jpeg,.png"
                           required>

                    @error('file')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="form-text">
                        Format PDF, JPG, JPEG, atau PNG.
                        Maksimal 2 MB per file.
                    </div>

                </div>

                <button type="submit"
                        class="btn btn-primary"
                        id="btn-upload-lampiran">

                    <i class="bi bi-cloud-arrow-up me-1"></i>
                    Unggah Lampiran

                </button>

            </form>

        @else

            <div class="alert alert-light border small mt-3 mb-0">

                <i class="bi bi-info-circle me-1"></i>

                Lampiran hanya dapat ditambahkan atau dihapus
                oleh operator pemohon selama status masih Diajukan.

            </div>

        @endcan

    </div>

</div>

@push('scripts')
<script>
(function () {

    const card = document.getElementById('lampiran-card');

    if (!card) return;

    const formUpload = document.getElementById('form-upload-lampiran');
    const inputFile = document.getElementById('file-lampiran');
    const btnUpload = document.getElementById('btn-upload-lampiran');
    const daftar = document.getElementById('daftar-lampiran');
    const jumlah = document.getElementById('jumlah-lampiran');
    const feedback = document.getElementById('lampiran-feedback');

    const csrf = document.querySelector(
        'meta[name="csrf-token"]'
    ).content;

    let sedangMemproses = false;

    // Menampilkan pesan sukses atau kesalahan.
    function tampilkanPesan(pesan, tipe = 'success') {

        feedback.replaceChildren();

        const alert = document.createElement('div');

        alert.className =
            'alert alert-' + tipe + ' alert-dismissible fade show';

        alert.setAttribute('role', 'alert');

        alert.textContent = pesan;

        const tombol = document.createElement('button');

        tombol.type = 'button';
        tombol.className = 'btn-close';
        tombol.setAttribute('data-bs-dismiss', 'alert');
        tombol.setAttribute('aria-label', 'Tutup');

        alert.appendChild(tombol);

        feedback.appendChild(alert);
    }

    // Memperbarui jumlah lampiran.
    function perbaruiJumlah() {

        const total = daftar.querySelectorAll(
            '[data-lampiran-id]'
        ).length;

        jumlah.textContent = total;

        const kosong = document.getElementById('lampiran-kosong');

        if (total > 0 && kosong) {
            kosong.remove();
        }

        if (total === 0 && !kosong) {

            const elemen = document.createElement('div');

            elemen.id = 'lampiran-kosong';
            elemen.className = 'text-center text-muted py-4';

            elemen.innerHTML = `
                <i class="bi bi-folder2-open fs-2"></i>
                <p class="mb-0 mt-2 small">
                    Belum ada lampiran.
                </p>
            `;

            daftar.appendChild(elemen);
        }
    }

    // Menambahkan lampiran baru ke tampilan.
    function tambahLampiran(data) {

        const item = document.createElement('div');

        item.className =
            'attachment-item border rounded p-3 mb-2';

        item.dataset.lampiranId = data.id;

        item.innerHTML = `
            <div class="d-flex flex-wrap align-items-center gap-3">

                <div class="fs-3 text-primary ikon-file"></div>

                <div class="flex-grow-1"
                     style="min-width: 0; overflow-wrap: anywhere;">

                    <div class="fw-semibold nama-file"></div>

                    <small class="text-muted ukuran-file"></small>

                </div>

                <div class="d-flex gap-2">

                    <a class="btn btn-sm btn-outline-primary
                              tombol-download"
                       title="Unduh lampiran">

                        <i class="bi bi-download"></i>

                    </a>

                    <form method="POST"
                          class="form-hapus-lampiran">

                        <button type="submit"
                                class="btn btn-sm btn-outline-danger"
                                title="Hapus lampiran">

                            <i class="bi bi-trash"></i>

                        </button>

                    </form>

                </div>

            </div>
        `;

        item.querySelector('.nama-file').textContent =
            data.nama_file;

        item.querySelector('.ukuran-file').textContent =
            (data.ukuran / 1024).toLocaleString('id-ID', {
                minimumFractionDigits: 1,
                maximumFractionDigits: 1
            }) + ' KB';

        const ikon = document.createElement('i');

        ikon.className = data.tipe === 'application/pdf'
            ? 'bi bi-file-earmark-pdf'
            : 'bi bi-file-earmark-image';

        item.querySelector('.ikon-file').appendChild(ikon);

        item.querySelector('.tombol-download').href =
            data.download_url;

        const formHapus = item.querySelector('.form-hapus-lampiran');

        formHapus.action = data.delete_url;

        const tokenInput = document.createElement('input');

        tokenInput.type = 'hidden';
        tokenInput.name = '_token';
        tokenInput.value = csrf;

        formHapus.appendChild(tokenInput);

        const methodInput = document.createElement('input');

        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';

        formHapus.appendChild(methodInput);

        daftar.appendChild(item);

        perbaruiJumlah();
    }

    // Memeriksa respons JSON dari server.
    async function bacaRespons(response) {

        const data = await response.json().catch(() => null);

        if (!response.ok) {

            if (response.status === 422 && data?.errors) {

                throw new Error(
                    Object.values(data.errors).flat().join(' ')
                );
            }

            const pesanStatus = {
                401: 'Sesi login berakhir. Silakan login kembali.',
                403: 'Anda tidak memiliki hak akses.',
                404: 'Lampiran tidak ditemukan.',
                413: 'Ukuran file terlalu besar.',
                419: 'Sesi berakhir. Silakan muat ulang halaman.',
                500: 'Terjadi kesalahan pada server.'
            };

            throw new Error(
                pesanStatus[response.status]
                || 'Permintaan gagal diproses.'
            );
        }

        if (!data || data.success !== true) {

            throw new Error(
                'Respons server tidak valid. Muat ulang halaman untuk memeriksa data.'
            );
        }

        return data;
    }

    // AJAX upload lampiran.
    if (formUpload) {

        formUpload.addEventListener('submit', async function (event) {

            event.preventDefault();

            if (sedangMemproses) return;

            const file = inputFile.files[0];

            if (!file) {

                tampilkanPesan(
                    'Silakan pilih file lampiran.',
                    'danger'
                );

                return;
            }

            if (file.size > 2048 * 1024) {

                tampilkanPesan(
                    'Ukuran file maksimal 2 MB.',
                    'danger'
                );

                return;
            }

            if (!/\.(pdf|jpg|jpeg|png)$/i.test(file.name)) {

                tampilkanPesan(
                    'Format file harus PDF, JPG, JPEG, atau PNG.',
                    'danger'
                );

                return;
            }

            sedangMemproses = true;

            const formData = new FormData(formUpload);

            btnUpload.disabled = true;
            inputFile.disabled = true;

            btnUpload.innerHTML = `
                <span class="spinner-border spinner-border-sm me-1">
                </span>
                Mengunggah...
            `;

            try {

                const response = await fetch(formUpload.action, {

                    method: 'POST',

                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'X-Requested-With': 'XMLHttpRequest'
                    },

                    body: formData
                });

                const hasil = await bacaRespons(response);

                tambahLampiran(hasil.data);

                formUpload.reset();

                tampilkanPesan(hasil.message);

            } catch (error) {

                tampilkanPesan(error.message, 'danger');

            } finally {

                sedangMemproses = false;

                btnUpload.disabled = false;
                inputFile.disabled = false;

                btnUpload.innerHTML = `
                    <i class="bi bi-cloud-arrow-up me-1"></i>
                    Unggah Lampiran
                `;
            }
        });
    }

    // AJAX hapus lampiran.
    daftar.addEventListener('submit', async function (event) {

        const form = event.target.closest('.form-hapus-lampiran');

        if (!form) return;

        event.preventDefault();

        if (sedangMemproses) return;

        if (!window.confirm('Yakin ingin menghapus lampiran ini?')) {
            return;
        }

        sedangMemproses = true;

        const tombol = form.querySelector('button[type="submit"]');

        const isiTombol = tombol.innerHTML;

        tombol.disabled = true;

        tombol.innerHTML = `
            <span class="spinner-border spinner-border-sm"></span>
        `;

        try {

            const response = await fetch(form.action, {

                method: 'DELETE',

                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const hasil = await bacaRespons(response);

            form.closest('[data-lampiran-id]').remove();

            perbaruiJumlah();

            tampilkanPesan(hasil.message);

        } catch (error) {

            tampilkanPesan(error.message, 'danger');

        } finally {

            sedangMemproses = false;

            tombol.disabled = false;

            tombol.innerHTML = isiTombol;
        }
    });

})();
</script>
@endpush
