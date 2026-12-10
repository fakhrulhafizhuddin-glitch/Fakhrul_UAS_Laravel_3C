<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\NotifikasiAdmin;
use App\Models\Poster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KeranjangController extends Controller
{
    public function index()
    {
        $items = Keranjang::with('poster.kategori')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $totalHarga = 0;
        foreach ($items as $item) {
            $totalHarga += $item->subtotal;
        }

        return view('user.keranjang', compact('items', 'totalHarga'));
    }

    public function store(Request $request, Poster $poster)
    {
        if ($poster->stok_lisensi <= 0) {
            return back()->with('error', 'Maaf, kuota lisensi poster "' . $poster->judul . '" sedang habis.');
        }

        $item = Keranjang::where('user_id', Auth::id())
            ->where('poster_id', $poster->id)
            ->first();

        if ($item) {
            $jumlahBaru = $item->jumlah + 1;
            if ($jumlahBaru > $poster->stok_lisensi) {
                $jumlahBaru = $poster->stok_lisensi;
            }
            $item->update(['jumlah' => $jumlahBaru]);
        } else {
            $jumlahBaru = 1;
            Keranjang::create([
                'user_id'   => Auth::id(),
                'poster_id' => $poster->id,
                'jumlah'    => 1,
            ]);
        }

        // Kirim notifikasi ke Admin saat pembeli memasukkan poster ke keranjang
        NotifikasiAdmin::create([
            'tipe'      => 'keranjang',
            'user_id'   => Auth::id(),
            'poster_id' => $poster->id,
            'judul'     => 'Poster Ditambahkan ke Keranjang',
            'pesan'     => Auth::user()->name . ' (' . Auth::user()->email . ') memasukkan poster "' . $poster->judul . '" ke keranjang (total ' . $jumlahBaru . ' lisensi, ' . $poster->harga_format . ').',
        ]);

        if ($request->input('beli_sekarang') == '1') {
            return redirect()->route('user.keranjang.index')
                ->with('success', 'Poster siap di-checkout! Pilih metode pembayaran di bawah.');
        }

        return back()->with('success', '"' . $poster->judul . '" ditambahkan ke keranjang Anda.');
    }

    public function update(Request $request, Keranjang $keranjang)
    {
        if ($keranjang->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengubah keranjang pengguna lain.');
        }

        $maks = $keranjang->poster->stok_lisensi > 0 ? $keranjang->poster->stok_lisensi : 1;

        $data = $request->validate([
            'jumlah' => 'required|integer|min:1|max:' . $maks,
        ], [
            'min' => 'Jumlah minimal 1 lisensi.',
            'max' => 'Jumlah melebihi kuota lisensi tersedia (' . $maks . ').',
        ]);

        $keranjang->update($data);

        return redirect()->route('user.keranjang.index')
            ->with('success', 'Jumlah lisensi berhasil diperbarui.');
    }

    public function destroy(Keranjang $keranjang)
    {
        if ($keranjang->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak menghapus item ini.');
        }

        $keranjang->delete();

        return redirect()->route('user.keranjang.index')
            ->with('success', 'Item berhasil dihapus dari keranjang.');
    }
}
