<?php

namespace Tests\Unit\Models;

use PHPUnit\Framework\TestCase;
use App\Models\Produk;

class ProdukUnitTest extends TestCase
{
    /** @test */
    public function menggunakan_stup_mengembalikan_true_jika_indikator_stup()
    {
        $produk = new Produk();
        $produk->indikator_pelaporan = 'stup';

        $this->assertTrue($produk->menggunakan_stup);
        $this->assertFalse($produk->menggunakan_pengunjung);
    }

    /** @test */
    public function menggunakan_pengunjung_mengembalikan_true_jika_indikator_pengunjung()
    {
        $produk = new Produk();
        $produk->indikator_pelaporan = 'pengunjung';

        $this->assertTrue($produk->menggunakan_pengunjung);
        $this->assertFalse($produk->menggunakan_stup);
    }

    /** @test */
    public function aturan_pelaporan_sub_produk_sesuai_jenis_pelaporan()
    {
        $produk = new Produk();
        $produk->tipe_produk = 'punya_sub_produk';
        $produk->jenis_pelaporan = 'per_sub_produk';

        $this->assertEquals('per_sub_produk', $produk->aturan_pelaporan);
    }
}
