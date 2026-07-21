<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kamar', function (Blueprint $table) {
            $table->id('id_kamar');
            $table->string('nomor_kamar', 10)->unique();
            $table->string('tipe_kamar', 50);
            $table->decimal('harga_sewa', 12, 2);
            $table->text('fasilitas')->nullable();
            $table->enum('status_kamar', ['tersedia', 'terisi'])->default('tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kamar');
    }
};