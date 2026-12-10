@extends('layouts.app')

@section('title', 'Dashboard Peserta')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Dashboard Peserta</h1>
            <p class="text-body-secondary small mb-0">Ringkasan pendaftaran lomba, watchlist tersimpan, dan rekomendasi kompetisi.</p>
        </div>
        <a href="{{ route('explore') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-search me-1" aria-hidden="true"></i> Jelajah Lomba
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                        <i class="bi bi-journal-check fs-5" aria-hidden="true"></i>
                    </div>
                    <div>
                        <div class="small text-body-secondary">Pendaftaran Aktif</div>
                        <div class="fs-4 fw-bold mb-0">{{ $totalRegistrations }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-warning-subtle text-warning-emphasis d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                        <i class="bi bi-bookmark-heart-fill fs-5" aria-hidden="true"></i>
                    </div>
                    <div>
                        <div class="small text-body-secondary">Lomba Tersimpan</div>
                        <div class="fs-4 fw-bold mb-0">{{ $totalBookmarks }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-success-subtle text-success d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                        <i class="bi bi-bell-fill fs-5" aria-hidden="true"></i>
                    </div>
                    <div>
                        <div class="small text-body-secondary">Notifikasi Baru</div>
                        <div class="fs-4 fw-bold mb-0">{{ $notifications->where('is_read', false)->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h6 fw-bold mb-0">Rekomendasi Lomba Untukmu</h2>
        <a href="{{ route('explore') }}" class="text-decoration-none small">Lihat semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-3">
        @foreach($recommendations as $rec)
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-primary-subtle text-primary align-self-start mb-2">{{ $rec->kategori }}</span>
                    <h6 class="fw-bold mb-2">{{ $rec->judul }}</h6>
                    <div class="mt-auto pt-2">
                        <a href="{{ route('lomba.detail', $rec->id) }}" class="btn btn-sm btn-outline-primary">Lihat Lomba</a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endsection
