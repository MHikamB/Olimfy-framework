@extends('layouts.guest')

@section('title', 'Jelajah Lomba - OLIMFY')

@section('content')
<div class="container my-4 my-lg-5">
    <div class="row g-4">
        <div class="col-lg-3">
            <div class="card p-3 sticky-lg-top" style="top: 84px;">
                <h5 class="fw-bold mb-3 fs-6"><i class="bi bi-funnel text-primary me-1"></i> Filter Lomba</h5>
                <form action="{{ route('explore') }}" method="GET">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kata Kunci</label>
                        <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control form-control-sm" placeholder="Nama lomba...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kategori</label>
                        @foreach($categories as $kat)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="kategori[]" value="{{ $kat->nama_kategori }}" id="kat_{{ $kat->id }}"
                                {{ in_array($kat->nama_kategori, (array) request('kategori')) || in_array((string) $kat->id, (array) request('category_id')) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="kat_{{ $kat->id }}">{{ $kat->nama_kategori }}</label>
                        </div>
                        @endforeach
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Jenjang Pendidikan</label>
                        @foreach($educationLevels as $jen)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="jenjang" value="{{ $jen->nama_jenjang }}" id="jen_{{ $jen->id }}"
                                {{ request('jenjang') == $jen->nama_jenjang || (string) request('education_level_id') === (string) $jen->id ? 'checked' : '' }}>
                            <label class="form-check-label small" for="jen_{{ $jen->id }}">{{ $jen->nama_jenjang }}</label>
                        </div>
                        @endforeach
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Mode Pelaksanaan</label>
                        <select name="mode" class="form-select form-select-sm">
                            <option value="">Semua Mode</option>
                            <option value="Online" {{ request('mode') == 'Online' ? 'selected' : '' }}>Online</option>
                            <option value="Offline" {{ request('mode') == 'Offline' ? 'selected' : '' }}>Offline</option>
                            <option value="Hybrid" {{ request('mode') == 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Urutkan</label>
                        <select name="sort" class="form-select form-select-sm">
                            <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                            <option value="deadline" {{ request('sort') == 'deadline' ? 'selected' : '' }}>Deadline Terdekat</option>
                            <option value="termurah" {{ request('sort') == 'termurah' ? 'selected' : '' }}>Biaya Termurah</option>
                        </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">Terapkan Filter</button>
                        <a href="{{ route('explore') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h4 class="fw-bold mb-0">Katalog Kompetisi</h4>
                    <span class="text-muted small">Menampilkan {{ $competitions->total() }} lomba tersedia</span>
                </div>
            </div>

            <div class="row g-4">
                @forelse($competitions as $comp)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge bg-primary-subtle text-primary">{{ $comp->kategori }}</span>
                                    <span class="badge bg-secondary-subtle text-secondary">{{ $comp->jenjang }}</span>
                                </div>
                                @if(auth()->check() && auth()->user()->hasRole('peserta'))
                                <form action="{{ route('bookmarks.toggle', $comp->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-light border-0 text-danger" title="Simpan Lomba">
                                        <i class="bi {{ auth()->user()->bookmarkedCompetitions->contains($comp->id) ? 'bi-bookmark-fill' : 'bi-bookmark' }}"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                            <h6 class="fw-bold">{{ $comp->judul }}</h6>
                            <p class="text-muted small mb-2"><i class="bi bi-building me-1"></i>{{ $comp->organizer->name ?? 'Penyelenggara' }}</p>
                            <p class="small text-secondary">{{ Str::limit($comp->deskripsi, 75) }}</p>

                            <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary small">
                                    {{ formatRupiah($comp->biaya_pendaftaran) }}
                                </span>
                                <a href="{{ route('lomba.detail', $comp->id) }}" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Tidak ada kompetisi yang sesuai dengan filter pencarianmu.</p>
                </div>
                @endforelse
            </div>

            <div class="mt-4">
                {{ $competitions->links() }}
            </div>
        </div>
    </div>
</div>
@endsection