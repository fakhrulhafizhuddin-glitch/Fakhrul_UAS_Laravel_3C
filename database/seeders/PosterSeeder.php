<?php

namespace Database\Seeders;

use App\Models\KategoriPoster;
use App\Models\Poster;
use Illuminate\Database\Seeder;

class PosterSeeder extends Seeder
{
    public function run(): void
    {
        $ilustrasi  = KategoriPoster::where('slug', 'ilustrasi')->firstOrFail();
        $infografis = KategoriPoster::where('slug', 'infografis')->firstOrFail();
        $publik     = KategoriPoster::where('slug', 'publik')->firstOrFail();

        $daftarPoster = [
            // ===== 1. KATEGORI ILUSTRASI (public/images/produk/ilustrasi1..5.jpeg) =====
            [
                'kategori_poster_id' => $ilustrasi->id,
                'judul'              => 'Upgrade Otakmu, Bukan Hanya Gadgetmu!',
                'desainer'           => 'Fakhrul Hafizhuddin Anwar',
                'deskripsi'          => 'Poster ilustrasi penuh warna bertema "Teknologi Hebat Dimulai dari Pikiran yang Cerdas", menampilkan perpaduan budaya Nusantara, kolaborasi manusia dan teknologi AI, serta literasi digital generasi muda.',
                'harga'              => 49000,
                'format_file'        => 'JPEG HD, PDF & PNG (300 DPI)',
                'ukuran'             => 'A2 (420 x 594 mm)',
                'stok_lisensi'       => 50,
                'gambar'             => 'images/produk/ilustrasi1.jpeg',
            ],
            [
                'kategori_poster_id' => $ilustrasi->id,
                'judul'              => 'Transformasi Generasi Emas',
                'desainer'           => 'Fakhrul Hafizhuddin • Legislative Campus UPI',
                'deskripsi'          => 'Poster ilustrasi bertema "Mengawasi Kebijakan Secara Kritis dan Partisipatif" — mengajak generasi muda berpartisipasi dalam legislasi progresif melalui 3 pilar: Kritis & Peduli Kebijakan, Berani Suarakan Aspirasi, dan Kolaborasi untuk Demokrasi.',
                'harga'              => 52000,
                'format_file'        => 'JPEG HD, PDF & PNG (300 DPI)',
                'ukuran'             => 'A2 (420 x 594 mm)',
                'stok_lisensi'       => 45,
                'gambar'             => 'images/produk/ilustrasi2.jpeg',
            ],
            [
                'kategori_poster_id' => $ilustrasi->id,
                'judul'              => 'Green Economy: Sustainable Solutions',
                'desainer'           => 'Fakhrul Hafizhuddin Anwar • UPI',
                'deskripsi'          => 'Poster ilustrasi karakter bertema Sustainability Accounting dan solusi ekonomi hijau berkelanjutan yang mendorong tanggung jawab lingkungan lintas sektor.',
                'harga'              => 55000,
                'format_file'        => 'JPEG HD, PDF & PNG (300 DPI)',
                'ukuran'             => 'A2 (420 x 594 mm)',
                'stok_lisensi'       => 40,
                'gambar'             => 'images/produk/ilustrasi3.jpeg',
            ],
            [
                'kategori_poster_id' => $ilustrasi->id,
                'judul'              => 'Bahaya Seks Bebas',
                'desainer'           => 'Fakhrul Hafizhuddin Studio',
                'deskripsi'          => 'Poster ilustrasi edukatif bergaya dramatis bertema "Berani Bertindak, Berani Menanggung Akibat — Seks Bebas Bukan Jalan Aman" yang menyoroti risiko HIV/AIDS, aborsi, dan penyakit seksual.',
                'harga'              => 45000,
                'format_file'        => 'JPEG HD, PDF & PNG (300 DPI)',
                'ukuran'             => 'A3 (297 x 420 mm)',
                'stok_lisensi'       => 60,
                'gambar'             => 'images/produk/ilustrasi4.jpeg',
            ],
            [
                'kategori_poster_id' => $ilustrasi->id,
                'judul'              => 'Stop FOMO, Start Smart!',
                'desainer'           => 'Fakhrul Hafizhuddin Studio',
                'deskripsi'          => 'Poster ilustrasi bergaya komik modern bertema "Jangan Takut Ketinggalan, Takutlah Salah Prioritas — FOMO Itu Jebakan, Aku Memilih Prioritas Bukan Gengsi".',
                'harga'              => 48000,
                'format_file'        => 'JPEG HD, PDF & PNG (300 DPI)',
                'ukuran'             => 'A3 (297 x 420 mm)',
                'stok_lisensi'       => 55,
                'gambar'             => 'images/produk/ilustrasi5.jpeg',
            ],

            // ===== 2. KATEGORI INFOGRAFIS (public/images/produk/infografis1..7.jpeg) =====
            [
                'kategori_poster_id' => $infografis->id,
                'judul'              => 'Dompet Digital, Gaya Hidup Baru',
                'desainer'           => 'Fakhrul Hafizhuddin Studio',
                'deskripsi'          => 'Infografis transformasi finansial masyarakat modern: data adopsi 78% masyarakat & 1,5 juta UMKM, dampak pro-kontra, jenis dompet digital di Indonesia, perubahan perilaku konsumen, dan kerangka D-O-M-P-E-T.',
                'harga'              => 59000,
                'format_file'        => 'JPEG HD, PDF & PNG (300 DPI)',
                'ukuran'             => 'A2 (420 x 594 mm)',
                'stok_lisensi'       => 50,
                'gambar'             => 'images/produk/infografis1.jpeg',
            ],
            [
                'kategori_poster_id' => $infografis->id,
                'judul'              => 'Cerminan Karakter: Pentingnya Etika Bagi Mahasiswa',
                'desainer'           => 'Fakhrul Hafizhuddin Anwar • PSTI UPI',
                'deskripsi'          => 'Infografis akademik yang mengulas pengertian etika mahasiswa, cara membangun karakter, karakteristik intelektual-akademik serta sosial-moral, 5 goals rotasi, kesimpulan, dan QR referensi.',
                'harga'              => 55000,
                'format_file'        => 'JPEG HD, PDF & PNG (300 DPI)',
                'ukuran'             => 'A1 (594 x 841 mm)',
                'stok_lisensi'       => 45,
                'gambar'             => 'images/produk/infografis2.jpeg',
            ],
            [
                'kategori_poster_id' => $infografis->id,
                'judul'              => 'Dari Koneksi ke Inovasi: Digitalisasi Kota',
                'desainer'           => 'Fakhrul Hafizhuddin Studio',
                'deskripsi'          => 'Infografis futuristik menuju kota cerdas: transformasi bertahap Koneksi → Integrasi → Inovasi, fun fact 93 kota/kabupaten, grafik perkembangan digitalisasi kota 2022–2025, serta pilar K-O-N-E-K-S-I.',
                'harga'              => 65000,
                'format_file'        => 'JPEG HD, PDF & PNG (300 DPI)',
                'ukuran'             => 'A1 (594 x 841 mm)',
                'stok_lisensi'       => 40,
                'gambar'             => 'images/produk/infografis3.jpeg',
            ],
            [
                'kategori_poster_id' => $infografis->id,
                'judul'              => 'Digitalisasi Hijau: Dorong Ekonomi Kreatif untuk Masa Depan Berkelanjutan',
                'desainer'           => 'Fakhrul Hafizhuddin • ADDIS FEST 2026',
                'deskripsi'          => 'Infografis lengkap tentang digitalisasi hijau (IoT, AI, energi terbarukan), dampak keberlanjutan, tabel kontribusi Ekonomi Kreatif terhadap PDB 2022–2024 (Rp1.134T–Rp1.330T), fun fact 1.100+ UMKM, dan kerangka G-R-O-W.',
                'harga'              => 69000,
                'format_file'        => 'JPEG HD, PDF & PNG (300 DPI)',
                'ukuran'             => 'A1 (594 x 841 mm)',
                'stok_lisensi'       => 35,
                'gambar'             => 'images/produk/infografis4.jpeg',
            ],
            [
                'kategori_poster_id' => $infografis->id,
                'judul'              => 'Stop, Think, Spend: Seni Berpikir Rasional Sebelum Membeli',
                'desainer'           => 'Fakhrul Hafizhuddin • HIMA MP',
                'deskripsi'          => 'Infografis literasi keuangan: waspada jebakan diskon 50%, perbandingan Needs vs Wants, 4 tips cerdas agar tidak asal beli, kesimpulan utama, dan prinsip P-I-K-I-R lengkap dengan QR referensi.',
                'harga'              => 58000,
                'format_file'        => 'JPEG HD, PDF & PNG (300 DPI)',
                'ukuran'             => 'A2 (420 x 594 mm)',
                'stok_lisensi'       => 50,
                'gambar'             => 'images/produk/infografis5.jpeg',
            ],
            [
                'kategori_poster_id' => $infografis->id,
                'judul'              => 'Bencana Kabut Asap: Ini Bencana Atau Rencana?',
                'desainer'           => 'Fakhrul Hafizhuddin Studio',
                'deskripsi'          => 'Infografis lingkungan mengenai Karhutla (kebakaran hutan dan lahan): fakta 99% faktor manusia vs 1% alam, dampak, ciri-ciri, cara mencegah, serta 5 solusi akronim P-A-D-A-M dan QR referensi.',
                'harga'              => 62000,
                'format_file'        => 'JPEG HD, PDF & PNG (300 DPI)',
                'ukuran'             => 'A2 (420 x 594 mm)',
                'stok_lisensi'       => 40,
                'gambar'             => 'images/produk/infografis6.jpeg',
            ],
            [
                'kategori_poster_id' => $infografis->id,
                'judul'              => 'Stunting? Ogah Banget! Yuk Cegah dengan GIZIKU',
                'desainer'           => 'Fakhrul Hafizhuddin Anwar • UPI',
                'deskripsi'          => 'Infografis kesehatan anak tentang pencegahan stunting: data 27,67% balita Indonesia & 1 dari 4 anak global, kenali T-A-N-D-A stunting, 5 kunci asupan anti stunting, Mitos vs Fakta, dan panduan G-I-Z-I-K-U.',
                'harga'              => 64000,
                'format_file'        => 'JPEG HD, PDF & PNG (300 DPI)',
                'ukuran'             => 'A2 (420 x 594 mm)',
                'stok_lisensi'       => 45,
                'gambar'             => 'images/produk/infografis7.jpeg',
            ],

            // ===== 3. KATEGORI PUBLIK (public/images/produk/publik1..5.jpeg) =====
            [
                'kategori_poster_id' => $publik->id,
                'judul'              => 'Diskusi Tanpa Teriak: Membangun Pola Komunikasi Efektif dalam Pengambilan Keputusan Keluarga',
                'desainer'           => 'Fakhrul Hafizhuddin Studio',
                'deskripsi'          => 'Poster publik tentang komunikasi keluarga yang sehat: fakta & data (7 dari 10 konflik, 65%, 80%), masalah umum, manfaat komunikasi efektif, serta panduan T-E-N-A-N-G lengkap dengan QR sumber referensi.',
                'harga'              => 49000,
                'format_file'        => 'JPEG HD, PDF & PNG (300 DPI)',
                'ukuran'             => 'A2 (420 x 594 mm)',
                'stok_lisensi'       => 60,
                'gambar'             => 'images/produk/publik1.jpeg',
            ],
            [
                'kategori_poster_id' => $publik->id,
                'judul'              => 'Mind, Body and Heart: Building a Balanced Life',
                'desainer'           => 'Fakhrul Hafizhuddin • PDC 2026',
                'deskripsi'          => 'Poster publik berbahasa Inggris mengenai keseimbangan hidup holistik (kesehatan mental, fisik, dan emosional), grafik populasi dunia, dampak negatif ketidakseimbangan, dan prinsip 3C.',
                'harga'              => 55000,
                'format_file'        => 'JPEG HD, PDF & PNG (300 DPI)',
                'ukuran'             => 'A2 (420 x 594 mm)',
                'stok_lisensi'       => 45,
                'gambar'             => 'images/produk/publik2.jpeg',
            ],
            [
                'kategori_poster_id' => $publik->id,
                'judul'              => 'Sejarah Bahasa Indonesia: Bahasa Nasional (Sumpah Pemuda) 1928',
                'desainer'           => 'Fakhrul Hafizhuddin Anwar & Tim',
                'deskripsi'          => 'Poster publik kesejarahan mengenai ikrar Kongres Sumpah Pemuda II 1928, bukti prasasti Melayu kuno (Kedukan Bukit, Talang Tuwo, Kota Kapur, Karang Brahi), kesimpulan, dan QR referensi.',
                'harga'              => 52000,
                'format_file'        => 'JPEG HD, PDF & PNG (300 DPI)',
                'ukuran'             => 'A2 (420 x 594 mm)',
                'stok_lisensi'       => 50,
                'gambar'             => 'images/produk/publik3.jpeg',
            ],
            [
                'kategori_poster_id' => $publik->id,
                'judul'              => 'Canva: Aplikasi Desain Grafis Digital yang Inovatif',
                'desainer'           => 'Fakhrul Hafizhuddin Anwar • UPI',
                'deskripsi'          => 'Poster publik edukasi desain grafis digital: pengenalan Canva, 8 menu utama, jenis-jenis poster (Ilustrasi, Publik, Infografis), grafik pengguna Canva 2020–2024 (30 JT–220 JT), serta metode ATM.',
                'harga'              => 58000,
                'format_file'        => 'JPEG HD, PDF & PNG (300 DPI)',
                'ukuran'             => 'A2 (420 x 594 mm)',
                'stok_lisensi'       => 55,
                'gambar'             => 'images/produk/publik4.jpeg',
            ],
            [
                'kategori_poster_id' => $publik->id,
                'judul'              => 'Pangan Lokal Berdaya, Ekonomi Bangsa Jaya',
                'desainer'           => 'Fakhrul Hafizhuddin Studio',
                'deskripsi'          => 'Poster publik ketahanan pangan Nusantara: fakta 77+ pangan lokal Indonesia, fun fact sorgum, grafik persentase potensi ekonomi pangan lokal (55%–90%), dan ajakan Dari Sawah Untuk Bangsa (S-A-W-A-H).',
                'harga'              => 54000,
                'format_file'        => 'JPEG HD, PDF & PNG (300 DPI)',
                'ukuran'             => 'A2 (420 x 594 mm)',
                'stok_lisensi'       => 50,
                'gambar'             => 'images/produk/publik5.jpeg',
            ],
        ];

        foreach ($daftarPoster as $data) {
            Poster::create($data);
        }
    }
}
