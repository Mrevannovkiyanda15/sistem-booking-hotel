<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kamar;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Resepsionis (Untuk Kelola & Pantau Semua Reservasi)
        User::create([
            'name' => 'Akun Resepsionis',
            'email' => 'admin@hotel.com',
            'password' => Hash::make('password123'),
            'role' => 'resepsionis',
        ]);

        // 2. Akun Pelanggan (Untuk Simulasi Reservasi Mandiri)
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan',
        ]);

        // 3. Data Master Kamar
        Kamar::create([
            'nomor_kamar' => '101',
            'tipe_kamar' => 'Deluxe Room',
            'harga_per_malam' => 500000,
            'status' => 'Tersedia'
        ]);

        Kamar::create([
            'nomor_kamar' => '102',
            'tipe_kamar' => 'Suite Room',
            'harga_per_malam' => 900000,
            'status' => 'Tersedia'
        ]);
    }
}