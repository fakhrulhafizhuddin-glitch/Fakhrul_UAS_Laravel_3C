@extends('layout.user')

@section('title', 'Katalog Poster Digital — Fakhrul Studio')

@section('content')
    <section class="py-4 py-md-5">
        <div class="pv-container">
            <div class="pv-card p-4 mb-4">
                <div class="row g-3 align-items-center">
                    <div class="col-lg-5">
                        <div class="text-uppercase fw-bold small mb-1" style="color: var(--pv-primary); letter-spacing: 0.06em;">KATALOG DIGITAL</div>
                        <h1 class="h3 fw-bold mb-1">Koleksi Poster Digital</h1>
                        <p class="text-muted small mb-0">
                            Telusuri seluruh koleksi poster Ilustrasi, Infografis, Publik, dan Ilmiah siap cetak 300 DPI.
                        </p>
                    </div>
                    <div class="col-lg-7">
                        <form action="{{ route('user.katalog') }}" method="GET" class="row g-2">
                            @if ($kategoriAktif)
                                <input type="hidden" name="kategori" value="{{ $kategoriAktif }}">
                            @endif
                            <div class="col-sm-5">
                                <input type="text" name="q" value="{{ request('q') }}" class="form-control border-0 py-2"
                                       style="background: var(--pv-surface-low); font-size: 13.5px;"
                                       placeholder="Cari judul atau desainer...">
                            </div>
                            <div class="col-sm-3">
                                <select name="harga" class="form-select border-0 py-2" style="background: var(--pv-surface-container); font-size: 13px; font-weight: 600;" onchange="this.form.submit()">
                                    <option value="all" @selected($hargaRange === 'all')>Semua Harga</option>
                                    <option value="under50" @selected($hargaRange === 'under50')>&lt; Rp 50rb</option>
                                    <option value="50to70" @selected($hargaRange === '50to70')>Rp 50rb–70rb</option>
                                    <option value="over70" @selected($hargaRange === 'over70')>&gt; Rp 70rb</option>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <select name="urut" class="form-select border-0 py-2" style="background: var(--pv-surface-container); font-size: 13px; font-weight: 600;" onchange="this.form.submit()">
                                    <option value="terbaru" @selected($urutan === 'terbaru')>Terbaru</option>
                                    <option value="termurah" @selected($urutan === 'termurah')>Termurah</option>
                                    <option value="termahal" @selected($urutan === 'termahal')>Termahal</option>
                                </select>
                            </div>
                            <div class="col-sm-1 d-grid">
                                <button type="submit" class="btn-pv-primary py-2 px-2">
                                    <span class="material-symbols-outlined" style="font-size: 18px;">search</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('user.katalog', request()->only(['q', 'harga', 'urut'])) }}"
                       class="pv-cat-tab {{ ! $kategoriAktif ? 'active' : '' }}">
                        Semua Jenis
                    </a>
                    @foreach ($kategoriList as $kat)
                        <a href="{{ route('user.katalog', array_merge(request()->only(['q', 'harga', 'urut']), ['kategori' => $kat->slug])) }}"
                           class="pv-cat-tab {{ $kategoriAktif === $kat->slug ? 'active' : '' }}">
                            Poster {{ $kat->nama_kategori }} <span class="opacity-75">({{ $kat->poster_count }})</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="row g-4">
                @forelse ($poster as $item)
                    <div class="col-sm-6 col-lg-4 col-xl-3">
                        @include('user._poster-card', ['item' => $item])
                    </div>
                @empty
                    <div class="col-12">
                        <div class="pv-card p-5 text-center">
                            <span class="material-symbols-outlined fs-1 text-muted mb-2">search_off</span>
                            <h5 class="fw-bold">Poster tidak ditemukan</h5>
                            <p class="text-muted small mb-3">Coba kata kunci lain atau tampilkan semua kategori poster.</p>
                            <a href="{{ route('user.katalog') }}" class="btn-pv-primary">Reset Pencarian</a>
                        </div>
                    </div>
                @endforelse
            </div>

            @if ($poster->hasPages())
                <div class="mt-5 d-flex justify-content-center">
                    {{ $poster->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
