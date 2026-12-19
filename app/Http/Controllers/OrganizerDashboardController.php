<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\Registration;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class OrganizerDashboardController extends Controller
{
    /**
     * Tampilkan ringkasan statistik dan kompetisi terbaru milik penyelenggara.
     */
    public function index(): View
    {
        $organizerId = auth()->id();

        $competitions = Competition::where('organizer_id', $organizerId)
            ->latest()
            ->take(5)
            ->get();

        $totalLombaAktif = Competition::where('organizer_id', $organizerId)
            ->where('status', 'Aktif')
            ->count();

        $stats = $this->registrationsForOrganizer($organizerId)
            ->selectRaw('COUNT(*) as total_pendaftar')
            ->selectRaw("SUM(CASE WHEN status_verifikasi = 'menunggu_verifikasi' THEN 1 ELSE 0 END) as menunggu_verifikasi")
            ->selectRaw("SUM(CASE WHEN status_verifikasi = 'diterima' THEN 1 ELSE 0 END) as tim_lolos")
            ->first();

        $totalTimPendaftar = (int) ($stats->total_pendaftar ?? 0);
        $menungguVerifikasi = (int) ($stats->menunggu_verifikasi ?? 0);
        $timLolos = (int) ($stats->tim_lolos ?? 0);

        return view('penyelenggara.dashboard', compact(
            'competitions',
            'totalLombaAktif',
            'totalTimPendaftar',
            'menungguVerifikasi',
            'timLolos',
        ));
    }

    /**
     * Query dasar pendaftaran pada seluruh lomba milik penyelenggara.
     */
    private function registrationsForOrganizer(int $organizerId): Builder
    {
        return Registration::query()->whereHas('competition', function (Builder $query) use ($organizerId) {
            $query->where('organizer_id', $organizerId);
        });
    }
}
