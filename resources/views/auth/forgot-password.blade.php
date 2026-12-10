@extends('layout.user')

@section('title', 'Lupa Password — Fakhrul Studio')

@section('content')
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="text-center mb-4">
                <span class="pv-brand-mark mb-3" style="width: 48px; height: 48px;">
                    <span class="material-symbols-outlined fs-3">key</span>
                </span>
                <h1 class="h4 fw-bold mb-1">Reset Password</h1>
                <p class="text-muted small mb-0">Masukkan email terdaftar Anda untuk menerima tautan reset password.</p>
            </div>

            @if (session('status'))
                <div class="alert alert-success small rounded-3">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-4">
                    <label for="email" class="form-label fw-semibold small">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="form-control py-2 @error('email') is-invalid @enderror">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn-pv-primary w-100 py-2.5">Kirim Tautan Reset</button>
            </form>

            <div class="mt-4 pt-3 border-top text-center small">
                <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: var(--pv-primary);">&larr; Kembali ke Halaman Masuk</a>
            </div>
        </div>
    </div>
@endsection
