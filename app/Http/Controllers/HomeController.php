<?php

namespace App\Http\Controllers;

use App\Models\KategoriPoster;
use App\Models\Keranjang;
use App\Models\Poster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function pilihPeran()
    {
        $totalPoster    = Poster::count();
        $totalKategori  = KategoriPoster::count();
        $previewPosters = Poster::with('kategori')->orderBy('id')->take(4)->get();

        return view('portal', compact('totalPoster', 'totalKategori', 'previewPosters'));
    }

    public function beranda(Request $request)
    {
        $kategoriList  = KategoriPoster::withCount('poster')->orderBy('id')->get();
        $kategoriAktif = $request->input('kategori');
        $urutan        = $request->input('urut', 'terbaru');
        $hargaRange    = $request->input('harga', 'all');

        $query = Poster::with('kategori');

        // Filter berdasarkan kategori (slug)
        if ($kategoriAktif) {
            $kategoriDipilih = KategoriPoster::where('slug', $kategoriAktif)->first();
            if ($kategoriDipilih) {
                $query->where('kategori_poster_id', $kategoriDipilih->id);
            } else {
                $query->where('kategori_poster_id', 0);
            }
        }

        // Pencarian berdasarkan judul, desainer, atau deskripsi (Pertemuan 12)
        $query->when($request->q, function ($q, $cari) {
            $q->where(function ($sub) use ($cari) {
                $sub->where('judul', 'like', "%{$cari}%")
                    ->orWhere('desainer', 'like', "%{$cari}%")
                    ->orWhere('deskripsi', 'like', "%{$cari}%");
            });
        });

        // Filter rentang harga
        if ($hargaRange === 'under50') {
            $query->where('harga', '<', 50000);
        } elseif ($hargaRange === '50to70') {
            $query->where('harga', '>=', 50000)->where('harga', '<=', 70000);
        } elseif ($hargaRange === 'over70') {
            $query->where('harga', '>', 70000);
        }

        // Pengurutan data
        if ($urutan === 'termurah') {
            $query->orderBy('harga', 'asc');
        } elseif ($urutan === 'termahal') {
            $query->orderBy('harga', 'desc');
        } else {
            $query->orderBy('id', 'asc');
        }

        $poster      = $query->get();
        $totalPoster = Poster::count();

        // 2 poster unggulan untuk tampilan hero
        $heroFront = Poster::with('kategori')->where('gambar', 'images/produk/ilustrasi1.jpeg')->first();
        if (! $heroFront) {
            $heroFront = $poster->first();
        }

        $heroBack = Poster::with('kategori')->where('gambar', 'images/produk/infografis3.jpeg')->first();
        if (! $heroBack) {
            $heroBack = $poster->get(1);
        }

        return view('user.home', compact(
            'kategoriList',
            'kategoriAktif',
            'urutan',
            'hargaRange',
            'poster',
            'totalPoster',
            'heroFront',
            'heroBack'
        ));
    }

    public function katalog(Request $request)
    {
        $kategoriList  = KategoriPoster::withCount('poster')->orderBy('id')->get();
        $kategoriAktif = $request->input('kategori');
        $urutan        = $request->input('urut', 'terbaru');
        $hargaRange    = $request->input('harga', 'all');

        $query = Poster::with('kategori');

        // Filter berdasarkan kategori (slug)
        if ($kategoriAktif) {
            $kategoriDipilih = KategoriPoster::where('slug', $kategoriAktif)->first();
            if ($kategoriDipilih) {
                $query->where('kategori_poster_id', $kategoriDipilih->id);
            } else {
                $query->where('kategori_poster_id', 0);
            }
        }

        // Pencarian sederhana (Pertemuan 12)
        $query->when($request->q, function ($q, $cari) {
            $q->where(function ($sub) use ($cari) {
                $sub->where('judul', 'like', "%{$cari}%")
                    ->orWhere('desainer', 'like', "%{$cari}%")
                    ->orWhere('deskripsi', 'like', "%{$cari}%");
            });
        });

        // Filter rentang harga
        if ($hargaRange === 'under50') {
            $query->where('harga', '<', 50000);
        } elseif ($hargaRange === '50to70') {
            $query->where('harga', '>=', 50000)->where('harga', '<=', 70000);
        } elseif ($hargaRange === 'over70') {
            $query->where('harga', '>', 70000);
        }

        // Pengurutan data
        if ($urutan === 'termurah') {
            $query->orderBy('harga', 'asc');
        } elseif ($urutan === 'termahal') {
            $query->orderBy('harga', 'desc');
        } else {
            $query->latest();
        }

        $poster = $query->paginate(12)->withQueryString();

        return view('user.katalog', compact('kategoriList', 'kategoriAktif', 'urutan', 'hargaRange', 'poster'));
    }

    public function detailPoster(Poster $poster)
    {
        $posterTerkait = Poster::with('kategori')
            ->where('kategori_poster_id', $poster->kategori_poster_id)
            ->where('id', '!=', $poster->id)
            ->latest()
            ->take(4)
            ->get();

        $cartItems = [];
        $cartTotal = 0;

        if (Auth::check() && Auth::user()->isPembeli()) {
            $cartItems = Keranjang::with('poster.kategori')
                ->where('user_id', Auth::id())
                ->latest()
                ->get();

            foreach ($cartItems as $item) {
                $cartTotal += $item->subtotal;
            }
        }

        return view('user.poster-detail', compact('poster', 'posterTerkait', 'cartItems', 'cartTotal'));
    }
}
