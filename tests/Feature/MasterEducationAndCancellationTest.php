<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Competition;
use App\Models\EducationLevel;
use App\Models\Notification;
use App\Models\Registration;
use App\Models\RegistrationCancellation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterEducationAndCancellationTest extends TestCase
{
    use RefreshDatabase;

    /*
    |--------------------------------------------------------------------------
    | 1. Master M2 (EducationLevel) & Relasi M1-M2-M3
    |--------------------------------------------------------------------------
    */

    public function test_penyelenggara_can_crud_search_and_paginate_education_levels(): void
    {
        $organizer = $this->createOrganizer();

        // Create
        $this->actingAs($organizer)
            ->post(route('penyelenggara.jenjang.store'), [
                'nama_jenjang' => 'Diploma / Vokasi',
                'kode' => 'D34',
                'keterangan' => 'Mahasiswa Diploma III dan IV',
            ])
            ->assertRedirect(route('penyelenggara.jenjang.index'))
            ->assertSessionHas('success');

        $level = EducationLevel::where('kode', 'D34')->firstOrFail();
        $this->assertSame('Diploma / Vokasi', $level->nama_jenjang);

        // Update
        $this->actingAs($organizer)
            ->put(route('penyelenggara.jenjang.update', $level->id), [
                'nama_jenjang' => 'Pendidikan Vokasi',
                'kode' => 'VOK',
                'keterangan' => 'Mahasiswa D3 dan D4 seluruh Indonesia',
            ])
            ->assertRedirect(route('penyelenggara.jenjang.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('education_levels', [
            'id' => $level->id,
            'nama_jenjang' => 'Pendidikan Vokasi',
            'kode' => 'VOK',
        ]);

        // Search (keyword)
        EducationLevel::create([
            'nama_jenjang' => 'SMA/SMK',
            'kode' => 'SMA',
            'keterangan' => 'Pelajar Sekolah Menengah Atas',
        ]);

        $this->actingAs($organizer)
            ->get(route('penyelenggara.jenjang.index', ['keyword' => 'Vokasi']))
            ->assertOk()
            ->assertSee('Pendidikan Vokasi')
            ->assertDontSee('SMA/SMK');

        // Pagination (10 per page)
        foreach (range(1, 10) as $i) {
            EducationLevel::create([
                'nama_jenjang' => sprintf('Jenjang %02d', $i),
                'kode' => sprintf('J%02d', $i),
                'keterangan' => 'Keterangan jenjang',
            ]);
        }

        $firstPage = $this->actingAs($organizer)
            ->get(route('penyelenggara.jenjang.index'));

        $firstPage->assertOk()
            ->assertViewHas('educationLevels', fn ($levels) => $levels->total() === 12
                && $levels->perPage() === 10
                && $levels->count() === 10);

        $this->actingAs($organizer)
            ->get(route('penyelenggara.jenjang.index', ['page' => 2]))
            ->assertOk()
            ->assertViewHas('educationLevels', fn ($levels) => $levels->count() === 2);

        // Delete unused level
        $unused = EducationLevel::where('kode', 'J10')->firstOrFail();
        $this->actingAs($organizer)
            ->delete(route('penyelenggara.jenjang.destroy', $unused->id))
            ->assertRedirect(route('penyelenggara.jenjang.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('education_levels', ['id' => $unused->id]);
    }

    public function test_education_level_used_by_competition_cannot_be_deleted(): void
    {
        $organizer = $this->createOrganizer();
        $category = $this->createCategory(['nama_kategori' => 'Teknologi', 'slug' => 'teknologi']);
        $level = $this->createEducationLevel(['nama_jenjang' => 'Mahasiswa', 'kode' => 'MHS']);

        $this->createCompetition($organizer, [
            'category_id' => $category->id,
            'education_level_id' => $level->id,
            'kategori' => $category->nama_kategori,
            'jenjang' => $level->nama_jenjang,
        ]);

        $this->actingAs($organizer)
            ->from(route('penyelenggara.jenjang.index'))
            ->delete(route('penyelenggara.jenjang.destroy', $level->id))
            ->assertRedirect(route('penyelenggara.jenjang.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('education_levels', ['id' => $level->id]);
    }

    public function test_penyelenggara_can_create_competition_linked_to_master_category_and_education_level(): void
    {
        $organizer = $this->createOrganizer();
        $category = $this->createCategory(['nama_kategori' => 'Sains', 'slug' => 'sains']);
        $level = $this->createEducationLevel(['nama_jenjang' => 'SMP/MTs', 'kode' => 'SMP']);

        $this->actingAs($organizer)
            ->post(route('penyelenggara.lomba.store'), [
                'judul' => 'Olimpiade Sains Pelajar',
                'category_id' => $category->id,
                'education_level_id' => $level->id,
                'mode_pelaksanaan' => 'Online',
                'biaya_pendaftaran' => 75000,
                'kuota' => 100,
                'deadline_pendaftaran' => now()->addDays(15)->toDateString(),
                'deskripsi' => 'Kompetisi sains tingkat nasional untuk pelajar SMP.',
            ])
            ->assertRedirect(route('penyelenggara.lomba.index'))
            ->assertSessionHas('success');

        $competition = Competition::where('judul', 'Olimpiade Sains Pelajar')->firstOrFail();

        $this->assertSame($category->id, $competition->category_id);
        $this->assertSame($level->id, $competition->education_level_id);
        $this->assertSame('Sains', $competition->kategori);
        $this->assertSame('SMP/MTs', $competition->jenjang);
        $this->assertSame('Sains', $competition->category?->nama_kategori);
        $this->assertSame('SMP/MTs', $competition->educationLevel?->nama_jenjang);
    }

    /*
    |--------------------------------------------------------------------------
    | 2. Perbaikan Route, Dashboard Peserta & Halaman Publik
    |--------------------------------------------------------------------------
    */

    public function test_guest_can_view_public_pages_with_biaya_pendaftaran(): void
    {
        $organizer = $this->createOrganizer();
        $category = $this->createCategory(['nama_kategori' => 'Teknologi', 'slug' => 'teknologi']);
        $level = $this->createEducationLevel(['nama_jenjang' => 'Mahasiswa', 'kode' => 'MHS']);

        $paidCompetition = $this->createCompetition($organizer, [
            'judul' => 'Hackathon Nasional 2026',
            'category_id' => $category->id,
            'education_level_id' => $level->id,
            'kategori' => $category->nama_kategori,
            'jenjang' => $level->nama_jenjang,
            'biaya_pendaftaran' => 150000,
            'kuota_terisi' => 10,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Hackathon Nasional 2026')
            ->assertSee('Rp 150.000');

        $this->get(route('explore', ['category_id' => $category->id, 'education_level_id' => $level->id]))
            ->assertOk()
            ->assertSee('Hackathon Nasional 2026')
            ->assertSee('Rp 150.000');

        $this->get(route('lomba.detail', $paidCompetition->id))
            ->assertOk()
            ->assertSee('Hackathon Nasional 2026')
            ->assertSee('Rp 150.000');
    }

    public function test_peserta_can_access_dashboard_without_sql_error(): void
    {
        $organizer = $this->createOrganizer();
        $peserta = $this->createPeserta();
        $competition = $this->createCompetition($organizer);
        $this->createRegistration($competition, $peserta);

        $this->actingAs($peserta)
            ->get(route('peserta.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Peserta')
            ->assertViewHas('totalRegistrations', 1);
    }

    public function test_penyelenggara_gets_forbidden_on_peserta_routes(): void
    {
        $organizer = $this->createOrganizer();

        $urls = [
            '/peserta/dashboard',
            '/peserta/bookmarks',
            '/peserta/profil',
            '/peserta/pembatalan',
        ];

        foreach ($urls as $url) {
            $this->actingAs($organizer)
                ->get($url)
                ->assertForbidden();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | 3. Transaksi T5: Pengajuan Pembatalan & Pengembalian Kuota
    |--------------------------------------------------------------------------
    */

    public function test_peserta_can_request_cancellation_and_penyelenggara_approval_decrements_quota_and_notifies(): void
    {
        $organizer = $this->createOrganizer();
        $otherOrganizer = $this->createOrganizer('Panitia Lain');
        $peserta = $this->createPeserta();
        $otherPeserta = $this->createPeserta('Peserta Lain');

        $competition = $this->createCompetition($organizer, [
            'judul' => 'Hackathon Kota Cerdas',
            'kuota' => 50,
            'kuota_terisi' => 5,
        ]);

        $registration = $this->createRegistration($competition, $peserta, [
            'nama_tim' => 'Tim Garuda',
            'status_verifikasi' => 'menunggu_verifikasi',
        ]);

        // Peserta lain dilarang mengajukan pembatalan untuk registrasi ini
        $this->actingAs($otherPeserta)
            ->post(route('peserta.pembatalan.store', $registration->id), [
                'alasan' => 'Mencoba membatalkan tim orang lain.',
            ])
            ->assertForbidden();

        // Peserta pemilik mengajukan pembatalan
        $this->actingAs($peserta)
            ->post(route('peserta.pembatalan.store', $registration->id), [
                'alasan' => 'Anggota tim berhalangan hadir karena jadwal bentrok ujian.',
            ])
            ->assertRedirect(route('peserta.pembatalan.index'))
            ->assertSessionHas('success');

        $cancellation = RegistrationCancellation::firstOrFail();
        $this->assertSame($registration->id, $cancellation->registration_id);
        $this->assertSame($competition->id, $cancellation->competition_id);
        $this->assertSame($peserta->id, $cancellation->requested_by);
        $this->assertSame('menunggu', $cancellation->status);

        // Pengajuan duplikat saat masih menunggu ditolak
        $this->actingAs($peserta)
            ->from(route('peserta.pendaftaran.index'))
            ->post(route('peserta.pembatalan.store', $registration->id), [
                'alasan' => 'Mengajukan ulang sebelum diproses oleh panitia.',
            ])
            ->assertRedirect(route('peserta.pendaftaran.index'))
            ->assertSessionHas('error');

        // Penyelenggara lain tidak dapat memproses pengajuan pembatalan ini
        $this->actingAs($otherOrganizer)
            ->patch(route('penyelenggara.pembatalan.process', $cancellation->id), [
                'status' => 'disetujui',
            ])
            ->assertNotFound();

        // Penyelenggara pemilik lomba menyetujui pembatalan
        $this->actingAs($organizer)
            ->patch(route('penyelenggara.pembatalan.process', $cancellation->id), [
                'status' => 'disetujui',
                'catatan_penyelenggara' => 'Pembatalan disetujui, kuota dikembalikan.',
            ])
            ->assertRedirect(route('penyelenggara.pembatalan.index'))
            ->assertSessionHas('success');

        $cancellation->refresh();
        $registration->refresh();
        $competition->refresh();

        $this->assertSame('disetujui', $cancellation->status);
        $this->assertSame($organizer->id, $cancellation->processed_by);
        $this->assertNotNull($cancellation->processed_at);
        $this->assertSame('Pembatalan disetujui, kuota dikembalikan.', $cancellation->catatan_penyelenggara);

        $this->assertSame('dibatalkan', $registration->status_verifikasi);
        $this->assertSame(4, $competition->kuota_terisi);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $peserta->id,
            'judul' => 'Pembatalan Pendaftaran Disetujui',
            'tipe' => 'info',
            'is_read' => false,
        ]);

        $notification = Notification::where('user_id', $peserta->id)->firstOrFail();
        $this->assertStringContainsString('Tim Garuda', $notification->pesan);
        $this->assertStringContainsString('disetujui', $notification->pesan);
    }

    public function test_penyelenggara_rejection_of_cancellation_keeps_registration_and_quota_unchanged(): void
    {
        $organizer = $this->createOrganizer();
        $peserta = $this->createPeserta();
        $competition = $this->createCompetition($organizer, ['kuota_terisi' => 3]);
        $registration = $this->createRegistration($competition, $peserta, ['status_verifikasi' => 'diterima']);

        $cancellation = RegistrationCancellation::create([
            'registration_id' => $registration->id,
            'competition_id' => $competition->id,
            'requested_by' => $peserta->id,
            'alasan' => 'Ingin mengundurkan diri dari babak penyisihan.',
            'status' => 'menunggu',
        ]);

        $this->actingAs($organizer)
            ->patch(route('penyelenggara.pembatalan.process', $cancellation->id), [
                'status' => 'ditolak',
                'catatan_penyelenggara' => 'Batas waktu pembatalan sudah lewat.',
            ])
            ->assertRedirect(route('penyelenggara.pembatalan.index'))
            ->assertSessionHas('success');

        $this->assertSame('ditolak', $cancellation->fresh()->status);
        $this->assertSame('diterima', $registration->fresh()->status_verifikasi);
        $this->assertSame(3, $competition->fresh()->kuota_terisi);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $peserta->id,
            'judul' => 'Pembatalan Pendaftaran Ditolak',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Helper
    |--------------------------------------------------------------------------
    */

    private function createOrganizer(string $name = 'Penyelenggara Uji'): User
    {
        return User::factory()->create([
            'name' => $name,
            'role' => 'penyelenggara',
        ]);
    }

    private function createPeserta(string $name = 'Peserta Uji'): User
    {
        return User::factory()->create([
            'name' => $name,
            'role' => 'peserta',
        ]);
    }

    private function createCategory(array $overrides = []): Category
    {
        return Category::create(array_merge([
            'nama_kategori' => 'Kategori '.fake()->unique()->numerify('###'),
            'slug' => 'kategori-'.fake()->unique()->numerify('###'),
            'deskripsi' => 'Deskripsi kategori uji.',
            'ikon' => 'bi-tag',
        ], $overrides));
    }

    private function createEducationLevel(array $overrides = []): EducationLevel
    {
        return EducationLevel::create(array_merge([
            'nama_jenjang' => 'Jenjang '.fake()->unique()->numerify('###'),
            'kode' => 'J'.fake()->unique()->numerify('###'),
            'keterangan' => 'Keterangan jenjang uji.',
        ], $overrides));
    }

    private function createCompetition(User $organizer, array $overrides = []): Competition
    {
        return Competition::create(array_merge([
            'organizer_id' => $organizer->id,
            'judul' => 'Lomba Uji '.fake()->unique()->numerify('###'),
            'kategori' => 'Teknologi',
            'jenjang' => 'Mahasiswa',
            'mode_pelaksanaan' => 'Online',
            'biaya_pendaftaran' => 50000,
            'kuota' => 50,
            'kuota_terisi' => 0,
            'deadline_pendaftaran' => now()->addDays(10)->toDateString(),
            'deskripsi' => 'Deskripsi lomba uji.',
            'status' => 'Aktif',
        ], $overrides));
    }

    private function createRegistration(Competition $competition, User $peserta, array $overrides = []): Registration
    {
        return Registration::create(array_merge([
            'competition_id' => $competition->id,
            'peserta_id' => $peserta->id,
            'nama_tim' => 'Tim Uji '.fake()->unique()->numerify('###'),
            'status_verifikasi' => 'menunggu_verifikasi',
        ], $overrides));
    }
}
