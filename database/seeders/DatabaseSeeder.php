<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan penting: kategori_poster harus ada sebelum poster
        $this->call([
            UserSeeder::class,
            KategoriPosterSeeder::class,
            PosterSeeder::class,
        ]);
    }
}
