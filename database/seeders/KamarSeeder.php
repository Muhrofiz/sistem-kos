<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kamar;

class KamarSeeder extends Seeder
{
    public function run(): void
    {
        $kamar = [
            [
                'nomor_kamar'  => 'A01',
                'tipe_kamar'   => 'Standard',
                'harga_sewa'   => 500000,
                'fasilitas'    => 'Kasur, Lemari, Kipas Angin',
                'status_kamar' => 'terisi',
            ],
            [
                'nomor_kamar'  => 'A02',
                'tipe_kamar'   => 'Standard',
                'harga_sewa'   => 500000,
                'fasilitas'    => 'Kasur, Lemari, Kipas Angin',
                'status_kamar' => 'terisi',
            ],
            [
                'nomor_kamar'  => 'B01',
                'tipe_kamar'   => 'Deluxe',
                'harga_sewa'   => 750000,
                'fasilitas'    => 'Kasur, Lemari, AC, Kamar Mandi Dalam',
                'status_kamar' => 'tersedia',
            ],
            [
                'nomor_kamar'  => 'B02',
                'tipe_kamar'   => 'Deluxe',
                'harga_sewa'   => 750000,
                'fasilitas'    => 'Kasur, Lemari, AC, Kamar Mandi Dalam',
                'status_kamar' => 'tersedia',
            ],
            [
                'nomor_kamar'  => 'C01',
                'tipe_kamar'   => 'VIP',
                'harga_sewa'   => 1000000,
                'fasilitas'    => 'Kasur, Lemari, AC, Kamar Mandi Dalam, TV, WiFi',
                'status_kamar' => 'tersedia',
            ],
        ];

        foreach ($kamar as $item) {
            Kamar::create($item);
        }
    }
}