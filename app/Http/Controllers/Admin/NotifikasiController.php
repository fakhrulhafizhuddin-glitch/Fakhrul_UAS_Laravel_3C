<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\NotifikasiAdmin;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function index(Request $request)
    {
        $tipeAktif = $request->input('tipe');

        $notifikasi = NotifikasiAdmin::with(['user', 'poster', 'pesanan'])
            ->when($tipeAktif, fn ($query, $tipe) => $query->where('tipe', $tipe))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $keranjangAktif = Keranjang::with(['user', 'poster.kategori'])
            ->latest()
            ->get();

        $totalKeranjangAktif = Keranjang::sum('jumlah');

        $ringkasan = [
            'belum_dibaca'     => NotifikasiAdmin::where('dibaca', false)->count(),
            'total_keranjang'  => NotifikasiAdmin::where('tipe', 'keranjang')->count(),
            'total_pembatalan' => NotifikasiAdmin::where('tipe', 'pembatalan')->count(),
            'total_pesanan'    => NotifikasiAdmin::where('tipe', 'pesanan_baru')->count(),
        ];

        return view('admin.notifikasi.index', compact(
            'notifikasi',
            'keranjangAktif',
            'totalKeranjangAktif',
            'tipeAktif',
            'ringkasan'
        ));
    }

    public function tandaiDibaca(NotifikasiAdmin $notifikasi)
    {
        $notifikasi->update(['dibaca' => true]);

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function tandaiSemuaDibaca()
    {
        NotifikasiAdmin::where('dibaca', false)->update(['dibaca' => true]);

        return back()->with('success', 'Semua notifikasi telah ditandai dibaca.');
    }
}
