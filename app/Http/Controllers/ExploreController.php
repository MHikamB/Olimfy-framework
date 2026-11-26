<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Competition;
use App\Models\EducationLevel;
use Illuminate\Http\Request;

class ExploreController extends Controller
{
    public function index(Request $request)
    {
        $query = Competition::with(['organizer', 'category', 'educationLevel'])->where('status', 'Aktif');

        if ($request->filled('keyword')) {
            $like = '%'.mb_strtolower(trim((string) $request->keyword)).'%';
            $query->where(function ($q) use ($like) {
                $q->whereRaw('LOWER(judul) LIKE ?', [$like])
                    ->orWhereRaw("LOWER(COALESCE(deskripsi, '')) LIKE ?", [$like]);
            });
        }

        if ($request->filled('kategori')) {
            $query->whereIn('kategori', (array) $request->kategori);
        }

        if ($request->filled('category_id')) {
            $query->whereIn('category_id', (array) $request->category_id);
        }

        if ($request->filled('jenjang')) {
            $query->where('jenjang', $request->jenjang);
        }

        if ($request->filled('education_level_id')) {
            $query->where('education_level_id', $request->education_level_id);
        }

        if ($request->filled('mode')) {
            $query->where('mode_pelaksanaan', $request->mode);
        }

        switch ($request->sort) {
            case 'deadline':
                $query->orderBy('deadline_pendaftaran', 'asc');
                break;
            case 'termurah':
                $query->orderBy('biaya_pendaftaran', 'asc');
                break;
            default:
                $query->latest();
                break;
        }

        $competitions = $query->paginate(9)->withQueryString();
        $categories = Category::orderBy('nama_kategori')->get();
        $educationLevels = EducationLevel::orderBy('nama_jenjang')->get();

        return view('explore', compact('competitions', 'categories', 'educationLevels'));
    }
}
