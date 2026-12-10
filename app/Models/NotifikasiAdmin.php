<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotifikasiAdmin extends Model
{
    protected $table = 'notifikasi_admin';

    protected $fillable = [
        'tipe',
        'user_id',
        'poster_id',
        'pesanan_id',
        'judul',
        'pesan',
        'dibaca',
    ];

    protected function casts(): array
    {
        return [
            'dibaca' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function poster()
    {
        return $this->belongsTo(Poster::class, 'poster_id');
    }

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }

    /**
     * Accessor label tipe notifikasi: dipanggil sebagai $notif->label_tipe
     */
    public function getLabelTipeAttribute(): string
    {
        if ($this->tipe === 'pembatalan') {
            return 'Pembatalan';
        } elseif ($this->tipe === 'keranjang') {
            return 'Keranjang';
        }

        return 'Pesanan Baru';
    }

    /**
     * Accessor ikon Material Symbols: dipanggil sebagai $notif->ikon_tipe
     */
    public function getIkonTipeAttribute(): string
    {
        if ($this->tipe === 'pembatalan') {
            return 'cancel';
        } elseif ($this->tipe === 'keranjang') {
            return 'add_shopping_cart';
        }

        return 'check_circle';
    }

    /**
     * Accessor warna latar ikon: dipanggil sebagai $notif->warna_bg
     */
    public function getWarnaBgAttribute(): string
    {
        if ($this->tipe === 'pembatalan') {
            return '#fee2e2';
        } elseif ($this->tipe === 'keranjang') {
            return '#e0f2fe';
        }

        return '#dcfce7';
    }

    /**
     * Accessor warna teks ikon: dipanggil sebagai $notif->warna_teks
     */
    public function getWarnaTeksAttribute(): string
    {
        if ($this->tipe === 'pembatalan') {
            return '#b91c1c';
        } elseif ($this->tipe === 'keranjang') {
            return '#0369a1';
        }

        return '#15803d';
    }
}
