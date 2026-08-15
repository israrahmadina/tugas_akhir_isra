<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_kelompok_usaha', function (Blueprint $table) {
            $table->string('jadwal_kelompok_id', 10)->primary();

            $table->string('jadwal_id', 10);
            $table->foreign('jadwal_id')
                  ->references('jadwal_id')
                  ->on('jadwal_pelaporan')
                  ->onDelete('cascade');

            $table->string('kelompok_id', 10);
            $table->foreign('kelompok_id')
                  ->references('kelompok_id')
                  ->on('kelompok_usaha')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_kelompok_usaha');
    }
};
