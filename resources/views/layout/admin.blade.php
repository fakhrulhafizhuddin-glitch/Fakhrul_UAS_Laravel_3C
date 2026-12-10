<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') — Fakhrul Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/admin-lynk.css') }}">
    @stack('styles')
</head>
<body>
    @include('layout.sidebar-admin')

    <div class="main-wrapper">
        <!-- Top Console Bar -->
        <header class="navbar-custom">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-light border d-lg-none rounded-2" id="toggleSidebarBtn" type="button" aria-label="Buka Menu">
                    <span class="material-symbols-outlined">menu</span>
                </button>
                <span class="material-symbols-outlined d-none d-sm-inline" style="color: var(--pv-outline); font-size: 20px;">terminal</span>
                <span class="text-uppercase fw-semibold d-none d-sm-inline" style="font-size: 11px; letter-spacing: 0.08em; color: var(--pv-outline);">
                    Fakhrul Studio &bull; Panel Admin
                </span>
            </div>

            <div class="d-flex align-items-center gap-3">
                <form action="{{ route('admin.poster.index') }}" method="GET" class="d-none d-md-flex align-items-center bg-white border rounded-2 px-2.5 py-1">
                    <span class="material-symbols-outlined me-1" style="font-size: 17px; color: var(--pv-outline);">search</span>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari poster, desainer..."
                           class="border-0 bg-transparent" style="outline: none; font-size: 12.5px; width: 180px;">
                </form>

                <!-- Dropdown Lonceng Notifikasi Admin (Keranjang, Pembatalan, Pesanan Baru) -->
                <div class="dropdown">
                    <button class="btn btn-light border rounded-2 position-relative p-1.5 d-inline-flex align-items-center justify-content-center"
                            type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Notifikasi Aktivitas Pembeli">
                        <span class="material-symbols-outlined" style="font-size: 21px; color: var(--pv-on-surface);">notifications</span>
                        @if (\App\Models\NotifikasiAdmin::where('dibaca', false)->count() > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 10px;">
                                {{ \App\Models\NotifikasiAdmin::where('dibaca', false)->count() }}
                            </span>
                        @endif
                    </button>
                    <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 p-0 mt-2 overflow-hidden" style="width: 340px;">
                        <div class="px-3 py-2.5 d-flex align-items-center justify-content-between border-bottom" style="background: var(--pv-surface-low);">
                            <span class="fw-bold small">Notifikasi Pembeli ({{ \App\Models\NotifikasiAdmin::where('dibaca', false)->count() }})</span>
                            @if (\App\Models\NotifikasiAdmin::where('dibaca', false)->count() > 0)
                                <form action="{{ route('admin.notifikasi.baca-semua') }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold" style="font-size: 11.5px;">
                                        Tandai dibaca
                                    </button>
                                </form>
                            @endif
                        </div>

                        <div style="max-height: 310px; overflow-y: auto;">
                            @forelse (\App\Models\NotifikasiAdmin::with(['user', 'poster'])->latest()->take(5)->get() as $notif)
                                <a href="{{ route('admin.notifikasi.index') }}"
                                   class="d-flex gap-2.5 px-3 py-2.5 text-decoration-none text-dark border-bottom"
                                   style="background: {{ $notif->dibaca ? '#ffffff' : '#f4f7ff' }};">
                                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center shrink-0"
                                          style="width: 34px; height: 34px; background: {{ $notif->warna_bg }}; color: {{ $notif->warna_teks }};">
                                        <span class="material-symbols-outlined" style="font-size: 18px;">{{ $notif->ikon_tipe }}</span>
                                    </span>
                                    <div class="overflow-hidden">
                                        <div class="fw-bold" style="font-size: 12.5px;">
                                            {{ $notif->judul }}
                                            @if (! $notif->dibaca)
                                                <span class="badge bg-primary ms-1" style="font-size: 9px;">Baru</span>
                                            @endif
                                        </div>
                                        <div class="text-muted" style="font-size: 11.5px; line-height: 1.4;">{{ strlen($notif->pesan) > 85 ? substr($notif->pesan, 0, 85) . '...' : $notif->pesan }}</div>
                                        <div class="text-muted mt-0.5" style="font-size: 10.5px;">{{ $notif->created_at->format('d/m/Y H:i') }} WIB</div>
                                    </div>
                                </a>
                            @empty
                                <div class="p-4 text-center text-muted small">
                                    Belum ada notifikasi aktivitas pembeli.
                                </div>
                            @endforelse
                        </div>

                        <div class="p-2 text-center border-top bg-light">
                            <a href="{{ route('admin.notifikasi.index') }}" class="text-decoration-none fw-semibold small" style="color: var(--pv-primary);">
                                Lihat Semua Notifikasi &amp; Keranjang &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                <a href="{{ route('user.beranda') }}" class="text-decoration-none fw-semibold d-none d-sm-inline-flex align-items-center gap-1"
                   style="font-size: 12px; color: var(--pv-primary);">
                    <span class="material-symbols-outlined" style="font-size: 16px;">open_in_new</span>
                    Lihat Toko
                </a>

                <div class="dropdown">
                    <button class="btn btn-light border rounded-pill px-2.5 py-1 d-flex align-items-center gap-2 dropdown-toggle"
                            type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 13px;">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-white fw-bold"
                              style="width: 26px; height: 26px; background: var(--pv-primary); font-size: 11px;">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </span>
                        <span class="fw-semibold d-none d-md-inline">{{ Auth::user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 p-2 mt-2" style="min-width: 200px; font-size: 13.5px;">
                        <li class="dropdown-header fw-bold text-dark">Halo, {{ Auth::user()->name }}</li>
                        <li>
                            <a class="dropdown-item rounded-2 py-2" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person me-2"></i>Profil Saya
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item rounded-2 py-2" href="{{ route('user.beranda') }}">
                                <i class="bi bi-shop me-2"></i>Lihat Storefront
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <a class="dropdown-item rounded-2 py-2 text-danger fw-semibold" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); this.closest('form').submit();">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </a>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="admin-content">
            <div class="page-header">
                <div>
                    <h1 class="page-title">@yield('title')</h1>
                    <p class="page-subtitle">@yield('subtitle')</p>
                </div>
                @yield('header_actions')
            </div>

            @include('admin._alert')

            @yield('content')
        </main>

        <footer class="footer-custom">
            <span>&copy; {{ date('Y') }} <strong>Fakhrul Studio</strong> — Panel Admin</span>
            <span>Skema Admin &amp; Pembeli &bull; Laravel 12</span>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('adminSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const toggleBtn = document.getElementById('toggleSidebarBtn');

        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('open');
                backdrop.classList.toggle('show');
            });
        }
        if (backdrop) {
            backdrop.addEventListener('click', () => {
                sidebar.classList.remove('open');
                backdrop.classList.remove('show');
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
