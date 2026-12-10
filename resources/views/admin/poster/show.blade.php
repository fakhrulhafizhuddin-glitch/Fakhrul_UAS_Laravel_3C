@extends('layout.admin')

@section('title', 'Detail Poster Digital')
@section('subtitle', 'Informasi lengkap produk poster digital')

@section('content')
    <div class="card-lynk p-4">
        <div class="row g-4 align-items-start">
            <div class="col-md-4 text-center">
                <img src="{{ $poster->gambar_url }}" alt="{{ $poster->judul }}"
                     class="img-fluid rounded-4 border shadow-sm" style="max-height: 400px;">
            </div>
            <div class="col-md-8">
                <span class="badge-soft-primary mb-2 d-inline-block">{{ $poster->kategori->nama_kategori }}</span>
                <h3 class="fw-bold mb-1">{{ $poster->judul }}</h3>
                <p class="text-muted mb-3">Oleh <strong>{{ $poster->desainer }}</strong></p>

                <div class="fs-3 fw-bold text-success mb-3">{{ $poster->harga_format }}</div>

                <table class="table table-borderless border-top border-bottom">
                    <tr>
                        <th style="width: 170px;" class="text-muted fw-semibold">Format File</th>
                        <td>{{ $poster->format_file }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-semibold">Ukuran Cetak</th>
                        <td>{{ $poster->ukuran }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-semibold">Kuota Lisensi</th>
                        <td>{{ $poster->stok_lisensi }} lisensi</td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-semibold">Status</th>
                        <td>
                            @if ($poster->stok_lisensi > 0)
                                <span class="badge-soft-success">Tersedia</span>
                            @else
                                <span class="badge-soft-danger">Habis</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-semibold">Ditambahkan</th>
                        <td>{{ $poster->created_at->format('d M Y, H:i') }} WIB</td>
                    </tr>
                </table>

                <div class="mb-4">
                    <div class="fw-semibold text-muted small mb-1">DESKRIPSI</div>
                    <p class="mb-0" style="line-height: 1.7;">{{ $poster->deskripsi }}</p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.poster.edit', $poster) }}" class="btn btn-warning rounded-pill px-4 fw-bold">
                        <i class="bi bi-pencil"></i> Edit Poster
                    </a>
                    <a href="{{ route('user.poster.show', $poster) }}" class="btn-lynk-outline" target="_blank">
                        <i class="bi bi-box-arrow-up-right"></i> Lihat di Toko
                    </a>
                    <a href="{{ route('admin.poster.index') }}" class="btn-lynk-outline">Kembali</a>
                </div>
            </div>
        </div>
    </div>
@endsection
