@extends('layout.admin')

@section('title', 'Admin Overview')
@section('subtitle', 'Konsol manajemen katalog poster digital, analitik kategori, pesanan, dan pengguna')

@section('header_actions')
    <a href="{{ route('admin.poster.create') }}" class="btn-pv-primary">
        <span class="material-symbols-outlined" style="font-size: 18px;">add_box</span>
        Tambah Poster Baru
    </a>
@endsection

@section('content')
    <!-- Stitch Live Administrator Status Bar -->
    <div class="pv-card p-3 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill fw-bold text-uppercase"
                  style="background: var(--pv-surface-low); font-size: 11px; letter-spacing: 0.04em;">
                <span class="rounded-circle" style="width: 8px; height: 8px; background: var(--pv-primary);"></span>
                Administrator Role: Active
            </span>
            <span class="d-inline-flex align-items-center gap-1 px-3 py-1 rounded-pill fw-semibold"
                  style="background: var(--pv-surface-container); font-size: 12px; color: var(--pv-on-surface-variant);">
                <span class="material-symbols-outlined text-primary" style="font-size: 15px;">verified_user</span>
                Vault Master &bull; {{ Auth::user()->email }}
            </span>
        </div>
        <span class="badge-soft-primary">Fakhrul Studio &bull; Panel Penjual</span>
    </div>

    <!-- 4 Stitch Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Pendapatan</div>
                        <h3 class="stat-value" style="font-size: 1.35rem;">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                        <small class="text-muted">{{ $totalPesanan }} pesanan lunas</small>
                    </div>
                    <span class="stat-icon"><span class="material-symbols-outlined">payments</span></span>
                </div>
                <div class="mt-3 pt-2 d-flex align-items-center justify-content-between">
                    <span class="fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 11.5px; color: var(--pv-primary);">
                        <span class="material-symbols-outlined" style="font-size: 16px;">trending_up</span> Instant QRIS
                    </span>
                    <svg width="64" height="22" fill="none" viewBox="0 0 64 24" style="color: var(--pv-primary);">
                        <path d="M1 20L14 15L28 17L42 8L52 11L63 2" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Pesanan Digital</div>
                        <h3 class="stat-value">{{ $totalPesanan }}</h3>
                        <small class="text-muted">{{ $totalDibatalkan }} dibatalkan &bull; {{ $totalKeranjangItem }} di keranjang</small>
                    </div>
                    <span class="stat-icon"><span class="material-symbols-outlined">shopping_cart_checkout</span></span>
                </div>
                <div class="mt-3 pt-2 d-flex align-items-center justify-content-between">
                    <span class="fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 11.5px; color: var(--pv-primary);">
                        <span class="material-symbols-outlined" style="font-size: 16px;">cloud_done</span> 100% Digital
                    </span>
                    <svg width="64" height="22" fill="none" viewBox="0 0 64 24" style="color: var(--pv-primary);">
                        <path d="M1 18L15 14L27 15L40 7L50 9L63 3" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Poster Digital Aktif</div>
                        <h3 class="stat-value">{{ $totalPoster }}</h3>
                        <small class="text-muted">{{ $posterTersedia }} tersedia &bull; {{ $posterHabis }} habis</small>
                    </div>
                    <span class="stat-icon"><span class="material-symbols-outlined">view_in_ar</span></span>
                </div>
                <div class="mt-3 pt-2 d-flex flex-wrap gap-1">
                    @foreach ($ringkasanKategori as $kat)
                        <span class="px-2 py-0.5 rounded" style="background: var(--pv-surface-container); font-size: 11px; font-weight: 600;">
                            {{ $kat->poster_count }} {{ substr($kat->nama_kategori, 0, 5) }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Pembeli Terdaftar</div>
                        <h3 class="stat-value">{{ $totalPengguna }}</h3>
                        <small class="text-muted">{{ $totalKategori }} kategori aktif</small>
                    </div>
                    <span class="stat-icon"><span class="material-symbols-outlined">group</span></span>
                </div>
                <div class="mt-3 pt-2 d-flex align-items-center justify-content-between">
                    <span class="d-inline-flex align-items-center gap-1 text-muted" style="font-size: 11.5px;">
                        <span class="rounded-circle" style="width: 7px; height: 7px; background: var(--pv-primary);"></span>
                        RBAC Role Active
                    </span>
                    <a href="{{ route('admin.pengguna.index') }}" class="text-decoration-none fw-semibold" style="font-size: 11.5px; color: var(--pv-primary);">Lihat &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Split Analytics Row (Stitch 8/4) -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="pv-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h2 class="h5 fw-bold mb-0">Distribusi 4 Kategori Poster</h2>
                            <p class="text-muted small mb-0">Proporsi koleksi poster digital berdasarkan kurasi jenis poster</p>
                        </div>
                        <a href="{{ route('admin.kategori.index') }}" class="badge-soft-primary text-decoration-none">Kelola Jenis</a>
                    </div>

                    <div class="d-flex flex-column gap-3 my-3">
                        @foreach ($ringkasanKategori as $idx => $kat)
                            <div>
                                <div class="d-flex justify-content-between small fw-semibold mb-1">
                                    <span class="d-inline-flex align-items-center gap-2">
                                        <span class="rounded-circle" style="width: 9px; height: 9px; background: {{ $warnaKategori[$idx % count($warnaKategori)] }};"></span>
                                        Poster {{ $kat->nama_kategori }}
                                    </span>
                                    <span>{{ $kat->poster_count }} poster <span class="text-muted fw-normal">({{ $totalPoster > 0 ? round(($kat->poster_count / $totalPoster) * 100) : 0 }}%)</span></span>
                                </div>
                                <div class="rounded-pill overflow-hidden" style="height: 10px; background: var(--pv-surface-container);">
                                    <div class="h-100 rounded-pill" style="width: {{ $totalPoster > 0 ? round(($kat->poster_count / $totalPoster) * 100) : 0 }}%; background: {{ $warnaKategori[$idx % count($warnaKategori)] }};"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="row g-2 text-center p-2.5 rounded-3 mt-2" style="background: var(--pv-surface-low);">
                    <div class="col-6 col-sm-3">
                        <div class="text-uppercase text-muted" style="font-size: 10px; font-weight: 700;">Total Karya</div>
                        <div class="fw-bold small">{{ $totalPoster }} Poster</div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="text-uppercase text-muted" style="font-size: 10px; font-weight: 700;">Standar Cetak</div>
                        <div class="fw-bold small">300 DPI Native</div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="text-uppercase text-muted" style="font-size: 10px; font-weight: 700;">Skema Akses</div>
                        <div class="fw-bold small">Admin &amp; Pembeli</div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="text-uppercase text-muted" style="font-size: 10px; font-weight: 700;">Kategori</div>
                        <div class="fw-bold small">4 Jenis Utama</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="pv-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <h3 class="h5 fw-bold mb-0">Archival Digital Vault</h3>
                        <span class="material-symbols-outlined text-muted">cloud_done</span>
                    </div>
                    <p class="text-muted small mb-3">Status penyimpanan &amp; distribusi file poster</p>

                    <div class="p-3 rounded-3 mb-3" style="background: var(--pv-surface-container);">
                        <div class="d-flex justify-content-between small fw-semibold mb-2">
                            <span>Ketersediaan Lisensi</span>
                            <span>{{ $posterTersedia }} / {{ $totalPoster }} Aktif</span>
                        </div>
                        <div class="rounded-pill overflow-hidden mb-1" style="height: 8px; background: var(--pv-surface-highest);">
                            <div class="h-100 rounded-pill" style="width: {{ $totalPoster > 0 ? round(($posterTersedia / $totalPoster) * 100) : 0 }}%; background: var(--pv-primary);"></div>
                        </div>
                        <div class="small text-muted" style="font-size: 11px;">Storage Public Link aktif &bull; Upload JPG/PNG/WEBP</div>
                    </div>

                    <div class="d-flex flex-column gap-2 small">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted"><i class="bi bi-shield-lock text-primary me-1"></i>RoleMiddleware</span>
                            <strong>Aktif (RBAC)</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted"><i class="bi bi-database-check text-primary me-1"></i>Database MySQL</span>
                            <strong>poster_lynk</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted"><i class="bi bi-download text-primary me-1"></i>Unduh Instan</span>
                            <strong>Siap Pakai</strong>
                        </div>
                    </div>
                </div>

                <a href="{{ route('admin.poster.create') }}" class="btn-pv-secondary w-100 justify-content-center mt-3">
                    <span class="material-symbols-outlined" style="font-size: 17px;">cloud_upload</span>
                    Upload Poster Baru
                </a>
            </div>
        </div>
    </div>

    <!-- Curated Poster Catalog Preview Table -->
    <div class="pv-card overflow-hidden mb-4">
        <div class="p-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="h5 fw-bold mb-0">Katalog Poster Terbaru</h2>
                <p class="text-muted small mb-0">Ringkasan karya terbaru yang tayang di etalase Fakhrul Studio</p>
            </div>
            <a href="{{ route('admin.poster.index') }}" class="btn-pv-secondary">Kelola Semua Poster &rarr;</a>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Preview</th>
                        <th>Judul &amp; SKU</th>
                        <th>Kategori</th>
                        <th>Desainer</th>
                        <th>Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($posterTerbaru as $item)
                        <tr>
                            <td><img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" class="poster-thumb-sm"></td>
                            <td>
                                <div class="fw-bold">{{ $item->judul }}</div>
                                <div class="text-muted small">{{ $item->sku }} &bull; {{ $item->ukuran }}</div>
                            </td>
                            <td><span class="badge-soft-primary">{{ $item->kategori->nama_kategori }}</span></td>
                            <td>{{ $item->desainer }}</td>
                            <td>
                                <div class="fw-bold">{{ $item->harga_format }}</div>
                                <div class="text-muted" style="font-size: 11px;">{{ $item->harga_usd }}</div>
                            </td>
                            <td>
                                @if ($item->stok_lisensi > 0)
                                    <span class="badge-soft-success">Tersedia ({{ $item->stok_lisensi }})</span>
                                @else
                                    <span class="badge-soft-danger">Habis</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada poster.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Buyer Transactions -->
    <div class="pv-card overflow-hidden">
        <div class="p-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="h5 fw-bold mb-0">Transaksi Pembeli Terbaru</h2>
                <p class="text-muted small mb-0">Log pembelian dan aktivasi unduhan digital terbaru</p>
            </div>
            <a href="{{ route('admin.pesanan.index') }}" class="btn-pv-secondary">Lihat Semua Transaksi &rarr;</a>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Pembeli</th>
                        <th>Poster Dibeli</th>
                        <th>Total</th>
                        <th>Metode</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesananTerbaru as $order)
                        <tr>
                            <td class="fw-bold" style="color: var(--pv-primary); font-family: monospace;">{{ $order->kode_pesanan }}</td>
                            <td>
                                <div class="fw-semibold">{{ $order->user->name }}</div>
                                <div class="text-muted small">{{ $order->user->email }}</div>
                            </td>
                            <td class="small">
                                @foreach ($order->detail as $det)
                                    <div>{{ $det->poster->judul ?? 'Poster' }} (x{{ $det->jumlah }})</div>
                                @endforeach
                            </td>
                            <td class="fw-bold">{{ $order->total_format }}</td>
                            <td><span class="badge-soft-primary">{{ $order->metode_pembayaran }}</span></td>
                            <td>
                                @if ($order->status === 'dibatalkan')
                                    <span class="badge-soft-danger">Dibatalkan</span>
                                @else
                                    <span class="badge-soft-success">{{ ucfirst($order->status) }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada transaksi dari pembeli.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Aktivitas Notifikasi & Keranjang Pembeli Terbaru -->
    <div class="pv-card overflow-hidden mt-4">
        <div class="p-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="h5 fw-bold mb-0">Notifikasi Keranjang &amp; Pembatalan Terbaru</h2>
                <p class="text-muted small mb-0">Pemberitahuan otomatis saat pembeli menambah keranjang atau membatalkan pesanan</p>
            </div>
            <a href="{{ route('admin.notifikasi.index') }}" class="btn-pv-secondary">Buka Pusat Notifikasi &rarr;</a>
        </div>
        <div class="p-3 px-4">
            @forelse ($notifikasiTerbaru as $notif)
                <div class="d-flex justify-content-between align-items-start gap-3 py-2.5 {{ ! $loop->last ? 'border-bottom' : '' }}">
                    <div>
                        <span class="badge rounded-pill me-1 {{ $notif->tipe === 'pembatalan' ? 'bg-danger' : ($notif->tipe === 'keranjang' ? 'bg-info text-dark' : 'bg-success') }}" style="font-size: 10.5px;">
                            {{ $notif->tipe === 'pembatalan' ? 'Pembatalan' : ($notif->tipe === 'keranjang' ? 'Keranjang' : 'Pesanan Baru') }}
                        </span>
                        <strong class="small">{{ $notif->judul }}</strong>
                        <div class="small text-muted mt-0.5">{{ $notif->pesan }}</div>
                    </div>
                    <span class="small text-muted text-nowrap">{{ $notif->created_at->format('d/m/Y H:i') }} WIB</span>
                </div>
            @empty
                <div class="text-center text-muted py-3 small">Belum ada aktivitas keranjang atau pembatalan.</div>
            @endforelse
        </div>
    </div>
@endsection
