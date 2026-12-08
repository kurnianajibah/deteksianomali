@extends('layouts.app')

@section('title', 'Master Data Komoditas Bahan Pokok')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold text-dark mb-1">Master Data Komoditas</h3>
        <p class="text-muted mb-0">Daftar komoditas bahan pokok strategis yang disurvei dan dipantau BPS.</p>
    </div>
    <button class="btn btn-primary d-flex align-items-center gap-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahKomoditas">
        <i class="bi bi-plus-circle"></i> Tambah Komoditas Baru
    </button>
</div>

<div class="card card-custom p-4 shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 70px;">No</th>
                    <th>Nama Komoditas</th>
                    <th>Keterangan / Spesifikasi</th>
                    <th class="text-center">Total Rekaman Harga</th>
                    <th class="text-center" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($komoditasList as $index => $k)
                    <tr>
                        <td>{{ $komoditasList->firstItem() + $index }}</td>
                        <td class="fw-bold text-dark">{{ $k->nama_bahan }}</td>
                        <td class="text-muted small">{{ $k->keterangan ?: '-' }}</td>
                        <td class="text-center">
                            <span class="badge bg-secondary bg-opacity-10 text-dark border">
                                {{ number_format($k->data_harga_count) }} data
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditKomoditas{{ $k->id }}" title="Edit Komoditas">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                @if($k->data_harga_count == 0)
                                    <form action="{{ route('komoditas.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Hapus data komoditas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Hapus Komoditas">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <!-- Modal Edit Komoditas -->
                            <div class="modal fade" id="modalEditKomoditas{{ $k->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog text-start">
                                    <div class="modal-content">
                                        <form action="{{ route('komoditas.update', $k->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">Edit Komoditas</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold small text-secondary">Nama Bahan / Komoditas <span class="text-danger">*</span></label>
                                                    <input type="text" name="nama_bahan" class="form-control" value="{{ $k->nama_bahan }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold small text-secondary">Keterangan / Satuan</label>
                                                    <textarea name="keterangan" class="form-control" rows="2">{{ $k->keterangan }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada master data komoditas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $komoditasList->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- Modal Tambah Komoditas -->
<div class="modal fade" id="modalTambahKomoditas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('komoditas.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Komoditas Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-secondary">Nama Komoditas <span class="text-danger">*</span></label>
                        <input type="text" name="nama_bahan" class="form-control" placeholder="Contoh: Beras Premium (kg)" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-secondary">Keterangan / Satuan</label>
                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Contoh: Kualitas super per kg"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Komoditas</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

