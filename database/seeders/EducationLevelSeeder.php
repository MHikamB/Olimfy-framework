<?php

namespace Database\Seeders;

use App\Models\EducationLevel;
use Illuminate\Database\Seeder;

class EducationLevelSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            ['nama_jenjang' => 'SMA/SMK', 'kode' => 'SMA', 'keterangan' => 'Siswa Sekolah Menengah Atas / Kejuruan'],
            ['nama_jenjang' => 'Mahasiswa', 'kode' => 'MHS', 'keterangan' => 'Mahasiswa Diploma / Sarjana Aktif'],
            ['nama_jenjang' => 'Umum', 'kode' => 'UMM', 'keterangan' => 'Terbuka untuk Masyarakat Umum'],
            ['nama_jenjang' => 'SMP/MTs', 'kode' => 'SMP', 'keterangan' => 'Siswa Sekolah Menengah Pertama / Sederajat'],
        ];

        foreach ($levels as $level) {
            EducationLevel::updateOrCreate(['kode' => $level['kode']], $level);
        }
    }
}
