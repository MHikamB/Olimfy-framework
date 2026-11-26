@extends('layouts.app')

@section('title', 'Profil Akun')

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-sm" style="max-width: 700px;">
        <div class="card-header fw-bold">Edit Biodata &amp; Profil Akademik</div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('peserta.profil.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text"
                           id="name"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}"
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="nim_nisn" class="form-label">NIM / NISN</label>
                    <input type="text"
                           id="nim_nisn"
                           name="nim_nisn"
                           class="form-control @error('nim_nisn') is-invalid @enderror"
                           value="{{ old('nim_nisn', $profile->nim_nisn ?? '') }}">
                    @error('nim_nisn')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="institusi" class="form-label">Asal Kampus / Sekolah</label>
                    <input type="text"
                           id="institusi"
                           name="institusi"
                           class="form-control @error('institusi') is-invalid @enderror"
                           value="{{ old('institusi', $profile->institusi ?? '') }}"
                           required>
                    @error('institusi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="jenjang" class="form-label">Jenjang Pendidikan</label>
                    <select id="jenjang" name="jenjang" class="form-select @error('jenjang') is-invalid @enderror" required>
                        @foreach ($jenjangOptions as $j)
                            <option value="{{ $j }}" @selected(old('jenjang', $profile->jenjang ?? 'Mahasiswa') === $j)>{{ $j }}</option>
                        @endforeach
                    </select>
                    @error('jenjang')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="jurusan" class="form-label">Jurusan / Program Studi</label>
                    <input type="text"
                           id="jurusan"
                           name="jurusan"
                           class="form-control @error('jurusan') is-invalid @enderror"
                           value="{{ old('jurusan', $profile->jurusan ?? '') }}">
                    @error('jurusan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="no_hp" class="form-label">Nomor WhatsApp / HP</label>
                    <input type="text"
                           id="no_hp"
                           name="no_hp"
                           class="form-control @error('no_hp') is-invalid @enderror"
                           value="{{ old('no_hp', $profile->no_hp ?? '') }}"
                           required>
                    @error('no_hp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection
