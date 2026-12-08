@extends('layouts.app')

@section('title', 'Rekapitulasi Hasil Deteksi & Pemeriksaan')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold text-dark mb-1">Rekapitulasi Hasil Deteksi & Pemeriksaan</h3>
        <p class="text-muted mb-0">Laporan rekapitulasi pemeriksaan deviasi harga bahan pokok antar pasar BPS Kota Palembang.</p>
    </div>
    <div class="d-flex gap-2 no-print">
        <button onclick="window.print()" class="btn btn-outline-dark d-flex align-items-center gap-1 shadow-sm">
            <i class="bi bi-printer"></i> Cetak Laporan Rekapitulasi
        </button>
    </div>
</div>

<!-- KARTU STATISTIK REKAP -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card card-custom p-3 border-start border-primary border-4 shadow-sm h-100">
            <div class="text-muted small fw-semibold">Total Titik Data Terpilih</div>
            <div class="fs-4 fw-bold text-dark mt-1">{{ number_format($totalItem) }} Data</div>
            <div class="small text-secondary mt-1">Sesuai filter aktif</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-custom p-3 border-start border-danger border-4 shadow-sm h-100">
            <div class="text-muted small fw-semibold">Terindikasi Anomali</div>
            <div class="fs-4 fw-bold text-danger mt-1">{{ number_format($totalAnomali) }} Data</div>
            <div class="small text-secondary mt-1">
                {{ $totalItem > 0 ? number_format(($totalAnomali / $totalItem) * 100, 1) : 0 }}% tingkat deviasi
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-custom p-3 border-start border-success border-4 shadow-sm h-100">
            <div class="text-muted small fw-semibold">Tervalidasi Sesuai Pasar</div>
            <div class="fs-4 fw-bold text-success mt-1">{{ number_format($totalSesuai) }} Data</div>
            <div class="small text-secondary mt-1">Terverifikasi wajar oleh petugas</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-custom p-3 border-start border-warning border-4 shadow-sm h-100">
            <div class="text-muted small fw-semibold">Perlu Tindak Lanjut</div>
            <div class="fs-4 fw-bold text-warning text-dark mt-1">{{ number_format($totalPerluTindakLanjut) }} Data</div>
            <div class="small text-secondary mt-1">
                {{ number_format($totalBelumDiperiksa) }} data anomali belum diperiksa
            </div>
        </div>
    </div>
</div>

