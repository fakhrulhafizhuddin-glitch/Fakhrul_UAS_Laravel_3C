@extends('layout.user')

@section('title', 'Profil Saya — Fakhrul Studio')

@section('content')
    <section class="py-4 py-md-5">
        <div class="pv-container" style="max-width: 760px;">
            <div class="mb-4">
                <h1 class="h3 fw-bold mb-1">Pengaturan Profil</h1>
                <p class="text-muted small mb-0">
                    Role akun Anda:
                    <span class="badge rounded-pill text-bg-primary ms-1">{{ Auth::user()->isAdmin() ? 'Admin' : 'Pembeli (User)' }}</span>
                </p>
            </div>

            @if (session('status') === 'profile-updated')
                <div class="alert alert-success rounded-3 border-0 shadow-sm">Profil berhasil diperbarui.</div>
            @elseif (session('status') === 'password-updated')
                <div class="alert alert-success rounded-3 border-0 shadow-sm">Password berhasil diubah.</div>
            @endif

            <!-- Update Profil -->
            <div class="pv-card p-4 mb-4">
                <h5 class="fw-bold mb-1">Informasi Akun</h5>
                <p class="text-muted small mb-3">Perbarui nama dan alamat email akun Anda.</p>

                <form method="post" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold small">Nama</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                               class="form-control @error('name') is-invalid @enderror">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold small">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                               class="form-control @error('email') is-invalid @enderror">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn-pv-primary">Simpan Perubahan</button>
                </form>
            </div>

            <!-- Update Password -->
            <div class="pv-card p-4 mb-4">
                <h5 class="fw-bold mb-1">Ubah Password</h5>
                <p class="text-muted small mb-3">Gunakan password yang kuat demi keamanan akun Anda.</p>

                <form method="post" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-semibold small">Password Saat Ini</label>
                        <input id="current_password" name="current_password" type="password"
                               class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif">
                        @if($errors->updatePassword->has('current_password'))
                            <div class="invalid-feedback">{{ $errors->updatePassword->first('current_password') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold small">Password Baru</label>
                        <input id="password" name="password" type="password"
                               class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif">
                        @if($errors->updatePassword->has('password'))
                            <div class="invalid-feedback">{{ $errors->updatePassword->first('password') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label fw-semibold small">Konfirmasi Password Baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="form-control">
                    </div>

                    <button type="submit" class="btn-pv-primary">Perbarui Password</button>
                </form>
            </div>
        </div>
    </section>
@endsection
