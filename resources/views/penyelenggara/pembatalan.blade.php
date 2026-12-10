@extends('layouts.app')

@section('title', 'Manajemen Pembatalan Peserta')

@section('content')
    <div class="mb-4">
        <h1 class="h4 fw-bold mb-1">Manajemen Pembatalan Peserta</h1>
        <p class="text-body-secondary small mb-0">
            Tinjau pengajuan pembatalan pendaftaran peserta dan kelola pengembalian kuota kompetisi.
        </p>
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
                <i class="bi bi-x-octagon text-danger me-2" aria-hidden="true"></i>
                Daftar Pengajuan Pembatalan ({{ $cancellations->count() }})
            </h2>
        </div>

        <div class="card-body p-0">
            @if ($cancellations->isEmpty())
                <div class="p-5 text-center text-body-secondary">
                    <i class="bi bi-inbox fs-1 d-block mb-2" aria-hidden="true"></i>
                    <p class="mb-0">Belum ada pengajuan pembatalan dari peserta pada kompetisi Anda.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Tim &amp; Peserta</th>
                                <th>Kompetisi</th>
                                <th>Alasan</th>
                                <th>Status</th>
                                <th>Catatan Penyelenggara</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cancellations as $cancel)
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-semibold">{{ $cancel->registration?->nama_tim ?? '-' }}</div>
                                        <div class="small text-body-secondary">{{ $cancel->requester?->name ?? '-' }}</div>
                                        <div class="small text-body-secondary">{{ formatTanggalIndo($cancel->created_at) }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $cancel->competition?->judul ?? '-' }}</div>
                                        <div class="small text-body-secondary">
                                            Kuota terisi: {{ $cancel->competition?->kuota_terisi ?? 0 }}/{{ $cancel->competition?->kuota ?? 0 }}
                                        </div>
                                    </td>
                                    <td>{{ $cancel->alasan }}</td>
                                    <td>
                                        @if ($cancel->status === 'menunggu')
                                            <span class="badge bg-warning text-dark">Menunggu</span>
                                        @elseif ($cancel->status === 'disetujui')
                                            <span class="badge bg-success">Disetujui</span>
                                        @else
                                            <span class="badge bg-danger">Ditolak</span>
                                        @endif
                                    </td>
                                    <td class="text-body-secondary">{{ $cancel->catatan_penyelenggara ?: '-' }}</td>
                                    <td class="text-end pe-3">
                                        @if ($cancel->status === 'menunggu')
                                            <div class="d-flex justify-content-end gap-1">
                                                <button type="button"
                                                        class="btn btn-sm btn-success"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalSetuju{{ $cancel->id }}">
                                                    <i class="bi bi-check-lg me-1" aria-hidden="true"></i>
                                                    Setujui
                                                </button>
                                                <button type="button"
                                                        class="btn btn-sm btn-danger"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalTolakBatal{{ $cancel->id }}">
                                                    <i class="bi bi-x-lg me-1" aria-hidden="true"></i>
                                                    Tolak
                                                </button>
                                            </div>
                                        @else
                                            <span class="small text-body-secondary">
                                                Diproses {{ formatTanggalIndo($cancel->processed_at) }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    @foreach ($cancellations as $cancel)
        @if ($cancel->status === 'menunggu')
            {{-- Modal Setujui Pembatalan --}}
            <div class="modal fade"
                 id="modalSetuju{{ $cancel->id }}"
                 tabindex="-1"
                 aria-labelledby="modalSetujuLabel{{ $cancel->id }}"
                 aria-hidden="true">
                <div class="modal-dialog">
                    <form method="POST" action="{{ route('penyelenggara.pembatalan.process', $cancel->id) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="disetujui">

                        <div class="modal-content">
                            <div class="modal-header">
                                <h2 class="modal-title h5" id="modalSetujuLabel{{ $cancel->id }}">
                                    Setujui Pembatalan {{ $cancel->registration?->nama_tim }}
                                </h2>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body">
                                <p class="text-body-secondary small">
                                    Menyetujui pembatalan akan mengubah status pendaftaran menjadi <strong>Dibatalkan</strong>
                                    dan mengembalikan 1 kuota peserta pada lomba ini.
                                </p>
                                <label for="catatan_setuju_{{ $cancel->id }}" class="form-label fw-semibold">
                                    Catatan Penyelenggara
                                </label>
                                <textarea id="catatan_setuju_{{ $cancel->id }}"
                                          name="catatan_penyelenggara"
                                          rows="3"
                                          class="form-control"
                                          placeholder="Opsional, misalnya: pembatalan disetujui sesuai ketentuan."></textarea>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-lg me-1" aria-hidden="true"></i>
                                    Ya, Setujui
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Modal Tolak Pembatalan --}}
            <div class="modal fade"
                 id="modalTolakBatal{{ $cancel->id }}"
                 tabindex="-1"
                 aria-labelledby="modalTolakBatalLabel{{ $cancel->id }}"
                 aria-hidden="true">
                <div class="modal-dialog">
                    <form method="POST" action="{{ route('penyelenggara.pembatalan.process', $cancel->id) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="ditolak">

                        <div class="modal-content">
                            <div class="modal-header">
                                <h2 class="modal-title h5" id="modalTolakBatalLabel{{ $cancel->id }}">
                                    Tolak Pembatalan {{ $cancel->registration?->nama_tim }}
                                </h2>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body">
                                <p class="text-body-secondary small">
                                    Pendaftaran tim akan tetap aktif jika pengajuan pembatalan ditolak.
                                </p>
                                <label for="catatan_tolak_{{ $cancel->id }}" class="form-label fw-semibold">
                                    Alasan Penolakan
                                </label>
                                <textarea id="catatan_tolak_{{ $cancel->id }}"
                                          name="catatan_penyelenggara"
                                          rows="3"
                                          class="form-control"
                                          placeholder="Berikan catatan alasan penolakan pembatalan (opsional)."></textarea>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-x-lg me-1" aria-hidden="true"></i>
                                    Tolak Pengajuan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @endforeach
@endsection
