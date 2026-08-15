<?php

namespace Tests\Unit\Models;

use PHPUnit\Framework\TestCase;
use App\Models\Laporan;

class LaporanUnitTest extends TestCase
{
    /** @test */
    public function hitung_persentase_target_secara_akurat()
    {
        $laporan = new Laporan();
        $laporan->jumlah_produksi = 50;
        $laporan->target_laporan = 200;

        $this->assertEquals(25.0, $laporan->persentase_target);
    }

    /** @test */
    public function persentase_target_nol_jika_target_kosong_atau_nol()
    {
        $laporan = new Laporan();
        $laporan->jumlah_produksi = 100;
        $laporan->target_laporan = 0;

        $this->assertEquals(0, $laporan->persentase_target);
    }

    /** @test */
    public function keterangan_keterlambatan_tepat_waktu_jika_tidak_terlambat()
    {
        $laporan = new Laporan();
        // Tanpa jadwal, is_terlambat mengembalikan false
        $this->assertEquals('Tepat Waktu', $laporan->keterangan_keterlambatan);
    }
}
