<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | SIMPEL-LU</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <style>
        body {
            background: #eef2f7;
            font-family: system-ui, sans-serif;
            color: #1e293b;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .login-container {
            width: 100%;
            max-width: 440px;
        }

        .login-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 12px 40px rgba(15, 23, 42, 0.08);
        }

        .brand-icon {
            width: 64px;
            height: 64px;
            background: #12365b;
            color: white;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            font-size: 30px;
        }

        .brand-title {
            color: #12365b;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand-description {
            font-size: 13px;
            color: #64748b;
        }

        .form-label {
            font-size: 14px;
            font-weight: 600;
        }

        .form-control {
            min-height: 46px;
            font-size: 14px;
        }

        .input-group-text {
            background: #f8fafc;
            color: #64748b;
        }

        .btn-login {
            background: #12365b;
            color: white;
            min-height: 46px;
            font-weight: 600;
            border-radius: 8px;
        }

        .btn-login:hover,
        .btn-login:focus {
            background: #0b2847;
            color: white;
        }

        .footer-text {
            font-size: 12px;
            color: #64748b;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 24px 20px;
            }
        }
    </style>
</head>

<body>

<main class="login-wrapper">
    <div class="login-container">

        <div class="login-card">

            <div class="text-center mb-4">
                <div class="brand-icon">
                    <i class="bi bi-bank" aria-hidden="true"></i>
                </div>

                <h1 class="brand-title h3">SIMPEL-LU</h1>

                <p class="brand-description mb-0">
                    Sistem Informasi Manajemen Pengembangan
                    Layanan Lampung Utara
                </p>
            </div>

            <hr class="mb-4">

            <h2 class="h5 fw-bold">Selamat Datang</h2>

            <p class="text-secondary small mb-4">
                Silakan masuk menggunakan akun Anda.
            </p>

            @if (session('success'))
                <div class="alert alert-success small" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.process') }}">

                @csrf

                <div class="mb-3">

                    <label for="login" class="form-label">
                        Username atau Email
                    </label>

                    <div class="input-group has-validation">

                        <span class="input-group-text">
                            <i class="bi bi-person" aria-hidden="true"></i>
                        </span>

                        <input
                            type="text"
                            name="login"
                            id="login"
                            class="form-control @error('login') is-invalid @enderror"
                            placeholder="Masukkan username atau email"
                            value="{{ old('login') }}"
                            maxlength="255"
                            autocomplete="username"
                            required
                            autofocus>

                        @error('login')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

                <div class="mb-4">

                    <label for="password" class="form-label">
                        Password
                    </label>

                    <div class="input-group has-validation">

                        <span class="input-group-text">
                            <i class="bi bi-lock" aria-hidden="true"></i>
                        </span>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Masukkan password"
                            maxlength="255"
                            autocomplete="current-password"
                            required>

                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            id="togglePassword"
                            aria-label="Tampilkan password"
                            aria-pressed="false">

                            <i class="bi bi-eye" id="passwordIcon"
                               aria-hidden="true"></i>

                        </button>

                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

                <button type="submit" class="btn btn-login w-100">
                    <i class="bi bi-box-arrow-in-right me-2"
                       aria-hidden="true"></i>
                    Masuk ke Sistem
                </button>

            </form>

            <hr class="mt-4">

            <div class="text-center footer-text">
                Dinas Komunikasi dan Informatika
                <br>
                Kabupaten Lampung Utara
            </div>

        </div>

        <p class="text-center footer-text mt-3 mb-0">
            &copy; {{ date('Y') }} SIMPEL-LU
        </p>

    </div>
</main>

<script>
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    const passwordIcon = document.getElementById('passwordIcon');

    togglePassword.addEventListener('click', function () {
        const show = password.type === 'password';

        password.type = show ? 'text' : 'password';

        passwordIcon.classList.toggle('bi-eye', !show);
        passwordIcon.classList.toggle('bi-eye-slash', show);

        this.setAttribute('aria-pressed', String(show));

        this.setAttribute(
            'aria-label',
            show ? 'Sembunyikan password' : 'Tampilkan password'
        );
    });
</script>

</body>
</html>

