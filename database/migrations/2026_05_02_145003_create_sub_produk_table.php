<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sub_produk', function (Blueprint $table) {
            $table->string('sub_produk_id', 10)->primary();

            $table->string('produk_id', 10);
            $table->foreign('produk_id')
                  ->references('produk_id')
                  ->on('produk')
                  ->onDelete('cascade');

            $table->string('nama_sub_produk', 255)->nullable(); // opsional
            $table->enum('satuan', ['kg', 'ton', 'liter', 'm3', 'orang']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sub_produk');
    }
};
