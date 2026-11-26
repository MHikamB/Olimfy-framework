@extends('layouts.guest')

@section('content')
<!-- Hero Section -->
<section class="bg-primary text-white py-5">
    <div class="container py-4 text-center">
        <h1 class="display-5 fw-bold mb-3">Temukan &amp; Ikuti Kompetisi Terbaik di Indonesia</h1>
        <p class="lead mb-4 mx-auto" style="max-width: 650px;">Platform terpadu untuk mengeksplorasi lomba akademik, hackathon, desain, dan olimpiade tingkat nasional.</p>
        <form action="{{ route('explore') }}" method="GET" class="mx-auto" style="max-width: 600px;">
            <div class="input-group input-group-lg shadow">
                <input type="text" name="keyword" class="form-control border-0" placeholder="Cari lomba hackathon, UI/UX, karya tulis...">
                <button class="btn btn-warning fw-bold px-4" type="submit"><i class="bi bi-search me-1"></i> Cari</button>
            </div>
        </form>
        <div class="d-flex justify-content-center gap-4 mt-4 small">
            <span><i class="bi bi-trophy me-1"></i> <strong>{{ $totalActiveCompetitions }}</strong> Lomba Aktif</span>
            <span><i class="bi bi-people me-1"></i> <strong>{{ $totalParticipants }}</strong> Pendaftar</span>
        </div>
    </div>
</section>

<!-- Kartu Kategori -->
<section class="container my-5">
    <h3 class="fw-bold mb-4 text-center">Eksplorasi Berdasarkan Kategori</h3>
    <div class="row g-3">
        @foreach($categories as $cat)
        <div class="col-6 col-md-3">
            <a href="{{ route('explore', ['kategori[]' => $cat->nama_kategori]) }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm text-center p-4 h-100 hover-shadow">
                    <i class="bi {{ $cat->ikon ?: 'bi-tag' }} fs-1 text-primary mb-2"></i>
                    <h5 class="fw-bold text-dark mb-0">{{ $cat->nama_kategori }}</h5>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</section>

<!-- Kompetisi Unggulan -->
<section class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Kompetisi Unggulan</h3>
        <a href="{{ route('explore') }}" class="btn btn-outline-primary btn-sm">Lihat Semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
        @foreach($popularCompetitions as $comp)
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <div class="mb-2">
                        <span class="badge bg-primary-subtle text-primary">{{ $comp->kategori }}</span>
                        <span class="badge bg-secondary-subtle text-secondary">{{ $comp->jenjang }}</span>
                    </div>
                    <h5 class="card-title fw-bold">{{ $comp->judul }}</h5>
                    <p class="text-muted small mb-3">{{ Str::limit($comp->deskripsi, 80) }}</p>

                    <div class="mt-auto">
                        <div class="d-flex justify-content-between small text-muted mb-1">
                            <span>Kuota Terisi</span>
                            <span>{{ $comp->kuota_terisi }}/{{ $comp->kuota }}</span>
                        </div>
                        @php
                        $persen = $comp->kuota > 0 ? round(($comp->kuota_terisi / $comp->kuota) * 100) : 0;
                        @endphp
                        <div class="progress mb-3" style="height: 6px;">
                            <div class="progress-bar" data-width="{{ $persen }}"></div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-success">
                                {{ formatRupiah($comp->biaya_pendaftaran) }}
                            </span>
                            <a href="{{ route('lomba.detail', $comp->id) }}" class="btn btn-primary btn-sm">Detail</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- Cara Kerja -->
<section id="cara-kerja" class="bg-white border-top border-bottom py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h3 class="fw-bold mb-2">Cara Kerja OLIMFY</h3>
            <p class="text-muted mb-0">Alur pendaftaran hingga pengumpulan karya dalam satu platform terstruktur.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 bg-light h-100 p-3">
                    <div class="fw-bold text-primary mb-2">1. Jelajahi Kompetisi</div>
                    <p class="small text-muted mb-0">Cari lomba sesuai kategori, jenjang pendidikan, dan mode pelaksanaan pada halaman Jelajah Lomba.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 bg-light h-100 p-3">
                    <div class="fw-bold text-primary mb-2">2. Daftar Tim &amp; Unggah Berkas</div>
                    <p class="small text-muted mb-0">Lengkapi data ketua, anggota tim, serta dokumen KTM dan proposal untuk mendapatkan kode invoice.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 bg-light h-100 p-3">
                    <div class="fw-bold text-primary mb-2">3. Konfirmasi Pembayaran &amp; Verifikasi</div>
                    <p class="small text-muted mb-0">Selesaikan simulasi pembayaran invoice dan pantau verifikasi berkas oleh panitia penyelenggara.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 bg-light h-100 p-3">
                    <div class="fw-bold text-primary mb-2">4. Kumpulkan Karya</div>
                    <p class="small text-muted mb-0">Tim yang lolos seleksi dan lunas dapat mengunggah tautan atau berkas karya untuk dinilai juri.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    document.querySelectorAll('.progress-bar[data-width]').forEach(bar => {
        bar.style.width = bar.dataset.width + '%';
    });
</script>
@endpush
@endsection
