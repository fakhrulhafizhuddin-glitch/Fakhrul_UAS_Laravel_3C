<?php

namespace Database\Factories;

use App\Models\KategoriPoster;
use App\Models\Poster;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Poster>
 */
class PosterFactory extends Factory
{
    protected $model = Poster::class;

    public function definition(): array
    {
        $kategori = KategoriPoster::inRandomOrder()->first();
        $slug = $kategori ? $kategori->slug : 'ilustrasi';

        $gambarByKategori = [
            'ilustrasi' => [
                'images/produk/ilustrasi1.jpeg',
                'images/produk/ilustrasi2.jpeg',
                'images/produk/ilustrasi3.jpeg',
                'images/produk/ilustrasi4.jpeg',
                'images/produk/ilustrasi5.jpeg',
            ],
            'infografis' => [
                'images/produk/infografis1.jpeg',
                'images/produk/infografis2.jpeg',
                'images/produk/infografis3.jpeg',
                'images/produk/infografis4.jpeg',
                'images/produk/infografis5.jpeg',
                'images/produk/infografis6.jpeg',
                'images/produk/infografis7.jpeg',
            ],
            'publik' => [
                'images/produk/publik1.jpeg',
                'images/produk/publik2.jpeg',
                'images/produk/publik3.jpeg',
                'images/produk/publik4.jpeg',
                'images/produk/publik5.jpeg',
            ],
            'ilmiah' => [
                'images/produk/infografis2.jpeg',
                'images/produk/publik3.jpeg',
            ],
        ];

        $pilihanGambar = $gambarByKategori[$slug] ?? $gambarByKategori['ilustrasi'];

        return [
            'kategori_poster_id' => $kategori ? $kategori->id : 1,
            'judul'              => 'Edisi Poster ' . ucfirst($slug) . ' — ' . fake()->city(),
            'desainer'           => fake()->name(),
            'deskripsi'          => 'Poster digital resolusi tinggi 300 DPI siap cetak untuk kebutuhan edukasi, kampanye publik, presentasi, maupun publikasi.',
            'harga'              => fake()->randomElement([45000, 49000, 55000, 59000, 65000, 69000]),
            'format_file'        => 'JPEG HD, PDF & PNG (300 DPI)',
            'ukuran'             => fake()->randomElement(['A3 (297 x 420 mm)', 'A2 (420 x 594 mm)', 'A1 (594 x 841 mm)']),
            'stok_lisensi'       => fake()->numberBetween(10, 60),
            'gambar'             => fake()->randomElement($pilihanGambar),
        ];
    }
}
