@extends('layout.admin')

@section('title', 'Jenis Poster')
@section('subtitle', 'Kelola kategori poster digital (Ilustrasi, Infografis, Publik, Ilmiah)')

@section('header_actions')
    <a href="{{ route('admin.kategori.create') }}" class="btn-lynk">
        <i class="bi bi-plus-lg"></i> Tambah Jenis Poster
    </a>
@endsection

@section('content')
    <div class="card-lynk overflow-hidden">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Jenis Poster</th>
                        <th>Slug</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Poster</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategori as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge rounded-3 p-2" style="background: #ecfdf5; color: #059669;">
                                        <i class="bi {{ $item->ikon ?: 'bi-tag' }}"></i>
                                    </span>
                                    <span class="fw-bold">{{ $item->nama_kategori }}</span>
                                </div>
                            </td>
                            <td><code>{{ $item->slug }}</code></td>
                            <td class="text-muted small" style="max-width: 320px;">{{ strlen($item->deskripsi ?? '') > 80 ? substr($item->deskripsi, 0, 80) . '...' : ($item->deskripsi ?: '-') }}</td>
                            <td><span class="badge-soft-success">{{ $item->poster_count }} poster</span></td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('admin.kategori.edit', $item) }}" class="btn btn-sm btn-outline-warning rounded-pill px-3">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.kategori.destroy', $item) }}" method="POST"
                                          onsubmit="return confirm('Jenis poster ini memiliki {{ $item->poster_count }} poster. Semua posternya ikut terhapus. Lanjutkan?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada jenis poster.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
