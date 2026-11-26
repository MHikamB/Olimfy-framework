<?php

namespace App\Http\Controllers;

use App\Models\EducationLevel;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Tampilkan formulir biodata dan profil akademik peserta.
     */
    public function edit(): View
    {
        $user = User::findOrFail(Auth::id());
        $profile = $user->pesertaProfile;
        $jenjangOptions = $this->getJenjangOptions();

        return view('peserta.profil', compact('user', 'profile', 'jenjangOptions'));
    }

    /**
     * Perbarui biodata akun dan profil akademik peserta.
     */
    public function update(Request $request): RedirectResponse
    {
        $jenjangOptions = $this->getJenjangOptions();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim_nisn' => ['nullable', 'string', 'max:50'],
            'institusi' => ['required', 'string', 'max:255'],
            'jenjang' => ['required', 'string', Rule::in($jenjangOptions->all())],
            'jurusan' => ['nullable', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'institusi.required' => 'Asal kampus atau sekolah wajib diisi.',
            'jenjang.required' => 'Jenjang pendidikan wajib dipilih.',
            'jenjang.in' => 'Jenjang pendidikan yang dipilih tidak valid.',
            'no_hp.required' => 'Nomor WhatsApp atau HP wajib diisi.',
        ]);

        $user = User::findOrFail(Auth::id());
        $user->update(['name' => $validated['name']]);

        $user->pesertaProfile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'nim_nisn' => $validated['nim_nisn'] ?? null,
                'institusi' => $validated['institusi'],
                'jenjang' => $validated['jenjang'],
                'jurusan' => $validated['jurusan'] ?? null,
                'no_hp' => $validated['no_hp'],
            ]
        );

        return back()->with('success', 'Profil akademik berhasil diperbarui!');
    }

    /**
     * Ambil opsi jenjang dari Master Jenjang Pendidikan dengan fallback default.
     *
     * @return Collection<int, string>
     */
    private function getJenjangOptions(): Collection
    {
        $levels = EducationLevel::orderBy('nama_jenjang')->pluck('nama_jenjang');

        if ($levels->isNotEmpty()) {
            return $levels;
        }

        return collect(['SMP/MTs', 'SMA/SMK', 'Mahasiswa', 'Umum']);
    }
}
