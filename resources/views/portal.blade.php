<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Fakhrul Studio — Pilih Peran Akses: Admin (Penjual) atau Pembeli (User)">
    <title>Pilih Peran Akses — Fakhrul Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assetsUser/css/lynk-style.css') }}">
    <style>
        .portal-hero {
            background: radial-gradient(circle at 15% 15%, rgba(131, 170, 255, 0.25) 0%, transparent 45%),
                        radial-gradient(circle at 85% 20%, rgba(58, 111, 208, 0.16) 0%, transparent 45%),
                        var(--pv-surface);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .role-choice-card {
            background: #ffffff;
            border: 1.5px solid var(--pv-border);
            border-radius: 16px;
            padding: 32px;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: transform 0.24s ease, box-shadow 0.24s ease, border-color 0.24s ease;
            position: relative;
            overflow: hidden;
        }
        .role-choice-card:hover {
            transform: translateY(-6px);
            border-color: var(--pv-primary-container);
            box-shadow: 0 22px 44px -14px rgba(22, 86, 182, 0.18);
        }
        .role-choice-card.role-admin {
            background: linear-gradient(180deg, #ffffff 0%, #f5f7ff 100%);
        }
        .role-icon-box {
            width: 58px;
            height: 58px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
        }
        .role-feature-list {
            list-style: none;
            padding: 0;
            margin: 0 0 24px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            font-size: 13.5px;
            color: var(--pv-on-surface-variant);
        }
        .role-feature-list li {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .mini-poster-tile {
            aspect-ratio: 3 / 4;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid var(--pv-border);
            background: var(--pv-surface-low);
            padding: 6px;
            transition: transform 0.2s ease;
        }
        .mini-poster-tile:hover {
            transform: translateY(-3px);
        }
        .mini-poster-tile img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 5px;
        }
    </style>
</head>
<body class="portal-hero">
    <!-- Top Compact Navbar -->
    <header class="py-3 border-bottom" style="background: rgba(250, 248, 255, 0.88); backdrop-filter: blur(12px);">
        <div class="pv-container d-flex align-items-center justify-content-between gap-3">
            <a class="pv-brand" href="{{ route('portal') }}">
                <span class="pv-brand-mark">
                    <span class="material-symbols-outlined" style="font-size: 20px;">auto_awesome_mosaic</span>
                </span>
                <span>Fakhrul Studio</span>
            </a>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('user.beranda') }}" class="pv-nav-link d-none d-sm-inline-block">Etalase Toko</a>
                <a href="{{ route('user.katalog') }}" class="pv-nav-link d-none d-sm-inline-block">Katalog</a>
                @auth
                    <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('user.beranda') }}"
                       class="btn-pv-primary py-2 px-3">
                        <span class="material-symbols-outlined" style="font-size: 17px;">person</span>
                        Lanjut sebagai {{ Str::before(Auth::user()->name, ' ') }}
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn-pv-secondary py-2 px-3">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Role Selection Content -->
    <main class="flex-grow-1 d-flex align-items-center py-5">
        <div class="pv-container w-100" style="max-width: 1080px;">
            <!-- Header Intro -->
            <div class="text-center mx-auto mb-5" style="max-width: 680px;">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white border shadow-sm mb-3">
                    <span class="rounded-circle" style="width: 8px; height: 8px; background: var(--pv-primary);"></span>
                    <span class="text-uppercase fw-semibold text-muted" style="font-size: 11px; letter-spacing: 0.08em;">
                        E-Commerce Poster Digital &bull; {{ $totalPoster }} Karya &bull; {{ $totalKategori }} Kategori
                    </span>
                </div>
                <h1 class="font-display fw-bold mb-2" style="font-size: clamp(1.85rem, 3.2vw, 2.65rem); line-height: 1.15;">
                    Selamat Datang di <span class="pv-gradient-text">Fakhrul Studio</span>
                </h1>
                <p class="text-muted mb-0" style="font-size: 15.5px; line-height: 1.6;">
                    Silakan pilih peran akses Anda untuk masuk ke marketplace poster digital <strong>Ilustrasi</strong>, <strong>Infografis</strong>, <strong>Publik</strong>, dan <strong>Ilmiah</strong>.
                </p>
            </div>

            <!-- 2 Role Cards: Pembeli (User) & Admin (Penjual) -->
            <div class="row g-4 mb-5">
                <!-- Card 1: Pembeli (User) -->
                <div class="col-md-6">
                    <div class="role-choice-card">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="role-icon-box mb-0" style="background: var(--pv-surface-high); color: var(--pv-primary);">
                                <span class="material-symbols-outlined fs-2">shopping_bag</span>
                            </span>
                            <span class="badge rounded-pill px-3 py-1.5 fw-bold"
                                  style="background: var(--pv-surface-container); color: var(--pv-primary); font-size: 11px;">
                                ROLE: PEMBELI (USER)
                            </span>
                        </div>

                        <h2 class="h4 fw-bold mb-2">Masuk sebagai Pembeli</h2>
                        <p class="text-muted small mb-4" style="line-height: 1.65;">
                            Untuk pengunjung dan pembeli yang ingin mencari, membeli, dan mengunduh poster digital 300 DPI siap cetak secara instan.
                        </p>

                        <ul class="role-feature-list">
                            <li>
                                <span class="material-symbols-outlined text-primary" style="font-size: 18px;">check_circle</span>
                                Jelajahi katalog 4 jenis poster (Ilustrasi, Infografis, Publik, Ilmiah)
                            </li>
                            <li>
                                <span class="material-symbols-outlined text-primary" style="font-size: 18px;">check_circle</span>
                                Keranjang belanja &amp; checkout instan via QRIS / E-Wallet / VA
                            </li>
                            <li>
                                <span class="material-symbols-outlined text-primary" style="font-size: 18px;">check_circle</span>
                                Akses riwayat pesanan &amp; unduh master poster kapan saja
                            </li>
                        </ul>

                        <div class="mt-auto d-flex flex-column gap-2">
                            @if (Auth::check() && Auth::user()->isPembeli())
                                <a href="{{ route('user.beranda') }}" class="btn-pv-primary w-100 py-3">
                                    <span class="material-symbols-outlined" style="font-size: 19px;">storefront</span>
                                    Masuk ke Etalase Pembeli
                                </a>
                            @else
                                <a href="{{ route('login', ['role' => 'user']) }}" class="btn-pv-primary w-100 py-3">
                                    <span class="material-symbols-outlined" style="font-size: 19px;">login</span>
                                    Masuk sebagai Pembeli (User)
                                </a>
                            @endif

                            <div class="d-flex gap-2">
                                <a href="{{ route('user.beranda') }}" class="btn-pv-secondary flex-grow-1 py-2">
                                    <span class="material-symbols-outlined" style="font-size: 17px;">explore</span>
                                    Lihat Katalog Dulu
                                </a>
                                @guest
                                    <a href="{{ route('register') }}" class="btn-pv-soft py-2 px-3">
                                        Daftar Baru
                                    </a>
                                @endguest
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Admin (Penjual) -->
                <div class="col-md-6">
                    <div class="role-choice-card role-admin">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="role-icon-box mb-0 text-white" style="background: linear-gradient(135deg, var(--pv-primary), var(--pv-primary-container));">
                                <span class="material-symbols-outlined fs-2">admin_panel_settings</span>
                            </span>
                            <span class="badge rounded-pill px-3 py-1.5 fw-bold text-white"
                                  style="background: var(--pv-primary); font-size: 11px;">
                                ROLE: ADMIN (PENJUAL)
                            </span>
                        </div>

                        <h2 class="h4 fw-bold mb-2">Masuk sebagai Admin (Penjual)</h2>
                        <p class="text-muted small mb-4" style="line-height: 1.65;">
                            Untuk pengelola dan penjual poster digital yang ingin mengatur katalog produk, kategori, harga, akun pengguna, dan transaksi masuk.
                        </p>

                        <ul class="role-feature-list">
                            <li>
                                <span class="material-symbols-outlined text-primary" style="font-size: 18px;">check_circle</span>
                                Dashboard analitik pendapatan, pesanan &amp; distribusi 4 kategori
                            </li>
                            <li>
                                <span class="material-symbols-outlined text-primary" style="font-size: 18px;">check_circle</span>
                                CRUD penuh Poster Digital + Upload gambar &amp; kelola Jenis Poster
                            </li>
                            <li>
                                <span class="material-symbols-outlined text-primary" style="font-size: 18px;">check_circle</span>
                                Monitoring Data Pengguna (Admin/Pembeli) &amp; Data Pesanan
                            </li>
                        </ul>

                        <div class="mt-auto d-flex flex-column gap-2">
                            @if (Auth::check() && Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="btn-pv-primary w-100 py-3" style="background: var(--pv-primary);">
                                    <span class="material-symbols-outlined" style="font-size: 19px;">dashboard</span>
                                    Buka Portal Admin Studio
                                </a>
                            @else
                                <a href="{{ route('login', ['role' => 'admin']) }}" class="btn-pv-primary w-100 py-3" style="background: var(--pv-primary);">
                                    <span class="material-symbols-outlined" style="font-size: 19px;">shield_person</span>
                                    Masuk sebagai Admin (Penjual)
                                </a>
                            @endif

                            <div class="d-flex gap-2">
                                <a href="{{ route('user.beranda') }}" class="btn-pv-secondary flex-grow-1 py-2">
                                    <span class="material-symbols-outlined" style="font-size: 17px;">explore</span>
                                    Lihat Katalog Dulu
                                </a>
                                @guest
                                    <a href="{{ route('register') }}" class="btn-pv-soft py-2 px-3">
                                        Daftar Baru
                                    </a>
                                @endguest
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mini Preview Gallery Strip -->
            @if (count($previewPosters) > 0)
                <div class="pv-card p-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div>
                            <div class="fw-bold small">Cuplikan Koleksi Poster Digital</div>
                            <div class="text-muted" style="font-size: 12px;">Siap cetak 300 DPI dalam 4 kategori utama</div>
                        </div>
                        <a href="{{ route('user.katalog') }}" class="small fw-semibold text-decoration-none" style="color: var(--pv-primary);">
                            Lihat semua {{ $totalPoster }} poster &rarr;
                        </a>
                    </div>
                    <div class="row g-3">
                        @foreach ($previewPosters as $item)
                            <div class="col-6 col-md-3">
                                <a href="{{ route('user.poster.show', $item) }}" class="text-decoration-none text-dark d-block">
                                    <div class="mini-poster-tile mb-2">
                                        <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}">
                                    </div>
                                    <div class="fw-bold text-truncate" style="font-size: 12.5px;">{{ $item->judul }}</div>
                                    <div class="d-flex justify-content-between align-items-center" style="font-size: 11.5px;">
                                        <span class="text-muted">{{ $item->kategori->nama_kategori }}</span>
                                        <strong style="color: var(--pv-primary);">{{ $item->harga_format }}</strong>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </main>

    <footer class="py-3 text-center small text-muted border-top bg-white">
        &copy; {{ date('Y') }} <strong>Fakhrul Studio</strong> &bull; E-Commerce Poster Digital (Skema Admin &amp; Pembeli)
    </footer>
</body>
</html>
