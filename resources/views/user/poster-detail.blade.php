@extends('layout.user')

@section('title', $poster->judul . ' — Fakhrul Studio')

@section('content')
    <section class="py-4">
        <div class="pv-container">
            <!-- Breadcrumb & Verification Pill -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <nav class="d-flex align-items-center gap-1 small text-muted fw-semibold">
                    <a href="{{ route('user.beranda') }}" class="text-decoration-none text-muted">Beranda</a>
                    <span class="material-symbols-outlined" style="font-size: 16px;">chevron_right</span>
                    <a href="{{ route('user.katalog', ['kategori' => $poster->kategori->slug]) }}" class="text-decoration-none text-muted">
                        Poster {{ $poster->kategori->nama_kategori }}
                    </a>
                    <span class="material-symbols-outlined" style="font-size: 16px;">chevron_right</span>
                    <span class="text-dark text-truncate" style="max-width: 280px;">{{ $poster->judul }}</span>
                </nav>

                <span class="d-inline-flex align-items-center gap-1 px-3 py-1 rounded-pill fw-semibold"
                      style="background: var(--pv-surface-high); color: var(--pv-on-surface); font-size: 11.5px;">
                    <span class="material-symbols-outlined filled text-primary" style="font-size: 15px;">verified</span>
                    Karya Original Fakhrul Studio &bull; 300 DPI
                </span>
            </div>

            <!-- 7/5 Split Workspace -->
            <div class="row g-4 align-items-start">
                <!-- Left 7 cols: Exhibition Preview + Technical Specs -->
                <div class="col-lg-7 d-flex flex-column gap-4">
                    <div class="pv-card p-3 p-md-4">
                        <div class="position-relative rounded-3 overflow-hidden d-flex align-items-center justify-content-center p-3 p-md-4"
                             style="background: var(--pv-surface-low); min-height: 420px;">
                            <img src="{{ $poster->gambar_url }}" alt="{{ $poster->judul }}"
                                 class="img-fluid rounded-2 shadow" style="max-height: 540px; object-fit: contain;">

                            <div class="position-absolute top-0 start-0 m-3 px-2.5 py-1 rounded-2 bg-white shadow-sm d-inline-flex align-items-center gap-1 fw-semibold" style="font-size: 11px;">
                                <span class="material-symbols-outlined text-primary" style="font-size: 15px;">aspect_ratio</span>
                                {{ $poster->ukuran }}
                            </div>
                            <div class="position-absolute top-0 end-0 m-3 px-2.5 py-1 rounded-2 text-white d-inline-flex align-items-center gap-1 fw-semibold"
                                 style="background: rgba(40, 48, 68, 0.85); font-size: 11px;">
                                <span class="material-symbols-outlined" style="font-size: 15px;">zoom_in</span>
                                300 DPI Ready
                            </div>
                            <div class="position-absolute bottom-0 end-0 m-3 px-2.5 py-1 rounded-2 bg-white shadow-sm text-muted d-inline-flex align-items-center gap-1 fw-semibold" style="font-size: 11px;">
                                <span class="material-symbols-outlined text-primary" style="font-size: 15px;">security</span>
                                SKU {{ $poster->sku }}
                            </div>
                        </div>

                        <div class="row g-2 mt-3">
                            <div class="col-4">
                                <div class="p-2.5 rounded-2 d-flex align-items-center gap-2" style="background: var(--pv-surface-low);">
                                    <span class="material-symbols-outlined text-primary">picture_as_pdf</span>
                                    <div>
                                        <div class="fw-bold" style="font-size: 12px;">Print PDF</div>
                                        <div class="text-muted" style="font-size: 11px;">Siap Cetak</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2.5 rounded-2 d-flex align-items-center gap-2" style="background: var(--pv-surface-low);">
                                    <span class="material-symbols-outlined text-primary">polyline</span>
                                    <div>
                                        <div class="fw-bold" style="font-size: 12px;">High-Res Master</div>
                                        <div class="text-muted" style="font-size: 11px;">Tajam Skala Besar</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2.5 rounded-2 d-flex align-items-center gap-2" style="background: var(--pv-surface-low);">
                                    <span class="material-symbols-outlined text-primary">photo_library</span>
                                    <div>
                                        <div class="fw-bold" style="font-size: 12px;">Lossless JPEG/PNG</div>
                                        <div class="text-muted" style="font-size: 11px;">300 DPI CMYK/RGB</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pv-card p-4">
                        <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-3">
                            <div>
                                <span class="text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.06em; color: var(--pv-primary);">
                                    Poster {{ $poster->kategori->nama_kategori }}
                                </span>
                                <h1 class="h3 fw-bold mt-1 mb-1">{{ $poster->judul }}</h1>
                                <p class="text-muted small mb-0">{{ $poster->deskripsi }}</p>
                            </div>
                            <div class="p-2.5 rounded-3 d-flex align-items-center gap-2" style="background: var(--pv-surface-container);">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-white fw-bold"
                                      style="width: 36px; height: 36px; background: var(--pv-primary-container); font-size: 12px;">
                                    FS
                                </span>
                                <div>
                                    <div class="fw-bold small d-flex align-items-center gap-1">
                                        {{ $poster->desainer }}
                                        <span class="material-symbols-outlined filled text-primary" style="font-size: 14px;">check_circle</span>
                                    </div>
                                    <div class="text-muted" style="font-size: 11.5px;">Fakhrul Studio Official</div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="text-uppercase fw-bold text-muted mb-2" style="font-size: 11px; letter-spacing: 0.05em;">
                                Spesifikasi Teknis &amp; Harga
                            </div>
                            <div class="row g-2">
                                <div class="col-6 col-sm-3">
                                    <div class="p-2.5 rounded-2" style="background: var(--pv-surface-low);">
                                        <div class="text-muted" style="font-size: 11px;">Harga</div>
                                        <div class="fw-bold" style="font-size: 13px; color: var(--pv-primary);">{{ $poster->harga_format }}</div>
                                    </div>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <div class="p-2.5 rounded-2" style="background: var(--pv-surface-low);">
                                        <div class="text-muted" style="font-size: 11px;">Format File</div>
                                        <div class="fw-bold" style="font-size: 12px;">{{ $poster->format_file }}</div>
                                    </div>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <div class="p-2.5 rounded-2" style="background: var(--pv-surface-low);">
                                        <div class="text-muted" style="font-size: 11px;">Ukuran Cetak</div>
                                        <div class="fw-bold" style="font-size: 12px;">{{ $poster->ukuran }}</div>
                                    </div>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <div class="p-2.5 rounded-2" style="background: var(--pv-surface-low);">
                                        <div class="text-muted" style="font-size: 11px;">Kuota Lisensi</div>
                                        <div class="fw-bold" style="font-size: 12px;">
                                            {{ $poster->stok_lisensi > 0 ? $poster->stok_lisensi . ' Tersedia' : 'Habis' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex flex-column flex-sm-row gap-2">
                            @guest
                                <a href="{{ route('login', ['role' => 'user']) }}" class="btn-pv-primary flex-grow-1 py-3">
                                    <span class="material-symbols-outlined" style="font-size: 19px;">login</span>
                                    Masuk sebagai Pembeli untuk Beli &amp; Bayar
                                </a>
                            @endguest

                            @auth
                                @if (Auth::user()->isPembeli())
                                    @if ($poster->stok_lisensi > 0)
                                        <form action="{{ route('user.keranjang.store', $poster) }}" method="POST" class="flex-grow-1">
                                            @csrf
                                            <button type="submit" class="btn-pv-soft w-100 py-3">
                                                <span class="material-symbols-outlined" style="font-size: 19px;">add_shopping_cart</span>
                                                Tambah ke Keranjang
                                            </button>
                                        </form>
                                        <form action="{{ route('user.keranjang.store', $poster) }}" method="POST" class="flex-grow-1">
                                            @csrf
                                            <input type="hidden" name="beli_sekarang" value="1">
                                            <button type="submit" class="btn-pv-primary w-100 py-3">
                                                <span class="material-symbols-outlined" style="font-size: 19px;">payments</span>
                                                Beli &amp; Bayar Sekarang
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" class="btn btn-secondary w-100 py-3" disabled>Kuota Lisensi Habis</button>
                                    @endif
                                @else
                                    <a href="{{ route('admin.poster.edit', $poster) }}" class="btn-pv-primary flex-grow-1 py-3">
                                        <span class="material-symbols-outlined" style="font-size: 19px;">edit</span>
                                        Edit Poster (Mode Admin)
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>

                <!-- Right 5 cols: Sticky Keranjang & Pembayaran -->
                <div class="col-lg-5">
                    <div class="pv-card p-4 position-sticky" style="top: 165px;">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="material-symbols-outlined text-primary fs-4">shopping_bag</span>
                                <h2 class="h5 fw-bold mb-0">Keranjang &amp; Checkout</h2>
                            </div>
                            @auth
                                @if (Auth::user()->isPembeli())
                                    <span class="badge rounded-pill px-2.5 py-1 fw-semibold"
                                          style="background: var(--pv-secondary-container); color: var(--pv-on-secondary-container);">
                                        {{ $cartItems->sum('jumlah') }} Item
                                    </span>
                                @endif
                            @endauth
                        </div>

                        @guest
                            <div class="p-4 rounded-3 text-center mb-3" style="background: var(--pv-surface-low);">
                                <span class="material-symbols-outlined fs-1 text-primary mb-2">shopping_cart_checkout</span>
                                <div class="fw-bold mb-1">Masuk sebagai Pembeli</div>
                                <p class="text-muted small mb-3">Silakan masuk menggunakan akun <strong>Pembeli (User)</strong> untuk menambahkan poster ke keranjang, membayar, dan mengunduh file 300 DPI.</p>
                                <div class="d-flex gap-2 justify-content-center">
                                    <a href="{{ route('login', ['role' => 'user']) }}" class="btn-pv-primary py-2 px-4">Masuk Pembeli</a>
                                    <a href="{{ route('register') }}" class="btn-pv-secondary py-2 px-4">Daftar</a>
                                </div>
                            </div>
                        @elseif (Auth::user()->isAdmin())
                            <div class="p-4 rounded-3 text-center mb-3" style="background: var(--pv-surface-low);">
                                <span class="material-symbols-outlined fs-1 text-primary mb-2">admin_panel_settings</span>
                                <div class="fw-bold mb-1">Anda Login Sebagai Admin</div>
                                <p class="text-muted small mb-3">Fitur keranjang dan pembayaran hanya aktif untuk akun <strong>Pembeli (User)</strong>. Logout dan masuk sebagai Pembeli untuk mencoba checkout.</p>
                                <a href="{{ route('admin.poster.index') }}" class="btn-pv-primary py-2 px-4">Kelola Katalog Admin</a>
                            </div>
                        @else
                            @if (count($cartItems) === 0)
                                <div class="p-4 rounded-3 text-center mb-3" style="background: var(--pv-surface-low);">
                                    <span class="material-symbols-outlined fs-2 text-muted mb-1">shopping_bag</span>
                                    <div class="fw-semibold small">Keranjang masih kosong</div>
                                    <p class="text-muted mb-0" style="font-size: 12px;">Klik <strong>Tambah ke Keranjang</strong> atau <strong>Beli &amp; Bayar Sekarang</strong> di sebelah kiri.</p>
                                </div>
                            @else
                                <div class="d-flex flex-column gap-2 mb-3">
                                    @foreach ($cartItems as $cItem)
                                        <div class="p-2.5 rounded-3 d-flex align-items-start gap-2.5 position-relative" style="background: var(--pv-surface-low);">
                                            <img src="{{ $cItem->poster->gambar_url }}" alt="{{ $cItem->poster->judul }}"
                                                 class="rounded-2 shrink-0" style="width: 54px; height: 70px; object-fit: cover;">
                                            <div class="flex-grow-1 overflow-hidden pe-4">
                                                <div class="fw-bold small text-truncate">{{ $cItem->poster->judul }}</div>
                                                <div class="text-muted" style="font-size: 11.5px;">{{ $cItem->poster->kategori->nama_kategori }} &bull; {{ $cItem->jumlah }} lisensi</div>
                                                <div class="fw-bold small mt-1" style="color: var(--pv-primary);">
                                                    Rp {{ number_format($cItem->poster->harga * $cItem->jumlah, 0, ',', '.') }}
                                                </div>
                                            </div>
                                            <form action="{{ route('user.keranjang.destroy', $cItem) }}" method="POST" class="position-absolute top-0 end-0 m-1">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm text-muted p-1" title="Hapus">
                                                    <span class="material-symbols-outlined" style="font-size: 16px;">delete</span>
                                                </button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="border-top pt-3 mb-3">
                                    <div class="d-flex justify-content-between small text-muted mb-1">
                                        <span>Subtotal ({{ $cartItems->sum('jumlah') }} Poster)</span>
                                        <span>Rp {{ number_format($cartTotal, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-baseline pt-2 border-top">
                                        <span class="fw-bold">Total Bayar</span>
                                        <div class="h4 fw-bold mb-0" style="color: var(--pv-primary);">Rp {{ number_format($cartTotal, 0, ',', '.') }}</div>
                                    </div>
                                </div>

                                <a href="{{ route('user.keranjang.index') }}" class="btn-pv-primary w-100 py-3">
                                    <span class="material-symbols-outlined" style="font-size: 18px;">payments</span>
                                    Lanjut ke Pembayaran (Rp {{ number_format($cartTotal, 0, ',', '.') }})
                                </a>
                            @endif
                        @endguest

                        <div class="mt-3 pt-3 border-top text-center">
                            <div class="text-uppercase text-muted fw-semibold mb-2" style="font-size: 10px; letter-spacing: 0.07em;">
                                Metode Pembayaran Tersedia
                            </div>
                            <div class="d-flex flex-wrap justify-content-center gap-1.5">
                                <span class="pv-spec-chip">QRIS</span>
                                <span class="pv-spec-chip">GOPAY</span>
                                <span class="pv-spec-chip">OVO</span>
                                <span class="pv-spec-chip">DANA</span>
                                <span class="pv-spec-chip">VA BANK</span>
                            </div>
                        </div>

                        <div class="mt-3 p-3 rounded-3 d-flex align-items-center gap-2.5" style="background: var(--pv-surface-high);">
                            <span class="material-symbols-outlined text-primary">all_inclusive</span>
                            <div style="font-size: 12px; color: var(--pv-on-surface);">
                                File tersimpan permanen di halaman <strong>Pesanan Saya</strong> untuk diunduh ulang kapan saja dalam 300 DPI.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Posters -->
            @if (count($posterTerkait) > 0)
                <div class="mt-5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="fw-bold mb-0">Poster {{ $poster->kategori->nama_kategori }} Lainnya</h4>
                        <a href="{{ route('user.katalog', ['kategori' => $poster->kategori->slug]) }}" class="small fw-semibold text-decoration-none" style="color: var(--pv-primary);">
                            Lihat semua &rarr;
                        </a>
                    </div>
                    <div class="row g-4">
                        @foreach ($posterTerkait as $item)
                            <div class="col-sm-6 col-lg-3">
                                @include('user._poster-card', ['item' => $item])
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
