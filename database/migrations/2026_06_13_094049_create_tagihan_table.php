<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihan', function (Blueprint $table) {
            $table->id('id_tagihan');
            $table->foreignId('id_penyewa')
                  ->constrained('penyewa', 'id_penyewa')
                  ->onDelete('cascade');
            $table->tinyInteger('bulan');
            $table->year('tahun');
            $table->decimal('jumlah_tagihan', 12, 2);
            $table->date('tanggal_jatuh_tempo');
            $table->enum('status_tagihan', ['belum_bayar', 'menunggu_verifikasi', 'lunas'])
                  ->default('belum_bayar');
            $table->timestamps();

            $table->unique(['id_penyewa', 'bulan', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};