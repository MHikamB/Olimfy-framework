<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Competition;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman beranda publik beserta kategori dan kompetisi unggulan.
     */
    public function index(): View
    {
        $popularCompetitions = Competition::with('organizer')
            ->where('status', 'Aktif')
            ->orderByDesc('kuota_terisi')
            ->take(4)
            ->get();

        $totalActiveCompetitions = Competition::where('status', 'Aktif')->count();
        $totalParticipants = DB::table('registrations')->count();

        $categories = Category::orderBy('nama_kategori')->get();

        if ($categories->isEmpty()) {
            $categories = collect([
                (object) ['id' => null, 'nama_kategori' => 'Teknologi', 'ikon' => 'bi-cpu'],
                (object) ['id' => null, 'nama_kategori' => 'Desain', 'ikon' => 'bi-palette'],
                (object) ['id' => null, 'nama_kategori' => 'Bisnis', 'ikon' => 'bi-briefcase'],
                (object) ['id' => null, 'nama_kategori' => 'Sains', 'ikon' => 'bi-lightbulb'],
            ]);
        }

        return view('home', compact(
            'popularCompetitions',
            'totalActiveCompetitions',
            'totalParticipants',
            'categories'
        ));
    }
}
