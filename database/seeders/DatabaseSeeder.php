<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Membuat User Admin
        User::create([
            'name'     => 'Administrator',
            'username' => 'admin', // Mengganti email menjadi username
            'password' => Hash::make('admin123'), // Menggunakan Hash agar aman
            'role'     => 'admin', // Menentukan role sesuai enum di migration
        ]);

        // Membuat User Kasir (Opsional, untuk testing)
        User::create([
            'name'     => 'Kasir Toko',
            'username' => 'kasir1',
            'password' => Hash::make('kasir123'),
            'role'     => 'kasir',
        ]);
    }
}