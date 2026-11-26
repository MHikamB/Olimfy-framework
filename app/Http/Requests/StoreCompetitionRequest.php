<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCompetitionRequest extends FormRequest
{
    /**
     * Izinkan penyelenggara terautentikasi melakukan validasi data lomba.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi data lomba.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $deadlineRule = $this->isMethod('POST') ? 'after:today' : 'after_or_equal:today';

        return [
            'judul' => ['required', 'string', 'max:255'],
            'category_id' => ['required_without:kategori', 'nullable', 'exists:categories,id'],
            'education_level_id' => ['required_without:jenjang', 'nullable', 'exists:education_levels,id'],
            'kategori' => ['required_without:category_id', 'nullable', 'string', 'max:255'],
            'jenjang' => ['required_without:education_level_id', 'nullable', 'string', 'max:255'],
            'mode_pelaksanaan' => ['required', 'in:Online,Offline,Hybrid'],
            'biaya_pendaftaran' => ['required', 'numeric', 'min:0'],
            'kuota' => ['required', 'integer', 'min:1'],
            'deadline_pendaftaran' => ['required', 'date', $deadlineRule],
            'status' => ['nullable', 'in:Aktif,Tutup'],
            'deskripsi' => ['required', 'string'],
            'poster' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ];
    }

    /**
     * Pesan error kustom dalam bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul lomba wajib diisi.',
            'judul.string' => 'Judul lomba harus berupa teks.',
            'judul.max' => 'Judul lomba maksimal 255 karakter.',
            'category_id.required_without' => 'Kategori lomba wajib dipilih.',
            'category_id.exists' => 'Kategori lomba yang dipilih tidak valid.',
            'education_level_id.required_without' => 'Jenjang peserta wajib dipilih.',
            'education_level_id.exists' => 'Jenjang peserta yang dipilih tidak valid.',
            'kategori.required_without' => 'Kategori lomba wajib dipilih.',
            'jenjang.required_without' => 'Jenjang peserta wajib dipilih.',
            'mode_pelaksanaan.required' => 'Mode pelaksanaan wajib dipilih.',
            'mode_pelaksanaan.in' => 'Mode pelaksanaan harus Online, Offline, atau Hybrid.',
            'biaya_pendaftaran.required' => 'Biaya pendaftaran wajib diisi.',
            'biaya_pendaftaran.numeric' => 'Biaya pendaftaran harus berupa angka.',
            'biaya_pendaftaran.min' => 'Biaya pendaftaran tidak boleh kurang dari 0.',
            'kuota.required' => 'Kuota peserta wajib diisi.',
            'kuota.integer' => 'Kuota peserta harus berupa bilangan bulat.',
            'kuota.min' => 'Kuota peserta minimal 1 tim.',
            'deadline_pendaftaran.required' => 'Batas pendaftaran wajib diisi.',
            'deadline_pendaftaran.date' => 'Batas pendaftaran harus berupa tanggal yang valid.',
            'deadline_pendaftaran.after' => 'Batas pendaftaran harus setelah hari ini.',
            'deadline_pendaftaran.after_or_equal' => 'Batas pendaftaran minimal hari ini.',
            'status.in' => 'Status lomba harus Aktif atau Tutup.',
            'deskripsi.required' => 'Deskripsi lomba wajib diisi.',
            'deskripsi.string' => 'Deskripsi lomba harus berupa teks.',
            'poster.image' => 'Poster harus berupa gambar.',
            'poster.mimes' => 'Poster harus berformat JPEG, JPG, atau PNG.',
            'poster.max' => 'Ukuran poster maksimal 2 MB.',
        ];
    }
}
