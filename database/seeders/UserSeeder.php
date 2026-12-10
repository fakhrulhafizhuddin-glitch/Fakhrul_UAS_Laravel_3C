<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin (Pengelola Toko Poster Digital)
        User::create([
            'name' => 'Admin Fakhrul Studio',
            'email' => 'admin@posterlynk.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        // Akun Pembeli 1 (Role User)
        User::create([
            'name' => 'Budi Pembeli',
            'email' => 'pembeli@posterlynk.test',
            'password' => 'password',
            'role' => 'user',
        ]);

        // Akun Pembeli 2 (Role User)
        User::create([
            'name' => 'Siti Kreatif',
            'email' => 'siti@posterlynk.test',
            'password' => 'password',
            'role' => 'user',
        ]);
    }
}
