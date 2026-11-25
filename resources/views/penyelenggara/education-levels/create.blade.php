@extends('layouts.app')

@section('title', 'Tambah Jenjang Pendidikan')

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-sm" style="max-width: 600px;">
        <div class="card-header fw-bold">Tambah Jenjang Pendidikan</div>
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
                    <a href="{{ route('penyelenggara.jenjang.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection