<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriPoster;
use App\Models\Keranjang;
use App\Models\NotifikasiAdmin;
use App\Models\Pesanan;
use App\Models\Poster;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPoster        = Poster::count();
        $posterTersedia     = Poster::where('stok_lisensi', '>', 0)->count();
        $posterHabis        = Poster::where('stok_lisensi', 0)->count();
        $totalKategori      = KategoriPoster::count();
        $totalPengguna      = User::where('role', 'user')->count();
        $totalPesanan       = Pesanan::where('status', 'lunas')->count();
        $totalDibatalkan    = Pesanan::where('status', 'dibatalkan')->count();
        $totalPendapatan    = Pesanan::where('status', 'lunas')->sum('total_harga');
        $ringkasanKategori  = KategoriPoster::withCount('poster')->orderBy('id')->get();
        $posterTerbaru      = Poster::with('kategori')->latest()->take(6)->get();
        $pesananTerbaru     = Pesanan::with(['user', 'detail.poster'])->latest()->take(5)->get();
        $notifikasiTerbaru  = NotifikasiAdmin::with(['user', 'poster', 'pesanan'])->latest()->take(5)->get();
        $keranjangAktif     = Keranjang::with(['user', 'poster.kategori'])->latest()->take(5)->get();
        $totalKeranjangItem = Keranjang::sum('jumlah');
        $warnaKategori      = ['#1656b6', '#315cac', '#3a6fd0', '#555a62'];

        return view('admin.dashboard', compact(
            'totalPoster',
            'posterTersedia',
            'posterHabis',
            'totalKategori',
            'totalPengguna',
            'totalPesanan',
            'totalDibatalkan',
            'totalPendapatan',
            'ringkasanKategori',
            'posterTerbaru',
            'pesananTerbaru',
            'notifikasiTerbaru',
            'keranjangAktif',
            'totalKeranjangItem',
            'warnaKategori'
        ));
    }
}
