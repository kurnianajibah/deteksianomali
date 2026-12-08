@extends('layouts.app')

@section('title', 'Dashboard Internal')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold text-dark mb-1">Selamat Datang, {{ $user->nama }}!</h3>
        <p class="text-muted mb-0">
            Anda masuk sebagai <strong class="text-primary">{{ $user->role_label }}</strong> di Sistem Deteksi Anomali Harga BPS Kota Palembang.
        </p>
    </div>
    <div class="d-flex gap-2">
        @if(Auth::user()->isOperator())
            <a href="{{ route('data-harga.upload') }}" class="btn btn-outline-success d-flex align-items-center gap-1 shadow-sm">
                <i class="bi bi-file-earmark-excel"></i> Unggah Excel
            </a>
            <a href="{{ route('deteksi.index') }}" class="btn btn-primary d-flex align-items-center gap-1 shadow-sm">
                <i class="bi bi-play-circle-fill"></i> Jalankan Deteksi Baru
            </a>
        @endif
        <a href="{{ route('rekapitulasi.index') }}" class="btn btn-outline-secondary d-flex align-items-center gap-1 shadow-sm">
            <i class="bi bi-file-earmark-bar-graph"></i> Rekapitulasi
        </a>
    </div>
</div>

<!-- KARTU STATISTIK RINGKASAN -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card card-custom p-3 border-start border-primary border-4 shadow-sm h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Total Komoditas</div>
                    <div class="fs-3 fw-bold text-dark mt-1">{{ number_format($stats['total_komoditas']) }}</div>
                    <div class="small text-secondary mt-1">Dipantau di {{ $stats['total_pasar'] }} pasar</div>
                </div>
                <div class="bg-primary bg-opacity-10 rounded-3 p-3 text-primary">
                    <i class="bi bi-database-fill-check fs-2"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-custom p-3 border-start border-info border-4 shadow-sm h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Riwayat Deteksi</div>
                    <div class="fs-3 fw-bold text-dark mt-1">{{ number_format($stats['total_riwayat_deteksi']) }}</div>
                    <div class="small text-secondary mt-1">Model Isolation Forest</div>
                </div>
                <div class="bg-info bg-opacity-10 rounded-3 p-3 text-info">
                    <i class="bi bi-cpu fs-2"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-custom p-3 border-start border-danger border-4 shadow-sm h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Terindikasi Anomali</div>
                    <div class="fs-3 fw-bold text-danger mt-1">{{ number_format($stats['total_anomali']) }}</div>
                    <div class="small text-secondary mt-1">Perlu pemeriksaan manusia</div>
                </div>
                <div class="bg-danger bg-opacity-10 rounded-3 p-3 text-danger">
                    <i class="bi bi-exclamation-triangle-fill fs-2"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-custom p-3 border-start border-warning border-4 shadow-sm h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Pemeriksaan Petugas</div>
                    <div class="fs-3 fw-bold text-warning text-dark mt-1">{{ number_format($stats['belum_diperiksa']) }}</div>
                    <div class="small text-secondary mt-1">
                        <span class="text-success fw-bold">{{ $stats['sesuai'] }} sesuai</span> &bull; 
                        <span class="text-warning fw-bold">{{ $stats['perlu_tindak_lanjut'] }} tindak lanjut</span>
                    </div>
                </div>
                <div class="bg-warning bg-opacity-10 rounded-3 p-3 text-warning">
                    <i class="bi bi-clipboard-check-fill fs-2"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- ANOMALI BELUM DIPERIKSA -->
    <div class="col-lg-7">
        <div class="card card-custom p-4 shadow-sm h-100">
            <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                <div>
                    <h5 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-bell-fill text-danger me-2"></i>Anomali Baru yang Memerlukan Pemeriksaan
                    </h5>
                    <p class="small text-muted mb-0">Pemeriksaan manusia penting untuk memverifikasi kondisi riil pasar</p>
                </div>
                <a href="{{ route('rekapitulasi.index', ['status_anomali' => 'anomali', 'status_pemeriksaan' => 'belum_diperiksa']) }}" class="small text-decoration-none">Lihat Semua &rarr;</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="small text-secondary">
                            <th>Komoditas</th>
                            <th>Pasar</th>
                            <th>Tanggal</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingAnomalies as $item)
                            <tr>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $item->dataHarga?->komoditas?->nama_bahan }}</div>
                                    <span class="badge bg-danger bg-opacity-10 text-danger" style="font-size:0.7rem">Skor: {{ number_format($item->skor_anomali, 2) }}</span>
                                </td>
                                <td>{{ $item->dataHarga?->pasar?->nama_pasar }}</td>
                                <td><span class="small text-muted">{{ $item->dataHarga?->tanggal?->format('d/m/Y') }}</span></td>
                                <td class="text-end fw-bold text-danger">{{ $item->dataHarga?->formatted_harga }}</td>
                                <td class="text-center">
                                    <a href="{{ route('deteksi.show', $item->riwayat_analisis_id) }}" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size:0.75rem" title="Tinjau hasil deteksi">
                                        Periksa
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="bi bi-shield-check text-success fs-2 d-block mb-1"></i>
                                    Tidak ada anomali yang menunggu pemeriksaan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- RIWAYAT PROSES DETEKSI TERAKHIR -->
    <div class="col-lg-5">
        <div class="card card-custom p-4 shadow-sm h-100">
            <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                <div>
                    <h5 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-clock-history text-primary me-2"></i>Eksekusi Deteksi Terakhir
                    </h5>
                    <p class="small text-muted mb-0">Riwayat eksekusi Isolation Forest</p>
                </div>
                @if(Auth::user()->isOperator())
                    <a href="{{ route('deteksi.index') }}" class="small text-decoration-none">Semua &rarr;</a>
                @endif
            </div>

            <div class="list-group list-group-flush">
                @forelse($recentRuns as $run)
                    <a href="{{ route('deteksi.show', $run->id) }}" class="list-group-item list-group-item-action py-3 px-0 border-bottom">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold text-dark">Deteksi #{{ $run->id }}</span>
                            {!! $run->status_badge !!}
                        </div>
                        <div class="small text-muted d-flex justify-content-between align-items-center">
                            <span>Periode: {{ $run->periode_awal?->format('d M') }} - {{ $run->periode_akhir?->format('d M Y') }}</span>
                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">
                                {{ $run->total_anomali }} anomali
                            </span>
                        </div>
                        <div class="small text-secondary mt-1" style="font-size: 0.75rem;">
                            <i class="bi bi-person me-1"></i>{{ $run->user?->nama ?? 'Sistem' }} &bull; {{ $run->created_at->diffForHumans() }}
                        </div>
                    </a>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-1"></i>
                        Belum ada proses deteksi yang dijalankan.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

