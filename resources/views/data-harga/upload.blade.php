@extends('layouts.app')

@section('title', 'Unggah Data Harga Excel')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="fw-bold text-dark mb-1">Unggah Berkas Excel Data Harga</h4>
                <p class="text-muted mb-0">Impor data survei harga bahan pokok secara massal menggunakan berkas spreadsheet.</p>
            </div>
            <a href="{{ route('data-harga.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
            </a>
        </div>

        <!-- PANDUAN FORMAT EXCEL -->
        <div class="card card-custom p-4 shadow-sm mb-4 border-start border-info border-4">
            <div class="d-flex align-items-start gap-3">
                <div class="bg-info bg-opacity-10 text-info rounded-circle p-2 fs-4">
                    <i class="bi bi-info-circle-fill"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-dark mb-2">Petunjuk Format Berkas Excel</h5>
                    <p class="small text-muted mb-2">
                        Pastikan berkas Excel Anda memiliki header baris pertama dengan ketentuan kolom berikut:
                    </p>
                    <div class="table-responsive mb-3">
                        <table class="table table-sm table-bordered bg-white small mb-0">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th>Komoditas</th>
                                    <th>Pasar</th>
                                    <th>Tanggal</th>
                                    <th>Harga</th>
                                    <th>Sumber Data</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Beras Premium (kg)</td>
                                    <td>Pasar Induk Jakabaring</td>
                                    <td>2026-10-25</td>
                                    <td>15000</td>
                                    <td>Survei BPS</td>
                                </tr>
                                <tr>
                                    <td>Minyak Goreng Kemasan</td>
                                    <td>Pasar 16 Ilir</td>
                                    <td>2026-10-25</td>
                                    <td>18500</td>
                                    <td>Survei BPS</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <ul class="small text-muted mb-3 ps-3">
                        <li>Format file yang didukung: <code>.xlsx</code> dan <code>.xls</code> (Maksimum 10MB).</li>
                        <li>Format tanggal dapat berupa <code>YYYY-MM-DD</code> atau format tanggal standar Excel.</li>
                        <li>Nilai harga harus berupa angka positif tanpa simbol mata uang.</li>
                    </ul>

                    <a href="{{ route('data-harga.template') }}" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark-arrow-down-fill"></i> Unduh Berkas Contoh / Template Resmi BPS
                    </a>
                </div>
            </div>
        </div>

        <!-- FORM UNGGAH -->
        <div class="card card-custom p-4 shadow-sm">
            <form action="{{ route('data-harga.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label for="file_excel" class="form-label fw-bold text-dark">
                        <i class="bi bi-file-earmark-excel text-success me-1"></i> Pilih Berkas Excel (.xlsx / .xls)
                    </label>
                    <input type="file" name="file_excel" id="file_excel" class="form-control form-control-lg @error('file_excel') is-invalid @enderror" accept=".xlsx,.xls" required>
                    @error('file_excel')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('data-harga.index') }}" class="btn btn-light px-3">Batal</a>
                    <button type="submit" class="btn btn-success px-4 d-flex align-items-center gap-2 shadow-sm">
                        <i class="bi bi-cloud-arrow-up-fill"></i> Mulai Unggah & Impor Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

