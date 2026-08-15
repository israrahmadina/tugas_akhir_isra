<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penyuluh', function (Blueprint $table) {
            $table->string('nip_penyuluh', 18)->primary();

            $table->string('user_id', 10)->unique();
            $table->foreign('user_id')
                  ->references('user_id')
                  ->on('user')
                  ->onDelete('cascade');

            $table->string('kode_penyuluh', 5);
            $table->enum('jabatan', [
        'Pemula',
        'Terampil',
        'Mahir',
        'Penyelia',
        'Ahli Pertama',
        'Ahli Muda',
        'Ahli Madya',
        'Ahli Utama'
            ]);
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyuluh');
    }
};