<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // Memanggil model tabel User
use Illuminate\Support\Facades\Hash; // Untuk menyandikan (enkripsi) password

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Membuat Akun Admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@pmi.com',
            'password' => Hash::make('password123'), // Passwordnya: password123
            'role' => 'admin',
        ]);

        // 2. Membuat Akun Petugas Pelayanan
        User::create([
            'name' => 'Petugas Pelayanan',
            'email' => 'pelayanan@pmi.com',
            'password' => Hash::make('password123'),
            'role' => 'pelayanan',
        ]);

        // 3. Membuat Akun Petugas Screening (Dokter)
        User::create([
            'name' => 'Dokter Screening',
            'email' => 'screening@pmi.com',
            'password' => Hash::make('password123'),
            'role' => 'screening',
        ]);

        // 4. Membuat Akun Petugas Stok Darah
        User::create([
            'name' => 'Petugas Lab Darah',
            'email' => 'stok@pmi.com',
            'password' => Hash::make('password123'),
            'role' => 'stok_darah',
        ]);

        // 5. Membuat Akun Pendonor (Contoh)
        User::create([
            'name' => 'Budi Pendonor',
            'nik' => '3513000000000001', // Tambahkan NIK dummy (16 digit)
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'pendonor',
            'no_hp' => '081234567890',
            'golongan_darah' => 'A',
        ]);
    }
}