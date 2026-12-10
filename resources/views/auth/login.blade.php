@extends('layout.user')

@section('title', 'Masuk — Fakhrul Studio')

@section('content')
    @php
        $roleDipilih = request('role') === 'admin' ? 'admin' : 'user';
    @endphp

    <div class="auth-wrapper">
        <div class="auth-card">
            <!-- Switcher Tab Peran: Pembeli vs Admin -->
            <div class="d-flex p-1 rounded-pill mb-4" style="background: var(--pv-surface-container);">
                <button type="button" id="tabPembeli" onclick="pilihModeLogin('user')"
                        class="flex-grow-1 border-0 py-2 rounded-pill fw-bold small transition-all"
                        style="font-size: 12.5px;">
                    <span class="material-symbols-outlined me-1" style="font-size: 16px;">shopping_bag</span>
                    Pembeli (User)
                </button>
                <button type="button" id="tabAdmin" onclick="pilihModeLogin('admin')"
                        class="flex-grow-1 border-0 py-2 rounded-pill fw-bold small transition-all"
                        style="font-size: 12.5px;">
                    <span class="material-symbols-outlined me-1" style="font-size: 16px;">admin_panel_settings</span>
                    Admin (Penjual)
                </button>
            </div>

            <div class="text-center mb-4">
                <span class="pv-brand-mark mb-3" style="width: 48px; height: 48px;">
                    <span class="material-symbols-outlined fs-3" id="loginRoleIcon">shopping_bag</span>
                </span>
                <h1 class="h4 fw-bold mb-1" id="loginTitle">Masuk sebagai Pembeli</h1>
                <p class="text-muted small mb-0" id="loginSubtitle">Masuk untuk berbelanja dan mengunduh poster digital 300 DPI</p>
            </div>

            @if (session('status'))
                <div class="alert alert-success small rounded-3">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           placeholder="nama@email.com"
                           class="form-control py-2 @error('email') is-invalid @enderror">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           placeholder="Masukkan password"
                           class="form-control py-2 @error('password') is-invalid @enderror">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember_me" name="remember">
                        <label class="form-check-label small text-muted" for="remember_me">Ingat saya</label>
                    </div>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="small fw-semibold text-decoration-none" style="color: var(--pv-primary);">
                            Lupa password?
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn-pv-primary w-100 py-2.5" id="loginSubmitBtn">
                    <span class="material-symbols-outlined" style="font-size: 18px;">login</span>
                    <span id="loginSubmitText">Masuk sebagai Pembeli</span>
                </button>
            </form>

            <!-- Akun Demo Cepat -->
            <div class="mt-3 p-3 rounded-3 small" style="background: var(--pv-surface-low); border: 1px dashed var(--pv-outline-variant);">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="fw-bold" style="color: var(--pv-primary);" id="demoLabel">Akun Demo Pembeli:</span>
                    <button type="button" onclick="isiAkunDemo()" class="btn btn-sm py-0.5 px-2 fw-semibold"
                            style="background: var(--pv-surface-high); color: var(--pv-primary); font-size: 11px;">
                        Isi Otomatis
                    </button>
                </div>
                <div id="demoCreds">
                    <code>pembeli@posterlynk.test</code> / <code>password</code>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top text-center small text-muted" id="registerPrompt">
                Belum punya akun pembeli?
                <a href="{{ route('register') }}" class="fw-bold text-decoration-none" style="color: var(--pv-primary);">Daftar Gratis</a>
            </div>

            <div class="mt-2 text-center">
                <a href="{{ route('portal') }}" class="small text-muted text-decoration-none">
                    &larr; Kembali ke Halaman Pilih Peran
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let modeAktif = @json($roleDipilih);

    function pilihModeLogin(mode) {
        modeAktif = mode;
        const tabPembeli = document.getElementById('tabPembeli');
        const tabAdmin   = document.getElementById('tabAdmin');
        const icon       = document.getElementById('loginRoleIcon');
        const title      = document.getElementById('loginTitle');
        const subtitle   = document.getElementById('loginSubtitle');
        const btnText    = document.getElementById('loginSubmitText');
        const demoLabel  = document.getElementById('demoLabel');
        const demoCreds  = document.getElementById('demoCreds');
        const regPrompt  = document.getElementById('registerPrompt');

        if (mode === 'admin') {
            tabAdmin.style.background = 'var(--pv-primary)';
            tabAdmin.style.color = '#ffffff';
            tabPembeli.style.background = 'transparent';
            tabPembeli.style.color = 'var(--pv-on-surface-variant)';

            icon.textContent = 'admin_panel_settings';
            title.textContent = 'Masuk sebagai Admin (Penjual)';
            subtitle.textContent = 'Kelola katalog poster, 4 jenis kategori, pengguna & pesanan';
            btnText.textContent = 'Masuk ke Portal Admin';
            demoLabel.textContent = 'Akun Demo Admin (Penjual):';
            demoCreds.innerHTML = '<code>admin@posterlynk.test</code> / <code>password</code>';
            regPrompt.style.display = 'none';
        } else {
            tabPembeli.style.background = 'var(--pv-primary-container)';
            tabPembeli.style.color = '#ffffff';
            tabAdmin.style.background = 'transparent';
            tabAdmin.style.color = 'var(--pv-on-surface-variant)';

            icon.textContent = 'shopping_bag';
            title.textContent = 'Masuk sebagai Pembeli (User)';
            subtitle.textContent = 'Belanja poster digital 300 DPI & unduh instan setelah checkout';
            btnText.textContent = 'Masuk sebagai Pembeli';
            demoLabel.textContent = 'Akun Demo Pembeli (User):';
            demoCreds.innerHTML = '<code>pembeli@posterlynk.test</code> / <code>password</code>';
            regPrompt.style.display = 'block';
        }
    }

    function isiAkunDemo() {
        document.getElementById('email').value = modeAktif === 'admin'
            ? 'admin@posterlynk.test'
            : 'pembeli@posterlynk.test';
        document.getElementById('password').value = 'password';
    }

    pilihModeLogin(modeAktif);
</script>
@endpush
