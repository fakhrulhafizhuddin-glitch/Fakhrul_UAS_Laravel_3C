<aside class="sidebar-wrapper" id="adminSidebar">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        <span class="sidebar-brand-icon">
            <span class="material-symbols-outlined" style="font-size: 20px;">auto_awesome_mosaic</span>
        </span>
        <div>
            <div style="line-height: 1.1;">Fakhrul Studio</div>
            <div style="font-size: 10px; font-weight: 700; color: var(--pv-outline); letter-spacing: 0.08em;">ADMIN PENJUAL</div>
        </div>
    </a>

    <div class="sidebar-nav">
        <div class="sidebar-menu-title">Menu Admin</div>
        <ul class="sidebar-menu-list">
            <li>
                <a href="{{ route('admin.dashboard') }}"
                   class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="material-symbols-outlined" style="font-size: 19px;">dashboard</span>
                    <span>Dashboard Admin</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.notifikasi.index') }}"
                   class="sidebar-menu-link {{ request()->routeIs('admin.notifikasi.*') ? 'active' : '' }} justify-content-between">
                    <span class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined" style="font-size: 19px;">notifications_active</span>
                        <span>Notifikasi &amp; Keranjang</span>
                    </span>
                    @if (\App\Models\NotifikasiAdmin::where('dibaca', false)->count() > 0)
                        <span class="badge rounded-pill bg-danger">{{ \App\Models\NotifikasiAdmin::where('dibaca', false)->count() }}</span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('admin.poster.index') }}"
                   class="sidebar-menu-link {{ request()->routeIs('admin.poster.index') || request()->routeIs('admin.poster.edit') || request()->routeIs('admin.poster.show') ? 'active' : '' }}">
                    <span class="material-symbols-outlined" style="font-size: 19px;">collections</span>
                    <span>Katalog Poster</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.poster.create') }}"
                   class="sidebar-menu-link {{ request()->routeIs('admin.poster.create') ? 'active' : '' }}">
                    <span class="material-symbols-outlined" style="font-size: 19px;">cloud_upload</span>
                    <span>Upload Poster</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.kategori.index') }}"
                   class="sidebar-menu-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined" style="font-size: 19px;">category</span>
                    <span>Jenis Poster (4)</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.pesanan.index') }}"
                   class="sidebar-menu-link {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined" style="font-size: 19px;">receipt_long</span>
                    <span>Data Pesanan</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.pengguna.index') }}"
                   class="sidebar-menu-link {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined" style="font-size: 19px;">group</span>
                    <span>Data Pengguna</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="sidebar-profile">
        <div class="sidebar-avatar">
            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
        </div>
        <div class="overflow-hidden flex-grow-1">
            <div class="sidebar-profile-name text-truncate">{{ Auth::user()->name }}</div>
            <div class="sidebar-profile-email text-truncate">{{ Auth::user()->email }}</div>
        </div>
        <a href="{{ route('profile.edit') }}" class="text-muted" title="Pengaturan Profil">
            <span class="material-symbols-outlined" style="font-size: 18px;">settings</span>
        </a>
    </div>
</aside>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>
