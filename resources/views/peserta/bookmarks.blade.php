@extends('layouts.app')

@section('title', 'Kompetisi Disimpan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Watchlist Lomba Favorit</h1>
            <p class="text-body-secondary small mb-0">Daftar kompetisi yang Anda simpan untuk diikuti nanti.</p>
        </div>
        <a href="{{ route('explore') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-search me-1" aria-hidden="true"></i> Jelajah Lomba
        </a>
    </div>

    <div class="row g-4">
        @forelse($bookmarks as $comp)
        <div class="col-md-6 col-xl-4">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <div class="mb-2 d-flex flex-wrap gap-1">
                        <span class="badge bg-primary-subtle text-primary">{{ $comp->kategori }}</span>
                        <span class="badge bg-secondary-subtle text-secondary">{{ $comp->jenjang }}</span>
                    </div>
                    <h5 class="fw-bold fs-6">{{ $comp->judul }}</h5>
                    <p class="text-muted small">{{ Str::limit($comp->deskripsi, 90) }}</p>
                    <div class="mt-auto pt-2 border-top d-flex gap-2">
                        <a href="{{ route('lomba.detail', $comp->id) }}" class="btn btn-primary btn-sm flex-grow-1">Daftar Sekarang</a>
                        <form action="{{ route('bookmarks.toggle', $comp->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus dari Simpanan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5 text-body-secondary">
                    <i class="bi bi-bookmark fs-1 d-block mb-2" aria-hidden="true"></i>
                    <p class="mb-3">Belum ada lomba yang kamu simpan.</p>
                    <a href="{{ route('explore') }}" class="btn btn-primary btn-sm">Jelajahi lomba sekarang!</a>
                </div>
            </div>
        </div>
        @endforelse
    </div>
@endsection
