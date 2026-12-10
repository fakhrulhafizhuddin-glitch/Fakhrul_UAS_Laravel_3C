@extends('layout.admin')

@section('title', 'Data Poster Digital')
@section('subtitle', 'Kelola seluruh produk poster digital pada 4 kategori utama')

@section('header_actions')
    <a href="{{ route('admin.poster.create') }}" class="btn-lynk">
        <i class="bi bi-plus-lg"></i> Tambah Poster
    </a>
@endsection

@section('content')
    <div class="card-lynk p-3 mb-3">
        <form action="{{ route('admin.poster.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control border-start-0"
                           placeholder="Cari judul poster atau nama desainer...">
                </div>
            </div>
            <div class="col-md-4">
                <select name="kategori_id" class="form-select">
                    <option value="">Semua Jenis Poster</option>
                    @foreach ($kategoriList as $kat)
                        <option value="{{ $kat->id }}" @selected(request('kategori_id') == $kat->id)>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn-lynk flex-grow-1 justify-content-center">
                    <i class="bi bi-funnel"></i> Filter
                </button>
                @if (request('q') || request('kategori_id'))
                    <a href="{{ route('admin.poster.index') }}" class="btn-lynk-outline">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-lynk overflow-hidden">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Poster</th>
                        <th>Jenis</th>
                        <th>Harga</th>
                        <th>Kuota</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($poster as $item)
                        <tr>
                            <td>{{ $poster->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" class="poster-thumb-sm">
                                    <div>
                                        <div class="fw-bold">{{ $item->judul }}</div>
                                        <div class="text-muted small">{{ $item->desainer }} &bull; {{ $item->ukuran }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge-soft-primary">{{ $item->kategori->nama_kategori }}</span>
                            </td>
                            <td class="fw-bold" style="color: var(--pv-primary);">{{ $item->harga_format }}</td>
                            <td>{{ $item->stok_lisensi }}</td>
                            <td>
                                @if ($item->stok_lisensi > 0)
                                    <span class="badge-soft-success">Tersedia</span>
                                @else
                                    <span class="badge-soft-danger">Habis</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('admin.poster.show', $item) }}" class="btn btn-sm btn-outline-primary rounded-2 px-2.5" title="Detail">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    <a href="{{ route('admin.poster.edit', $item) }}" class="btn btn-sm btn-outline-warning rounded-2 px-2.5" title="Edit">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.poster.destroy', $item) }}" method="POST"
                                          onsubmit="return confirm('Hapus poster {{ addslashes($item->judul) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-2 px-2.5" title="Hapus">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-image fs-2 d-block mb-2 opacity-50"></i>
                                Belum ada data poster yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($poster->hasPages())
            <div class="p-3 border-top d-flex justify-content-center">
                {{ $poster->links() }}
            </div>
        @endif
    </div>
@endsection
