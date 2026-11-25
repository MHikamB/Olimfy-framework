<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\EducationLevel;
use Illuminate\Http\Request;

class EducationLevelController extends Controller
{
    public function index(Request $request)
    {
        $query = EducationLevel::withCount('competitions');

        if ($request->filled('keyword')) {
            $keyword = trim((string) $request->keyword);
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_jenjang', 'like', "%{$keyword}%")
                    ->orWhere('kode', 'like', "%{$keyword}%")
                    ->orWhere('keterangan', 'like', "%{$keyword}%");
            });
        }

        $educationLevels = $query->orderBy('nama_jenjang')->paginate(10)->withQueryString();

        return view('penyelenggara.education-levels.index', compact('educationLevels'));
    }

    public function create()
    {
        return view('penyelenggara.education-levels.create');
    }

    public function store(Request $request)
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

    public function edit(int|string $id)
    {
        $educationLevel = EducationLevel::findOrFail($id);
        return view('penyelenggara.education-levels.edit', compact('educationLevel'));
    }

    public function update(Request $request, int|string $id)
    {
        $educationLevel = EducationLevel::findOrFail($id);

        $validated = $request->validate([
            'nama_jenjang' => 'required|string|max:100|unique:education_levels,nama_jenjang,' . $educationLevel->id,
            'kode' => 'required|string|max:20|unique:education_levels,kode,' . $educationLevel->id,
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

        return redirect()->route('penyelenggara.jenjang.index')
            ->with('success', 'Data jenjang pendidikan berhasil diperbarui.');
    }

    public function destroy(int|string $id)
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
