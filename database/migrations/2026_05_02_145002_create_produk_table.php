<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->string('produk_id', 10)->primary();

            $table->string('kategori_id', 10);
            $table->foreign('kategori_id')
                  ->references('kategori_id')
                  ->on('kategori_produk')
                  ->onDelete('restrict');

            $table->string('nama_produk', 255);
            $table->enum('tipe_produk', ['satuan_tunggal', 'punya_sub_produk'])->default('satuan_tunggal');
            $table->enum('jenis_pelaporan', ['per_sub_produk', 'semua_sub_produk'])->nullable();
            $table->enum('indikator_pelaporan', ['target', 'stup', 'pengunjung'])->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};