<?php

namespace Tests\Feature;

use App\Models\Competition;
use App\Models\Registration;
use App\Models\RegistrationCancellation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UasIntegrationAndSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_populates_masters_transactions_and_accurate_report(): void
    {
        $this->seed();

        $this->assertDatabaseHas('roles', ['nama_role' => 'penyelenggara']);
        $this->assertDatabaseHas('roles', ['nama_role' => 'peserta']);
        $this->assertDatabaseCount('categories', 4);
        $this->assertDatabaseCount('education_levels', 4);
        $this->assertDatabaseCount('competitions', 6);
        $this->assertDatabaseCount('registrations', 5);
        $this->assertDatabaseCount('payments', 5);
        $this->assertDatabaseCount('submissions', 2);
        $this->assertDatabaseCount('registration_cancellations', 1);

        $hackathon = Competition::where('judul', 'ITB Hackathon 2026: AI & Smart City')->firstOrFail();
        $this->assertSame(1, $hackathon->kuota_terisi);

        $organizer = User::where('email', 'panitia@stei.itb.ac.id')->firstOrFail();

        $this->actingAs($organizer)
            ->get(route('penyelenggara.laporan.index'))
            ->assertOk()
            ->assertSee('Rp 235.000');
    }

    public function test_case_insensitive_search_works_across_public_and_master_pages(): void
    {
        $this->seed();

        $organizer = User::where('email', 'panitia@stei.itb.ac.id')->firstOrFail();

        $this->get(route('explore', ['keyword' => 'hackathon']))
            ->assertOk()
            ->assertSee('ITB Hackathon 2026: AI & Smart City');

        $this->actingAs($organizer)
            ->get(route('penyelenggara.kategori.index', ['q' => 'teknologi']))
            ->assertOk()
            ->assertSee('Teknologi');

        $this->actingAs($organizer)
            ->get(route('penyelenggara.jenjang.index', ['keyword' => 'mahasiswa']))
            ->assertOk()
            ->assertSee('Mahasiswa');

        $this->actingAs($organizer)
            ->get(route('penyelenggara.lomba.index', ['q' => 'hackathon']))
            ->assertOk()
            ->assertSee('ITB Hackathon 2026: AI & Smart City');
    }

    public function test_peserta_can_update_profile_jenjang_to_smp(): void
    {
        $this->seed();

        $peserta = User::where('email', 'rayhan.pratama@example.com')->firstOrFail();

        $this->actingAs($peserta)
            ->put(route('peserta.profil.update'), [
                'name' => 'Muhammad Rayhan Pratama',
                'nim_nisn' => '13522001',
                'institusi' => 'SMP Negeri 1 Bandung',
                'jenjang' => 'SMP/MTs',
                'jurusan' => 'Umum',
                'no_hp' => '081234567890',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('peserta_profiles', [
            'user_id' => $peserta->id,
            'jenjang' => 'SMP/MTs',
            'institusi' => 'SMP Negeri 1 Bandung',
        ]);
    }

    public function test_logged_in_penyelenggara_sees_valid_dashboard_link_and_no_participant_bookmark_form(): void
    {
        $this->seed();

        $organizer = User::where('email', 'panitia@stei.itb.ac.id')->firstOrFail();
        $competition = Competition::firstOrFail();

        $this->actingAs($organizer)
            ->get(route('home'))
            ->assertOk()
            ->assertSee(route('penyelenggara.dashboard'))
            ->assertDontSee('/panitia/dashboard');

        $this->actingAs($organizer)
            ->get(route('explore'))
            ->assertOk()
            ->assertDontSee('/peserta/bookmarks/');

        $this->actingAs($organizer)
            ->get(route('lomba.detail', $competition->id))
            ->assertOk()
            ->assertSee('Buka Panel Penyelenggara')
            ->assertDontSee('Daftar Sekarang');
    }

    public function test_rejected_registration_cancellation_does_not_double_decrement_and_cancelled_registration_cannot_be_reverified(): void
    {
        $this->seed();

        $organizer = User::where('email', 'panitia@stei.itb.ac.id')->firstOrFail();
        $peserta = User::where('email', 'budi.santoso@example.com')->firstOrFail();
        $competition = Competition::where('judul', 'Cyber Security CTF Championship')->firstOrFail();
        $competition->update(['kuota_terisi' => 1]);

        $registration = Registration::create([
            'competition_id' => $competition->id,
            'peserta_id' => $peserta->id,
            'nama_tim' => 'Tim Guard Uji',
            'status_verifikasi' => 'menunggu_verifikasi',
        ]);

        // Tolak dulu via T2 -> kuota_terisi turun dari 1 ke 0
        $this->actingAs($organizer)
            ->patch(route('penyelenggara.validasi.update', $registration->id), [
                'status_verifikasi' => 'ditolak',
                'catatan_kurasi' => 'Berkas tidak terbaca.',
            ])
            ->assertRedirect(route('penyelenggara.validasi.index'));

        $this->assertSame(0, $competition->fresh()->kuota_terisi);

        // Bila ada pengajuan pembatalan yang disetujui pada registrasi yang sudah ditolak, kuota tetap 0
        $cancellation = RegistrationCancellation::create([
            'registration_id' => $registration->id,
            'competition_id' => $competition->id,
            'requested_by' => $peserta->id,
            'alasan' => 'Membatalkan pengajuan setelah berkas ditolak panitia.',
            'status' => 'menunggu',
        ]);

        $this->actingAs($organizer)
            ->patch(route('penyelenggara.pembatalan.process', $cancellation->id), [
                'status' => 'disetujui',
            ])
            ->assertRedirect(route('penyelenggara.pembatalan.index'));

        $this->assertSame('dibatalkan', $registration->fresh()->status_verifikasi);
        $this->assertSame(0, $competition->fresh()->kuota_terisi);

        // Pendaftaran yang sudah dibatalkan tidak boleh diverifikasi ulang lewat T2
        $this->actingAs($organizer)
            ->patch(route('penyelenggara.validasi.update', $registration->id), [
                'status_verifikasi' => 'diterima',
            ])
            ->assertRedirect(route('penyelenggara.validasi.index'))
            ->assertSessionHas('error');

        $this->assertSame('dibatalkan', $registration->fresh()->status_verifikasi);
    }
}
