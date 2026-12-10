@extends('layouts.guest')

@section('title', 'Beranda - OLIMFY')

@section('content')
<section class="text-white py-5" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
    <div class="container py-4 text-center">
        <span class="badge bg-white bg-opacity-10 border border-white border-opacity-25 text-white px-3 py-2 rounded-pill mb-3">
            <i class="bi bi-stars text-warning me-1"></i> Portal Kompetisi Akademik Nasional
        </span>
        <h1 class="display-5 fw-bold mb-3">Temukan &amp; Ikuti Kompetisi Terbaik di Indonesia</h1>
        <p class="lead opacity-90 mb-4 mx-auto" style="max-width: 650px;">Platform terpadu untuk mengeksplorasi lomba akademik, hackathon, desain, dan olimpiade tingkat nasional.</p>
        <form action="{{ route('explore') }}" method="GET" class="mx-auto" style="max-width: 600px;">
            <div class="input-group input-group-lg shadow-sm rounded-3 overflow-hidden">
                <input type="text" name="keyword" class="form-control border-0" placeholder="Cari lomba hackathon, UI/UX, karya tulis...">
                <button class="btn btn-warning fw-bold px-4" type="submit"><i class="bi bi-search me-1"></i> Cari</button>
            </div>
        </form>
        <div class="d-flex flex-wrap justify-content-center gap-4 mt-4 small">
            <span><i class="bi bi-trophy text-warning me-1"></i> <strong>{{ $totalActiveCompetitions }}</strong> Lomba Aktif</span>
            <span><i class="bi bi-people text-warning me-1"></i> <strong>{{ $totalParticipants }}</strong> Pendaftar</span>
        </div>
    </div>
</section>

<section class="container my-5">
    <div class="text-center mb-4">
        <h3 class="fw-bold mb-1">Eksplorasi Berdasarkan Kategori</h3>
        <p class="text-body-secondary small mb-0">Pilih bidang kompetisi sesuai minat dan keahlian tim Anda.</p>
    </div>
    <div class="row g-3">
        @foreach($categories as $cat)
        <div class="col-6 col-md-3">
            <a href="{{ route('explore', ['kategori[]' => $cat->nama_kategori]) }}" class="text-decoration-none">
                <div class="card text-center p-4 h-100">
                    <div class="rounded-3 bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 52px; height: 52px;">
                        <i class="bi {{ $cat->ikon ?: 'bi-tag' }} fs-4"></i>
                    </div>
                    <h5 class="fw-bold text-dark fs-6 mb-0">{{ $cat->nama_kategori }}</h5>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</section>

<section class="container my-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Kompetisi Unggulan</h3>
            <p class="text-body-secondary small mb-0">Lomba pilihan dengan antusiasme peserta tertinggi.</p>
        </div>
        <a href="{{ route('explore') }}" class="btn btn-outline-primary btn-sm">Lihat Semua <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
    <div class="row g-4">
        @foreach($popularCompetitions as $comp)
        <div class="col-md-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <div class="mb-2 d-flex flex-wrap gap-1">
                        <span class="badge bg-primary-subtle text-primary">{{ $comp->kategori }}</span>
                        <span class="badge bg-secondary-subtle text-secondary">{{ $comp->jenjang }}</span>
                    </div>
                    <h5 class="card-title fw-bold fs-6">{{ $comp->judul }}</h5>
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
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <span class="fw-bold text-primary">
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

<section id="cara-kerja" class="bg-white border-top border-bottom py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h3 class="fw-bold mb-1">Cara Kerja OLIMFY</h3>
            <p class="text-muted small mb-0">Alur pendaftaran hingga pengumpulan karya dalam satu platform terstruktur.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card bg-light border h-100 p-3">
                    <div class="fw-bold text-primary mb-2">1. Jelajahi Kompetisi</div>
                    <p class="small text-muted mb-0">Cari lomba sesuai kategori, jenjang pendidikan, dan mode pelaksanaan pada halaman Jelajah Lomba.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card bg-light border h-100 p-3">
                    <div class="fw-bold text-primary mb-2">2. Daftar Tim &amp; Unggah Berkas</div>
                    <p class="small text-muted mb-0">Lengkapi data ketua, anggota tim, serta dokumen KTM dan proposal untuk mendapatkan kode invoice.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card bg-light border h-100 p-3">
                    <div class="fw-bold text-primary mb-2">3. Konfirmasi Pembayaran &amp; Verifikasi</div>
                    <p class="small text-muted mb-0">Selesaikan simulasi pembayaran invoice dan pantau verifikasi berkas oleh panitia penyelenggara.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card bg-light border h-100 p-3">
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
