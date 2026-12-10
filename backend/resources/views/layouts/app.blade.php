
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') | SIMPEL-LU</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <style>
        :root {
            --primary: #12365b;
            --primary-dark: #0b2847;
            --background: #f1f5f9;
            --sidebar-width: 250px;
        }

        body {
            background: var(--background);
            color: #1e293b;
            font-family: system-ui, sans-serif;
            font-size: 14px;
        }

        .topbar {
            background: var(--primary);
            min-height: 64px;
            z-index: 1030;
        }

        .brand {
            color: white;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 1px;
            text-decoration: none;
        }

        .brand:hover {
            color: white;
        }

        .sidebar {
            position: fixed;
            top: 64px;
            bottom: 0;
            left: 0;
            width: var(--sidebar-width);
            background: white;
            border-right: 1px solid #e2e8f0;
            padding: 20px 14px;
            overflow-y: auto;
            z-index: 1020;
            transition: transform 0.25s ease;
        }

        .sidebar-heading {
            font-size: 11px;
            font-weight: 700;
            color: #94a3b8;
            letter-spacing: 1px;
            padding: 12px;
            margin-top: 12px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 4px;
            border-radius: 8px;
            color: #475569;
            text-decoration: none;
            font-weight: 500;
        }

        .sidebar-link i {
            font-size: 18px;
        }

        .sidebar-link:hover {
            background: #f1f5f9;
            color: var(--primary);
        }

        .sidebar-link.active {
            background: #e8eff7;
            color: var(--primary);
            font-weight: 700;
        }

        .sidebar-link.disabled {
            opacity: 0.5;
            pointer-events: none;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 88px 24px 24px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .page-content {
            flex: 1;
            min-width: 0;
        }

        .card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 64px 0 0;
            background: rgba(15, 23, 42, 0.5);
            z-index: 1010;
        }

        .footer {
            color: #64748b;
            font-size: 12px;
            text-align: center;
            padding-top: 32px;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
            }

            .main-content {
                margin-left: 0;
                padding: 84px 16px 20px;
            }
        }

        @media (max-width: 480px) {
            .main-content {
                padding-left: 12px;
                padding-right: 12px;
            }

            .brand {
                font-size: 17px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

@php
    $user = auth()->user();
@endphp

<!-- Navbar -->
<nav class="navbar navbar-dark topbar fixed-top">
    <div class="container-fluid px-3">

        <div class="d-flex align-items-center gap-3">

            <button
                type="button"
                class="btn btn-outline-light btn-sm d-lg-none"
                id="sidebarToggle"
                aria-label="Buka menu navigasi"
                aria-controls="sidebar"
                aria-expanded="false">

                <i class="bi bi-list fs-5"></i>
            </button>

            <a href="{{ route('dashboard') }}" class="brand">
                <i class="bi bi-bank me-2"></i>
                SIMPEL-LU
            </a>

        </div>

        <div class="dropdown">

            <button
                class="btn btn-outline-light btn-sm dropdown-toggle"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false">

                <i class="bi bi-person-circle me-1"></i>

                <span class="d-none d-md-inline">
                    {{ $user->name }}
                </span>

            </button>

            <ul class="dropdown-menu dropdown-menu-end">

                <li class="px-3 py-2">
                    <div class="fw-semibold">
                        {{ $user->name }}
                    </div>

                    <small class="text-secondary">
                        {{ ucfirst($user->peran) }}
                    </small>
                </li>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button
                            type="submit"
                            class="dropdown-item text-danger">

                            <i class="bi bi-box-arrow-right me-2"></i>
                            Keluar
                        </button>
                    </form>
                </li>

            </ul>

        </div>

    </div>
</nav>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">

    <div class="px-3 pb-3 border-bottom">

        <div class="fw-bold text-primary">
            {{ ucfirst($user->peran) }}
        </div>

        <small class="text-secondary">
            {{ $user->perangkatDaerah?->nama ?? '-' }}
        </small>

    </div>

    <div class="sidebar-heading">MENU UTAMA</div>

    <a href="{{ route('dashboard') }}"
       class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

        <i class="bi bi-grid-1x2"></i>
        <span>Dashboard</span>

    </a>

    @if (\Illuminate\Support\Facades\Route::has('permintaan.index'))

        <a href="{{ route('permintaan.index') }}"
           class="sidebar-link {{ request()->routeIs('permintaan.*') ? 'active' : '' }}">

            <i class="bi bi-clipboard-data"></i>
            <span>Permintaan</span>

        </a>

    @else

        <span class="sidebar-link disabled">
            <i class="bi bi-clipboard-data"></i>
            <span>Permintaan</span>
        </span>

    @endif

    @if ($user->isAdmin())

        <div class="sidebar-heading">MASTER DATA</div>

        @if (\Illuminate\Support\Facades\Route::has('users.index'))

            <a href="{{ route('users.index') }}"
               class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">

                <i class="bi bi-people"></i>
                <span>Pengguna</span>

            </a>

        @else

            <span class="sidebar-link disabled">
                <i class="bi bi-people"></i>
                <span>Pengguna</span>
            </span>

        @endif

        @if (\Illuminate\Support\Facades\Route::has('perangkat-daerah.index'))

            <a href="{{ route('perangkat-daerah.index') }}"
               class="sidebar-link {{ request()->routeIs('perangkat-daerah.*') ? 'active' : '' }}">

                <i class="bi bi-building"></i>
                <span>Perangkat Daerah</span>

            </a>

        @else

            <span class="sidebar-link disabled">
                <i class="bi bi-building"></i>
                <span>Perangkat Daerah</span>
            </span>

        @endif

    @endif

    <div class="sidebar-heading">AKUN</div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button
            type="submit"
            class="sidebar-link text-danger border-0 bg-transparent w-100">

            <i class="bi bi-box-arrow-right"></i>
            <span>Keluar</span>

        </button>
    </form>

</aside>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Konten utama -->
<main class="main-content">

    <div class="page-content">

        @if (session('success'))

            <div class="alert alert-success alert-dismissible fade show" role="alert">

                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Tutup">
                </button>

            </div>

        @endif

        @if (session('error'))

            <div class="alert alert-danger alert-dismissible fade show" role="alert">

                <i class="bi bi-exclamation-circle me-2"></i>
                {{ session('error') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Tutup">
                </button>

            </div>

        @endif

        @yield('content')

    </div>

    <footer class="footer">
        &copy; {{ date('Y') }} SIMPEL-LU |
        Diskominfo Kabupaten Lampung Utara
    </footer>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function setSidebar(open) {
        sidebar.classList.toggle('show', open);
        sidebarOverlay.classList.toggle('show', open);

        sidebarToggle.setAttribute(
            'aria-expanded',
            String(open)
        );
    }

    sidebarToggle.addEventListener('click', function () {
        setSidebar(!sidebar.classList.contains('show'));
    });

    sidebarOverlay.addEventListener('click', function () {
        setSidebar(false);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            setSidebar(false);
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 992) {
            setSidebar(false);
        }
    });
</script>

@stack('scripts')

</body>
</html>
