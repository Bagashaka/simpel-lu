
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | SIMPEL-LU</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <style>
        body {
            background: #eef2f7;
            color: #1e293b;
        }

        .navbar {
            background: #12365b;
        }

        .card {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
        }

        .welcome-card {
            background: #12365b;
            color: white;
        }

        .profile-icon {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            background: #e8eff7;
            color: #12365b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
        }
    </style>
</head>

<body>

@php
    $user = auth()->user();
@endphp

<nav class="navbar navbar-dark">
    <div class="container py-2 gap-2">

        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
            <i class="bi bi-bank me-2"></i>
            SIMPEL-LU
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="btn btn-outline-light btn-sm">
                <i class="bi bi-box-arrow-right me-1"></i>
                Keluar
            </button>
        </form>

    </div>
</nav>

<main class="container py-4">

    <div class="card welcome-card mb-4">
        <div class="card-body p-4">

            <p class="small mb-2">Dashboard SIMPEL-LU</p>

            <h1 class="h3 fw-bold">
                Selamat datang, {{ $user->name }}!
            </h1>

            <p class="mb-0">
                Sistem Informasi Manajemen Pengembangan
                Layanan Lampung Utara
            </p>

        </div>
    </div>

    <div class="row g-4">

        <div class="col-12 col-lg-6">

            <div class="card h-100">
                <div class="card-body p-4">

                    <div class="d-flex align-items-center gap-3 mb-4">

                        <div class="profile-icon">
                            <i class="bi bi-person-circle"></i>
                        </div>

                        <div>
                            <h2 class="h5 mb-1">Informasi Akun</h2>
                            <small class="text-secondary">
                                Pengguna aktif
                            </small>
                        </div>

                    </div>

                    <dl class="row mb-0">

                        <dt class="col-sm-4">Nama</dt>
                        <dd class="col-sm-8 text-break">
                            {{ $user->name }}
                        </dd>

                        <dt class="col-sm-4">Username</dt>
                        <dd class="col-sm-8 text-break">
                            {{ $user->username }}
                        </dd>

                        <dt class="col-sm-4">Email</dt>
                        <dd class="col-sm-8 text-break">
                            {{ $user->email }}
                        </dd>

                        <dt class="col-sm-4">Peran</dt>
                        <dd class="col-sm-8">
                            <span class="badge text-bg-primary">
                                {{ ucfirst($user->peran) }}
                            </span>
                        </dd>

                        <dt class="col-sm-4">Perangkat Daerah</dt>
                        <dd class="col-sm-8">
                            {{ $user->perangkatDaerah?->nama ?? '-' }}
                        </dd>

                    </dl>

                </div>
            </div>

        </div>

        <div class="col-12 col-lg-6">

            <div class="card h-100">
                <div class="card-body p-4">

                    <h2 class="h5 fw-bold mb-3">
                        Hak Akses Pengguna
                    </h2>

                    @if ($user->isAdmin())

                        <p>Anda masuk sebagai Admin Diskominfo.</p>

                        <ul class="text-secondary">
                            <li>Mengelola pengguna.</li>
                            <li>Mengelola perangkat daerah.</li>
                            <li>Memverifikasi permintaan.</li>
                            <li>Menentukan prioritas dan developer.</li>
                        </ul>

                        <a href="{{ route('admin.index') }}"
                           class="btn btn-primary">
                            Uji Akses Admin
                        </a>

                    @elseif ($user->isDeveloper())

                        <p>Anda masuk sebagai Developer.</p>

                        <ul class="text-secondary">
                            <li>Melihat permintaan yang ditugaskan.</li>
                            <li>Memulai pengerjaan.</li>
                            <li>Menambahkan catatan progres.</li>
                            <li>Menyelesaikan permintaan.</li>
                        </ul>

                        <a href="{{ route('developer.index') }}"
                           class="btn btn-primary">
                            Uji Akses Developer
                        </a>

                    @elseif ($user->isOperator())

                        <p>Anda masuk sebagai Operator.</p>

                        <ul class="text-secondary">
                            <li>Mengajukan permintaan.</li>
                            <li>Mengubah permintaan yang masih diajukan.</li>
                            <li>Memantau status permintaan.</li>
                            <li>Melihat riwayat permintaan.</li>
                        </ul>

                        <a href="{{ route('operator.index') }}"
                           class="btn btn-primary">
                            Uji Akses Operator
                        </a>

                    @endif

                </div>
            </div>

        </div>

    </div>

    <footer class="text-center text-secondary small mt-5">
        &copy; {{ date('Y') }} SIMPEL-LU |
        Diskominfo Kabupaten Lampung Utara
    </footer>

</main>

</body>
</html>
