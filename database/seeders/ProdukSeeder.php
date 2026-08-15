<?php

namespace Database\Seeders;

use App\Models\KategoriProduk;
use App\Models\Produk;
use App\Models\SubProduk;
use App\Models\KelompokUsaha;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        // ── Seed Kategori Produk ──────────────────────────────────
        $hhbk = KategoriProduk::updateOrCreate(
            ['kategori_id' => 'KAT001'],
            ['nama_kategori' => 'HHBK (Hasil Hutan Bukan Kayu)']
        );

        $hhk = KategoriProduk::updateOrCreate(
            ['kategori_id' => 'KAT002'],
            ['nama_kategori' => 'HHK (Hasil Hutan Kayu)']
        );

        $jasaLingkungan = KategoriProduk::updateOrCreate(
            ['kategori_id' => 'KAT003'],
            ['nama_kategori' => 'Jasa Lingkungan']
        );

        // ── Seed Produk & Sub Produk ──────────────────────────────

        // 1. Madu Hutan (Tidak ada sub-produk, jadi nama_sub_produk = null)
        $madu = Produk::updateOrCreate(
            ['produk_id' => 'PRD001'],
            [
                'nama_produk' => 'Madu Hutan',
                'kategori_id' => $hhbk->kategori_id,
                'tipe_produk' => 'satuan_tunggal',
                'indikator_pelaporan' => 'stup',
            ]
        );
 
        $sp1 = SubProduk::updateOrCreate(
            ['sub_produk_id' => 'SUB001'],
            [
                'produk_id' => $madu->produk_id,
                'nama_sub_produk' => null, // Tidak ada sub produk
                'satuan' => 'liter',
            ]
        );
 
        // 2. Kopi (Ada sub-produk dan harus melaporkan semua sub-produk)
        $kopi = Produk::updateOrCreate(
            ['produk_id' => 'PRD005'],
            [
                'nama_produk' => 'Kopi',
                'kategori_id' => $hhbk->kategori_id,
                'tipe_produk' => 'punya_sub_produk',
                'jenis_pelaporan' => 'semua_sub_produk',
                'indikator_pelaporan' => null,
            ]
        );
 
        $sp6 = SubProduk::updateOrCreate(
            ['sub_produk_id' => 'SUB006'],
            [
                'produk_id' => $kopi->produk_id,
                'nama_sub_produk' => 'Kopi Bubuk',
                'satuan' => 'kg',
            ]
        );
 
        $sp7 = SubProduk::updateOrCreate(
            ['sub_produk_id' => 'SUB007'],
            [
                'produk_id' => $kopi->produk_id,
                'nama_sub_produk' => 'Sirup Kopi',
                'satuan' => 'liter',
            ]
        );
 
        // 3. Kayu Campuran (Ada sub-produk, kelompok hanya melaporkan sub-produk tertentu yang dikelola)
        $kayuCampuran = Produk::updateOrCreate(
            ['produk_id' => 'PRD006'],
            [
                'nama_produk' => 'Kayu Campuran',
                'kategori_id' => $hhk->kategori_id,
                'tipe_produk' => 'punya_sub_produk',
                'jenis_pelaporan' => 'per_sub_produk',
                'indikator_pelaporan' => null,
            ]
        );
 
        $sp8 = SubProduk::updateOrCreate(
            ['sub_produk_id' => 'SUB008'],
            [
                'produk_id' => $kayuCampuran->produk_id,
                'nama_sub_produk' => 'Gaharu',
                'satuan' => 'kg',
            ]
        );
 
        $sp9 = SubProduk::updateOrCreate(
            ['sub_produk_id' => 'SUB009'],
            [
                'produk_id' => $kayuCampuran->produk_id,
                'nama_sub_produk' => 'Meranti',
                'satuan' => 'm3',
            ]
        );
 
        // 4. Kayu Mahoni (sebagai tambahan / referensi)
        $mahoni = Produk::updateOrCreate(
            ['produk_id' => 'PRD002'],
            [
                'nama_produk' => 'Kayu Mahoni',
                'kategori_id' => $hhk->kategori_id,
                'tipe_produk' => 'punya_sub_produk',
                'jenis_pelaporan' => 'per_sub_produk',
                'indikator_pelaporan' => null,
            ]
        );
 
        $sp3 = SubProduk::updateOrCreate(
            ['sub_produk_id' => 'SUB003'],
            [
                'produk_id' => $mahoni->produk_id,
                'nama_sub_produk' => 'Kayu Gelondongan',
                'satuan' => 'm3',
            ]
        );
 
        // 5. Minyak Atsiri
        $atsiri = Produk::updateOrCreate(
            ['produk_id' => 'PRD003'],
            [
                'nama_produk' => 'Minyak Atsiri',
                'kategori_id' => $hhbk->kategori_id,
                'tipe_produk' => 'punya_sub_produk',
                'jenis_pelaporan' => 'per_sub_produk',
                'indikator_pelaporan' => null,
            ]
        );
 
        $sp4 = SubProduk::updateOrCreate(
            ['sub_produk_id' => 'SUB004'],
            [
                'produk_id' => $atsiri->produk_id,
                'nama_sub_produk' => 'Minyak Sereh Wangi',
                'satuan' => 'liter',
            ]
        );
 
        // 6. Sutra Alam
        $sutra = Produk::updateOrCreate(
            ['produk_id' => 'PRD004'],
            [
                'nama_produk' => 'Sutra Alam',
                'kategori_id' => $hhbk->kategori_id,
                'tipe_produk' => 'punya_sub_produk',
                'jenis_pelaporan' => 'per_sub_produk',
                'indikator_pelaporan' => null,
            ]
        );
 
        $sp5 = SubProduk::updateOrCreate(
            ['sub_produk_id' => 'SUB005'],
            [
                'produk_id' => $sutra->produk_id,
                'nama_sub_produk' => 'Kokon Ulat Sutra',
                'satuan' => 'kg',
            ]
        );

        // Hubungkan kelompok usaha KLU001 ke sub_produk SUB001
        $kelompok = KelompokUsaha::where('kelompok_id', 'KLU001')->first();
        if ($kelompok) {
            $kelompok->update([
                'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            ]);
            $kelompok->subProduks()->sync(['SUB001']);
        }

        // Hubungkan kelompok usaha KLU002 ke sub_produk SUB001
        $kelompok2 = KelompokUsaha::where('kelompok_id', 'KLU002')->first();
        if ($kelompok2) {
            $kelompok2->subProduks()->sync(['SUB001']);
        }
    }
}
