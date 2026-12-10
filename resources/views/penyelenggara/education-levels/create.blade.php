@extends('layouts.app')

@section('title', 'Tambah Jenjang Pendidikan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Tambah Jenjang Pendidikan</h1>
            <p class="text-body-secondary small mb-0">Tambahkan referensi jenjang baru untuk kategori sasaran kompetisi.</p>
        </div>
        <a href="{{ route('penyelenggara.jenjang.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card" style="max-width: 620px;">
        <div class="card-header fw-bold">
            <i class="bi bi-mortarboard text-primary me-2"></i> Formulir Jenjang Pendidikan
        </div>
        <div class="card-body">
            <form action="{{ route('penyelenggara.jenjang.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Kode Jenjang <span class="text-danger">*</span></label>
                    <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror" value="{{ old('kode') }}" placeholder="Contoh: MHS" required>
                    @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Jenjang <span class="text-danger">*</span></label>
                    <input type="text" name="nama_jenjang" class="form-control @error('nama_jenjang') is-invalid @enderror" value="{{ old('nama_jenjang') }}" placeholder="Contoh: Mahasiswa" required>
                    @error('nama_jenjang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="3">{{ old('keterangan') }}</textarea>
                    @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('penyelenggara.jenjang.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection