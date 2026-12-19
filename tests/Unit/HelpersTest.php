<?php

namespace Tests\Unit;

use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class HelpersTest extends TestCase
{
    public function test_format_rupiah_handles_free_and_positive_amounts(): void
    {
        $this->assertSame('Gratis', formatRupiah(0));
        $this->assertSame('Gratis', formatRupiah(-5000));
        $this->assertSame('Gratis', formatRupiah(null));
        $this->assertSame('Rp 75.000', formatRupiah(75000));
        $this->assertSame('Rp 1.250.000', formatRupiah('1250000'));
    }

    public function test_format_tanggal_indo_handles_empty_and_valid_dates(): void
    {
        $this->assertSame('-', formatTanggalIndo(null));
        $this->assertSame('-', formatTanggalIndo(''));
        $this->assertSame('20 Desember 2026', formatTanggalIndo('2026-12-20'));
        $this->assertSame('1 Januari 2027', formatTanggalIndo(Carbon::create(2027, 1, 1)));
    }

    public function test_status_badge_returns_expected_html_and_escapes_unknown_values(): void
    {
        $this->assertStringContainsString('Lolos Seleksi', statusBadge('diterima'));
        $this->assertStringContainsString('Lunas', statusBadge('lunas'));
        $this->assertStringContainsString('Belum Bayar', statusBadge('menunggu_pembayaran'));

        $xssAttempt = statusBadge('<script>alert(1)</script>');
        $this->assertStringNotContainsString('<script>', $xssAttempt);
        $this->assertStringContainsString('&lt;script&gt;', $xssAttempt);
    }
}
