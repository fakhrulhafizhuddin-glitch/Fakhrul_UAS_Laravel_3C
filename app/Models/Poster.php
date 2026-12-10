<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Poster extends Model
{
    use HasFactory;

    protected $table = 'poster';

    protected $fillable = [
        'kategori_poster_id',
        'judul',
        'desainer',
        'deskripsi',
        'harga',
        'format_file',
        'ukuran',
        'stok_lisensi',
        'gambar',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriPoster::class, 'kategori_poster_id');
    }

    public function keranjang()
    {
        return $this->hasMany(Keranjang::class, 'poster_id');
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'poster_id');
    }

    /**
     * Accessor URL gambar poster: dipanggil sebagai $poster->gambar_url
     */
    public function getGambarUrlAttribute(): string
    {
        if (! $this->gambar) {
            return asset('images/produk/ilustrasi1.jpeg');
        }

        if (str_starts_with($this->gambar, 'images/')) {
            return asset($this->gambar);
        }

        if (str_starts_with($this->gambar, 'posters/')) {
            return asset('assetsUser/img/' . $this->gambar);
        }

        return asset('storage/' . $this->gambar);
    }

    /**
     * Accessor format harga Rupiah: dipanggil sebagai $poster->harga_format
     */
    public function getHargaFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    /**
     * Accessor estimasi USD: dipanggil sebagai $poster->harga_usd
     */
    public function getHargaUsdAttribute(): string
    {
        return '$' . number_format($this->harga / 15600, 2);
    }

    /**
     * Accessor kode SKU poster: dipanggil sebagai $poster->sku
     */
    public function getSkuAttribute(): string
    {
        $slug = $this->kategori ? $this->kategori->slug : '';

        if ($slug === 'ilustrasi') {
            $prefix = 'ILL';
        } elseif ($slug === 'infografis') {
            $prefix = 'INF';
        } elseif ($slug === 'publik') {
            $prefix = 'PUB';
        } elseif ($slug === 'ilmiah') {
            $prefix = 'SCI';
        } else {
            $prefix = 'PST';
        }

        return sprintf('FS-%s-%04d', $prefix, $this->id ?? 0);
    }

    /**
     * Accessor warna badge kategori: dipanggil sebagai $poster->warna_kategori
     */
    public function getWarnaKategoriAttribute(): string
    {
        $slug = $this->kategori ? $this->kategori->slug : '';

        if ($slug === 'infografis') {
            return '#315cac';
        } elseif ($slug === 'publik') {
            return '#0e7490';
        } elseif ($slug === 'ilmiah') {
            return '#4338ca';
        }

        return '#1656b6';
    }
}
