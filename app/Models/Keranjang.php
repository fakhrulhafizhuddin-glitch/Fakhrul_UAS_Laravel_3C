<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keranjang extends Model
{
    protected $table = 'keranjang';

    protected $fillable = [
        'user_id',
        'poster_id',
        'jumlah',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function poster()
    {
        return $this->belongsTo(Poster::class, 'poster_id');
    }

    public function getSubtotalAttribute(): int
    {
        return ($this->poster->harga ?? 0) * $this->jumlah;
    }
}
