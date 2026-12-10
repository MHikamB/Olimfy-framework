@extends('layouts.app')

@section('title', 'Pendaftaran Saya')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Pendaftaran Saya</h1>
            <p class="text-body-secondary small mb-0">Pantau status kurasi berkas, riwayat tim, dan tagihan pembayaran lomba Anda.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('peserta.pembatalan.index') }}" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-x-circle me-1" aria-hidden="true"></i>
                Riwayat Pembatalan
            </a>
            <a href="{{ url('/explore') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-search me-1" aria-hidden="true"></i>
                Cari Lomba Lain
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger mb-3" role="alert">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h2 class="h6 mb-0 fw-bold">
                <i class="bi bi-journal-check text-primary me-2" aria-hidden="true"></i>
                Riwayat Pendaftaran Kompetisi
            </h2>
        </div>

        <div class="card-body p-0">
            @if ($registrations->isEmpty())
                <div class="p-5 text-center text-body-secondary">
                    <i class="bi bi-inbox fs-1 d-block mb-2" aria-hidden="true"></i>
                    <p class="mb-3">Anda belum mendaftar ke kompetisi mana pun.</p>
                    <a href="{{ url('/explore') }}" class="btn btn-outline-primary btn-sm">
                        Jelajahi Kompetisi Tersedia
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">#</th>
                                <th>Nama Tim</th>
                                <th>Kompetisi</th>
                                <th>Tanggal Daftar</th>
                                <th>Berkas</th>
                                <th>Status Verifikasi</th>
                                <th>Pembayaran</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($registrations as $index => $reg)
                                <tr>
                                    <td class="ps-3">{{ $index + 1 }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $reg->nama_tim }}</div>
                                        <div class="small text-body-secondary">
                                            {{ $reg->members->count() }} anggota
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $reg->competition?->judul ?? '-' }}</div>
                                        <div class="small text-body-secondary">
                                            {{ $reg->competition?->kategori }} &middot; {{ formatRupiah($reg->competition?->biaya_pendaftaran) }}
                                        </div>
                                    </td>
                                    <td>{{ formatTanggalIndo($reg->created_at) }}</td>
                                    <td>
                                        @forelse ($reg->documents as $doc)
                                            <a
                                                href="{{ asset('storage/' . $doc->file_path) }}"
                                                target="_blank"
                                                rel="noopener"
                                                class="badge bg-light text-dark border text-decoration-none me-1"
                                            >
                                                <i class="bi bi-file-earmark-text me-1" aria-hidden="true"></i>
                                                {{ strtoupper(str_replace('_', ' ', $doc->jenis_dokumen)) }}
                                            </a>
                                        @empty
                                            <span class="text-body-secondary small">-</span>
                                        @endforelse
                                    </td>
                                    <td>
                                        {!! statusBadge($reg->status_verifikasi) !!}
                                        @if ($reg->catatan_kurasi)
                                            <div class="small text-body-secondary mt-1">
                                                Catatan: {{ $reg->catatan_kurasi }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($reg->payment)
                                            {!! statusBadge($reg->payment->status_pembayaran) !!}
                                            <div class="small text-body-secondary mt-1">
                                                {{ $reg->payment->kode_invoice }}
                                            </div>
                                        @else
                                            <span class="text-body-secondary small">-</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-3">
                                        @php
                                            $hasPendingCancellation = $reg->cancellations->contains('status', 'menunggu');
                                            $canCancel = ! in_array($reg->status_verifikasi, ['dibatalkan', 'ditolak'], true) && ! $hasPendingCancellation;
                                        @endphp
                                        <div class="d-flex justify-content-end gap-1 flex-wrap">
                                            @if ($reg->payment)
                                                <a href="{{ route('peserta.invoice.show', $reg->payment->id) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-receipt me-1" aria-hidden="true"></i>
                                                    Lihat Invoice
                                                </a>
                                            @endif
                                            @if ($hasPendingCancellation)
                                                <span class="badge bg-warning text-dark align-self-center">Pembatalan Diproses</span>
                                            @elseif ($canCancel)
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-danger"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalBatal{{ $reg->id }}">
                                                    <i class="bi bi-x-circle me-1" aria-hidden="true"></i>
                                                    Ajukan Pembatalan
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    @foreach ($registrations as $reg)
        @if (! in_array($reg->status_verifikasi, ['dibatalkan', 'ditolak'], true) && ! $reg->cancellations->contains('status', 'menunggu'))
            <div class="modal fade"
                 id="modalBatal{{ $reg->id }}"
                 tabindex="-1"
                 aria-labelledby="modalBatalLabel{{ $reg->id }}"
                 aria-hidden="true">
                <div class="modal-dialog">
                    <form method="POST" action="{{ route('peserta.pembatalan.store', $reg->id) }}">
                        @csrf
                        <div class="modal-content">
                            <div class="modal-header">
                                <h2 class="modal-title h5" id="modalBatalLabel{{ $reg->id }}">
                                    Ajukan Pembatalan: {{ $reg->nama_tim }}
                                </h2>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body">
                                <p class="text-body-secondary small">
                                    Anda akan mengajukan pembatalan pendaftaran untuk lomba
                                    <strong>{{ $reg->competition?->judul ?? '-' }}</strong>.
                                </p>
                                <label for="alasan_batal_{{ $reg->id }}" class="form-label fw-semibold">
                                    Alasan Pembatalan <span class="text-danger">*</span>
                                </label>
                                <textarea id="alasan_batal_{{ $reg->id }}"
                                          name="alasan"
                                          rows="4"
                                          class="form-control"
                                          minlength="10"
                                          placeholder="Jelaskan alasan pembatalan pendaftaran minimal 10 karakter..."
                                          required></textarea>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-send me-1" aria-hidden="true"></i>
                                    Kirim Pengajuan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @endforeach
@endsection
