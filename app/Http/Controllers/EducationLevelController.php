<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\EducationLevel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EducationLevelController extends Controller
{
    /**
     * Tampilkan daftar jenjang pendidikan dengan pencarian dan pagination.
     */
    public function index(Request $request): View
    {
        $query = EducationLevel::withCount('competitions');

        if ($request->filled('keyword')) {
            $like = '%'.mb_strtolower(trim((string) $request->keyword)).'%';
            $query->where(function ($q) use ($like) {
                $q->whereRaw('LOWER(nama_jenjang) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(kode) LIKE ?', [$like])
                    ->orWhereRaw("LOWER(COALESCE(keterangan, '')) LIKE ?", [$like]);
            });
        }

        $educationLevels = $query->orderBy('nama_jenjang')->paginate(10)->withQueryString();

        return view('penyelenggara.education-levels.index', compact('educationLevels'));
    }

    /**
     * Tampilkan formulir tambah jenjang pendidikan.
     */
    public function create(): View
    {
        return view('penyelenggara.education-levels.create');
    }

    /**
     * Simpan data jenjang pendidikan baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_jenjang' => 'required|string|max:100|unique:education_levels,nama_jenjang',
            'kode' => 'required|string|max:20|unique:education_levels,kode',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'nama_jenjang.required' => 'Nama jenjang pendidikan wajib diisi.',
            'nama_jenjang.max' => 'Nama jenjang pendidikan maksimal 100 karakter.',
            'nama_jenjang.unique' => 'Nama jenjang pendidikan sudah terdaftar.',
            'kode.required' => 'Kode jenjang wajib diisi.',
            'kode.max' => 'Kode jenjang maksimal 20 karakter.',
            'kode.unique' => 'Kode jenjang sudah digunakan.',
            'keterangan.max' => 'Keterangan maksimal 255 karakter.',
        ]);

        EducationLevel::create($validated);

        return redirect()->route('penyelenggara.jenjang.index')
            ->with('success', 'Data jenjang pendidikan berhasil ditambahkan.');
    }

    /**
     * Tampilkan formulir edit jenjang pendidikan.
     */
    public function edit(int|string $id): View
    {
        $educationLevel = EducationLevel::findOrFail($id);

        return view('penyelenggara.education-levels.edit', compact('educationLevel'));
    }

    /**
     * Perbarui data jenjang pendidikan dan sinkronkan label jenjang pada kompetisi terkait.
     */
    public function update(Request $request, int|string $id): RedirectResponse
    {
        $educationLevel = EducationLevel::findOrFail($id);

        $validated = $request->validate([
            'nama_jenjang' => 'required|string|max:100|unique:education_levels,nama_jenjang,'.$educationLevel->id,
            'kode' => 'required|string|max:20|unique:education_levels,kode,'.$educationLevel->id,
            'keterangan' => 'nullable|string|max:255',
        ], [
            'nama_jenjang.required' => 'Nama jenjang pendidikan wajib diisi.',
            'nama_jenjang.max' => 'Nama jenjang pendidikan maksimal 100 karakter.',
            'nama_jenjang.unique' => 'Nama jenjang pendidikan sudah terdaftar.',
            'kode.required' => 'Kode jenjang wajib diisi.',
            'kode.max' => 'Kode jenjang maksimal 20 karakter.',
            'kode.unique' => 'Kode jenjang sudah digunakan.',
            'keterangan.max' => 'Keterangan maksimal 255 karakter.',
        ]);

        $educationLevel->update($validated);

        Competition::where('education_level_id', $educationLevel->id)
            ->update(['jenjang' => $educationLevel->nama_jenjang]);

        return redirect()->route('penyelenggara.jenjang.index')
            ->with('success', 'Data jenjang pendidikan berhasil diperbarui.');
    }

    /**
     * Hapus jenjang pendidikan jika belum dipakai oleh kompetisi.
     */
    public function destroy(int|string $id): RedirectResponse
    {
        $educationLevel = EducationLevel::findOrFail($id);

        $isUsed = $educationLevel->competitions()->exists()
            || Competition::where('jenjang', $educationLevel->nama_jenjang)->exists();

        if ($isUsed) {
            return back()->with('error', 'Jenjang pendidikan tidak dapat dihapus karena masih digunakan oleh kompetisi.');
        }

        $educationLevel->delete();

        return redirect()->route('penyelenggara.jenjang.index')
            ->with('success', 'Data jenjang pendidikan berhasil dihapus.');
    }
}
