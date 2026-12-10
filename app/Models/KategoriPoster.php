<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriPoster extends Model
{
    protected $table = 'kategori_poster';

    protected $fillable = [
        'nama_kategori',
        'slug',
        'deskripsi',
        'ikon',
    ];

    public function poster()
    {
        return $this->hasMany(Poster::class, 'kategori_poster_id');
    }
}
