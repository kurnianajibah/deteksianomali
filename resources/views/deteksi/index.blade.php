@extends('layouts.app')

@section('title', 'Deteksi Anomali Harga Antar Pasar')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold text-dark mb-1">Deteksi Anomali Harga Antar Pasar</h3>
    </div>
</div>

<div class="row g-6 mb-4">
    <!-- FORM EKSEKUSI DETEKSI -->
    <div class="col-12 col-xl-20">
        <div class="card card-custom p-4 shadow-sm h-100">
            <h5 class="fw-bold mb-3 text-dark border-bottom pb-2">
                <i class="bi bi-play-circle-fill text-primary me-2"></i>Parameter Eksekusi Deteksi
            </h5>

            <form action="{{ route('deteksi.run') }}" method="POST" id="formRunDeteksi">
                @csrf
                <div class="mb-3">
                    <label for="komoditas_id" class="form-label small fw-semibold text-secondary">Komoditas Bahan Pokok</label>
                    <select name="komoditas_id" id="komoditas_id" class="form-select">
                        <option value="">-- Semua Komoditas Bahan Pokok --</option>
                        @foreach($komoditasList as $k)
                            <option value="{{ $k->id }}" {{ old('komoditas_id') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_bahan }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">Pilih komoditas tertentu atau analisis seluruh komoditas sekaligus.</div>
                </div>

                <div class="row mb-3">
                    <div class="col-6">
                        <label for="start_date" class="form-label small fw-semibold text-secondary">Dari Tanggal</label>
                        <input type="date" name="start_date" id="start_date" class="form-control" value="{{ old('start_date', date('Y-m-d', strtotime('-14 days'))) }}">
                    </div>
                    <div class="col-6">
                        <label for="end_date" class="form-label small fw-semibold text-secondary">Sampai Tanggal</label>
                        <input type="date" name="end_date" id="end_date" class="form-control" value="{{ old('end_date', date('Y-m-d')) }}">
                    </div>
                </div>

                <div class="alert alert-info py-2 small mb-4">
                    <i class="bi bi-info-circle-fill me-1"></i>
                    Tersedia <strong>{{ number_format($totalDataHarga) }}</strong> data harga pasar di database untuk dianalisis.
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary py-2 d-flex align-items-center justify-content-center gap-2 shadow-sm" id="btnSubmit">
                        <i class="bi bi-cpu-fill"></i> Mulai Deteksi Anomali
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- RIWAYAT PELAKSANAAN DETEKSI SEBELUMNYA -->
<div class="card card-custom p-4 shadow-sm mb-4">
    <h5 class="fw-bold mb-3 text-dark">
        <i class="bi bi-clock-history text-primary me-2"></i>Riwayat Pelaksanaan Deteksi Anomali
    </h5>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 70px;">ID</th>
                    <th>Model Machine Learning</th>
                    <th>Periode Data</th>
                    <th class="text-center">Total Data</th>
                    <th class="text-center">Indikasi Anomali</th>
                    <th class="text-center">Status</th>
                    <th>Petugas Eksekusi</th>
                    <th>Waktu Pelaksanaan</th>
                    <th class="text-center" style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayatList as $r)
                    <tr>
                        <td class="fw-bold">#{{ $r->id }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $r->nama_model }}</div>
                            <span class="small text-muted">{{ Str::limit($r->keterangan, 40) }}</span>
                        </td>
                        <td>
                            <i class="bi bi-calendar-range me-1 text-muted"></i>
                            {{ $r->periode_awal ? $r->periode_awal->format('d/m/Y') : '-' }} s/d {{ $r->periode_akhir ? $r->periode_akhir->format('d/m/Y') : '-' }}
                        </td>
                        <td class="text-center fw-semibold">{{ number_format($r->total_data) }}</td>
                        <td class="text-center">
                            @if($r->total_anomali > 0)
                                <span class="badge bg-danger fs-6">{{ $r->total_anomali }}</span>
                            @else
                                <span class="badge bg-success">0 (Normal)</span>
                            @endif
                        </td>
                        <td class="text-center">{!! $r->status_badge !!}</td>
                        <td class="small">{{ $r->user?->nama ?? 'Sistem' }}</td>
                        <td class="small text-muted">{{ $r->created_at->format('d M Y H:i') }}</td>
                        <td class="text-center">
                            <a href="{{ route('deteksi.show', $r->id) }}" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1">
                                <i class="bi bi-eye"></i> Hasil
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">Belum ada riwayat proses deteksi anomali yang dijalankan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $riwayatList->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('formRunDeteksi')?.addEventListener('submit', function() {
        const btn = document.getElementById('btnSubmit');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memproses Isolation Forest...';
        }
    });
</script>
@endpush

