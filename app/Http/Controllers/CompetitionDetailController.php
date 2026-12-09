<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CompetitionDetailController extends Controller
{
    /**
     * Tampilkan halaman detail kompetisi publik.
     */
    public function show(int|string $id): View
    {
        $competition = Competition::with('organizer')->findOrFail($id);
        $isBookmarked = false;

        if (Auth::check() && Auth::user()->hasRole('peserta')) {
            $user = User::findOrFail(Auth::id());
            $isBookmarked = $user->bookmarkedCompetitions()->where('competition_id', $id)->exists();
        }

        return view('lomba-detail', compact('competition', 'isBookmarked'));
    }
    
}
