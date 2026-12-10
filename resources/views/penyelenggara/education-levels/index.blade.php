@extends('layouts.app')

@section('title', 'Master Jenjang Pendidikan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Data Master: Jenjang Pendidikan</h1>
            <p class="text-body-secondary small mb-0">Kelola daftar jenjang sasaran peserta untuk kompetisi Anda.</p>
        </div>
        <a href="{{ route('penyelenggara.jenjang.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah Jenjang
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <form action="{{ route('penyelenggara.jenjang.index') }}" method="GET" class="row g-2">
                <div class="col-md-4">
                    <input type="text" name="keyword" class="form-control form-control-sm" placeholder="Cari kode atau nama jenjang..." value="{{ request('keyword') }}">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-sm btn-secondary">Cari</button>
                    @if(request('keyword'))
                    <a href="{{ route('penyelenggara.jenjang.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th width="120">Kode</th>
                        <th>Nama Jenjang</th>
                        <th>Keterangan</th>
                        <th width="140">Jumlah Lomba</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($educationLevels as $index => $level)
                    <tr>
                        <td>{{ $educationLevels->firstItem() + $index }}</td>
                        <td><span class="badge bg-info text-dark">{{ $level->kode }}</span></td>
                        <td class="fw-semibold">{{ $level->nama_jenjang }}</td>
                        <td class="text-muted">{{ $level->keterangan ?? '-' }}</td>
                        <td>{{ $level->competitions_count }} Lomba</td>
                        <td>
                            <a href="{{ route('penyelenggara.jenjang.edit', $level->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('penyelenggara.jenjang.destroy', $level->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus jenjang ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada data jenjang pendidikan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($educationLevels->hasPages())
        <div class="card-footer bg-white">
            {{ $educationLevels->links() }}
        </div>
        @endif
    </div>
@endsection