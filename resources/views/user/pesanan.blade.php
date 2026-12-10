@extends('layout.user')

@section('title', 'Pesanan & Unduhan Saya — Fakhrul Studio')

@push('styles')
<style>
    @keyframes popCheck {
        0% { transform: scale(0.5); opacity: 0; }
        70% { transform: scale(1.1); opacity: 1; }
        100% { transform: scale(1); opacity: 1; }
    }
    .check-circle-anim {
        width: 82px;
        height: 82px;
        border-radius: 50%;
        background: linear-gradient(135deg, #10b981, #059669);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 14px 30px rgba(16, 185, 129, 0.35);
        animation: popCheck 0.45s ease-out forwards;
    }
</style>
@endpush

@section('content')
    <section class="py-4 py-md-5">
        <div class="pv-container">
            <!-- BANNER CHECKLIST "PEMBAYARAN BERHASIL!" (Tampil tepat setelah checkout) -->
            @if (session('pembayaran_berhasil'))
                <div class="pv-card p-4 p-md-5 mb-4 text-center border-0 shadow-sm"
                     style="background: linear-gradient(180deg, #ecfdf5 0%, #ffffff 100%); border: 1.5px solid #a7f3d0 !important;">
                    <div class="check-circle-anim mb-3">
                        <span class="material-symbols-outlined" style="font-size: 46px; font-variation-settings: 'FILL' 1, 'wght' 600;">check</span>
                    </div>
                    <h2 class="h3 fw-bold mb-1" style="color: #065f46;">Pembayaran Berhasil!</h2>
                    <p class="text-muted mb-3">
                        Terima kasih telah berbelanja di <strong>Fakhrul Studio</strong>. File poster digital 300 DPI Anda sudah siap diunduh di bawah ini.
                    </p>
                    <div class="d-inline-flex flex-wrap justify-content-center gap-2 px-3 py-2 rounded-3 bg-white border small">
                        <span>Kode: <strong class="text-primary">{{ session('pembayaran_berhasil')['kode_pesanan'] }}</strong></span>
                        <span>&bull;</span>
                        <span>Total: <strong class="text-success">{{ session('pembayaran_berhasil')['total_format'] }}</strong></span>
                        <span>&bull;</span>
                        <span>Metode: <strong>{{ session('pembayaran_berhasil')['metode_pembayaran'] }}</strong></span>
                        <span>&bull;</span>
                        <span><strong>{{ session('pembayaran_berhasil')['jumlah_item'] }} lisensi</strong></span>
                    </div>
                </div>

                <!-- Pop-up Modal Checklist "Pembayaran Berhasil!" -->
                <div class="modal fade" id="modalPembayaranBerhasil" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 rounded-4 shadow-lg text-center p-4 p-md-5">
                            <div class="mx-auto check-circle-anim mb-3">
                                <span class="material-symbols-outlined" style="font-size: 48px; font-variation-settings: 'FILL' 1, 'wght' 600;">check</span>
                            </div>
                            <h3 class="h4 fw-bold mb-1" style="color: #065f46;">Pembayaran Berhasil!</h3>
                            <p class="text-muted small mb-4">
                                Transaksi <strong>{{ session('pembayaran_berhasil')['kode_pesanan'] }}</strong> sebesar <strong>{{ session('pembayaran_berhasil')['total_format'] }}</strong> melalui {{ session('pembayaran_berhasil')['metode_pembayaran'] }} telah dikonfirmasi lunas.
                            </p>
                            <button type="button" class="btn-pv-primary w-100 py-2.5" data-bs-dismiss="modal"
                                    style="background: #059669;">
                                <span class="material-symbols-outlined" style="font-size: 18px;">download</span>
                                Lihat &amp; Unduh Poster Saya
                            </button>
                        </div>
                    </div>
                </div>
            @endif

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <div class="text-uppercase fw-bold small mb-1" style="color: var(--pv-primary); letter-spacing: 0.06em;">FAKHRUL STUDIO &bull; UNDUHAN DIGITAL</div>
                    <h1 class="h3 fw-bold mb-1">Pesanan &amp; Unduhan Saya</h1>
                    <p class="text-muted small mb-0">Bukti pembayaran, unduh file master poster digital, atau kelola status pesanan Anda.</p>
                </div>
                <a href="{{ route('user.katalog') }}" class="btn-pv-primary">
                    <span class="material-symbols-outlined" style="font-size: 18px;">add</span> Belanja Poster Lagi
                </a>
            </div>

            @forelse ($pesanan as $order)
                <div class="pv-card overflow-hidden mb-4">
                    <div class="px-4 py-3 text-white d-flex flex-wrap justify-content-between align-items-center gap-2"
                         style="background: {{ $order->status === 'dibatalkan' ? 'linear-gradient(90deg, #991b1b, #b91c1c)' : 'linear-gradient(90deg, var(--pv-primary), var(--pv-primary-container))' }};">
                        <div class="d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined">{{ $order->status === 'dibatalkan' ? 'cancel' : 'check_circle' }}</span>
                            <div>
                                <div class="fw-bold small">Struk Pesanan {{ $order->kode_pesanan }}</div>
                                <div style="font-size: 11.5px; opacity: 0.88;">{{ $order->created_at->format('d M Y, H:i') }} WIB &bull; {{ $order->metode_pembayaran }}</div>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="badge bg-white px-3 py-1.5 fw-bold {{ $order->status === 'dibatalkan' ? 'text-danger' : 'text-primary' }}">
                                {{ $order->status === 'dibatalkan' ? 'Dibatalkan' : ucfirst($order->status) }}
                            </span>
                            <span class="fw-bold fs-5">{{ $order->total_format }}</span>

                            @if ($order->status !== 'dibatalkan')
                                <form action="{{ route('user.pesanan.batal', $order) }}" method="POST"
                                      onsubmit="return confirm('Batalkan pesanan {{ $order->kode_pesanan }}? Admin akan menerima notifikasi pembatalan dan kuota lisensi akan dikembalikan.')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-light text-danger fw-semibold px-3 py-1 rounded-2">
                                        <i class="bi bi-x-circle me-1"></i>Batalkan Pesanan
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <div class="p-4 d-flex flex-column gap-3">
                        @foreach ($order->detail as $item)
                            @if ($item->poster)
                                <div class="p-3 rounded-3 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3"
                                     style="background: var(--pv-surface-low);">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $item->poster->gambar_url }}" alt="{{ $item->poster->judul }}"
                                             class="rounded-2 border bg-white {{ $order->status === 'dibatalkan' ? 'opacity-50' : '' }}" style="width: 58px; height: 76px; object-fit: cover;">
                                        <div>
                                            <span class="pv-spec-chip pv-spec-chip-primary mb-1">{{ $item->poster->kategori->nama_kategori }}</span>
                                            <div class="fw-bold {{ $order->status === 'dibatalkan' ? 'text-decoration-line-through text-muted' : '' }}">{{ $item->poster->judul }}</div>
                                            <div class="small text-muted">
                                                {{ $item->poster->format_file }} &bull; {{ $item->jumlah }} lisensi &times; Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                                            </div>
                                        </div>
                                    </div>

                                    @if ($order->status !== 'dibatalkan')
                                        <a href="{{ route('user.pesanan.unduh', [$order, $item->poster]) }}"
                                           class="btn-pv-primary py-2 px-3 shrink-0" style="font-size: 12.5px;">
                                            <span class="material-symbols-outlined" style="font-size: 17px;">download</span>
                                            Unduh Poster [300 DPI]
                                        </a>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger px-3 py-2 fw-semibold">
                                            Pesanan Dibatalkan &bull; Admin Diberitahu
                                        </span>
                                    @endif
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="pv-card p-5 text-center">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                         style="width: 72px; height: 72px; background: var(--pv-surface-high); color: var(--pv-primary);">
                        <span class="material-symbols-outlined fs-1">cloud_download</span>
                    </div>
                    <h4 class="fw-bold mb-2">Belum Ada Riwayat Pesanan</h4>
                    <p class="text-muted small mb-4">Poster digital yang Anda checkout dan bayar akan langsung muncul di sini untuk diunduh.</p>
                    <a href="{{ route('user.katalog') }}" class="btn-pv-primary px-4">Mulai Belanja Poster</a>
                </div>
            @endforelse

            @if ($pesanan->hasPages())
                <div class="mt-4 d-flex justify-content-center">
                    {{ $pesanan->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
@if (session('pembayaran_berhasil'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalEl = document.getElementById('modalPembayaranBerhasil');
        if (modalEl && typeof bootstrap !== 'undefined') {
            const modal = new bootstrap.Modal(modalEl);
            modal.show();
        }
    });
</script>
@endif
@endpush
