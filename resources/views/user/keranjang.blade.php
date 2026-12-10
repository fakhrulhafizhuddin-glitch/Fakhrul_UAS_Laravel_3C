@extends('layout.user')

@section('title', 'Keranjang & Pembayaran — Fakhrul Studio')

@section('content')
    <section class="py-4 py-md-5">
        <div class="pv-container">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <div class="text-uppercase fw-bold small mb-1" style="color: var(--pv-primary); letter-spacing: 0.06em;">CHECKOUT &amp; PEMBAYARAN</div>
                    <h1 class="h3 fw-bold mb-1">Keranjang Belanja</h1>
                    <p class="text-muted small mb-0">Atur jumlah poster, pilih metode pembayaran, lalu klik <strong>Bayar Sekarang</strong> untuk unduh instan.</p>
                </div>
                <a href="{{ route('user.katalog') }}" class="btn-pv-secondary">
                    <span class="material-symbols-outlined" style="font-size: 18px;">arrow_back</span> Lanjut Belanja
                </a>
            </div>

            @if (count($items) === 0)
                <div class="pv-card p-5 text-center">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                         style="width: 72px; height: 72px; background: var(--pv-surface-high); color: var(--pv-primary);">
                        <span class="material-symbols-outlined fs-1">shopping_bag</span>
                    </div>
                    <h4 class="fw-bold mb-2">Keranjang Anda Masih Kosong</h4>
                    <p class="text-muted small mb-4">Silakan pilih poster Ilustrasi, Infografis, Publik, atau Ilmiah dari katalog Fakhrul Studio.</p>
                    <a href="{{ route('user.katalog') }}" class="btn-pv-primary px-4">
                        <span class="material-symbols-outlined" style="font-size: 18px;">explore</span> Jelajahi Katalog
                    </a>
                </div>
            @else
                <div class="row g-4 align-items-start">
                    <!-- Daftar Item Keranjang -->
                    <div class="col-lg-7">
                        <div class="pv-card p-3 p-md-4 d-flex flex-column gap-3">
                            <div class="d-flex justify-content-between align-items-center pb-2 border-bottom">
                                <span class="fw-bold">Daftar Poster ({{ $items->sum('jumlah') }} lisensi)</span>
                                <span class="small text-muted">Harga per lisensi digital 300 DPI</span>
                            </div>

                            @foreach ($items as $item)
                                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 p-3 rounded-3"
                                     style="background: var(--pv-surface-low);">
                                    <div class="d-flex align-items-center gap-3">
                                        <a href="{{ route('user.poster.show', $item->poster) }}">
                                            <img src="{{ $item->poster->gambar_url }}" alt="{{ $item->poster->judul }}"
                                                 class="rounded-2 border bg-white" style="width: 72px; height: 96px; object-fit: cover;">
                                        </a>
                                        <div>
                                            <span class="pv-spec-chip pv-spec-chip-primary mb-1">{{ $item->poster->kategori->nama_kategori }}</span>
                                            <a href="{{ route('user.poster.show', $item->poster) }}" class="d-block fw-bold text-dark text-decoration-none">
                                                {{ $item->poster->judul }}
                                            </a>
                                            <div class="small text-muted">{{ $item->poster->desainer }} &bull; {{ $item->poster->ukuran }}</div>
                                            <div class="fw-bold mt-1" style="color: var(--pv-primary);">
                                                {{ $item->poster->harga_format }}
                                                <span class="text-muted fw-normal small">&times; {{ $item->jumlah }} = Rp {{ number_format($item->poster->harga * $item->jumlah, 0, ',', '.') }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center gap-2 justify-content-between justify-content-sm-end shrink-0">
                                        <form action="{{ route('user.keranjang.update', $item) }}" method="POST" class="d-flex align-items-center gap-1">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="jumlah" value="{{ $item->jumlah }}" min="1"
                                                   max="{{ max(1, $item->poster->stok_lisensi) }}"
                                                   class="form-control form-control-sm text-center" style="width: 64px;">
                                            <button type="submit" class="btn-pv-soft py-1.5 px-2" title="Perbarui jumlah">
                                                <span class="material-symbols-outlined" style="font-size: 16px;">check</span>
                                            </button>
                                        </form>

                                        <form action="{{ route('user.keranjang.destroy', $item) }}" method="POST"
                                              onsubmit="return confirm('Hapus poster ini dari keranjang?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger py-1.5 px-2" title="Hapus">
                                                <span class="material-symbols-outlined" style="font-size: 16px;">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Ringkasan & Pilih Metode Pembayaran -->
                    <div class="col-lg-5">
                        <div class="pv-card p-4 position-sticky" style="top: 165px;">
                            <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                                <span class="material-symbols-outlined text-primary">payments</span>
                                Ringkasan &amp; Metode Bayar
                            </h5>

                            <div class="d-flex justify-content-between small text-muted mb-2">
                                <span>Subtotal ({{ $items->sum('jumlah') }} lisensi poster)</span>
                                <span>Rp {{ number_format($totalHarga, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between small text-muted mb-3">
                                <span>Biaya Layanan Digital</span>
                                <span class="fw-semibold" style="color: var(--pv-primary);">Gratis</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between align-items-baseline mb-4">
                                <span class="fw-bold">Total Pembayaran</span>
                                <span class="h3 fw-bold mb-0" style="color: var(--pv-primary);">Rp {{ number_format($totalHarga, 0, ',', '.') }}</span>
                            </div>

                            <!-- Pilihan Metode Pembayaran Interaktif -->
                            <div class="mb-4">
                                <label class="form-label fw-bold small mb-2">Pilih Metode Pembayaran</label>
                                <div class="d-flex flex-column gap-2">
                                    <label class="pv-license-card d-flex align-items-center justify-content-between p-3 mb-0">
                                        <div class="d-flex align-items-center gap-2.5">
                                            <input type="radio" name="metode_pilihan" value="QRIS Instan" checked class="form-check-input mt-0" onchange="ubahMetodeBayar(this.value)">
                                            <div>
                                                <div class="fw-bold small">QRIS Instan</div>
                                                <div class="text-muted" style="font-size: 11.5px;">Scan pakai GoPay, OVO, DANA, ShopeePay, m-Banking</div>
                                            </div>
                                        </div>
                                        <span class="material-symbols-outlined text-primary">qr_code_2</span>
                                    </label>

                                    <label class="pv-license-card d-flex align-items-center justify-content-between p-3 mb-0">
                                        <div class="d-flex align-items-center gap-2.5">
                                            <input type="radio" name="metode_pilihan" value="E-Wallet (GoPay / OVO / DANA)" class="form-check-input mt-0" onchange="ubahMetodeBayar(this.value)">
                                            <div>
                                                <div class="fw-bold small">E-Wallet (GoPay / OVO / DANA)</div>
                                                <div class="text-muted" style="font-size: 11.5px;">Transfer langsung ke dompet digital Fakhrul Studio</div>
                                            </div>
                                        </div>
                                        <span class="material-symbols-outlined text-primary">account_balance_wallet</span>
                                    </label>

                                    <label class="pv-license-card d-flex align-items-center justify-content-between p-3 mb-0">
                                        <div class="d-flex align-items-center gap-2.5">
                                            <input type="radio" name="metode_pilihan" value="Transfer Bank (VA)" class="form-check-input mt-0" onchange="ubahMetodeBayar(this.value)">
                                            <div>
                                                <div class="fw-bold small">Transfer Bank (Virtual Account)</div>
                                                <div class="text-muted" style="font-size: 11.5px;">BCA / Mandiri / BRI / BNI Virtual Account</div>
                                            </div>
                                        </div>
                                        <span class="material-symbols-outlined text-primary">account_balance</span>
                                    </label>
                                </div>
                            </div>

                            <button type="button" class="btn-pv-primary w-100 py-3" data-bs-toggle="modal" data-bs-target="#modalPembayaran">
                                <span class="material-symbols-outlined" style="font-size: 19px;">lock</span>
                                Bayar Sekarang (Rp {{ number_format($totalHarga, 0, ',', '.') }})
                            </button>
                            <p class="text-muted text-center small mt-2 mb-0">
                                Setelah konfirmasi pembayaran, file poster langsung siap diunduh di <strong>Pesanan Saya</strong>.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- MODAL PEMBAYARAN INTERAKTIF FAKHRUL STUDIO -->
                <div class="modal fade" id="modalPembayaran" tabindex="-1" aria-labelledby="modalPembayaranLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
                            <div class="modal-header border-0 text-white px-4 py-3" style="background: linear-gradient(90deg, var(--pv-primary), var(--pv-primary-container));">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="material-symbols-outlined">verified_user</span>
                                    <div>
                                        <div class="small" style="opacity: 0.85; font-size: 11px;">FAKHRUL STUDIO PAYMENT</div>
                                        <h5 class="modal-title fw-bold fs-6 mb-0" id="modalPembayaranLabel">Selesaikan Pembayaran Anda</h5>
                                    </div>
                                </div>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>

                            <form action="{{ route('user.checkout') }}" method="POST">
                                @csrf
                                <input type="hidden" name="metode_pembayaran" id="inputMetodePembayaran" value="QRIS Instan">

                                <div class="modal-body p-4">
                                    <div class="p-3 rounded-3 mb-3 d-flex justify-content-between align-items-center" style="background: var(--pv-surface-low);">
                                        <div>
                                            <div class="small text-muted">Total Tagihan</div>
                                            <div class="h4 fw-bold mb-0" style="color: var(--pv-primary);">Rp {{ number_format($totalHarga, 0, ',', '.') }}</div>
                                        </div>
                                        <span class="badge rounded-pill px-3 py-2 fw-bold" id="badgeMetodeTerpilih"
                                              style="background: var(--pv-surface-high); color: var(--pv-primary);">
                                            QRIS Instan
                                        </span>
                                    </div>

                                    <!-- Panel Instruksi QRIS -->
                                    <div id="panelQris" class="text-center p-3 rounded-3 border mb-3">
                                        <div class="fw-bold small mb-2">Scan QRIS — FAKHRUL STUDIO</div>
                                        <div class="d-inline-block p-2 bg-white border rounded-3 shadow-sm mb-2">
                                            <svg width="148" height="148" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="100" height="100" fill="#fff"/>
                                                <rect x="6" y="6" width="26" height="26" fill="none" stroke="#131b2e" stroke-width="5"/>
                                                <rect x="13" y="13" width="12" height="12" fill="#1656b6"/>
                                                <rect x="68" y="6" width="26" height="26" fill="none" stroke="#131b2e" stroke-width="5"/>
                                                <rect x="75" y="13" width="12" height="12" fill="#1656b6"/>
                                                <rect x="6" y="68" width="26" height="26" fill="none" stroke="#131b2e" stroke-width="5"/>
                                                <rect x="13" y="75" width="12" height="12" fill="#1656b6"/>
                                                <rect x="40" y="10" width="8" height="8" fill="#131b2e"/>
                                                <rect x="52" y="10" width="8" height="16" fill="#131b2e"/>
                                                <rect x="40" y="26" width="12" height="8" fill="#1656b6"/>
                                                <rect x="10" y="42" width="14" height="8" fill="#131b2e"/>
                                                <rect x="30" y="42" width="18" height="18" fill="#1656b6"/>
                                                <rect x="54" y="42" width="10" height="10" fill="#131b2e"/>
                                                <rect x="70" y="42" width="20" height="8" fill="#131b2e"/>
                                                <rect x="54" y="58" width="14" height="8" fill="#131b2e"/>
                                                <rect x="76" y="58" width="14" height="14" fill="#1656b6"/>
                                                <rect x="40" y="72" width="14" height="18" fill="#131b2e"/>
                                                <rect x="60" y="74" width="10" height="16" fill="#1656b6"/>
                                                <rect x="76" y="78" width="16" height="12" fill="#131b2e"/>
                                            </svg>
                                        </div>
                                        <div class="small text-muted">Scan QR code di atas melalui aplikasi e-wallet atau mobile banking Anda, lalu klik tombol konfirmasi di bawah.</div>
                                    </div>

                                    <!-- Panel Instruksi E-Wallet -->
                                    <div id="panelEwallet" class="p-3 rounded-3 border mb-3 d-none">
                                        <div class="fw-bold small mb-2">Transfer E-Wallet (GoPay / OVO / DANA)</div>
                                        <div class="p-2.5 rounded-2 mb-2 d-flex justify-content-between align-items-center" style="background: var(--pv-surface-low);">
                                            <span class="small text-muted">Nomor Tujuan</span>
                                            <strong class="font-monospace">0812-3456-7890</strong>
                                        </div>
                                        <div class="small text-muted">A.n. <strong>Fakhrul Studio</strong>. Pastikan nominal sesuai total tagihan sebelum konfirmasi.</div>
                                    </div>

                                    <!-- Panel Instruksi Virtual Account -->
                                    <div id="panelVa" class="p-3 rounded-3 border mb-3 d-none">
                                        <div class="fw-bold small mb-2">Transfer Bank Virtual Account</div>
                                        <div class="p-2.5 rounded-2 mb-2 d-flex justify-content-between align-items-center" style="background: var(--pv-surface-low);">
                                            <span class="small text-muted">Nomor VA (BCA/Mandiri/BRI)</span>
                                            <strong class="font-monospace text-primary">8808 0812 3456 7890</strong>
                                        </div>
                                        <div class="small text-muted">Penerima: <strong>Fakhrul Studio Official</strong>. Verifikasi otomatis setelah klik konfirmasi bayar.</div>
                                    </div>

                                    <div class="small text-muted mb-1 fw-semibold">Item yang dibeli:</div>
                                    <ul class="small ps-3 mb-0 text-muted">
                                        @foreach ($items as $item)
                                            <li>{{ $item->poster->judul }} (x{{ $item->jumlah }})</li>
                                        @endforeach
                                    </ul>
                                </div>

                                <div class="modal-footer border-0 px-4 pb-4 pt-0 d-flex gap-2">
                                    <button type="button" class="btn-pv-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn-pv-primary flex-grow-1 py-2.5">
                                        <span class="material-symbols-outlined" style="font-size: 18px;">check_circle</span>
                                        Konfirmasi &amp; Bayar Sekarang
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script>
    function ubahMetodeBayar(metode) {
        const input = document.getElementById('inputMetodePembayaran');
        const badge = document.getElementById('badgeMetodeTerpilih');
        const pQris = document.getElementById('panelQris');
        const pEw   = document.getElementById('panelEwallet');
        const pVa   = document.getElementById('panelVa');

        if (!input) return;
        input.value = metode;
        badge.textContent = metode;

        pQris.classList.add('d-none');
        pEw.classList.add('d-none');
        pVa.classList.add('d-none');

        if (metode === 'QRIS Instan') {
            pQris.classList.remove('d-none');
        } else if (metode.includes('E-Wallet')) {
            pEw.classList.remove('d-none');
        } else {
            pVa.classList.remove('d-none');
        }
    }
</script>
@endpush
