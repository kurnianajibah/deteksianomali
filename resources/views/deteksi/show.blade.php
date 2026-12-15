@extends('layouts.app')

@section('title', 'Hasil Deteksi Anomali #' . $deteksi->id)

@section('content')
@if ($errors->any())
    <div class="alert alert-danger">
        <div class="fw-semibold mb-1">Pemeriksaan tidak dapat disimpan:</div>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <div class="d-flex align-items-center gap-2">
            <h3 class="fw-bold text-dark mb-0">Hasil Deteksi Anomali #{{ $deteksi->id }}</h3>
            {!! $deteksi->status_badge !!}
        </div>
        <p class="text-muted mb-0">
            Dijalankan oleh <strong>{{ $deteksi->user?->nama ?? 'Sistem' }}</strong> pada {{ $deteksi->created_at->format('d M Y H:i') }}
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('deteksi.index') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i> Kembali ke Riwayat
        </a>
        <a href="{{ route('rekapitulasi.index', ['riwayat_id' => $deteksi->id]) }}" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1">
            <i class="bi bi-file-earmark-bar-graph"></i> Buka Rekapitulasi Lengkap
        </a>
    </div>
</div>

<!-- KARTU RINGKASAN HASIL -->
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="card card-custom p-3 border-start border-primary border-4 shadow-sm h-100">
            <div class="text-muted small fw-semibold">Total Data Dianalisis</div>
            <div class="fs-4 fw-bold text-dark mt-1">{{ number_format($deteksi->total_data) }} Data Harga</div>
            <div class="small text-secondary mt-1">
                {{ $deteksi->periode_awal ? $deteksi->periode_awal->format('d M') : '' }} - {{ $deteksi->periode_akhir ? $deteksi->periode_akhir->format('d M Y') : '' }}
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-custom p-3 border-start border-danger border-4 shadow-sm h-100">
            <div class="text-muted small fw-semibold">Terindikasi Anomali</div>
            <div class="fs-4 fw-bold text-danger mt-1">{{ number_format($deteksi->total_anomali) }} Data</div>
            <div class="small text-secondary mt-1">
                {{ $deteksi->total_data > 0 ? number_format(($deteksi->total_anomali / $deteksi->total_data) * 100, 1) : 0 }}% dari keseluruhan data
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-custom p-3 border-start border-success border-4 shadow-sm h-100">
            <div class="text-muted small fw-semibold">Data Pola Wajar (Normal)</div>
            <div class="fs-4 fw-bold text-success mt-1">{{ number_format($deteksi->total_normal) }} Data</div>
            <div class="small text-secondary mt-1">Memenuhi pola umum pasar</div>
        </div>
    </div>

    <!-- <div class="col-md-3">
        <div class="card card-custom p-3 border-start border-info border-4 shadow-sm h-100">
            <div class="text-muted small fw-semibold">Waktu Pemrosesan</div>
            <div class="fs-4 fw-bold text-info mt-1">
                @if($deteksi->tanggal_selesai && $deteksi->tanggal_mulai)
                    {{ $deteksi->tanggal_mulai->diffInSeconds($deteksi->tanggal_selesai) }} detik
                @else
                    -
                @endif
            </div>
            <div class="small text-secondary mt-1">Integrasi Python scikit-learn</div>
        </div>
    </div> -->
</div>

