@extends('layout.admin')

@section('title', 'Notifikasi & Keranjang Pembeli')
@section('subtitle', 'Pantau poster yang dimasukkan ke keranjang, pesanan masuk, dan notifikasi pembatalan secara real-time')

@section('header_actions')
    @if ($ringkasan['belum_dibaca'] > 0)
        <form action="{{ route('admin.notifikasi.baca-semua') }}" method="POST">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn-pv-primary">
                <span class="material-symbols-outlined" style="font-size: 18px;">done_all</span>
                Tandai Semua Dibaca ({{ $ringkasan['belum_dibaca'] }})
            </button>
        </form>
    @endif
@endsection

@section('content')
    <!-- Ringkasan Statistik Notifikasi -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label">Belum Dibaca</div>
                    <h3 class="stat-value">{{ $ringkasan['belum_dibaca'] }}</h3>
                </div>
                <span class="stat-icon" style="background: #fee2e2; color: #b91c1c;">
                    <span class="material-symbols-outlined">notifications_active</span>
                </span>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label">Masuk Keranjang</div>
                    <h3 class="stat-value">{{ $ringkasan['total_keranjang'] }}</h3>
                </div>
                <span class="stat-icon" style="background: #e0f2fe; color: #0369a1;">
                    <span class="material-symbols-outlined">add_shopping_cart</span>
                </span>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label">Pembatalan Pesanan</div>
                    <h3 class="stat-value">{{ $ringkasan['total_pembatalan'] }}</h3>
                </div>
                <span class="stat-icon" style="background: #fef2f2; color: #dc2626;">
                    <span class="material-symbols-outlined">cancel</span>
                </span>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label">Keranjang Aktif Kini</div>
                    <h3 class="stat-value">{{ $totalKeranjangAktif }}</h3>
                </div>
                <span class="stat-icon">
                    <span class="material-symbols-outlined">shopping_bag</span>
                </span>
            </div>
        </div>
    </div>

    <!-- Bagian 1: Log Notifikasi Pembeli -->
    <div class="pv-card overflow-hidden mb-4">
        <div class="p-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="h5 fw-bold mb-0">Log Notifikasi Aktivitas Pembeli</h2>
                <p class="text-muted small mb-0">Setiap aksi tambah keranjang, pembayaran, dan pembatalan pesanan tercatat otomatis</p>
            </div>

            <div class="d-flex flex-wrap gap-1.5">
                <a href="{{ route('admin.notifikasi.index') }}"
                   class="btn btn-sm rounded-pill px-3 {{ ! $tipeAktif ? 'btn-primary' : 'btn-light border' }}">Semua</a>
                <a href="{{ route('admin.notifikasi.index', ['tipe' => 'keranjang']) }}"
                   class="btn btn-sm rounded-pill px-3 {{ $tipeAktif === 'keranjang' ? 'btn-primary' : 'btn-light border' }}">Masuk Keranjang</a>
                <a href="{{ route('admin.notifikasi.index', ['tipe' => 'pembatalan']) }}"
                   class="btn btn-sm rounded-pill px-3 {{ $tipeAktif === 'pembatalan' ? 'btn-danger' : 'btn-light border' }}">Pembatalan</a>
                <a href="{{ route('admin.notifikasi.index', ['tipe' => 'pesanan_baru']) }}"
                   class="btn btn-sm rounded-pill px-3 {{ $tipeAktif === 'pesanan_baru' ? 'btn-success' : 'btn-light border' }}">Pesanan Baru</a>
            </div>
        </div>

        <div class="divide-y">
            @forelse ($notifikasi as $item)
                <div class="p-3 px-4 border-bottom d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3"
                     style="background: {{ $item->dibaca ? '#ffffff' : '#f4f7ff' }};">
                    <div class="d-flex align-items-start gap-3">
                        <span class="rounded-3 d-inline-flex align-items-center justify-content-center shrink-0"
                              style="width: 42px; height: 42px; background: {{ $item->warna_bg }}; color: {{ $item->warna_teks }};">
                            <span class="material-symbols-outlined">{{ $item->ikon_tipe }}</span>
                        </span>
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <span class="fw-bold">{{ $item->judul }}</span>
                                <span class="badge rounded-pill" style="background: {{ $item->warna_bg }}; color: {{ $item->warna_teks }}; font-size: 11px;">
                                    {{ $item->label_tipe }}
                                </span>
                                @if (! $item->dibaca)
                                    <span class="badge rounded-pill bg-primary" style="font-size: 10px;">Belum Dibaca</span>
                                @endif
                            </div>
                            <p class="mb-1 small text-dark">{{ $item->pesan }}</p>
                            <div class="text-muted" style="font-size: 11.5px;">
                                {{ $item->created_at->format('d M Y, H:i') }} WIB
                            </div>
                        </div>
                    </div>

                    @if (! $item->dibaca)
                        <form action="{{ route('admin.notifikasi.baca', $item) }}" method="POST" class="shrink-0">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-pv-secondary py-1.5 px-3" style="font-size: 12px;">
                                <span class="material-symbols-outlined" style="font-size: 16px;">done</span> Tandai Dibaca
                            </button>
                        </form>
                    @else
                        <span class="small text-muted shrink-0"><i class="bi bi-check2-all me-1"></i>Dibaca</span>
                    @endif
                </div>
            @empty
                <div class="p-5 text-center text-muted">
                    <span class="material-symbols-outlined fs-1 d-block mb-2 opacity-50">notifications_off</span>
                    Belum ada notifikasi pada filter ini.
                </div>
            @endforelse
        </div>

        @if ($notifikasi->hasPages())
            <div class="p-3 border-top d-flex justify-content-center">
                {{ $notifikasi->links() }}
            </div>
        @endif
    </div>

    <!-- Bagian 2: Monitoring Keranjang Pembeli yang Sedang Aktif -->
    <div class="pv-card overflow-hidden">
        <div class="p-4 border-bottom">
            <h2 class="h5 fw-bold mb-0">Keranjang Pembeli Aktif Saat Ini</h2>
            <p class="text-muted small mb-0">Daftar poster yang sedang disimpan pembeli di keranjang dan belum di-checkout</p>
        </div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pembeli</th>
                        <th>Poster di Keranjang</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Waktu Dimasukkan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($keranjangAktif as $k)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-bold">{{ $k->user->name }}</div>
                                <div class="text-muted small">{{ $k->user->email }}</div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $k->poster->gambar_url }}" alt="{{ $k->poster->judul }}" class="poster-thumb-sm" style="width: 38px; height: 50px;">
                                    <span class="fw-semibold">{{ $k->poster->judul }}</span>
                                </div>
                            </td>
                            <td><span class="badge-soft-primary">{{ $k->poster->kategori->nama_kategori }}</span></td>
                            <td class="fw-bold">{{ $k->jumlah }} lisensi</td>
                            <td class="fw-bold" style="color: var(--pv-primary);">Rp {{ number_format($k->subtotal, 0, ',', '.') }}</td>
                            <td class="small text-muted">{{ $k->updated_at->format('d M Y, H:i') }} WIB</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Saat ini belum ada poster yang tersimpan di keranjang pembeli.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
