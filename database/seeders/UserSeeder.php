<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'nama'     => 'Admin Kos',
            'email'    => 'admin@koskami.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Penyewa 1
        User::create([
            'nama'     => 'Budi Santoso',
            'email'    => 'budi@gmail.com',
            'password' => Hash::make('password'),
            'role'     => 'penyewa',
        ]);

        // Penyewa 2
        User::create([
            'nama'     => 'Siti Rahayu',
            'email'    => 'siti@gmail.com',
            'password' => Hash::make('password'),
            'role'     => 'penyewa',
        ]);
    }
}