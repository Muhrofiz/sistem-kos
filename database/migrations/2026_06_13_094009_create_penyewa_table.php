<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penyewa', function (Blueprint $table) {
            $table->id('id_penyewa');
            $table->foreignId('id_user')
                  ->constrained('users')
                  ->onDelete('cascade');
            $table->foreignId('id_kamar')
                  ->constrained('kamar', 'id_kamar')
                  ->onDelete('restrict');
            $table->string('nik', 20)->unique();
            $table->text('alamat');
            $table->string('no_hp', 20);
            $table->date('tanggal_masuk');
            $table->enum('status_sewa', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyewa');
    }
};