<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Registration;
use App\Models\RegistrationCancellation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CancellationController extends Controller
{
    /**
     * Tampilkan daftar pengajuan pembatalan milik peserta yang login.
     */
    public function index(): View
    {
        $cancellations = RegistrationCancellation::with(['registration', 'competition', 'processor'])
            ->where('requested_by', Auth::id())
            ->latest()
            ->get();

        return view('peserta.pembatalan', compact('cancellations'));
    }

    /**
     * Ajukan pembatalan pendaftaran oleh peserta.
     */
    public function store(Request $request, int $registration_id): RedirectResponse
    {
        $registration = Registration::with('competition')->findOrFail($registration_id);

        abort_unless($registration->peserta_id === Auth::id(), 403, 'Anda tidak berhak membatalkan pendaftaran ini.');

        $validated = $request->validate([
            'alasan' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'alasan.required' => 'Alasan pembatalan wajib diisi.',
            'alasan.string' => 'Alasan pembatalan harus berupa teks.',
            'alasan.min' => 'Alasan pembatalan minimal 10 karakter.',
            'alasan.max' => 'Alasan pembatalan maksimal 1000 karakter.',
        ]);

        if ($registration->status_verifikasi === 'dibatalkan') {
            return back()->with('error', 'Pendaftaran ini sudah dibatalkan.');
        }

        if ($registration->status_verifikasi === 'ditolak') {
            return back()->with('error', 'Pendaftaran yang sudah ditolak tidak dapat diajukan pembatalannya.');
        }

        $hasPending = RegistrationCancellation::where('registration_id', $registration->id)
            ->where('status', 'menunggu')
            ->exists();

        if ($hasPending) {
            return back()->with('error', 'Pengajuan pembatalan untuk pendaftaran ini sedang menunggu persetujuan penyelenggara.');
        }

        RegistrationCancellation::create([
            'registration_id' => $registration->id,
            'competition_id' => $registration->competition_id,
            'requested_by' => Auth::id(),
            'alasan' => $validated['alasan'],
            'status' => 'menunggu',
        ]);

        return redirect()
            ->route('peserta.pembatalan.index')
            ->with('success', 'Pengajuan pembatalan berhasil dikirim dan menunggu persetujuan penyelenggara.');
    }

    /**
     * Tampilkan daftar pengajuan pembatalan pada kompetisi milik penyelenggara.
     */
    public function organizerIndex(): View
    {
        $cancellations = RegistrationCancellation::with(['registration', 'competition', 'requester', 'processor'])
            ->whereHas('competition', function ($query): void {
                $query->where('organizer_id', Auth::id());
            })
            ->latest()
            ->get();

        return view('penyelenggara.pembatalan', compact('cancellations'));
    }

    /**
     * Setujui atau tolak pengajuan pembatalan peserta.
     */
    public function process(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['disetujui', 'ditolak'])],
            'catatan_penyelenggara' => ['nullable', 'string', 'max:1000'],
        ], [
            'status.required' => 'Keputusan pembatalan wajib dipilih.',
            'status.in' => 'Status keputusan harus disetujui atau ditolak.',
            'catatan_penyelenggara.string' => 'Catatan penyelenggara harus berupa teks.',
            'catatan_penyelenggara.max' => 'Catatan penyelenggara maksimal 1000 karakter.',
        ]);

        $cancellation = RegistrationCancellation::with(['registration', 'competition'])
            ->whereHas('competition', function ($query): void {
                $query->where('organizer_id', Auth::id());
            })
            ->findOrFail($id);

        if ($cancellation->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan pembatalan ini sudah diproses sebelumnya.');
        }

        DB::transaction(function () use ($cancellation, $validated): void {
            $statusBaru = $validated['status'];
            $catatan = $validated['catatan_penyelenggara'] ?? null;

            $cancellation->update([
                'status' => $statusBaru,
                'processed_by' => Auth::id(),
                'processed_at' => now(),
                'catatan_penyelenggara' => $catatan,
            ]);

            $judulKompetisi = $cancellation->competition?->judul ?? 'kompetisi';
            $namaTim = $cancellation->registration?->nama_tim ?? 'tim Anda';

            if ($statusBaru === 'disetujui') {
                if ($cancellation->registration) {
                    $statusLama = $cancellation->registration->status_verifikasi;

                    if ($statusLama !== 'dibatalkan') {
                        $cancellation->registration->update([
                            'status_verifikasi' => 'dibatalkan',
                        ]);

                        if (! in_array($statusLama, ['dibatalkan', 'ditolak'], true)) {
                            $cancellation->competition()
                                ->where('kuota_terisi', '>', 0)
                                ->decrement('kuota_terisi');
                        }
                    }
                }

                $judulNotif = 'Pembatalan Pendaftaran Disetujui';
                $pesanNotif = "Pengajuan pembatalan tim \"{$namaTim}\" pada kompetisi \"{$judulKompetisi}\" telah disetujui.";
            } else {
                $judulNotif = 'Pembatalan Pendaftaran Ditolak';
                $pesanNotif = "Pengajuan pembatalan tim \"{$namaTim}\" pada kompetisi \"{$judulKompetisi}\" ditolak oleh penyelenggara.";
            }

            if (filled($catatan)) {
                $pesanNotif .= " Catatan: {$catatan}";
            }

            Notification::create([
                'user_id' => $cancellation->requested_by,
                'judul' => $judulNotif,
                'pesan' => $pesanNotif,
                'tipe' => 'info',
                'is_read' => false,
            ]);
        });

        return redirect()
            ->route('penyelenggara.pembatalan.index')
            ->with('success', 'Pengajuan pembatalan berhasil diproses.');
    }
}
