<article class="pv-poster-card">
    <div class="pv-matte-frame">
        <a href="{{ route('user.poster.show', $item) }}" class="pv-poster-viewport">
            <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" loading="lazy">

            @if ($item->stok_lisensi <= 0)
                <span class="pv-badge-tag bg-danger text-white">Habis</span>
            @else
                <span class="pv-badge-tag text-white" style="background: {{ $item->warna_kategori }};">
                    {{ $item->kategori->nama_kategori }}
                </span>
            @endif

            <div class="pv-quick-overlay">
                <span class="btn btn-light btn-sm fw-semibold px-3 py-2 rounded-2 shadow d-inline-flex align-items-center gap-1" style="font-size: 12px;">
                    <span class="material-symbols-outlined" style="font-size: 16px;">visibility</span>
                    Lihat Detail
                </span>
            </div>
        </a>
    </div>

    <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between gap-2">
        <div>
            <div class="d-flex align-items-center justify-content-between mb-1" style="font-size: 11px;">
                <span class="text-uppercase fw-bold" style="color: var(--pv-primary); letter-spacing: 0.04em;">
                    Poster {{ $item->kategori->nama_kategori }}
                </span>
                <span class="fw-semibold d-inline-flex align-items-center gap-1" style="color: #d97706;">
                    <span class="material-symbols-outlined filled" style="font-size: 14px;">star</span> 4.9
                </span>
            </div>

            <a href="{{ route('user.poster.show', $item) }}" class="pv-card-title" title="{{ $item->judul }}">
                {{ $item->judul }}
            </a>
            <div class="text-muted mt-1 text-truncate" style="font-size: 12.5px;">oleh {{ $item->desainer }}</div>
        </div>

        <div class="d-flex flex-wrap gap-1 my-1">
            <span class="pv-spec-chip">PDF</span>
            <span class="pv-spec-chip">PNG</span>
            <span class="pv-spec-chip pv-spec-chip-primary">300 DPI</span>
            <span class="pv-spec-chip">{{ Str::before($item->ukuran, ' ') }}</span>
        </div>

        <div class="pt-2 border-top">
            <div class="d-flex align-items-baseline justify-content-between mb-2">
                <div class="fw-bold font-display" style="font-size: 16px; color: var(--pv-on-surface);">{{ $item->harga_format }}</div>
                <div class="text-muted" style="font-size: 11px;">{{ $item->stok_lisensi }} lisensi</div>
            </div>

            @auth
                @if (Auth::user()->isPembeli() && $item->stok_lisensi > 0)
                    <div class="d-flex gap-1.5">
                        <form action="{{ route('user.keranjang.store', $item) }}" method="POST" class="flex-grow-1">
                            @csrf
                            <button type="submit" class="btn-pv-soft w-100 py-2 px-2" style="font-size: 11.5px;" title="Masukkan ke Keranjang">
                                <span class="material-symbols-outlined" style="font-size: 15px;">add_shopping_cart</span>
                                + Keranjang
                            </button>
                        </form>
                        <form action="{{ route('user.keranjang.store', $item) }}" method="POST" class="flex-grow-1">
                            @csrf
                            <input type="hidden" name="beli_sekarang" value="1">
                            <button type="submit" class="btn-pv-primary w-100 py-2 px-2" style="font-size: 11.5px;">
                                <span class="material-symbols-outlined" style="font-size: 15px;">payments</span>
                                Beli
                            </button>
                        </form>
                    </div>
                @elseif (Auth::user()->isAdmin())
                    <a href="{{ route('user.poster.show', $item) }}" class="btn-pv-soft w-100 py-2 px-3" style="font-size: 12px;">
                        Lihat Detail
                    </a>
                @else
                    <button type="button" class="btn btn-secondary w-100 py-2" style="font-size: 12px;" disabled>Lisensi Habis</button>
                @endif
            @else
                <div class="d-flex gap-1.5">
                    <a href="{{ route('login', ['role' => 'user']) }}" class="btn-pv-soft flex-grow-1 py-2 px-2" style="font-size: 11.5px;" title="Masuk untuk tambah ke keranjang">
                        <span class="material-symbols-outlined" style="font-size: 15px;">add_shopping_cart</span>
                        + Keranjang
                    </a>
                    <a href="{{ route('user.poster.show', $item) }}" class="btn-pv-primary flex-grow-1 py-2 px-2" style="font-size: 11.5px;">
                        <span class="material-symbols-outlined" style="font-size: 15px;">payments</span>
                        Beli
                    </a>
                </div>
            @endauth
        </div>
    </div>
</article>
