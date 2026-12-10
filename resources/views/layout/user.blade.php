<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Fakhrul Studio — E-Commerce Poster Digital High-Resolution (Ilustrasi, Infografis, Publik, Ilmiah)">
    <title>@yield('title', 'Fakhrul Studio — E-Commerce Poster Digital')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assetsUser/css/lynk-style.css') }}">
    @stack('styles')
</head>
<body>
    <!-- Fakhrul Studio Header -->
    <header class="pv-header">
        <!-- Announcement Banner -->
        <div class="pv-promo-bar">
            <span class="material-symbols-outlined" style="font-size: 16px;">campaign</span>
            <span>Fakhrul Studio Digital Poster: Koleksi 300 DPI siap cetak untuk <strong>Ilustrasi, Infografis, Publik &amp; Ilmiah</strong> &bull; Checkout mudah &amp; unduh instan</span>
        </div>

        <!-- Main Navbar -->
        <div class="pv-container">
            <div class="pv-nav-inner">
                <a class="pv-brand shrink-0" href="{{ route('user.beranda') }}">
                    <span class="pv-brand-mark">
                        <span class="material-symbols-outlined" style="font-size: 20px;">auto_awesome_mosaic</span>
                    </span>
                    <span>Fakhrul Studio</span>
                </a>

                <!-- Central Search Bar (Desktop) -->
                <form action="{{ route('user.katalog') }}" method="GET" class="flex-grow-1 d-none d-lg-block" style="max-width: 460px;">
                    <div class="pv-header-search">
                        <span class="material-symbols-outlined text-muted" style="font-size: 19px;">search</span>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari poster 300 DPI, infografis, ilustrasi, ilmiah...">
                        <select name="kategori" onchange="this.form.submit()">
                            <option value="">Semua Jenis</option>
                            @foreach (\App\Models\KategoriPoster::orderBy('id')->get() as $kat)
                                <option value="{{ $kat->slug }}" @selected(request('kategori') === $kat->slug)>{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                </form>

                <!-- Desktop Nav Links -->
                <nav class="d-none d-xl-flex align-items-center gap-1">
                    <a href="{{ route('portal') }}" class="pv-nav-link {{ request()->routeIs('portal') ? 'active' : '' }}">Pilih Peran</a>
                    <a href="{{ route('user.beranda') }}" class="pv-nav-link {{ request()->routeIs('user.beranda') ? 'active' : '' }}">Beranda</a>
                    <a href="{{ route('user.katalog') }}" class="pv-nav-link {{ request()->routeIs('user.katalog') || request()->routeIs('user.poster.show') ? 'active' : '' }}">Katalog</a>
                    @auth
                        @if (Auth::user()->isPembeli())
                            <a href="{{ route('user.keranjang.index') }}" class="pv-nav-link {{ request()->routeIs('user.keranjang.*') ? 'active' : '' }}">Keranjang</a>
                            <a href="{{ route('user.pesanan.index') }}" class="pv-nav-link {{ request()->routeIs('user.pesanan.*') ? 'active' : '' }}">Pesanan Saya</a>
                        @endif
                    @endauth
                </nav>

                <!-- Right Actions: Cart & Auth (TANPA toggle Mode Pembeli / Portal Admin) -->
                <div class="d-flex align-items-center gap-2 shrink-0">
                    @auth
                        @if (Auth::user()->isPembeli())
                            <a href="{{ route('user.keranjang.index') }}" class="pv-bag-btn" title="Keranjang & Checkout">
                                <span class="material-symbols-outlined">shopping_bag</span>
                                @if (Auth::user()->keranjang->sum('jumlah') > 0)
                                    <span class="pv-bag-count">{{ Auth::user()->keranjang->sum('jumlah') }}</span>
                                @endif
                            </a>
                        @endif

                        <div class="dropdown">
                            <button class="btn btn-light border rounded-pill px-2.5 py-1 d-flex align-items-center gap-2 dropdown-toggle"
                                    type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 13px;">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-white fw-bold"
                                      style="width: 26px; height: 26px; background: var(--pv-primary); font-size: 11px;">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                                <span class="fw-semibold d-none d-sm-inline">{{ Str::before(Auth::user()->name, ' ') }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 p-2 mt-2" style="min-width: 220px; font-size: 13.5px;">
                                <li class="px-3 py-1.5">
                                    <div class="fw-bold text-dark">{{ Auth::user()->name }}</div>
                                    <div class="small text-muted">{{ Auth::user()->isAdmin() ? 'Role: Admin (Penjual)' : 'Role: Pembeli (User)' }}</div>
                                </li>
                                <li><hr class="dropdown-divider my-1"></li>
                                @if (Auth::user()->isAdmin())
                                    <li>
                                        <a class="dropdown-item rounded-2 py-2" href="{{ route('admin.dashboard') }}">
                                            <i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard Admin
                                        </a>
                                    </li>
                                @else
                                    <li>
                                        <a class="dropdown-item rounded-2 py-2" href="{{ route('user.keranjang.index') }}">
                                            <i class="bi bi-bag me-2 text-primary"></i>Keranjang &amp; Checkout
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item rounded-2 py-2" href="{{ route('user.pesanan.index') }}">
                                            <i class="bi bi-cloud-arrow-down me-2 text-primary"></i>Pesanan &amp; Unduhan
                                        </a>
                                    </li>
                                @endif
                                <li>
                                    <a class="dropdown-item rounded-2 py-2" href="{{ route('profile.edit') }}">
                                        <i class="bi bi-person me-2"></i>Pengaturan Profil
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item rounded-2 py-2 text-danger fw-semibold">
                                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login', ['role' => 'user']) }}" class="pv-bag-btn" title="Masuk untuk membuka Keranjang">
                            <span class="material-symbols-outlined">shopping_bag</span>
                        </a>
                        <a href="{{ route('login', ['role' => 'user']) }}" class="btn-pv-secondary py-2 px-3">Masuk</a>
                        <a href="{{ route('register') }}" class="btn-pv-primary py-2 px-3">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Category Pill Sub-Navigation Ribbon -->
        <div class="pv-subnav">
            <div class="pv-container">
                <div class="pv-subnav-inner">
                    <a href="{{ route('user.katalog') }}"
                       class="pv-chip {{ ! request('kategori') && (request()->routeIs('user.beranda') || request()->routeIs('user.katalog')) ? 'active' : '' }}">
                        Semua Kategori
                    </a>
                    @foreach (\App\Models\KategoriPoster::orderBy('id')->get() as $kat)
                        <a href="{{ route('user.katalog', ['kategori' => $kat->slug]) }}"
                           class="pv-chip {{ request('kategori') === $kat->slug ? 'active' : '' }}">
                            Poster {{ $kat->nama_kategori }}
                        </a>
                    @endforeach
                    @auth
                        @if (Auth::user()->isPembeli())
                            <a href="{{ route('user.keranjang.index') }}" class="pv-chip d-xl-none">Keranjang ({{ Auth::user()->keranjang->sum('jumlah') }})</a>
                            <a href="{{ route('user.pesanan.index') }}" class="pv-chip d-xl-none">Pesanan Saya</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main>
        @if (session('success') || session('error'))
            <div class="pv-container pt-3">
                @include('admin._alert')
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Assurance Strip & Footer -->
    <footer class="pv-footer">
        <div class="pv-container py-4 border-bottom">
            <div class="row g-3">
                <div class="col-6 col-lg-3">
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background: var(--pv-surface-low);">
                        <span class="material-symbols-outlined text-primary fs-3">verified_user</span>
                        <div>
                            <div class="fw-bold small">Jaminan Pembeli</div>
                            <div class="text-muted" style="font-size: 12px;">Unduh ulang instan kapan saja</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background: var(--pv-surface-low);">
                        <span class="material-symbols-outlined text-primary fs-3">high_quality</span>
                        <div>
                            <div class="fw-bold small">Standar 300 DPI</div>
                            <div class="text-muted" style="font-size: 12px;">Resolusi cetak tajam &amp; jernih</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background: var(--pv-surface-low);">
                        <span class="material-symbols-outlined text-primary fs-3">picture_as_pdf</span>
                        <div>
                            <div class="fw-bold small">Siap Cetak PDF &amp; PNG</div>
                            <div class="text-muted" style="font-size: 12px;">Standar rasio ISO A1–A3</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background: var(--pv-surface-low);">
                        <span class="material-symbols-outlined text-primary fs-3">copyright</span>
                        <div>
                            <div class="fw-bold small">Lisensi Transparan</div>
                            <div class="text-muted" style="font-size: 12px;">Personal, akademik &amp; komersial</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="pv-container py-5">
            <div class="row g-4">
                <div class="col-lg-4">
                    <a class="pv-brand mb-3" href="{{ route('user.beranda') }}">
                        <span class="pv-brand-mark">
                            <span class="material-symbols-outlined" style="font-size: 20px;">auto_awesome_mosaic</span>
                        </span>
                        <span>Fakhrul Studio</span>
                    </a>
                    <p class="text-muted small mb-0" style="line-height: 1.7; max-width: 340px;">
                        Marketplace poster digital bergaya galeri modern oleh Fakhrul Studio untuk mengoleksi karya Ilustrasi, Infografis, Poster Publik, dan Poster Ilmiah berkualitas cetak 300 DPI.
                    </p>
                </div>

                <div class="col-6 col-lg-2">
                    <h6 class="fw-bold small text-uppercase mb-3" style="letter-spacing: 0.05em;">4 Jenis Poster</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                        <li><a href="{{ route('user.katalog', ['kategori' => 'ilustrasi']) }}">Poster Ilustrasi</a></li>
                        <li><a href="{{ route('user.katalog', ['kategori' => 'infografis']) }}">Poster Infografis</a></li>
                        <li><a href="{{ route('user.katalog', ['kategori' => 'publik']) }}">Poster Publik</a></li>
                        <li><a href="{{ route('user.katalog', ['kategori' => 'ilmiah']) }}">Poster Ilmiah</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-3">
                    <h6 class="fw-bold small text-uppercase mb-3" style="letter-spacing: 0.05em;">Navigasi</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                        <li><a href="{{ route('portal') }}">Pilih Peran Akses</a></li>
                        <li><a href="{{ route('user.beranda') }}">Beranda Etalase</a></li>
                        <li><a href="{{ route('user.katalog') }}">Katalog Lengkap</a></li>
                        @auth
                            @if (Auth::user()->isAdmin())
                                <li><a href="{{ route('admin.dashboard') }}">Dashboard Admin</a></li>
                            @else
                                <li><a href="{{ route('user.keranjang.index') }}">Keranjang &amp; Checkout</a></li>
                                <li><a href="{{ route('user.pesanan.index') }}">Pesanan &amp; Unduhan</a></li>
                            @endif
                        @else
                            <li><a href="{{ route('login', ['role' => 'user']) }}">Masuk Pembeli</a></li>
                            <li><a href="{{ route('register') }}">Daftar Pembeli</a></li>
                        @endauth
                    </ul>
                </div>

                <div class="col-lg-3">
                    <h6 class="fw-bold small text-uppercase mb-3" style="letter-spacing: 0.05em;">Metode Pembayaran</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 small text-muted mb-0">
                        <li>QRIS Instan (Semua Bank &amp; E-Wallet)</li>
                        <li>E-Wallet (GoPay / OVO / DANA)</li>
                        <li>Transfer Bank (Virtual Account)</li>
                    </ul>
                </div>
            </div>

            <div class="pt-4 mt-4 border-top d-flex flex-wrap justify-content-between align-items-center small text-muted gap-2">
                <span>&copy; {{ date('Y') }} <strong>Fakhrul Studio</strong> — E-Commerce Poster Digital. All rights reserved.</span>
                <span>Laravel 12 &bull; Skema Admin &amp; Pembeli</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
