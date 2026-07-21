<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Penyewa;

class PenyewaSeeder extends Seeder
{
    public function run(): void
    {
        // Penyewa 1 - user id 2, kamar A01
        Penyewa::create([
            'id_user'       => 2,
            'id_kamar'      => 1,
            'nik'           => '3301010101010001',
            'alamat'        => 'Jl. Merdeka No. 1, Solo',
            'no_hp'         => '081234567890',
            'tanggal_masuk' => '2025-01-01',
            'status_sewa'   => 'aktif',
        ]);

        // Penyewa 2 - user id 3, kamar A02
        Penyewa::create([
            'id_user'       => 3,
            'id_kamar'      => 2,
            'nik'           => '3301010101010002',
            'alamat'        => 'Jl. Sudirman No. 5, Solo',
            'no_hp'         => '081234567891',
            'tanggal_masuk' => '2025-02-01',
            'status_sewa'   => 'aktif',
        ]);
    }
}