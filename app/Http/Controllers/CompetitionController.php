<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompetitionRequest;
use App\Models\Category;
use App\Models\Competition;
use App\Models\EducationLevel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class CompetitionController extends Controller
{
    /**
     * Tampilkan daftar lomba milik penyelenggara yang login.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $competitions = Competition::query()
            ->with(['category', 'educationLevel'])
            ->where('organizer_id', Auth::id())
            ->when($search !== '', function (Builder $query) use ($search): void {
                $like = '%'.mb_strtolower($search).'%';
                $query->where(function (Builder $query) use ($like): void {
                    $query->whereRaw('LOWER(judul) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(kategori) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(jenjang) LIKE ?', [$like]);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('penyelenggara.competitions.index', compact('competitions', 'search'));
    }

    /**
     * Tampilkan formulir tambah lomba.
     */
    public function create(): View
    {
        $categories = Category::orderBy('nama_kategori')->get();
        $educationLevels = EducationLevel::orderBy('nama_jenjang')->get();

        return view('penyelenggara.lomba-buat', compact('categories', 'educationLevels'));
    }

    /**
     * Simpan lomba baru beserta posternya.
     */
    public function store(StoreCompetitionRequest $request): RedirectResponse
    {
        $data = $this->syncMasterRelations($request->validated());
        unset($data['poster']);

        $data['organizer_id'] = Auth::id();

        if ($request->hasFile('poster')) {
            $data['poster_path'] = $this->storePoster($request->file('poster'));
        }

        Competition::create($data);

        return redirect()
            ->route('penyelenggara.lomba.index')
            ->with('success', 'Lomba berhasil dipublikasikan!');
    }

    /**
     * Tampilkan formulir edit lomba milik penyelenggara yang login.
     */
    public function edit(int $id): View
    {
        $competition = $this->findOwnedCompetition($id);
        $categories = Category::orderBy('nama_kategori')->get();
        $educationLevels = EducationLevel::orderBy('nama_jenjang')->get();

        return view('penyelenggara.competitions.edit', compact('competition', 'categories', 'educationLevels'));
    }

    /**
     * Perbarui data lomba milik penyelenggara yang login.
     */
    public function update(StoreCompetitionRequest $request, int $id): RedirectResponse
    {
        $competition = $this->findOwnedCompetition($id);

        $data = $this->syncMasterRelations($request->validated());
        unset($data['poster']);

        if ($request->hasFile('poster')) {
            $this->deletePoster($competition->poster_path);
            $data['poster_path'] = $this->storePoster($request->file('poster'));
        }

        $competition->update($data);

        return redirect()
            ->route('penyelenggara.lomba.index')
            ->with('success', 'Data lomba berhasil diperbarui!');
    }

    /**
     * Hapus lomba beserta posternya.
     */
    public function destroy(int $id): RedirectResponse
    {
        $competition = $this->findOwnedCompetition($id);

        if ($competition->registrations()->exists()) {
            return redirect()
                ->back()
                ->with('error', 'Kompetisi tidak dapat dihapus karena sudah memiliki data pendaftaran peserta.');
        }

        $this->deletePoster($competition->poster_path);
        $competition->delete();

        return redirect()
            ->route('penyelenggara.lomba.index')
            ->with('success', 'Lomba berhasil dihapus!');
    }

    /**
     * Ambil lomba yang benar-benar milik penyelenggara yang login.
     */
    private function findOwnedCompetition(int $id): Competition
    {
        return Competition::where('organizer_id', Auth::id())->findOrFail($id);
    }

    /**
     * Sinkronkan relasi category_id & education_level_id dengan kolom string kategori & jenjang.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function syncMasterRelations(array $data): array
    {
        if (! empty($data['category_id'])) {
            $category = Category::find($data['category_id']);
            if ($category) {
                $data['kategori'] = $category->nama_kategori;
            }
        } elseif (! empty($data['kategori'])) {
            $category = Category::where('nama_kategori', $data['kategori'])->first();
            $data['category_id'] = $category?->id;
        }

        if (! empty($data['education_level_id'])) {
            $level = EducationLevel::find($data['education_level_id']);
            if ($level) {
                $data['jenjang'] = $level->nama_jenjang;
            }
        } elseif (! empty($data['jenjang'])) {
            $level = EducationLevel::where('nama_jenjang', $data['jenjang'])
                ->orWhere('kode', $data['jenjang'])
                ->first();
            $data['education_level_id'] = $level?->id;
        }

        return $data;
    }

    /**
     * Simpan poster ke public/uploads/posters dan kembalikan path relatifnya.
     */
    private function storePoster(UploadedFile $poster): string
    {
        $directory = public_path('uploads/posters');
        File::ensureDirectoryExists($directory);

        $filename = $poster->hashName();
        $poster->move($directory, $filename);

        return 'uploads/posters/'.$filename;
    }

    /**
     * Hapus file poster lama jika masih ada.
     */
    private function deletePoster(?string $posterPath): void
    {
        if ($posterPath && File::exists(public_path($posterPath))) {
            File::delete(public_path($posterPath));
        }
    }
}
