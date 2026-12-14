<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Sistem Deteksi Anomali Harga BPS Kota Palembang</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bps-blue: #024b86;
            --bps-navy: #002c53;
            --bps-cyan: #00a4e4;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #eef4fa 0%, #d8e6f3 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .login-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 15px 35px rgba(0, 44, 83, 0.12);
            overflow: hidden;
            background: #ffffff;
            max-width: 500px;
            width: 100%;
        }

        .login-header {
            background: linear-gradient(135deg, var(--bps-navy) 0%, var(--bps-blue) 100%);
            color: #ffffff;
            padding: 1.25rem 2rem 1.25rem;
            text-align: center;
        }

        .login-body {
            padding: 1.25rem;
        }

        .form-control {
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--bps-blue) 0%, var(--bps-cyan) 100%);
            border: none;
            padding: 0.75rem;
            font-weight: 600;
            border-radius: 0.5rem;
            box-shadow: 0 4px 12px rgba(0, 164, 228, 0.3);
        }

        .btn-login:hover {
            opacity: 0.95;
        }

        /* Judul halaman login */
        .login-header h4 {
            font-size: 22px;
        }

        /* Subjudul */
        .login-header p {
            font-size: 13px !important;
            line-height: 1.5;
        }

        /* Label Username dan Password */
        .form-label {
            font-size: 13px;
        }

        /* Tulisan di dalam input */
        .form-control {
            font-size: 13px;
        }

        /* Tulisan placeholder */
        .form-control::placeholder {
            font-size: 12px;
        }

        /* Tulisan checkbox */
        .form-check-label {
            font-size: 13px;
        }

        /* Tulisan tombol login */
        .btn-login {
            font-size: 15px;
        }

        /* Link kembali ke dashboard */
        .login-body a {
            font-size: 13px;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <div class="mb-3">
                <img src="{{ asset('images/Logo_BPS.png') }}"
                alt="Logo BPS Kota Palembang"
                style="width: 60px; height: 60px; object-fit: contain;">
            </div>
            <h4 class="fw-bold mb-1">Masuk ke Sistem</h4>
            <p class="small text-white-50 mb-0">Deteksi Anomali Harga Bahan Pokok Antar Pasar BPS Kota Palembang</strong></p>
        </div>

        <div class="login-body">
            @if(session('error'))
                <div class="alert alert-danger py-2 small d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold small text-secondary">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" id="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}" placeholder="Masukkan username Anda" required autofocus>
                    </div>
                    @error('username')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small text-secondary">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-key"></i></span>
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password" required>
                    </div>
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label small text-muted" for="remember">Ingat Sesi Saya</label>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary btn-login text-white">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </button>
                </div>

                <div class="text-center">
                    <a href="{{ route('public.dashboard') }}" class="text-decoration-none small text-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard Publik
                    </a>
                </div>
            </form>

            <!-- HINT AKUN DEMO
            <div class="mt-4 pt-3 border-top">
                <div class="small fw-bold text-secondary mb-2 text-center">Akun Uji Coba:</div>
                <div class="row g-2 text-center small">
                    <div class="col-4">
                        <div class="p-2 bg-light rounded border">
                            <span class="fw-bold d-block text-primary">Admin</span>
                            <span class="text-muted" style="font-size:0.75rem">admin / admin123</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 bg-light rounded border">
                            <span class="fw-bold d-block text-success">Petugas</span>
                            <span class="text-muted" style="font-size:0.75rem">petugas / petugas123</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 bg-light rounded border">
                            <span class="fw-bold d-block text-warning text-dark">Kasi</span>
                            <span class="text-muted" style="font-size:0.75rem">kasi / kasi123</span>
                        </div>
                    </div>
                </div>
            </div> -->
        </div>
    </div>

</body>
</html>

