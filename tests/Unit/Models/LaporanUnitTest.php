<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\Laporan;

class LaporanUnitTest extends TestCase
{
    public function test_hitung_persentase_target_secara_akurat()
    {
        $laporan = new Laporan();
        $laporan->jumlah_produksi = 50;
        $laporan->target_laporan = 200;

        $this->assertEquals(25.0, $laporan->persentase_target);
    }

    public function test_persentase_target_nol_jika_target_kosong_atau_nol()
    {
        $laporan = new Laporan();
        $laporan->jumlah_produksi = 100;
        $laporan->target_laporan = 0;

        $this->assertEquals(0, $laporan->persentase_target);
    }

    public function test_keterangan_keterlambatan_tepat_waktu_jika_tidak_terlambat()
    {
        $laporan = new Laporan();
        // Tanpa jadwal, is_terlambat mengembalikan false
        $this->assertEquals('Tepat Waktu', $laporan->keterangan_keterlambatan);
    }

    public function test_keterangan_keterlambatan_menghasilkan_jumlah_hari_positif()
    {
        $laporan = new Laporan();
        $jadwal = new \App\Models\JadwalPelaporan();
        $jadwal->tanggal_selesai = '2026-08-29';
        $laporan->setRelation('jadwal', $jadwal);
        $laporan->created_at = \Carbon\Carbon::parse('2026-09-01 20:13:00');

        $this->assertTrue($laporan->is_terlambat);
        $this->assertEquals(3, $laporan->jumlah_hari_terlambat);
        $this->assertEquals('Terlambat 3 hari', $laporan->keterangan_keterlambatan);
    }
}
