<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Deteksi Anomali Harga') - BPS Kota Palembang</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <style>
        :root {
            --bps-blue: #024b86;
            --bps-navy: #002c53;
            --bps-orange: #f26f21;
            --bps-cyan: #00a4e4;
            --bps-bg: #f4f7fb;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bps-bg);
            color: #2b303a;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar-bps {
            background: linear-gradient(135deg, var(--bps-navy) 0%, var(--bps-blue) 100%);
            box-shadow: 0 2px 10px rgba(0, 44, 83, 0.15);
        }

        .sidebar {
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            min-height: calc(100vh - 65px);
            padding: 1.25rem 0.75rem;
        }

        .sidebar .nav-link {
            color: #4a5568;
            font-weight: 500;
            padding: 0.65rem 1rem;
            border-radius: 0.5rem;
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.2s ease-in-out;
        }

        .sidebar .nav-link i {
            font-size: 1.15rem;
        }

        .sidebar .nav-link:hover {
            color: var(--bps-blue);
            background-color: #eef6fc;
        }

        .sidebar .nav-link.active {
            color: #ffffff;
            background: linear-gradient(135deg, var(--bps-blue) 0%, var(--bps-cyan) 100%);
            box-shadow: 0 4px 10px rgba(0, 164, 228, 0.25);
            font-weight: 600;
        }

        .sidebar-heading {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #a0aec0;
            font-weight: 700;
            padding: 0.75rem 1rem 0.35rem;
        }

        .content-area {
            padding: 1.75rem 1.75rem 3rem;
            flex: 1;
        }

        .card-custom {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            background: #ffffff;
        }

        .stat-card {
            border-left: 4px solid var(--bps-blue);
        }

        .badge-role {
            font-size: 0.72rem;
            padding: 0.25rem 0.6rem;
            border-radius: 50rem;
            font-weight: 600;
        }

        @media print {
            .navbar, .sidebar, .btn-print, .no-print {
                display: none !important;
            }
            .content-area {
                padding: 0 !important;
            }
            body {
                background-color: #ffffff !important;
            }
        }

        html {
            font-size: 75%;
        }

        /* Perlebar area konten di layar besar */
        @media (min-width: 1400px) 
            .container {
                max-width: 1700px;
            }
    </style>
    @stack('styles')
</head>
<body>

    <!-- TOP NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-bps sticky-top py-2">
        <div class="container-fluid px-3">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
                <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('images/Logo_BPS.png') }}"
                alt="Logo BPS Kota Palembang"
                style="width: 35px; height: 35px; object-fit: contain;">
                </div>
                <div>
                    <span class="fw-bold tracking-tight">SISTEM DETEKSI ANOMALI HARGA</span>
                    <span class="d-block text-white-50" style="font-size: 0.75rem; margin-top: -3px;">BPS KOTA PALEMBANG</span>
                </div>
            </a>

            <div class="d-flex align-items-center gap-3 ms-auto">
                <a href="{{ route('public.dashboard') }}" target="_blank" class="btn btn-sm btn-outline-light d-none d-md-inline-flex align-items-center gap-1">
                    <i class="bi bi-globe"></i> Lihat Dashboard Publik
                </a>

                <div class="dropdown">
                    <button class="btn btn-sm btn-light dropdown-toggle d-flex align-items-center gap-2 rounded-pill px-3 py-1.5 shadow-sm" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle fs-6 text-primary"></i>
                        <span class="fw-semibold text-dark">{{ Auth::user()->nama }}</span>
                        <span class="badge bg-primary text-white badge-role">{{ Auth::user()->role_label }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                        <li class="px-3 py-2 border-bottom">
                            <div class="small text-muted">Masuk sebagai:</div>
                            <div class="fw-bold">{{ Auth::user()->username }}</div>
                            <div class="badge bg-secondary badge-role mt-1">{{ Auth::user()->role_label }}</div>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger py-2 d-flex align-items-center gap-2">
                                    <i class="bi bi-box-arrow-right"></i> Keluar (Logout)
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid flex-grow-1">
        <div class="row">
            <!-- SIDEBAR -->
            <div class="col-lg-2 col-md-3 d-none d-md-block sidebar">
                <nav class="nav flex-column">
                    <div class="sidebar-heading">Menu Utama</div>
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-grid-1x2-fill"></i> Dashboard
                    </a>

                    @if(Auth::user()->isOperator())
                    <div class="sidebar-heading">Pengolahan Data Harga</div>
                    <a class="nav-link {{ request()->routeIs('data-harga.index') ? 'active' : '' }}" href="{{ route('data-harga.index') }}">
                        <i class="bi bi-table"></i> Data Harga Pasar
                    </a>
                    <a class="nav-link {{ request()->routeIs('data-harga.upload') ? 'active' : '' }}" href="{{ route('data-harga.upload') }}">
                        <i class="bi bi-file-earmark-excel"></i> Unggah Berkas Excel
                    </a>

                    <div class="sidebar-heading">Analisis Machine Learning</div>
                    <a class="nav-link {{ request()->routeIs('deteksi.*') ? 'active' : '' }}" href="{{ route('deteksi.index') }}">
                        <i class="bi bi-cpu"></i> Deteksi Anomali
                    </a>
                    @endif

                    <div class="sidebar-heading">Laporan & Rekapitulasi</div>
                    <a class="nav-link {{ request()->routeIs('rekapitulasi.*') ? 'active' : '' }}" href="{{ route('rekapitulasi.index') }}">
                        <i class="bi bi-clipboard-data"></i> Rekapitulasi Hasil
                    </a>

                    @if(Auth::user()->isOperator())
                    <div class="sidebar-heading">Master Data</div>
                    <a class="nav-link {{ request()->routeIs('komoditas.*') ? 'active' : '' }}" href="{{ route('komoditas.index') }}">
                        <i class="bi bi-basket2"></i> Komoditas
                    </a>
                    <a class="nav-link {{ request()->routeIs('pasar.*') ? 'active' : '' }}" href="{{ route('pasar.index') }}">
                        <i class="bi bi-shop"></i> Pasar
                    </a>
                    @endif

                    @if(Auth::user()->isOperator())
                    <div class="sidebar-heading">Pengaturan Sistem</div>
                    <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                        <i class="bi bi-people"></i> Manajemen Pengguna
                    </a>
                    @endif
                </nav>
            </div>

            <!-- MAIN CONTENT AREA -->
            <main class="col-lg-10 col-md-9 ms-sm-auto content-area">
                <!-- FLASH MESSAGES -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm d-flex align-items-center gap-2 mb-4" role="alert">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <div>{{ session('success') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm d-flex align-items-center gap-2 mb-4" role="alert">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                        <div>{{ session('error') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('info'))
                    <div class="alert alert-info alert-dismissible fade show shadow-sm d-flex align-items-center gap-2 mb-4" role="alert">
                        <i class="bi bi-info-circle-fill fs-5"></i>
                        <div>{{ session('info') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>

