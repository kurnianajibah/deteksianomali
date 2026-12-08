@extends('layouts.app')

@section('title', 'Master Data Pasar')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold text-dark mb-1">Master Data Pasar</h3>
        <p class="text-muted mb-0">Kelola daftar pasar tradisional dan modern lokasi pencatatan harga BPS.</p>
    </div>
    <button class="btn btn-primary d-flex align-items-center gap-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPasar">
        <i class="bi bi-plus-circle"></i> Tambah Pasar Baru
    </button>
</div>

<div class="card card-custom p-4 shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 70px;">No</th>
                    <th>Nama Pasar</th>
                    <th class="text-center">Total Rekaman Harga</th>
                    <th>Tanggal Dibuat</th>
                    <th class="text-center" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pasarList as $index => $pasar)
                    <tr>
                        <td>{{ $pasarList->firstItem() + $index }}</td>
                        <td class="fw-bold text-dark">{{ $pasar->nama_pasar }}</td>
                        <td class="text-center">
                            <span class="badge bg-secondary bg-opacity-10 text-dark border">
                                {{ number_format($pasar->data_harga_count) }} data
                            </span>
                        </td>
                        <td class="small text-muted">{{ $pasar->created_at?->format('d M Y') ?? '-' }}</td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditPasar{{ $pasar->id }}" title="Edit Nama Pasar">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                @if($pasar->data_harga_count == 0)
                                    <form action="{{ route('pasar.destroy', $pasar->id) }}" method="POST" onsubmit="return confirm('Hapus data pasar ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Hapus Pasar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <!-- Modal Edit Pasar -->
                            <div class="modal fade" id="modalEditPasar{{ $pasar->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog text-start">
                                    <div class="modal-content">
                                        <form action="{{ route('pasar.update', $pasar->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">Edit Nama Pasar</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold small text-secondary">Nama Pasar <span class="text-danger">*</span></label>
                                                    <input type="text" name="nama_pasar" class="form-control" value="{{ $pasar->nama_pasar }}" required>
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
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada master data pasar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $pasarList->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- Modal Tambah Pasar -->
<div class="modal fade" id="modalTambahPasar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('pasar.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Pasar Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-secondary">Nama Pasar <span class="text-danger">*</span></label>
                        <input type="text" name="nama_pasar" class="form-control" placeholder="Contoh: Pasar Induk Jakabaring" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Pasar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

