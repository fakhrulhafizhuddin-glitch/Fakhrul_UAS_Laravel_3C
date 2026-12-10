@extends('layout.user')

@section('title', '403 Akses Ditolak — Fakhrul Studio')

@section('content')
    <section class="py-5">
        <div class="pv-container">
            <div class="pv-card p-5 text-center mx-auto" style="max-width: 540px;">
                <div class="display-1 fw-bold mb-2" style="color: var(--pv-error);">403</div>
                <h2 class="h4 fw-bold mb-2">Akses Ditolak</h2>
                <p class="text-muted mb-4">
                    {{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk membuka halaman ini.' }}
                </p>
                <div class="d-flex justify-content-center flex-wrap gap-2">
                    <a href="{{ route('user.beranda') }}" class="btn-pv-primary">
                        <span class="material-symbols-outlined" style="font-size: 18px;">home</span> Kembali ke Beranda
                    </a>
                    @auth
                        @if (Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn-pv-secondary">
                                <span class="material-symbols-outlined" style="font-size: 18px;">dashboard</span> Portal Admin
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </section>
@endsection
