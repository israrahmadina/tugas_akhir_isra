<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelompok_usaha_sub_produk', function (Blueprint $table) {
            $table->string('kelompok_sub_id', 10)->primary();

            $table->string('kelompok_id', 10);
            $table->foreign('kelompok_id')
                  ->references('kelompok_id')
                  ->on('kelompok_usaha')
                  ->onDelete('cascade');

            $table->string('sub_produk_id', 10);
            $table->foreign('sub_produk_id')
                  ->references('sub_produk_id')
                  ->on('sub_produk')
                  ->onDelete('cascade');

            $table->string('foto_produk', 225)->nullable();
            $table->decimal('target_sub_produk', 15, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelompok_usaha_sub_produk');
    }
};