<!-- VISUALISASI GRAFIK HASIL DETEKSI -->
<div class="card card-custom p-4 shadow-sm mb-4">
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2 border-bottom pb-3">
        <div>
            <h5 class="fw-bold mb-1 text-dark">
                <i class="bi bi-graph-up-arrow text-primary me-2"></i>Visualisasi Perbandingan Harga Antar Pasar
            </h5>
        </div>

        @if($distinctKomoditas->count() > 1)
            <div class="d-flex align-items-center gap-2">
                <label for="chart_komoditas_id" class="small fw-semibold text-secondary text-nowrap">Komoditas:</label>
                <form method="GET" action="{{ route('deteksi.show', $deteksi->id) }}">
                    <input type="hidden" name="filter_status" value="{{ $filterStatus }}">
                    <input type="hidden" name="filter_pemeriksaan" value="{{ $filterPemeriksaan }}">
                    <select name="chart_komoditas_id" id="chart_komoditas_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        @foreach($distinctKomoditas as $k)
                            <option value="{{ $k->id }}" {{ $chartKomoditas && $chartKomoditas->id == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_bahan }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
        @endif
    </div>

    <div class="row g-4">
        <!-- LINE CHART
        <div class="col-lg-8">
            <div class="p-3 bg-light rounded border">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold text-dark small">Tren Harga & Penanda Anomali</span>
                    <span class="badge bg-white text-dark border">Line Chart</span>
                </div>
                <div style="position: relative; height: 340px;">
                    <canvas id="deteksiLineChart"></canvas>
                </div>
            </div>
        </div> -->

        <!-- BAR CHART -->
        <div class="col-lg-12">
            <div class="p-3 bg-light rounded border">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold text-dark small">Rata-rata Harga Pasar</span>
                </div>
                <div style="position: relative; height: 380px;">
                    <canvas id="deteksiBarChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- TABEL DAFTAR DATA DETEKSI -->
<div class="card card-custom p-4 shadow-sm mb-4">
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <h5 class="fw-bold mb-0 text-dark">
            <i class="bi bi-table text-primary me-2"></i>Daftar Rinci Data Hasil Deteksi
        </h5>

        <!-- FILTER TABEL -->
        <form method="GET" action="{{ route('deteksi.show', $deteksi->id) }}" class="d-flex gap-2">
            <input type="hidden" name="chart_komoditas_id" value="{{ $chartKomoditas?->id }}">
            <select name="filter_status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="semua" {{ $filterStatus === 'semua' ? 'selected' : '' }}>Semua Status Model</option>
                <option value="anomali" {{ $filterStatus === 'anomali' ? 'selected' : '' }}>Hanya Indikasi Anomali</option>
                <option value="normal" {{ $filterStatus === 'normal' ? 'selected' : '' }}>Hanya Normal</option>
            </select>

            <select name="filter_pemeriksaan" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="semua" {{ $filterPemeriksaan === 'semua' ? 'selected' : '' }}>Semua Status Periksa</option>
                <option value="belum_diperiksa" {{ $filterPemeriksaan === 'belum_diperiksa' ? 'selected' : '' }}>Belum Diperiksa</option>
                <option value="sesuai" {{ $filterPemeriksaan === 'sesuai' ? 'selected' : '' }}>Sesuai Pasar</option>
                <option value="perlu_tindak_lanjut" {{ $filterPemeriksaan === 'perlu_tindak_lanjut' ? 'selected' : '' }}>Perlu Tindak Lanjut</option>
                <option value="sudah_dikoreksi" {{ $filterPemeriksaan === 'sudah_dikoreksi' ? 'selected' : '' }}>Sudah Dikoreksi</option>
            </select>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Komoditas</th>
                    <th>Pasar</th>
                    <th>Tanggal</th>
                    <th class="text-end">Harga (Rp)</th>
                    <th class="text-center">Indikasi Model</th>
                    <!-- <th class="text-center">Skor Anomali</th> -->
                    <th class="text-center">Status Pemeriksaan</th>
                    <th>Catatan Petugas</th>
                    @if(Auth::user()->isOperator())
                        <th class="text-center" style="width: 100px;">Tindakan</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($hasilDeteksiList as $index => $item)
                    <tr class="{{ $item->isAnomali() ? 'table-danger bg-opacity-25' : '' }}">
                        <td>{{ $hasilDeteksiList->firstItem() + $index }}</td>
                        <td class="fw-bold text-dark">{{ $item->dataHarga?->komoditas?->nama_bahan }}</td>
                        <td>{{ $item->dataHarga?->pasar?->nama_pasar }}</td>
                        <td><span class="small text-muted">{{ $item->dataHarga?->tanggal?->format('d/m/Y') }}</span></td>
                        <td class="text-end fw-bold {{ $item->isAnomali() ? 'text-danger' : 'text-dark' }}">
                            Rp {{ number_format($item->harga_tampil, 0, ',', '.') }}
                            @if($item->status_pemeriksaan === 'sudah_dikoreksi' && $item->riwayatKoreksi->first())
                                <div class="small text-success fw-normal">
                                    Dikoreksi menjadi Rp {{ number_format((float) $item->riwayatKoreksi->first()->harga_baru, 0, ',', '.') }}
                                </div>
                            @endif
                        </td>
                        <td class="text-center">{!! $item->status_anomali_badge !!}</td>
                        <!-- <td class="text-center">
                            <code>{{ number_format($item->skor_anomali, 3) }}</code>
                        </td> -->
                        <td class="text-center">{!! $item->status_pemeriksaan_badge !!}</td>
                        <td class="small text-muted">
                            @if($item->catatan_pemeriksaan)
                                <span>{{ $item->catatan_pemeriksaan }}</span>
                                <div class="text-secondary" style="font-size: 0.7rem;">
                                    Oleh: {{ $item->pemeriksa?->nama }} ({{ $item->tanggal_pemeriksaan?->format('d/m/Y H:i') }})
                                </div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        @if(Auth::user()->isOperator())
                            <td class="text-center">
                                @if($item->status_pemeriksaan === 'sudah_dikoreksi')
                                    <span class="small text-muted">Sudah dikoreksi</span>
                                @else
                                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#modalPemeriksaan{{ $item->id }}" title="Periksa atau tindak lanjuti">
                                        <i class="bi bi-pencil-square"></i> Periksa
                                    </button>
                                @endif

                                <!-- MODAL PEMERIKSAAN PETUGAS -->
                                <div class="modal fade" id="modalPemeriksaan{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog text-start">
                                        <div class="modal-content">
                                            <form action="{{ route('deteksi.pemeriksaan', $item->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold">Pemeriksaan / Tindak Lanjut Data</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="p-3 bg-light rounded mb-3 small">
                                                        <div><strong>Komoditas:</strong> {{ $item->dataHarga?->komoditas?->nama_bahan }}</div>
                                                        <div><strong>Pasar:</strong> {{ $item->dataHarga?->pasar?->nama_pasar }}</div>
                                                        <div><strong>Tanggal:</strong> {{ $item->dataHarga?->tanggal?->format('d M Y') }}</div>
                                                        <div><strong>Harga Terdata:</strong> <span class="fw-bold text-primary">Rp {{ number_format($item->harga_tampil, 0, ',', '.') }}</span></div>
                                                        <div><strong>Status Algoritma:</strong> {!! $item->status_anomali_badge !!} (Skor: {{ number_format($item->skor_anomali, 3) }})</div>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold small text-secondary">Hasil Verifikasi Petugas <span class="text-danger">*</span></label>
                                                        <select name="status_pemeriksaan" class="form-select js-status-pemeriksaan" required>
                                                            <option value="sesuai" {{ $item->status_pemeriksaan === 'sesuai' ? 'selected' : '' }}>
                                                                Sesuai (Harga terkonfirmasi wajar di lapangan)
                                                            </option>
                                                            <option value="perlu_tindak_lanjut" {{ $item->status_pemeriksaan === 'perlu_tindak_lanjut' ? 'selected' : '' }}>
                                                                Perlu Tindak Lanjut (Terindikasi keliru / butuh survei ulang)
                                                            </option>
                                                            <option value="belum_diperiksa" {{ $item->status_pemeriksaan === 'belum_diperiksa' ? 'selected' : '' }}>
                                                                Belum Diperiksa
                                                            </option>
                                                        </select>
                                                    </div>
                                                                                                        <div class="js-blok-koreksi d-none border rounded p-3 mb-3 bg-light">
                                                        <div class="fw-semibold small text-secondary mb-2">Koreksi harga (isi hanya bila harga memang keliru)</div>
                                                        <div class="mb-3">
                                                            <label class="form-label small text-secondary">Harga setelah koreksi (Rp)</label>
                                                            <input type="number" name="harga_koreksi" class="form-control" min="1" step="1" placeholder="Kosongkan bila belum dikoreksi">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label small text-secondary">Alasan koreksi <span class="text-muted">(wajib bila harga diisi)</span></label>
                                                            <select name="alasan_kategori" class="form-select">
                                                                <option value="">-- Pilih alasan --</option>
                                                                @foreach (\App\Models\RiwayatKoreksi::KATEGORI as $key => $label)
                                                                    <option value="{{ $key }}">{{ $label }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div>
                                                            <label class="form-label small text-secondary">Catatan alasan (mis. konfirmasi petugas lapangan)</label>
                                                            <textarea name="alasan_catatan" class="form-control" rows="2"></textarea>
                                                        </div>
                                                        <div class="form-text">Setelah disimpan, deteksi dijalankan ulang otomatis dan hasilnya terbuka sebagai proses baru.</div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold small text-secondary">Catatan Verifikasi / Tindak Lanjut</label>
                                                        <textarea name="catatan_pemeriksaan" class="form-control" rows="3" placeholder="Tuliskan keterangan hasil pengecekan lapangan...">{{ $item->catatan_pemeriksaan }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Simpan Pemeriksaan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center py-4 text-muted">Tidak ada data hasil deteksi yang sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $hasilDeteksiList->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Tampilkan isian koreksi hanya bila status = Perlu Tindak Lanjut
        document.querySelectorAll('.js-status-pemeriksaan').forEach(function (select) {
            const blok = select.closest('form').querySelector('.js-blok-koreksi');
            const atur = function () {
                const tampil = select.value === 'perlu_tindak_lanjut';
                blok.classList.toggle('d-none', !tampil);
                if (!tampil) {
                    blok.querySelectorAll('input, select, textarea').forEach(function (el) { el.value = ''; });
                }
            };
            select.addEventListener('change', atur);
            atur();
        });
        // Line Chart
        const lineCanvas = document.getElementById('deteksiLineChart');
        if (lineCanvas) {
            new Chart(lineCanvas, {
                type: 'line',
                data: {
                    labels: {!! json_encode($chartDates) !!},
                    datasets: {!! json_encode($lineDatasets) !!}
                },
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
        const barCanvas = document.getElementById('deteksiBarChart');
        if (barCanvas) {
            new Chart(barCanvas, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($barLabels) !!},
                    datasets: [{
                        label: 'Rata-rata Harga (Rp)',
                        data: {!! json_encode($barValues) !!},
                        backgroundColor: '#0d6efd',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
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

