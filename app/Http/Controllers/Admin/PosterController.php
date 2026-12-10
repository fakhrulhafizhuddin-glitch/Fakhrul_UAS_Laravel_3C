<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriPoster;
use App\Models\Poster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PosterController extends Controller
{
    public function index(Request $request)
    {
        $kategoriList = KategoriPoster::orderBy('nama_kategori')->get();

        $poster = Poster::with('kategori')
            ->when($request->q, function ($query, $cari) {
                $query->where(function ($sub) use ($cari) {
                    $sub->where('judul', 'like', "%{$cari}%")
                        ->orWhere('desainer', 'like', "%{$cari}%");
                });
            })
            ->when($request->kategori_id, fn ($query, $katId) => $query->where('kategori_poster_id', $katId))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.poster.index', compact('poster', 'kategoriList'));
    }

    public function create()
    {
        $kategori = KategoriPoster::orderBy('nama_kategori')->get();
        $poster   = new Poster();

        return view('admin.poster.create', compact('kategori', 'poster'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('poster', 'public');
        } else {
            $kat = KategoriPoster::find($data['kategori_poster_id']);
            $defaultBySlug = [
                'ilustrasi'  => 'images/produk/ilustrasi1.jpeg',
                'infografis' => 'images/produk/infografis1.jpeg',
                'publik'     => 'images/produk/publik1.jpeg',
                'ilmiah'     => 'images/produk/infografis2.jpeg',
            ];
            if ($kat && isset($defaultBySlug[$kat->slug])) {
                $data['gambar'] = $defaultBySlug[$kat->slug];
            } else {
                $data['gambar'] = 'images/produk/ilustrasi1.jpeg';
            }
        }

        Poster::create($data);

        return redirect()->route('admin.poster.index')
            ->with('success', 'Poster digital berhasil ditambahkan.');
    }

    public function show(Poster $poster)
    {
        return view('admin.poster.show', compact('poster'));
    }

    public function edit(Poster $poster)
    {
        $kategori = KategoriPoster::orderBy('nama_kategori')->get();

        return view('admin.poster.edit', compact('poster', 'kategori'));
    }

    public function update(Request $request, Poster $poster)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($poster);
            $data['gambar'] = $request->file('gambar')->store('poster', 'public');
        }

        $poster->update($data);

        return redirect()->route('admin.poster.index')
            ->with('success', 'Data poster "' . $poster->judul . '" berhasil diperbarui.');
    }

    public function destroy(Poster $poster)
    {
        $judul = $poster->judul;
        $this->hapusGambar($poster);
        $poster->delete();

        return redirect()->route('admin.poster.index')
            ->with('success', 'Poster "' . $judul . '" berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'kategori_poster_id' => 'required|exists:kategori_poster,id',
            'judul'              => 'required|string|max:150',
            'desainer'           => 'required|string|max:100',
            'deskripsi'          => 'required|string',
            'harga'              => 'required|integer|min:1000',
            'format_file'        => 'required|string|max:100',
            'ukuran'             => 'required|string|max:60',
            'stok_lisensi'       => 'required|integer|min:0',
            'gambar'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'max'      => ':attribute melebihi batas yang diizinkan.',
            'min'      => ':attribute kurang dari batas minimal.',
            'exists'   => 'Jenis poster yang dipilih tidak valid.',
            'image'    => ':attribute harus berupa file gambar.',
            'mimes'    => ':attribute harus berformat JPG, PNG, atau WEBP.',
        ], [
            'kategori_poster_id' => 'Jenis poster',
            'judul'              => 'Judul poster',
            'desainer'           => 'Desainer',
            'deskripsi'          => 'Deskripsi',
            'harga'              => 'Harga',
            'format_file'        => 'Format file',
            'ukuran'             => 'Ukuran poster',
            'stok_lisensi'       => 'Kuota lisensi',
            'gambar'             => 'Preview poster',
        ]);

        // Kolom gambar diproses terpisah agar gambar lama tidak hilang saat edit tanpa upload baru
        unset($data['gambar']);

        return $data;
    }

    private function hapusGambar(Poster $poster): void
    {
        if (
            $poster->gambar
            && ! str_starts_with($poster->gambar, 'images/')
            && ! str_starts_with($poster->gambar, 'posters/')
        ) {
            Storage::disk('public')->delete($poster->gambar);
        }
    }
}
