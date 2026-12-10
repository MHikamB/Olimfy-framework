@extends('layouts.app')

@section('title', 'Pengajuan Pembatalan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Pengajuan Pembatalan Pendaftaran</h1>
            <p class="text-body-secondary small mb-0">Pantau status persetujuan pengajuan pembatalan lomba Anda.</p>
        </div>
        <a href="{{ route('peserta.pendaftaran.index') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-journal-check me-1" aria-hidden="true"></i>
            Pendaftaran Saya
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="h6 mb-0 fw-bold">
                <i class="bi bi-x-circle text-danger me-2" aria-hidden="true"></i>
                Riwayat Pengajuan Pembatalan ({{ $cancellations->count() }})
            </h2>
        </div>

        <div class="card-body p-0">
            @if ($cancellations->isEmpty())
                <div class="p-5 text-center text-body-secondary">
                    <i class="bi bi-inbox fs-1 d-block mb-2" aria-hidden="true"></i>
                    <p class="mb-3">Anda belum pernah mengajukan pembatalan pendaftaran.</p>
                    <a href="{{ route('peserta.pendaftaran.index') }}" class="btn btn-outline-primary btn-sm">
                        Lihat Pendaftaran Saya
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">#</th>
                                <th>Tim &amp; Kompetisi</th>
                                <th>Alasan Pembatalan</th>
                                <th>Status</th>
                                <th>Catatan Penyelenggara</th>
                                <th class="pe-3">Tanggal Diproses</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cancellations as $index => $cancel)
                                <tr>
                                    <td class="ps-3">{{ $index + 1 }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $cancel->registration?->nama_tim ?? '-' }}</div>
                                        <div class="small text-body-secondary">{{ $cancel->competition?->judul ?? '-' }}</div>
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
                                    <td class="pe-3">
                                        @if ($cancel->processed_at)
                                            <div>{{ formatTanggalIndo($cancel->processed_at) }}</div>
                                            <div class="small text-body-secondary">Oleh: {{ $cancel->processor?->name ?? '-' }}</div>
                                        @else
                                            <span class="text-body-secondary small">-</span>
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
@endsection
