@extends('layouts.app')

@section('title', 'Edit Data Harga')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h4 class="fw-bold text-dark mb-0">Perbarui Data Harga</h4>
            <a href="{{ route('data-harga.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card card-custom p-4 shadow-sm">
            <form action="{{ route('data-harga.update', $dataHarga->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="komoditas_id" class="form-label fw-semibold small text-secondary">Komoditas Bahan Pokok <span class="text-danger">*</span></label>
                    <select name="komoditas_id" id="komoditas_id" class="form-select @error('komoditas_id') is-invalid @enderror" required>
                        @foreach($komoditasList as $k)
                            <option value="{{ $k->id }}" {{ old('komoditas_id', $dataHarga->komoditas_id) == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_bahan }}
                            </option>
                        @endforeach
                    </select>
                    @error('komoditas_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="pasar_id" class="form-label fw-semibold small text-secondary">Pasar Lokasi Survei <span class="text-danger">*</span></label>
                    <select name="pasar_id" id="pasar_id" class="form-select @error('pasar_id') is-invalid @enderror" required>
                        @foreach($pasarList as $p)
                            <option value="{{ $p->id }}" {{ old('pasar_id', $dataHarga->pasar_id) == $p->id ? 'selected' : '' }}>
                                {{ $p->nama_pasar }}
                            </option>
                        @endforeach
                    </select>
                    @error('pasar_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="tanggal" class="form-label fw-semibold small text-secondary">Tanggal Survei <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" id="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', $dataHarga->tanggal->format('Y-m-d')) }}" required>
                        @error('tanggal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-secondary">Nilai Harga (Rp)</label>
                        <input type="text" class="form-control bg-light" value="{{ $dataHarga->formatted_harga }}" disabled>
                        @if($dataHarga->sudah_dikoreksi && $dataHarga->harga_awal !== null)
                            <div class="form-text text-success">
                                Sudah dikoreksi. Harga awal: Rp {{ number_format($dataHarga->harga_awal, 0, ',', '.') }}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="alert alert-info small py-2 mb-3">
                    <i class="bi bi-info-circle me-1"></i>
                    Harga tidak dapat diubah dari halaman ini. Bila harga keliru, jalankan deteksi anomali lalu lakukan koreksi pada halaman hasil deteksi (pilih "Perlu Tindak Lanjut") agar perubahan tercatat beserta alasannya.
                </div>

                <div class="mb-4">
                    <label for="sumber_data" class="form-label fw-semibold small text-secondary">Sumber Data / Petugas</label>
                    <input type="text" name="sumber_data" id="sumber_data" class="form-control @error('sumber_data') is-invalid @enderror" value="{{ old('sumber_data', $dataHarga->sumber_data) }}">
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('data-harga.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection