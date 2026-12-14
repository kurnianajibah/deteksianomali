<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Informasi Harga Bahan Pokok Antar Pasar') - BPS Kota Palembang</title>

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
            --bps-bg: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bps-bg);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .hero-banner {
            background: linear-gradient(135deg, var(--bps-navy) 0%, var(--bps-blue) 100%);
            color: #ffffff;
            padding: 3rem 0 2.5rem;
            position: relative;
            overflow: hidden;
        }

        .hero-banner::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(0, 164, 228, 0.25) 0%, transparent 70%);
            border-radius: 50%;
        }

        .card-custom {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            background: #ffffff;
        }

        .footer {
            background: var(--bps-navy);
            color: #94a3b8;
            padding: 2rem 0;
            margin-top: auto;
        }

        /* Perkecil ukuran dasar halaman agar tidak terlalu besar di layar lebar */
        html {
            font-size: 75%;
        }

        /* Perlebar area konten di layar besar */
        @media (min-width: 1400px) {
            .container {
                max-width: 1700px;
            }
        }

                /* ===== Percantik tampilan ===== */
        .navbar { box-shadow: 0 2px 12px rgba(0, 0, 0, 0.25); }

        .hero-banner {
            background:
                radial-gradient(circle at 85% 15%, rgba(242, 111, 33, 0.30), transparent 45%),
                linear-gradient(135deg, var(--bps-navy) 0%, var(--bps-blue) 100%);
        }
        .hero-banner::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.07) 1px, transparent 1px);
            background-size: 22px 22px;
        }
        .accent-bar {
            width: 64px;
            height: 4px;
            border-radius: 4px;
            background: var(--bps-orange);
            margin: 0.75rem 0 1rem;
        }
        .hero-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            font-size: 0.8rem;
            color: #fff;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: none; }
        }
        .card-custom {
            animation: fadeUp 0.5s ease both;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(2, 75, 134, 0.14);
        }

        .kpi-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.15);
        }
        .kpi-blue  { background: linear-gradient(135deg, #024b86, #00a4e4); }
        .kpi-green { background: linear-gradient(135deg, #0f9d58, #34d399); }
        .kpi-red   { background: linear-gradient(135deg, #dc2626, #f87171); }

        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #64748b;
        }
        .empty-state i { font-size: 2.5rem; color: var(--bps-cyan); display: block; margin-bottom: 0.5rem; }
    </style>
    @stack('styles')
</head>
<body>

    <!-- NAVBAR PUBLIK -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: var(--bps-navy);">
        <div class="container py-2">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('public.dashboard') }}">
                <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('images/Logo_BPS.png') }}"
                alt="Logo BPS Kota Palembang"
                style="width: 40px; height: 40px; object-fit: contain;">
                </div>
                <div>
                    <span class="fw-bold fs-6 tracking-tight text-white">PORTAL HARGA PASAR</span>
                    <span class="d-block text-white-50" style="font-size: 0.72rem; margin-top: -3px;">BPS KOTA PALEMBANG</span>
                </div>
            </a>

            <div class="ms-auto d-flex align-items-center gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-light rounded-pill px-3 py-1.5 btn-sm d-flex align-items-center gap-2">
                        <i class="bi bi-speedometer2"></i> Dashboard Internal
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary rounded-pill px-4 py-1.5 btn-sm d-flex align-items-center gap-2 shadow-sm">
                        <i class="bi bi-lock-fill"></i> Masuk Petugas
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="footer text-center">
        <div class="container">
            <p class="mb-1 text-white fw-semibold">Badan Pusat Statistik (BPS) Kota Palembang</p>
            <p class="small mb-0 text-white-50">Portal Informasi Perbandingan Harga Bahan Pokok Antar Pasar &copy; {{ date('Y') }}. Seluruh hak cipta dilindungi.</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>

