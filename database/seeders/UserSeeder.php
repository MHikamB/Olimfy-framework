<?php

namespace Database\Seeders;

use App\Models\OrganizerProfile;
use App\Models\PesertaProfile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed akun contoh penyelenggara dan peserta beserta profilnya.
     */
    public function run(): void
    {
        $rolePenyelenggara = Role::where('nama_role', 'penyelenggara')->firstOrFail();
        $rolePeserta = Role::where('nama_role', 'peserta')->firstOrFail();

        // 1. Akun Panitia / Penyelenggara
        $panitia = User::updateOrCreate(
            ['email' => 'panitia@stei.itb.ac.id'],
            [
                'name' => 'ITB STEI Panitia Informatika',
                'password' => Hash::make('password123'),
                'role' => $rolePenyelenggara->nama_role,
                'role_id' => $rolePenyelenggara->id,
            ],
        );

        OrganizerProfile::updateOrCreate(
            ['user_id' => $panitia->id],
            [
                'nama_organisasi' => 'STEI Institut Teknologi Bandung',
                'kategori_instansi' => 'Perguruan Tinggi',
                'nama_pic' => 'Panitia Informatika STEI ITB',
                'kontak_pic' => '081234567890',
                'no_rekening' => '1234567890',
                'nama_bank' => 'Bank Mandiri',
            ],
        );

        // 2. Akun Peserta Utama & Demo
        $pesertaAccounts = [
            [
                'email' => 'rayhan.pratama@example.com',
                'name' => 'Muhammad Rayhan Pratama',
                'profile' => [
                    'nim_nisn' => '13522001',
                    'institusi' => 'Institut Teknologi Bandung',
                    'jenjang' => 'Mahasiswa',
                    'jurusan' => 'Teknik Informatika',
                    'no_hp' => '081234567890',
                ],
            ],
            [
                'email' => 'budi.santoso@example.com',
                'name' => 'Budi Santoso',
                'profile' => [
                    'nim_nisn' => '2401928374',
                    'institusi' => 'Universitas Airlangga',
                    'jenjang' => 'Mahasiswa',
                    'jurusan' => 'Sistem Informasi',
                    'no_hp' => '081345678901',
                ],
            ],
            [
                'email' => 'siti.aisyah@example.com',
                'name' => 'Siti Aisyah',
                'profile' => [
                    'nim_nisn' => '0084719283',
                    'institusi' => 'SMA Negeri 1 Surabaya',
                    'jenjang' => 'SMA/SMK',
                    'jurusan' => 'MIPA',
                    'no_hp' => '081456789012',
                ],
            ],
        ];

        foreach ($pesertaAccounts as $item) {
            $peserta = User::updateOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'password' => Hash::make('password123'),
                    'role' => $rolePeserta->nama_role,
                    'role_id' => $rolePeserta->id,
                ],
            );

            PesertaProfile::updateOrCreate(
                ['user_id' => $peserta->id],
                $item['profile'],
            );
        }
    }
}
