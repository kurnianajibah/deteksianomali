@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold text-dark mb-1">Manajemen Pengguna</h3>
        <p class="text-muted mb-0">Kelola akun, peran, dan hak akses pengguna sistem.</p>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-primary d-flex align-items-center gap-1 shadow-sm">
        <i class="bi bi-person-plus-fill"></i> Tambah Pengguna Baru
    </a>
</div>

<div class="card card-custom p-4 shadow-sm mb-4">
    <!-- FILTER & PENCARIAN -->
    <form method="GET" action="{{ route('users.index') }}" class="row g-3 mb-3">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan nama atau username..." value="{{ request('search') }}">
        </div>
        <div class="col-md-4">
            <select name="role" class="form-select" onchange="this.form.submit()">
                <option value="">-- Semua Peran Pengguna --</option>
                <option value="operator" {{ request('role') === 'operator' ? 'selected' : '' }}>Operator</option>
                <option value="kepala_seksi" {{ request('role') === 'kepala_seksi' ? 'selected' : '' }}>Kepala Seksi / Supervisor</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-secondary flex-grow-1"><i class="bi bi-search me-1"></i> Filter</button>
            @if(request()->hasAny(['search', 'role']))
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>Peran (Role)</th>
                    <th>Tanggal Dibuat</th>
                    <th class="text-center" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $index => $u)
                    <tr>
                        <td>{{ $users->firstItem() + $index }}</td>
                        <td class="fw-bold text-dark">
                            {{ $u->nama }}
                            @if($u->id === Auth::id())
                                <span class="badge bg-info text-dark ms-1" style="font-size: 0.65rem;">Akun Anda</span>
                            @endif
                        </td>
                        <td><code>{{ $u->username }}</code></td>
                        <td>
                            @if($u->role === 'operator')
                                <span class="badge bg-success">Operator</span>
                            @else
                                <span class="badge bg-warning text-dark">Kepala Seksi / Supervisor</span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $u->created_at?->format('d M Y H:i') ?? '-' }}</td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('users.edit', $u->id) }}" class="btn btn-outline-primary" title="Edit Pengguna">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                @if($u->id !== Auth::id())
                                    <form action="{{ route('users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun pengguna {{ $u->nama }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Hapus Pengguna">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Tidak ada data pengguna yang sesuai dengan filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection

