<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tagihan;

class TagihanSeeder extends Seeder
{
    public function run(): void
    {
        // Tagihan bulan Juni 2025 untuk penyewa 1
        Tagihan::create([
            'id_penyewa'          => 1,
            'bulan'               => 6,
            'tahun'               => 2025,
            'jumlah_tagihan'      => 500000,
            'tanggal_jatuh_tempo' => '2025-06-10',
            'status_tagihan'      => 'lunas',
        ]);

        // Tagihan bulan Juni 2025 untuk penyewa 2
        Tagihan::create([
            'id_penyewa'          => 2,
            'bulan'               => 6,
            'tahun'               => 2025,
            'jumlah_tagihan'      => 500000,
            'tanggal_jatuh_tempo' => '2025-06-10',
            'status_tagihan'      => 'belum_bayar',
        ]);
    }
}