<?php

namespace Database\Seeders;

use App\Models\KategoriPoster;
use Illuminate\Database\Seeder;

class KategoriPosterSeeder extends Seeder
{
    public function run(): void
    {
        $daftarKategori = [
            [
                'nama_kategori' => 'Ilustrasi',
                'slug' => 'ilustrasi',
                'deskripsi' => 'Poster karya seni visual, vektor modern, dekorasi dinding, dan ilustrasi estetik beresolusi tinggi.',
                'ikon' => 'bi-palette',
            ],
            [
                'nama_kategori' => 'Infografis',
                'slug' => 'infografis',
                'deskripsi' => 'Poster visualisasi data, alur kerja, roadmap belajar, dan ringkasan informasi yang mudah dipahami.',
                'ikon' => 'bi-bar-chart-line',
            ],
            [
                'nama_kategori' => 'Publik',
                'slug' => 'publik',
                'deskripsi' => 'Poster layanan masyarakat, kampanye sosial, acara komunitas, dan imbauan publik siap cetak.',
                'ikon' => 'bi-megaphone',
            ],
            [
                'nama_kategori' => 'Ilmiah',
                'slug' => 'ilmiah',
                'deskripsi' => 'Poster akademik, seminar riset, konferensi sains, diagram edukasi, dan publikasi ilmiah profesional.',
                'ikon' => 'bi-mortarboard',
            ],
        ];

        foreach ($daftarKategori as $kategori) {
            KategoriPoster::create($kategori);
        }
    }
}
