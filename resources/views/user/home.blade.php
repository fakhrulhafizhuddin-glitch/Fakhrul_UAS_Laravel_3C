@extends('layout.user')

@section('title', 'Fakhrul Studio — E-Commerce Poster Digital High-Resolution')

@section('content')
    <!-- HERO SHOWCASE BANNER (Stitch Gallery Modern) -->
    <section class="pv-hero-section">
        <div class="pv-container">
            <!-- Top Eyebrow Row -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-3">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white border shadow-sm">
                    <span class="rounded-circle" style="width: 8px; height: 8px; background: #10b981;"></span>
                    <span class="text-uppercase fw-semibold text-muted" style="font-size: 11px; letter-spacing: 0.08em;">
                        Archival Digital Repository &bull; Edisi 2026
                    </span>
                </div>
                <div class="d-none d-md-flex align-items-center gap-3 text-muted fw-semibold" style="font-size: 12px;">
                    <span class="d-inline-flex align-items-center gap-1">
                        <span class="material-symbols-outlined text-primary" style="font-size: 16px;">verified</span>
                        ISO 12647 Color Master
                    </span>
                    <span>&bull;</span>
                    <span class="d-inline-flex align-items-center gap-1">
                        <span class="material-symbols-outlined text-primary" style="font-size: 16px;">speed</span>
                        Unduh Instan Resolusi Penuh
                    </span>
                </div>
            </div>

            <!-- Hero 12-Col Grid -->
            <div class="row g-4 align-items-center pt-2 pb-4">
                <div class="col-lg-7">
                    <div class="text-uppercase fw-bold mb-2" style="font-size: 12px; letter-spacing: 0.07em; color: var(--pv-primary);">
                        Ilustrasi &bull; Infografis &bull; Publik &bull; Ilmiah
                    </div>
                    <h1 class="pv-hero-headline mb-3">
                        Temukan &amp; Koleksi <br class="d-none d-sm-inline">
                        <span class="pv-gradient-text">High-Resolution</span> Poster Digital
                    </h1>
                    <p class="text-muted mb-4" style="font-size: 16px; line-height: 1.65; max-width: 560px;">
                        Unduh instan karya poster ilustrasi, infografis data terstruktur, poster layanan publik, dan poster ilmiah akademik siap cetak 300 DPI dalam format PDF, PNG &amp; SVG.
                    </p>

                    <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
                        <a href="#katalog-utama" class="btn-pv-primary px-4 py-3">
                            <span class="material-symbols-outlined" style="font-size: 19px;">explore</span>
                            Jelajahi Katalog Poster
                        </a>
                        @auth
                            @if (Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="btn-pv-secondary px-4 py-3">
                                    <span class="material-symbols-outlined" style="font-size: 19px;">admin_panel_settings</span>
                                    Buka Portal Admin
                                </a>
                            @else
                                <a href="{{ route('user.keranjang.index') }}" class="btn-pv-secondary px-4 py-3">
                                    <span class="material-symbols-outlined" style="font-size: 19px;">shopping_bag</span>
                                    Keranjang Saya
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn-pv-secondary px-4 py-3">
                                <span class="material-symbols-outlined" style="font-size: 19px;">login</span>
                                Masuk Pembeli / Admin
                            </a>
                        @endauth
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-4 text-muted fw-semibold" style="font-size: 12px;">
                        <span class="d-inline-flex align-items-center gap-1">
                            <span class="material-symbols-outlined text-primary" style="font-size: 17px;">workspace_premium</span>
                            Lisensi Jelas &amp; Legal
                        </span>
                        <span class="d-inline-flex align-items-center gap-1">
                            <span class="material-symbols-outlined text-primary" style="font-size: 17px;">aspect_ratio</span>
                            Standar Cetak A1, A2 &amp; A3
                        </span>
                        <span class="d-inline-flex align-items-center gap-1">
                            <span class="material-symbols-outlined text-primary" style="font-size: 17px;">bolt</span>
                            Checkout Cepat QRIS
                        </span>
                    </div>
                </div>

                <!-- Right: Asymmetric Floating Poster Mosaic (Real Uploaded Posters!) -->
                <div class="col-lg-5">
                    <div class="pv-mosaic-stage">
                        @if ($heroBack)
                            <a href="{{ route('user.poster.show', $heroBack) }}" class="pv-mosaic-back text-decoration-none d-block">
                                <div class="w-100 h-100 rounded-2 overflow-hidden position-relative">
                                    <img src="{{ $heroBack->gambar_url }}" alt="{{ $heroBack->judul }}" class="w-100 h-100" style="object-fit: cover;">
                                    <div class="position-absolute bottom-0 start-0 end-0 m-2 p-2 rounded-2 text-white" style="background: rgba(19, 27, 46, 0.85); backdrop-filter: blur(6px);">
                                        <div class="text-uppercase fw-bold" style="font-size: 10px; color: #83aaff;">{{ $heroBack->kategori->nama_kategori }} &bull; 300 DPI</div>
                                        <div class="fw-bold text-truncate" style="font-size: 12px;">{{ $heroBack->judul }}</div>
                                    </div>
                                </div>
                            </a>
                        @endif

                        @if ($heroFront)
                            <a href="{{ route('user.poster.show', $heroFront) }}" class="pv-mosaic-front text-decoration-none d-block">
                                <div class="w-100 h-100 rounded-2 overflow-hidden position-relative">
                                    <img src="{{ $heroFront->gambar_url }}" alt="{{ $heroFront->judul }}" class="w-100 h-100" style="object-fit: cover;">
                                    <span class="position-absolute top-0 end-0 m-2 px-2 py-1 rounded-pill text-white fw-bold shadow-sm"
                                          style="background: var(--pv-primary); font-size: 10px;">
                                        UNGGULAN
                                    </span>
                                    <div class="position-absolute bottom-0 start-0 end-0 m-2 p-2 rounded-2 shadow-sm" style="background: rgba(255, 255, 255, 0.94); backdrop-filter: blur(8px);">
                                        <div class="d-flex align-items-center justify-content-between gap-2">
                                            <div class="overflow-hidden">
                                                <div class="fw-bold text-dark text-truncate" style="font-size: 12px;">{{ $heroFront->judul }}</div>
                                                <div class="text-muted text-truncate" style="font-size: 10.5px;">{{ $heroFront->kategori->nama_kategori }} &bull; PDF+PNG</div>
                                            </div>
                                            <div class="fw-bold shrink-0" style="font-size: 13px; color: var(--pv-primary);">{{ $heroFront->harga_format }}</div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endif

                        <div class="pv-mosaic-chip">
                            <span class="material-symbols-outlined text-primary fs-4">high_quality</span>
                            <div>
                                <div class="fw-bold" style="font-size: 11.5px; line-height: 1.2;">Lossless Archival</div>
                                <div class="text-muted" style="font-size: 10.5px;">Siap Cetak 300 DPI</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Key Stats Strip -->
            <div class="pv-stats-strip mt-3">
                <div class="row g-3">
                    <div class="col-6 col-md-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="pv-stat-icon"><span class="material-symbols-outlined">collections_bookmark</span></span>
                            <div>
                                <div class="font-display fw-bold fs-4 lh-1">{{ $totalPoster }} Karya</div>
                                <div class="text-muted mt-1" style="font-size: 12.5px;">Poster Digital Kurasi</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="pv-stat-icon"><span class="material-symbols-outlined">verified</span></span>
                            <div>
                                <div class="font-display fw-bold fs-4 lh-1">300 DPI</div>
                                <div class="text-muted mt-1" style="font-size: 12.5px;">Tajam Siap Cetak</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="pv-stat-icon"><span class="material-symbols-outlined">category</span></span>
                            <div>
                                <div class="font-display fw-bold fs-4 lh-1">4 Jenis</div>
                                <div class="text-muted mt-1" style="font-size: 12.5px;">Ilustrasi, Info, Publik, Ilmiah</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="pv-stat-icon"><span class="material-symbols-outlined">download_for_offline</span></span>
                            <div>
                                <div class="font-display fw-bold fs-4 lh-1">Instan</div>
                                <div class="text-muted mt-1" style="font-size: 12.5px;">Unduh Langsung 1 Klik</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STOREFRONT FILTER BAR & POSTER MATRIX -->
    <section class="py-4" id="katalog-utama">
        <div class="pv-container">
            <!-- Category Pills Row -->
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 mb-3">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <a href="{{ route('user.beranda', request()->only(['q', 'harga', 'urut'])) }}#katalog-utama"
                       class="pv-cat-tab {{ ! $kategoriAktif ? 'active' : '' }}">
                        Semua Koleksi <span class="opacity-75">({{ $totalPoster }})</span>
                    </a>
                    @foreach ($kategoriList as $kat)
                        <a href="{{ route('user.beranda', array_merge(request()->only(['q', 'harga', 'urut']), ['kategori' => $kat->slug])) }}#katalog-utama"
                           class="pv-cat-tab {{ $kategoriAktif === $kat->slug ? 'active' : '' }}">
                            Poster {{ $kat->nama_kategori }} <span class="opacity-75">({{ $kat->poster_count }})</span>
                        </a>
                    @endforeach
                </div>

                <div class="d-inline-flex align-items-center gap-2 text-muted fw-semibold" style="font-size: 12px;">
                    <span class="material-symbols-outlined text-primary" style="font-size: 17px;">currency_exchange</span>
                    <span>Harga IDR &amp; estimasi USD</span>
                </div>
            </div>

            <!-- Control Bar: Search + Price + Sort -->
            <div class="pv-card p-3 mb-3">
                <form action="{{ route('user.beranda') }}#katalog-utama" method="GET" class="row g-2 align-items-center">
                    @if ($kategoriAktif)
                        <input type="hidden" name="kategori" value="{{ $kategoriAktif }}">
                    @endif
                    <div class="col-md-5">
                        <div class="input-group">
                            <span class="input-group-text border-0" style="background: var(--pv-surface-low);">
                                <span class="material-symbols-outlined text-muted" style="font-size: 18px;">search</span>
                            </span>
                            <input type="text" name="q" value="{{ request('q') }}"
                                   class="form-control border-0" style="background: var(--pv-surface-low); font-size: 13.5px;"
                                   placeholder="Filter judul poster, desainer, atau tema...">
                        </div>
                    </div>
                    <div class="col-sm-4 col-md-3">
                        <select name="harga" class="form-select border-0" style="background: var(--pv-surface-container); font-size: 13px; font-weight: 600;" onchange="this.form.submit()">
                            <option value="all" @selected($hargaRange === 'all')>Harga: Semua Rentang</option>
                            <option value="under50" @selected($hargaRange === 'under50')>&lt; Rp 50.000</option>
                            <option value="50to70" @selected($hargaRange === '50to70')>Rp 50.000 – Rp 70.000</option>
                            <option value="over70" @selected($hargaRange === 'over70')>&gt; Rp 70.000</option>
                        </select>
                    </div>
                    <div class="col-sm-4 col-md-3">
                        <select name="urut" class="form-select border-0" style="background: var(--pv-surface-container); font-size: 13px; font-weight: 600;" onchange="this.form.submit()">
                            <option value="terbaru" @selected($urutan === 'terbaru')>Urutkan: Kurasi Utama</option>
                            <option value="termurah" @selected($urutan === 'termurah')>Harga: Rendah ke Tinggi</option>
                            <option value="termahal" @selected($urutan === 'termahal')>Harga: Tinggi ke Rendah</option>
                        </select>
                    </div>
                    <div class="col-sm-4 col-md-1 d-flex gap-1">
                        <button type="submit" class="btn-pv-primary w-100 py-2 px-2" title="Terapkan">
                            <span class="material-symbols-outlined" style="font-size: 18px;">tune</span>
                        </button>
                        @if (request('q') || $kategoriAktif || $hargaRange !== 'all')
                            <a href="{{ route('user.beranda') }}#katalog-utama" class="btn-pv-soft py-2 px-2" title="Reset Filter">
                                <span class="material-symbols-outlined" style="font-size: 18px;">restart_alt</span>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Status Line -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 px-1" style="font-size: 12.5px;">
                <span class="text-muted">
                    Menampilkan <strong class="text-dark">{{ $poster->count() }}</strong> dari {{ $totalPoster }} poster digital
                </span>
                <span class="fw-semibold d-inline-flex align-items-center gap-1" style="color: var(--pv-primary);">
                    <span class="material-symbols-outlined" style="font-size: 16px;">security</span>
                    Garansi file resolusi penuh tanpa kompresi
                </span>
            </div>

            <!-- 4-Column Poster Matrix -->
            <div class="row g-4">
                @forelse ($poster as $item)
                    <div class="col-sm-6 col-lg-4 col-xl-3">
                        @include('user._poster-card', ['item' => $item])
                    </div>
                @empty
                    <div class="col-12">
                        <div class="pv-card p-5 text-center">
                            <span class="material-symbols-outlined fs-1 text-muted mb-2">search_off</span>
                            <h5 class="fw-bold">Poster tidak ditemukan</h5>
                            <p class="text-muted small mb-3">Coba ubah kata kunci pencarian atau pilih kategori lainnya.</p>
                            <a href="{{ route('user.beranda') }}#katalog-utama" class="btn-pv-primary">Reset Filter</a>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Archival Quality Benchmark Card (Stitch Bottom Feature) -->
            <div class="pv-card p-4 p-md-5 mt-5">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-5">
                        <div class="text-uppercase fw-bold small mb-2" style="color: var(--pv-outline); letter-spacing: 0.08em;">QUALITY VERIFICATION</div>
                        <h2 class="h3 fw-bold mb-2">Standar Kurasi Fakhrul Studio</h2>
                        <p class="text-muted small mb-3" style="line-height: 1.7;">
                            Setiap poster digital melalui verifikasi resolusi cetak, kejelasan tipografi, serta akurasi tata letak sehingga siap digunakan untuk keperluan pameran, seminar ilmiah, kampanye publik, maupun dekorasi.
                        </p>
                        <a href="{{ route('user.katalog') }}" class="fw-semibold text-decoration-none small" style="color: var(--pv-primary);">
                            Lihat katalog lengkap &rarr;
                        </a>
                    </div>
                    <div class="col-lg-7">
                        <div class="rounded-3 p-3 p-md-4" style="background: var(--pv-surface-low);">
                            <div class="d-flex justify-content-between py-2 border-bottom small">
                                <span class="text-muted">Resolusi Minimum Cetak</span>
                                <strong style="color: var(--pv-primary);">300 DPI @ Skala 1:1</strong>
                            </div>
                            <div class="d-flex justify-content-between py-2 border-bottom small">
                                <span class="text-muted">Cakupan Kategori</span>
                                <strong style="color: var(--pv-primary);">Ilustrasi, Infografis, Publik, Ilmiah</strong>
                            </div>
                            <div class="d-flex justify-content-between py-2 border-bottom small">
                                <span class="text-muted">Kalibrasi Warna</span>
                                <strong style="color: var(--pv-primary);">CMYK ISO &amp; sRGB Digital</strong>
                            </div>
                            <div class="d-flex justify-content-between py-2 small">
                                <span class="text-muted">Pengiriman File</span>
                                <strong style="color: var(--pv-primary);">Unduh Instan 1 Klik dari Akun</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
