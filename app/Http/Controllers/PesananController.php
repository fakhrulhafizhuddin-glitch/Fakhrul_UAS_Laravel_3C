<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Keranjang;
use App\Models\NotifikasiAdmin;
use App\Models\Pesanan;
use App\Models\Poster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::with(['detail.poster.kategori'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('user.pesanan', compact('pesanan'));
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'metode_pembayaran' => 'required|in:QRIS Instan,Transfer Bank (VA),E-Wallet (GoPay / OVO / DANA)',
        ], [
            'required' => 'Silakan pilih metode pembayaran terlebih dahulu.',
            'in'       => 'Metode pembayaran tidak valid.',
        ]);

        $items = Keranjang::with('poster')
            ->where('user_id', Auth::id())
            ->get();

        if ($items->count() === 0) {
            return redirect()->route('user.keranjang.index')
                ->with('error', 'Keranjang Anda masih kosong.');
        }

        $totalHarga = 0;
        $jumlahItem = 0;

        foreach ($items as $item) {
            if (! $item->poster || $item->poster->stok_lisensi < $item->jumlah) {
                $namaPoster = $item->poster ? $item->poster->judul : 'Poster';

                return redirect()->route('user.keranjang.index')
                    ->with('error', 'Kuota lisensi untuk "' . $namaPoster . '" tidak mencukupi.');
            }

            $totalHarga += $item->poster->harga * $item->jumlah;
            $jumlahItem += $item->jumlah;
        }

        // 1. Simpan data pesanan utama
        $kodePesanan = 'FS-' . date('Ymd') . '-' . rand(10000, 99999);
        $pesanan = Pesanan::create([
            'kode_pesanan'      => $kodePesanan,
            'user_id'           => Auth::id(),
            'total_harga'       => $totalHarga,
            'metode_pembayaran' => $data['metode_pembayaran'],
            'status'            => 'lunas',
        ]);

        // 2. Simpan detail tiap poster dan kurangi stok lisensi
        foreach ($items as $item) {
            DetailPesanan::create([
                'pesanan_id'   => $pesanan->id,
                'poster_id'    => $item->poster_id,
                'jumlah'       => $item->jumlah,
                'harga_satuan' => $item->poster->harga,
                'subtotal'     => $item->poster->harga * $item->jumlah,
            ]);

            $item->poster->update([
                'stok_lisensi' => $item->poster->stok_lisensi - $item->jumlah,
            ]);
        }

        // 3. Kosongkan keranjang pembeli
        Keranjang::where('user_id', Auth::id())->delete();

        // 4. Simpan notifikasi pesanan baru untuk Admin
        NotifikasiAdmin::create([
            'tipe'       => 'pesanan_baru',
            'user_id'    => Auth::id(),
            'pesanan_id' => $pesanan->id,
            'judul'      => 'Pembayaran Baru Masuk',
            'pesan'      => Auth::user()->name . ' menyelesaikan pembayaran pesanan ' . $pesanan->kode_pesanan . ' sebesar ' . $pesanan->total_format . ' via ' . $pesanan->metode_pembayaran . '.',
        ]);

        // 5. Redirect ke halaman pesanan dengan flash message pembayaran berhasil
        return redirect()->route('user.pesanan.index')
            ->with('pembayaran_berhasil', [
                'kode_pesanan'      => $pesanan->kode_pesanan,
                'total_format'      => $pesanan->total_format,
                'metode_pembayaran' => $pesanan->metode_pembayaran,
                'jumlah_item'       => $jumlahItem,
            ]);
    }

    public function batal(Pesanan $pesanan)
    {
        if ($pesanan->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak membatalkan pesanan milik pengguna lain.');
        }

        if ($pesanan->status === 'dibatalkan') {
            return redirect()->route('user.pesanan.index')
                ->with('error', 'Pesanan ' . $pesanan->kode_pesanan . ' sudah dibatalkan sebelumnya.');
        }

        // 1. Ubah status pesanan menjadi dibatalkan
        $pesanan->update(['status' => 'dibatalkan']);

        // 2. Kembalikan kuota lisensi untuk setiap poster di pesanan
        $detailList  = DetailPesanan::with('poster')->where('pesanan_id', $pesanan->id)->get();
        $daftarJudul = [];

        foreach ($detailList as $item) {
            if ($item->poster) {
                $item->poster->update([
                    'stok_lisensi' => $item->poster->stok_lisensi + $item->jumlah,
                ]);
                $daftarJudul[] = $item->poster->judul . ' (x' . $item->jumlah . ')';
            }
        }

        // 3. Kirim notifikasi pembatalan ke Admin
        NotifikasiAdmin::create([
            'tipe'       => 'pembatalan',
            'user_id'    => Auth::id(),
            'pesanan_id' => $pesanan->id,
            'judul'      => 'Pesanan Dibatalkan Pembeli',
            'pesan'      => Auth::user()->name . ' (' . Auth::user()->email . ') membatalkan pesanan ' . $pesanan->kode_pesanan . ' senilai ' . $pesanan->total_format . ' [' . implode(', ', $daftarJudul) . ']. Kuota lisensi telah dikembalikan.',
        ]);

        return redirect()->route('user.pesanan.index')
            ->with('success', 'Pesanan ' . $pesanan->kode_pesanan . ' berhasil dibatalkan dan notifikasi telah dikirim ke Admin.');
    }

    public function unduh(Pesanan $pesanan, Poster $poster)
    {
        if ($pesanan->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk mengunduh pesanan ini.');
        }

        if ($pesanan->status === 'dibatalkan') {
            abort(403, 'Pesanan yang telah dibatalkan tidak dapat diunduh.');
        }

        $detail = DetailPesanan::where('pesanan_id', $pesanan->id)
            ->where('poster_id', $poster->id)
            ->first();

        if (! $detail) {
            abort(404, 'Poster tidak ditemukan dalam pesanan ini.');
        }

        if (! $poster->gambar) {
            $path = public_path('images/produk/ilustrasi1.jpeg');
        } elseif (str_starts_with($poster->gambar, 'images/')) {
            $path = public_path($poster->gambar);
        } elseif (str_starts_with($poster->gambar, 'posters/')) {
            $path = public_path('assetsUser/img/' . $poster->gambar);
        } else {
            $path = storage_path('app/public/' . $poster->gambar);
        }

        if (! file_exists($path)) {
            $path = public_path('images/produk/ilustrasi1.jpeg');
        }

        $ext      = pathinfo($path, PATHINFO_EXTENSION) ?: 'jpeg';
        $namaSlug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $poster->judul), '-'));
        $namaFile = $namaSlug . '-fakhrul-studio.' . $ext;

        return response()->download($path, $namaFile);
    }
}