<!-- FORM FILTER (HANYA DITAMPILKAN DI LAYAR, DISEMBUNYIKAN SAAT CETAK) -->
<div class="card card-custom p-4 shadow-sm mb-4 no-print">
    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-funnel text-primary me-2"></i>Filter Rekapitulasi</h6>
    <form method="GET" action="{{ route('rekapitulasi.index') }}" class="row g-3">
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-secondary">Riwayat Eksekusi</label>
            <select name="riwayat_id" class="form-select form-select-sm">
                <option value="">-- Semua Riwayat Deteksi --</option>
                @foreach($riwayatList as $r)
                    <option value="{{ $r->id }}" {{ request('riwayat_id') == $r->id ? 'selected' : '' }}>
                        #{{ $r->id }} ({{ $r->created_at->format('d/m/Y') }} - {{ $r->total_anomali }} anomali)
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label small fw-semibold text-secondary">Komoditas</label>
            <select name="komoditas_id" class="form-select form-select-sm">
                <option value="">-- Semua Komoditas --</option>
                @foreach($komoditasList as $k)
                    <option value="{{ $k->id }}" {{ request('komoditas_id') == $k->id ? 'selected' : '' }}>
                        {{ $k->nama_bahan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label small fw-semibold text-secondary">Pasar</label>
            <select name="pasar_id" class="form-select form-select-sm">
                <option value="">-- Semua Pasar --</option>
                @foreach($pasarList as $p)
                    <option value="{{ $p->id }}" {{ request('pasar_id') == $p->id ? 'selected' : '' }}>
                        {{ $p->nama_pasar }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label small fw-semibold text-secondary">Status Model</label>
            <select name="status_anomali" class="form-select form-select-sm">
                <option value="semua">Semua Status</option>
                <option value="anomali" {{ request('status_anomali') === 'anomali' ? 'selected' : '' }}>Hanya Anomali</option>
                <option value="normal" {{ request('status_anomali') === 'normal' ? 'selected' : '' }}>Hanya Normal</option>
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label small fw-semibold text-secondary">Hasil Verifikasi</label>
            <select name="status_pemeriksaan" class="form-select form-select-sm">
                <option value="semua">Semua Verifikasi</option>
                <option value="belum_diperiksa" {{ request('status_pemeriksaan') === 'belum_diperiksa' ? 'selected' : '' }}>Belum Diperiksa</option>
                <option value="sesuai" {{ request('status_pemeriksaan') === 'sesuai' ? 'selected' : '' }}>Sesuai</option>
                <option value="perlu_tindak_lanjut" {{ request('status_pemeriksaan') === 'perlu_tindak_lanjut' ? 'selected' : '' }}>Perlu Tindak Lanjut</option>
            </select>
        </div>

        <div class="col-12 d-flex justify-content-end gap-2 pt-2 border-top">
            <button type="submit" class="btn btn-secondary btn-sm px-4"><i class="bi bi-search me-1"></i> Terapkan Filter</button>
            <a href="{{ route('rekapitulasi.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
    </form>
</div>

<!-- PRINT HEADER (HANYA MUNCUL KETIKA DICETAK) -->
<div class="d-none d-print-block text-center mb-4 border-bottom pb-3">
    <h4 class="fw-bold mb-1">BADAN PUSAT STATISTIK KOTA PALEMBANG</h4>
    <h5 class="fw-semibold mb-1">REKAPITULASI PEMERIKSAAN DETEKSI ANOMALI HARGA BAHAN POKOK</h5>
    <p class="small text-muted mb-0">Dicetak pada: {{ date('d F Y, H:i') }} WIB &bull; Sistem Monitoring Komoditas Pasar</p>
</div>

<!-- TABEL REKAPITULASI -->
<div class="card card-custom p-4 shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0 font-monospace small" style="font-family: inherit;">
            <thead class="table-light">
                <tr class="text-center align-middle">
                    <th style="width: 45px;">No</th>
                    <th>Deteksi</th>
                    <th>Komoditas</th>
                    <th>Pasar</th>
                    <th>Tanggal</th>
                    <th class="text-end">Harga (Rp)</th>
                    <th>Indikasi Model</th>
                    <!-- <th>Skor</th> -->
                    <th>Status Verifikasi</th>
                    <th>Catatan Pemeriksaan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($hasilList as $index => $item)
                    <tr>
                        <td class="text-center">{{ $hasilList->firstItem() + $index }}</td>
                        <td class="text-center">#{{ $item->riwayat_analisis_id }}</td>
                        <td class="fw-bold text-dark">{{ $item->dataHarga?->komoditas?->nama_bahan }}</td>
                        <td>{{ $item->dataHarga?->pasar?->nama_pasar }}</td>
                        <td class="text-center">{{ $item->dataHarga?->tanggal?->format('d/m/Y') }}</td>
                        <td class="text-end fw-bold">{{ $item->dataHarga?->formatted_harga }}</td>
                        <td class="text-center">{!! $item->status_anomali_badge !!}</td>
                        <!-- <td class="text-center">{{ number_format($item->skor_anomali, 2) }}</td> -->
                        <td class="text-center">{!! $item->status_pemeriksaan_badge !!}</td>
                        <td class="small">
                            {{ $item->catatan_pemeriksaan ?: '-' }}
                            @if($item->diperiksa_oleh)
                                <span class="d-block text-muted" style="font-size:0.7rem">
                                    ({{ $item->pemeriksa?->nama }} - {{ $item->tanggal_pemeriksaan?->format('d/m/y') }})
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center py-4 text-muted">Tidak ada data rekapitulasi yang cocok dengan filter yang diterapkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 no-print">
        {{ $hasilList->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- TANDA TANGAN (HANYA MUNCUL DI CETAKAN) -->
<div class="d-none d-print-block mt-5">
    <div class="row">
        <div class="col-6 text-center">
            <p class="mb-5">Mengetahui,<br><strong>Kepala Seksi Distribusi</strong></p>
            <p class="fw-bold text-decoration-underline mb-0">Dra. Hj. Nuraini</p>
            <p class="small text-muted">NIP. 19740512 199803 2 001</p>
        </div>
        <div class="col-6 text-center">
            <p class="mb-5">Palembang, {{ date('d F Y') }}<br><strong>Petugas Pendata / Pemeriksa</strong></p>
            <p class="fw-bold text-decoration-underline mb-0">{{ Auth::user()->nama }}</p>
            <p class="small text-muted">NIP. 19910815 201402 1 003</p>
        </div>
    </div>
</div>
@endsection

