<?php

namespace Tests\Feature;

use App\Models\Competition;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityAndIntegrityAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_vercel_config_disables_app_debug_in_production(): void
    {
        $config = json_decode((string) file_get_contents(base_path('vercel.json')), true);

        $this->assertIsArray($config);
        $this->assertSame('production', $config['env']['APP_ENV'] ?? null);
        $this->assertSame('false', $config['env']['APP_DEBUG'] ?? null);
    }

    public function test_bookmark_toggle_returns_404_for_nonexistent_competition(): void
    {
        $peserta = User::factory()->create(['role' => 'peserta']);

        $this->actingAs($peserta)
            ->post(route('bookmarks.toggle', 999999))
            ->assertNotFound();
    }

    public function test_double_payment_does_not_create_duplicate_notifications(): void
    {
        $organizer = User::factory()->create(['role' => 'penyelenggara']);
        $peserta = User::factory()->create(['role' => 'peserta']);

        $competition = Competition::create([
            'organizer_id' => $organizer->id,
            'judul' => 'Hackathon Audit Test',
            'kategori' => 'Teknologi',
            'jenjang' => 'Mahasiswa',
            'mode_pelaksanaan' => 'Online',
            'biaya_pendaftaran' => 50000,
            'kuota' => 10,
            'kuota_terisi' => 1,
            'deadline_pendaftaran' => now()->addDays(7)->toDateString(),
            'status' => 'Aktif',
            'deskripsi' => 'Deskripsi lomba uji audit pembayaran.',
        ]);

        $registration = Registration::create([
            'competition_id' => $competition->id,
            'peserta_id' => $peserta->id,
            'nama_tim' => 'Tim Audit',
            'status_verifikasi' => 'menunggu_verifikasi',
        ]);

        $payment = Payment::create([
            'registration_id' => $registration->id,
            'kode_invoice' => 'INV-AUDIT-0001',
            'nominal' => 50000,
            'metode_pembayaran' => 'QRIS',
            'status_pembayaran' => 'menunggu_pembayaran',
        ]);

        $this->actingAs($peserta)
            ->post(route('peserta.invoice.bayar', $payment->id), ['metode_pembayaran' => 'QRIS'])
            ->assertRedirect(route('peserta.invoice.show', $payment->id));

        $this->actingAs($peserta)
            ->post(route('peserta.invoice.bayar', $payment->id), ['metode_pembayaran' => 'QRIS'])
            ->assertRedirect(route('peserta.invoice.show', $payment->id));

        $this->assertSame(1, Notification::where('user_id', $peserta->id)->where('tipe', 'pembayaran')->count());
        $this->assertSame('lunas', $payment->fresh()->status_pembayaran);
    }

    public function test_organizer_dashboard_aggregates_registration_stats_accurately(): void
    {
        $organizer = User::factory()->create(['role' => 'penyelenggara']);
        $peserta = User::factory()->create(['role' => 'peserta']);

        $competition = Competition::create([
            'organizer_id' => $organizer->id,
            'judul' => 'Olimpiade Dashboard Test',
            'kategori' => 'Sains',
            'jenjang' => 'Mahasiswa',
            'mode_pelaksanaan' => 'Online',
            'biaya_pendaftaran' => 0,
            'kuota' => 20,
            'kuota_terisi' => 3,
            'deadline_pendaftaran' => now()->addDays(10)->toDateString(),
            'status' => 'Aktif',
            'deskripsi' => 'Deskripsi lomba uji agregasi dashboard.',
        ]);

        Registration::create([
            'competition_id' => $competition->id,
            'peserta_id' => $peserta->id,
            'nama_tim' => 'Tim Menunggu',
            'status_verifikasi' => 'menunggu_verifikasi',
        ]);
        Registration::create([
            'competition_id' => $competition->id,
            'peserta_id' => $peserta->id,
            'nama_tim' => 'Tim Lolos',
            'status_verifikasi' => 'diterima',
        ]);
        Registration::create([
            'competition_id' => $competition->id,
            'peserta_id' => $peserta->id,
            'nama_tim' => 'Tim Ditolak',
            'status_verifikasi' => 'ditolak',
        ]);

        $this->actingAs($organizer)
            ->get(route('penyelenggara.dashboard'))
            ->assertOk()
            ->assertViewHas('totalLombaAktif', 1)
            ->assertViewHas('totalTimPendaftar', 3)
            ->assertViewHas('menungguVerifikasi', 1)
            ->assertViewHas('timLolos', 1);
    }

    public function test_login_endpoint_is_rate_limited(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post('/login', [
                'email' => 'nobody@example.com',
                'password' => 'wrong-password',
            ]);
        }

        $this->post('/login', [
            'email' => 'nobody@example.com',
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }
}
