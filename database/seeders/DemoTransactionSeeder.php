<?php

namespace Database\Seeders;

use App\Models\Competition;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\RegistrationCancellation;
use App\Models\RegistrationDocument;
use App\Models\RegistrationMember;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoTransactionSeeder extends Seeder
{
    /**
     * Seed data transaksi contoh T1 sampai T5, bookmark, notifikasi, dan sinkronisasi kuota.
     */
    public function run(): void
    {
        $panitia = User::where('email', 'panitia@stei.itb.ac.id')->firstOrFail();
        $rayhan = User::where('email', 'rayhan.pratama@example.com')->firstOrFail();
        $budi = User::where('email', 'budi.santoso@example.com')->firstOrFail();
        $siti = User::where('email', 'siti.aisyah@example.com')->firstOrFail();

        $hackathon = Competition::where('judul', 'ITB Hackathon 2026: AI & Smart City')->firstOrFail();
        $uiux = Competition::where('judul', 'National UI/UX Design Challenge 2026')->firstOrFail();
        $osn = Competition::where('judul', 'Olimpiade Sains & Matematika Nasional')->firstOrFail();
        $bizCase = Competition::where('judul', 'Business Case Competition Q4')->firstOrFail();
        $lkti = Competition::where('judul', 'Lomba Karya Tulis Ilmiah Nasional')->firstOrFail();

        // 1. Tim TechnoNova: Diterima + Lunas + Karya Finalis (nilai 92)
        $regTechnoNova = Registration::updateOrCreate(
            ['competition_id' => $hackathon->id, 'nama_tim' => 'Tim TechnoNova'],
            [
                'peserta_id' => $rayhan->id,
                'status_verifikasi' => 'diterima',
                'catatan_kurasi' => 'Berkas lengkap dan sesuai ketentuan lomba.',
                'verified_by' => $panitia->id,
                'verified_at' => now()->subDays(3),
            ],
        );

        RegistrationMember::updateOrCreate(
            ['registration_id' => $regTechnoNova->id, 'peran' => 'ketua'],
            [
                'nama_lengkap' => $rayhan->name,
                'email' => $rayhan->email,
                'no_hp' => '081234567890',
            ],
        );

        RegistrationMember::updateOrCreate(
            ['registration_id' => $regTechnoNova->id, 'peran' => 'anggota_1'],
            [
                'nama_lengkap' => 'Nadia Kusuma',
                'email' => 'nadia.kusuma@example.com',
                'no_hp' => '081298765432',
            ],
        );

        RegistrationDocument::updateOrCreate(
            ['registration_id' => $regTechnoNova->id, 'jenis_dokumen' => 'ktm_ketua'],
            ['file_path' => 'uploads/dokumen/demo-ktm-technonova.pdf'],
        );

        Payment::updateOrCreate(
            ['registration_id' => $regTechnoNova->id],
            [
                'paid_by' => $rayhan->id,
                'kode_invoice' => 'INV-OLIMFY-DEMO-0001',
                'nominal' => 150000,
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'lunas',
                'waktu_bayar' => now()->subDays(4),
            ],
        );

        Submission::updateOrCreate(
            ['registration_id' => $regTechnoNova->id],
            [
                'competition_id' => $hackathon->id,
                'submitted_by' => $rayhan->id,
                'judul_karya' => 'SmartTraffic AI',
                'deskripsi_karya' => 'Sistem pengurai kemacetan simpang kota berbasis computer vision real-time.',
                'link_karya' => 'https://github.com/olimfy-demo/smarttraffic-ai',
                'status' => 'finalis',
                'nilai' => 92,
                'catatan_juri' => 'Arsitektur model efisien dan prototipe siap uji lapangan.',
                'graded_by' => $panitia->id,
                'submitted_at' => now()->subDays(2),
                'graded_at' => now()->subDay(),
            ],
        );

        // 2. Tim PixelCraft: Diterima + Lunas + Karya Dikirim (siap dinilai live saat demo)
        $regPixelCraft = Registration::updateOrCreate(
            ['competition_id' => $uiux->id, 'nama_tim' => 'Tim PixelCraft'],
            [
                'peserta_id' => $budi->id,
                'status_verifikasi' => 'diterima',
                'catatan_kurasi' => 'Identitas mahasiswa aktif terverifikasi.',
                'verified_by' => $panitia->id,
                'verified_at' => now()->subDays(2),
            ],
        );

        RegistrationMember::updateOrCreate(
            ['registration_id' => $regPixelCraft->id, 'peran' => 'ketua'],
            [
                'nama_lengkap' => $budi->name,
                'email' => $budi->email,
                'no_hp' => '081345678901',
            ],
        );

        RegistrationDocument::updateOrCreate(
            ['registration_id' => $regPixelCraft->id, 'jenis_dokumen' => 'ktm_ketua'],
            ['file_path' => 'uploads/dokumen/demo-ktm-pixelcraft.pdf'],
        );

        Payment::updateOrCreate(
            ['registration_id' => $regPixelCraft->id],
            [
                'paid_by' => $budi->id,
                'kode_invoice' => 'INV-OLIMFY-DEMO-0002',
                'nominal' => 50000,
                'metode_pembayaran' => 'Virtual Account BCA',
                'status_pembayaran' => 'lunas',
                'waktu_bayar' => now()->subDays(2),
            ],
        );

        Submission::updateOrCreate(
            ['registration_id' => $regPixelCraft->id],
            [
                'competition_id' => $uiux->id,
                'submitted_by' => $budi->id,
                'judul_karya' => 'Eduklusif Design System',
                'deskripsi_karya' => 'Panduan antarmuka pembelajaran adaptif bagi siswa tunanetra dan disleksia.',
                'link_karya' => 'https://github.com/olimfy-demo/eduklusif-ui',
                'status' => 'dikirim',
                'nilai' => null,
                'catatan_juri' => null,
                'graded_by' => null,
                'submitted_at' => now()->subDay(),
                'graded_at' => null,
            ],
        );

        // 3. Tim Riset Ganesha: Diterima + Lunas + Belum kirim karya (siap upload T4 live)
        $regGanesha = Registration::updateOrCreate(
            ['competition_id' => $lkti->id, 'nama_tim' => 'Tim Riset Ganesha'],
            [
                'peserta_id' => $rayhan->id,
                'status_verifikasi' => 'diterima',
                'catatan_kurasi' => 'Abstrak dan KTM ketua telah lolos seleksi administrasi.',
                'verified_by' => $panitia->id,
                'verified_at' => now()->subDay(),
            ],
        );

        RegistrationMember::updateOrCreate(
            ['registration_id' => $regGanesha->id, 'peran' => 'ketua'],
            [
                'nama_lengkap' => $rayhan->name,
                'email' => $rayhan->email,
                'no_hp' => '081234567890',
            ],
        );

        RegistrationDocument::updateOrCreate(
            ['registration_id' => $regGanesha->id, 'jenis_dokumen' => 'ktm_ketua'],
            ['file_path' => 'uploads/dokumen/demo-ktm-ganesha.pdf'],
        );

        Payment::updateOrCreate(
            ['registration_id' => $regGanesha->id],
            [
                'paid_by' => $rayhan->id,
                'kode_invoice' => 'INV-OLIMFY-DEMO-0003',
                'nominal' => 35000,
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'lunas',
                'waktu_bayar' => now()->subDay(),
            ],
        );

        // 4. Tim BizSpark: Menunggu Verifikasi + Belum Bayar (siap demo T2 & T3)
        $regBizSpark = Registration::updateOrCreate(
            ['competition_id' => $bizCase->id, 'nama_tim' => 'Tim BizSpark'],
            [
                'peserta_id' => $rayhan->id,
                'status_verifikasi' => 'menunggu_verifikasi',
                'catatan_kurasi' => null,
                'verified_by' => null,
                'verified_at' => null,
            ],
        );

        RegistrationMember::updateOrCreate(
            ['registration_id' => $regBizSpark->id, 'peran' => 'ketua'],
            [
                'nama_lengkap' => $rayhan->name,
                'email' => $rayhan->email,
                'no_hp' => '081234567890',
            ],
        );

        RegistrationDocument::updateOrCreate(
            ['registration_id' => $regBizSpark->id, 'jenis_dokumen' => 'ktm_ketua'],
            ['file_path' => 'uploads/dokumen/demo-ktm-bizspark.pdf'],
        );

        Payment::updateOrCreate(
            ['registration_id' => $regBizSpark->id],
            [
                'paid_by' => null,
                'kode_invoice' => 'INV-OLIMFY-DEMO-0004',
                'nominal' => 100000,
                'metode_pembayaran' => 'QRIS / Virtual Account',
                'status_pembayaran' => 'menunggu_pembayaran',
                'waktu_bayar' => null,
            ],
        );

        // 5. Tim Quantum Muda: Diterima + Gratis + Pengajuan Pembatalan Menunggu (siap demo T5)
        $regQuantum = Registration::updateOrCreate(
            ['competition_id' => $osn->id, 'nama_tim' => 'Tim Quantum Muda'],
            [
                'peserta_id' => $siti->id,
                'status_verifikasi' => 'diterima',
                'catatan_kurasi' => 'Kartu pelajar tervalidasi.',
                'verified_by' => $panitia->id,
                'verified_at' => now()->subDays(2),
            ],
        );

        RegistrationMember::updateOrCreate(
            ['registration_id' => $regQuantum->id, 'peran' => 'ketua'],
            [
                'nama_lengkap' => $siti->name,
                'email' => $siti->email,
                'no_hp' => '081456789012',
            ],
        );

        RegistrationDocument::updateOrCreate(
            ['registration_id' => $regQuantum->id, 'jenis_dokumen' => 'ktm_ketua'],
            ['file_path' => 'uploads/dokumen/demo-ktm-quantum.pdf'],
        );

        Payment::updateOrCreate(
            ['registration_id' => $regQuantum->id],
            [
                'paid_by' => $siti->id,
                'kode_invoice' => 'INV-OLIMFY-DEMO-0005',
                'nominal' => 0,
                'metode_pembayaran' => 'Gratis',
                'status_pembayaran' => 'lunas',
                'waktu_bayar' => now()->subDays(2),
            ],
        );

        RegistrationCancellation::updateOrCreate(
            ['registration_id' => $regQuantum->id, 'status' => 'menunggu'],
            [
                'competition_id' => $osn->id,
                'requested_by' => $siti->id,
                'alasan' => 'Jadwal babak penyisihan bersamaan dengan ujian praktik sekolah.',
                'processed_by' => null,
                'processed_at' => null,
                'catatan_penyelenggara' => null,
            ],
        );

        // Bookmark untuk peserta utama
        $rayhan->bookmarkedCompetitions()->syncWithoutDetaching([$hackathon->id, $uiux->id]);

        // Notifikasi contoh
        Notification::updateOrCreate(
            [
                'user_id' => $rayhan->id,
                'judul' => 'Hasil Penilaian Karya: SmartTraffic AI',
            ],
            [
                'pesan' => 'Karya tim Tim TechnoNova pada ITB Hackathon 2026: AI & Smart City telah dinilai (FINALIS) dengan skor 92/100.',
                'tipe' => 'info',
                'is_read' => false,
            ],
        );

        Notification::updateOrCreate(
            [
                'user_id' => $budi->id,
                'judul' => 'Pendaftaran Tim Diterima',
            ],
            [
                'pesan' => 'Selamat! Berkas pendaftaran tim "Tim PixelCraft" pada kompetisi "National UI/UX Design Challenge 2026" telah diterima.',
                'tipe' => 'verifikasi',
                'is_read' => false,
            ],
        );

        // Sinkronkan kuota_terisi seluruh kompetisi berdasarkan data registrasi aktif
        Competition::query()->each(function (Competition $competition): void {
            $activeCount = Registration::query()
                ->where('competition_id', $competition->id)
                ->whereNotIn('status_verifikasi', ['ditolak', 'dibatalkan'])
                ->count();

            $competition->update(['kuota_terisi' => $activeCount]);
        });
    }
}
