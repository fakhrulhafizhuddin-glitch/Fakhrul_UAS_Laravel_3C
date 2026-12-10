@extends('layout.user')

@section('title', 'Daftar Akun Pembeli — Fakhrul Studio')

@section('content')
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="text-center mb-4">
                <span class="pv-brand-mark mb-3" style="width: 48px; height: 48px;">
                    <span class="material-symbols-outlined fs-3">person_add</span>
                </span>
                <h1 class="h4 fw-bold mb-1">Buat Akun Pembeli</h1>
                <p class="text-muted small mb-0">Daftar gratis untuk mengoleksi dan mengunduh poster digital 300 DPI</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold small">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                           placeholder="Contoh: Budi Santoso"
                           class="form-control py-2 @error('name') is-invalid @enderror">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                           placeholder="nama@email.com"
                           class="form-control py-2 @error('email') is-invalid @enderror">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                           placeholder="Minimal 8 karakter"
                           class="form-control py-2 @error('password') is-invalid @enderror">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-semibold small">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                           placeholder="Ulangi password"
                           class="form-control py-2">
                </div>

                <button type="submit" class="btn-pv-primary w-100 py-2.5">
                    <span class="material-symbols-outlined" style="font-size: 18px;">check_circle</span> Daftar Sekarang
                </button>
            </form>

            <div class="mt-4 pt-3 border-top text-center small text-muted">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="fw-bold text-decoration-none" style="color: var(--pv-primary);">Masuk di sini</a>
            </div>
        </div>
    </div>
@endsection
