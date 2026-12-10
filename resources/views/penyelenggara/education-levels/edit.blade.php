@extends('layouts.app')

@section('title', 'Edit Jenjang Pendidikan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Edit Jenjang Pendidikan</h1>
            <p class="text-body-secondary small mb-0">Perbarui kode, nama, atau keterangan jenjang pendidikan.</p>
        </div>
        <a href="{{ route('penyelenggara.jenjang.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card" style="max-width: 620px;">
        <div class="card-header fw-bold">
            <i class="bi bi-mortarboard text-primary me-2"></i> Formulir Edit Jenjang
        </div>
        <div class="card-body">
            <form action="{{ route('penyelenggara.jenjang.update', $educationLevel->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Kode Jenjang <span class="text-danger">*</span></label>
                    <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror" value="{{ old('kode', $educationLevel->kode) }}" required>
                    @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Jenjang <span class="text-danger">*</span></label>
                    <input type="text" name="nama_jenjang" class="form-control @error('nama_jenjang') is-invalid @enderror" value="{{ old('nama_jenjang', $educationLevel->nama_jenjang) }}" required>
                    @error('nama_jenjang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="3">{{ old('keterangan', $educationLevel->keterangan) }}</textarea>
                    @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('penyelenggara.jenjang.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection