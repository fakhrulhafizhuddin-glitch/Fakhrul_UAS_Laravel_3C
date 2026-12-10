@extends('layout.user')

@section('title', 'Buat Password Baru — Fakhrul Studio')

@section('content')
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="text-center mb-4">
                <h1 class="h4 fw-bold mb-1">Buat Password Baru</h1>
                <p class="text-muted small mb-0">Atur ulang password akun Fakhrul Studio Anda</p>
            </div>

            <form method="POST" action="{{ route('password.store') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus
                           class="form-control py-2 @error('email') is-invalid @enderror">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">Password Baru</label>
                    <input id="password" type="password" name="password" required
                           class="form-control py-2 @error('password') is-invalid @enderror">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-semibold small">Konfirmasi Password Baru</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                           class="form-control py-2">
                </div>

                <button type="submit" class="btn-pv-primary w-100 py-2.5">Simpan Password Baru</button>
            </form>
        </div>
    </div>
@endsection
