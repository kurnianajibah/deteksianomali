@extends('layouts.public')

@section('title', 'Informasi Tren & Perbandingan Harga Bahan Pokok Antar Pasar')

@section('content')
<!-- HERO BANNER -->
<section class="hero-banner">
    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-white text-primary px-3 py-1.5 rounded-pill fw-semibold mb-3 shadow-sm">
                    <i class="bi bi-geo-alt-fill me-1"></i> Kota Palembang
                </span>
                <h1 class="display-6 fw-bold mb-0">Informasi Harga Bahan Pokok Antar Pasar</h1>
                <div class="accent-bar"></div>
                <p class="lead mb-0 text-white-50 fs-6">
                    Memantau pergerakan dan membandingkan harga komoditas pangan strategis di pasar-pasar utama Kota Palembang secara transparan dan berkala.
                </p>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <span class="hero-chip"><i class="bi bi-basket2-fill"></i> {{ count($komoditasList) }} Komoditas</span>
                    <span class="hero-chip"><i class="bi bi-shop"></i> {{ $totalPasarAktif }} Pasar</span>
                    <span class="hero-chip"><i class="bi bi-calendar-event"></i> {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} &ndash; {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</span>
                </div>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <div class="rounded-3 p-3 text-start shadow-sm" style="background-color: rgba(242, 111, 33, 0.85); border: 1px solid rgba(255, 255, 255, 0.35); backdrop-filter: blur(6px);">
                    <div class="small text-white">Pasar Terpantau</div>
                    <div class="fs-4 fw-bold text-white">{{ $totalPasarAktif }} Pasar Tradisional</div>
                    <div class="small text-white opacity-75 mt-1">Sumber: Survei Harga Pasar BPS</div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container py-4">
    <!-- FILTER KOMODITAS & PERIODE -->
    <div class="card card-custom p-4 mb-4 shadow-sm">
        <form method="GET" action="{{ route('public.dashboard') }}" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label for="komoditas_id" class="form-label fw-bold text-secondary small">
                    <i class="bi bi-basket2-fill me-1 text-primary"></i> PILIH KOMODITAS BAHAN POKOK:
                </label>
                <select name="komoditas_id" id="komoditas_id" class="form-select form-select-lg border-primary shadow-sm" onchange="this.form.submit()">
                    @foreach($komoditasList as $k)
                        <option value="{{ $k->id }}" {{ $selectedKomoditas && $selectedKomoditas->id == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_bahan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label for="start_date" class="form-label fw-bold text-secondary small">
                    <i class="bi bi-calendar-range me-1 text-primary"></i> DARI TANGGAL:
                </label>
                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ $startDate }}">
            </div>

            <div class="col-md-3">
                <label for="end_date" class="form-label fw-bold text-secondary small">
                    <i class="bi bi-calendar-check me-1 text-primary"></i> SAMPAI TANGGAL:
                </label>
                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ $endDate }}">
            </div>

            <div class="col-md-1 d-grid">
                <button type="submit" class="btn btn-primary" title="Terapkan Filter">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form>
    </div>

    @if($selectedKomoditas)
    <!-- RINGKASAN STATISTIK HARGA KOMODITAS TERPILIH -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-custom p-3 border-start border-primary border-4 shadow-sm h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold">Rata-rata Harga Pasar</div>
                        <div class="fs-4 fw-bold text-dark mt-1">Rp {{ number_format($avgPrice, 0, ',', '.') }}</div>
                        <div class="small text-secondary mt-1">{{ $selectedKomoditas->nama_bahan }}</div>
                    </div>
                    <div class="kpi-icon kpi-blue">
                        <i class="bi bi-cash-stack fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-custom p-3 border-start border-success border-4 shadow-sm h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold">Harga Terendah Periode Ini</div>
                        <div class="fs-4 fw-bold text-success mt-1">Rp {{ number_format($minPrice ?: 0, 0, ',', '.') }}</div>
                        <div class="small text-muted mt-1">Periode survei aktif</div>
                    </div>
                    <div class="kpi-icon kpi-green">
                        <i class="bi bi-graph-down-arrow fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-custom p-3 border-start border-danger border-4 shadow-sm h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold">Harga Tertinggi Periode Ini</div>
                        <div class="fs-4 fw-bold text-danger mt-1">Rp {{ number_format($maxPrice ?: 0, 0, ',', '.') }}</div>
                        <div class="small text-muted mt-1">Periode survei aktif</div>
                    </div>
                    <div class="kpi-icon kpi-red">
                        <i class="bi bi-graph-up-arrow fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- GRAFIK VISUALISASI -->
    <div class="row g-4 mb-4">
        <!-- BAR CHART: PERBANDINGAN RATA-RATA HARGA PASAR -->
        <div class="col-lg-4">
            <div class="card card-custom p-4 shadow-sm h-100">
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                    <div>
                        <h5 class="fw-bold mb-1 text-dark">
                            <i class="bi bi-bar-chart-fill text-primary me-2"></i>Rata-rata Harga
                        </h5>
                        <p class="small text-muted mb-0">Perbandingan per pasar</p>
                    </div>
                    <span class="badge bg-light text-dark border">Diagram Batang</span>
                </div>

                @if(count($barLabels) > 0)
                    <div style="position: relative; height: 350px;">
                        <canvas id="publicBarChart"></canvas>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="bi bi-bar-chart-line"></i>
                        <div class="fw-semibold">Belum ada data pada rentang tanggal ini</div>
                        <div class="small">Coba ubah periode atau pilih komoditas lain.</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- TABEL HARGA TERKINI PER PASAR -->
    <div class="card card-custom p-4 shadow-sm mb-4">
        <h5 class="fw-bold mb-3 text-dark">
            <i class="bi bi-table text-primary me-2"></i>Daftar Harga Terkini Berdasarkan Pasar ({{ $selectedKomoditas->nama_bahan }})
        </h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="py-3">No</th>
                        <th class="py-3">Nama Pasar</th>
                        <th class="py-3">Tanggal Data Terakhir</th>
                        <th class="py-3 text-end">Harga Terakhir</th>
                        <th class="py-3 text-center">Selisih dari Rata-rata</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestPrices as $index => $item)
                        @php
                            $diff = $item->harga - $avgPrice;
                            $diffPercent = $avgPrice > 0 ? ($diff / $avgPrice) * 100 : 0;
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold text-dark">{{ $item->pasar?->nama_pasar }}</td>
                            <td><i class="bi bi-calendar3 me-1 text-muted"></i>{{ $item->tanggal->format('d M Y') }}</td>
                            <td class="text-end fw-bold fs-6 text-primary">{{ $item->formatted_harga }}</td>
                            <td class="text-center">
                                @if($diff > 0)
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">
                                        +Rp {{ number_format($diff, 0, ',', '.') }} (+{{ number_format($diffPercent, 1) }}%)
                                    </span>
                                @elseif($diff < 0)
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                                        -Rp {{ number_format(abs($diff), 0, ',', '.') }} ({{ number_format($diffPercent, 1) }}%)
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">Sama dengan rata-rata</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada data harga pasar untuk komoditas ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Line Chart
        const lineCanvas = document.getElementById('publicLineChart');
        if (lineCanvas) {
            const lineData = {
                labels: {!! json_encode($uniqueDates) !!},
                datasets: {!! json_encode($lineDatasets) !!}
            };

            new Chart(lineCanvas, {
                type: 'line',
                data: lineData,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 12,
                                usePointStyle: true,
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed.y !== null) {
                                        label += 'Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                                    }
                                    return label;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: false,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + (value / 1000) + 'k';
                                }
                            }
                        }
                    }
                }
            });
        }

        // Bar Chart
        const barCanvas = document.getElementById('publicBarChart');
        if (barCanvas) {
            new Chart(barCanvas, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($barLabels) !!},
                    datasets: [{
                        label: 'Rata-rata Harga (Rp)',
                        data: {!! json_encode($barValues) !!},
                        backgroundColor: ['#024b86', '#00a4e4', '#f26f21', '#0f9d58', '#7c3aed', '#e11d48'],
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Rata-rata: Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: false,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + (value / 1000) + 'k';
                                }
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush