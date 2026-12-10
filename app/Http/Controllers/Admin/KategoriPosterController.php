<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriPoster;
use Illuminate\Http\Request;

class KategoriPosterController extends Controller
{
    public function index()
    {
        $kategori = KategoriPoster::withCount('poster')
            ->orderBy('id')
            ->get();

        return view('admin.kategori.index', compact('kategori'));
    }

    public function create()
    {
        $kategori = new KategoriPoster();

        return view('admin.kategori.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['slug'] = $this->buatSlugUnik($data['nama_kategori']);

        KategoriPoster::create($data);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Jenis poster "' . $data['nama_kategori'] . '" berhasil ditambahkan.');
    }

    public function edit(KategoriPoster $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, KategoriPoster $kategori)
    {
        $data = $this->validasi($request);
        $data['slug'] = $this->buatSlugUnik($data['nama_kategori'], $kategori->id);

        $kategori->update($data);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Jenis poster berhasil diperbarui.');
    }

    public function destroy(KategoriPoster $kategori)
    {
        $nama = $kategori->nama_kategori;
        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Jenis poster "' . $nama . '" beserta posternya berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'deskripsi'     => 'nullable|string|max:500',
            'ikon'          => 'nullable|string|max:60',
        ], [
            'required' => ':attribute wajib diisi.',
            'max'      => ':attribute terlalu panjang.',
        ], [
            'nama_kategori' => 'Nama jenis poster',
            'deskripsi'     => 'Deskripsi',
            'ikon'          => 'Ikon Bootstrap',
        ]);
    }

    private function buatSlugUnik(string $nama, ?int $abaikanId = null): string
    {
        $base = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $nama), '-'));
        if ($base === '') {
            $base = 'kategori';
        }

        $slug = $base;
        $i    = 1;

        while (true) {
            $cek = KategoriPoster::where('slug', $slug);
            if ($abaikanId) {
                $cek->where('id', '!=', $abaikanId);
            }

            if (! $cek->first()) {
                break;
            }

            $slug = $base . '-' . $i;
            $i++;
        }

        return $slug;
    }
}
