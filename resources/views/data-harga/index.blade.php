@extends('layouts.app')

@section('title', 'Data Harga Bahan Pokok')

@section('content')
@if ($errors->any())
    <div class="alert alert-danger">
        <div class="fw-semibold mb-1">Terdapat kesalahan:</div>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold text-dark mb-1">Data Harga Bahan Pokok</h3>
        <p class="text-muted mb-0">Kelola dan telusuri rekaman harga pasar yang telah diinput ke dalam sistem.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('data-harga.template') }}" class="btn btn-outline-secondary d-flex align-items-center gap-1 shadow-sm">
            <i class="bi bi-download"></i> Unduh Template Excel
        </a>
        <a href="{{ route('data-harga.upload') }}" class="btn btn-outline-success d-flex align-items-center gap-1 shadow-sm">
            <i class="bi bi-file-earmark-excel"></i> Unggah Excel
        </a>
    </div>
</div>

<!-- IMPORT ERROR WARNINGS IF ANY -->
@if(session('import_errors') && count(session('import_errors')) > 0)
    <div class="alert alert-warning shadow-sm mb-4">
        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Catatan Baris yang Dilewati:</div>
        <ul class="mb-0 small ps-3">
            @foreach(session('import_errors') as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card card-custom p-4 shadow-sm mb-4">
    <!-- FILTER -->
    <form method="GET" action="{{ route('data-harga.index') }}" class="row g-3 mb-4">
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-secondary">Komoditas</label>
            <select name="komoditas_id" class="form-select">
                <option value="">-- Semua Komoditas --</option>
                @foreach($komoditasList as $k)
                    <option value="{{ $k->id }}" {{ request('komoditas_id') == $k->id ? 'selected' : '' }}>
                        {{ $k->nama_bahan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label small fw-semibold text-secondary">Pasar</label>
            <select name="pasar_id" class="form-select">
                <option value="">-- Semua Pasar --</option>
                @foreach($pasarList as $p)
                    <option value="{{ $p->id }}" {{ request('pasar_id') == $p->id ? 'selected' : '' }}>
                        {{ $p->nama_pasar }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label small fw-semibold text-secondary">Dari Tanggal</label>
            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
        </div>

        <div class="col-md-2">
            <label class="form-label small fw-semibold text-secondary">Sampai Tanggal</label>
            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
        </div>

        <div class="col-md-2 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-secondary flex-grow-1"><i class="bi bi-search"></i> Filter</button>
            @if(request()->hasAny(['komoditas_id', 'pasar_id', 'start_date', 'end_date']))
                <a href="{{ route('data-harga.index') }}" class="btn btn-outline-secondary" title="Reset filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Komoditas</th>
                    <th>Pasar</th>
                    <th>Tanggal Survei</th>
                    <th class="text-end">Harga (Rp)</th>
                    <th>Sumber Data</th>
                    <th>Petugas Input</th>
                    <th class="text-center" style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dataHarga as $index => $item)
                    <tr>
                        <td>{{ $dataHarga->firstItem() + $index }}</td>
                        <td class="fw-bold text-dark">{{ $item->komoditas?->nama_bahan }}</td>
                        <td>{{ $item->pasar?->nama_pasar }}</td>
                        <td><i class="bi bi-calendar3 me-1 text-muted"></i>{{ $item->tanggal->format('d/m/Y') }}</td>
                        <td class="text-end fw-bold text-primary">
                            {{ $item->formatted_harga }}
                            @if($item->sudah_dikoreksi && $item->harga_awal !== null)
                                <div class="small text-success fw-normal">
                                    Dikoreksi (awal Rp {{ number_format($item->harga_awal, 0, ',', '.') }})
                                </div>
                            @endif
                        </td>
                        <td><span class="small text-muted">{{ $item->sumber_data ?: 'BPS' }}</span></td>
                        <td><span class="small text-secondary">{{ $item->user?->nama ?? 'Sistem' }}</span></td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('data-harga.edit', $item->id) }}" class="btn btn-outline-primary" title="Edit Data">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapus{{ $item->id }}" title="Hapus Data">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>

                            <!-- MODAL HAPUS (WAJIB ALASAN) -->
                            <div class="modal fade" id="modalHapus{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog text-start">
                                    <div class="modal-content">
                                        <form action="{{ route('data-harga.destroy', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">Hapus Data Harga</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="p-3 bg-light rounded mb-3 small">
                                                    <div><strong>Komoditas:</strong> {{ $item->komoditas?->nama_bahan }}</div>
                                                    <div><strong>Pasar:</strong> {{ $item->pasar?->nama_pasar }}</div>
                                                    <div><strong>Tanggal:</strong> {{ $item->tanggal->format('d M Y') }}</div>
                                                    <div><strong>Harga:</strong> {{ $item->formatted_harga }}</div>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label fw-semibold small text-secondary">Alasan penghapusan <span class="text-danger">*</span></label>
                                                    <textarea name="alasan_hapus" class="form-control" rows="3" minlength="5" maxlength="500" required placeholder="Mis. data ganda, salah unggah berkas, pasar tidak disurvei."></textarea>
                                                </div>
                                                <div class="form-text">Data tidak dihapus permanen: alasan dan pelakunya dicatat, dan data bisa dipulihkan lewat impor Excel.</div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger">Hapus Data</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada data harga pasar yang sesuai dengan filter pencarian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $dataHarga->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection