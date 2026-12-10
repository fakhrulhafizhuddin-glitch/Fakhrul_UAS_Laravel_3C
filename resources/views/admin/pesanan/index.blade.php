@extends('layout.admin')

@section('title', 'Data Pesanan')
@section('subtitle', 'Riwayat transaksi pembelian poster digital oleh pembeli')

@section('content')
    <div class="card-lynk overflow-hidden">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Pembeli</th>
                        <th>Poster Dibeli</th>
                        <th>Metode</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesanan as $order)
                        <tr>
                            <td class="fw-bold"><code>{{ $order->kode_pesanan }}</code></td>
                            <td>
                                <div class="fw-bold">{{ $order->user->name }}</div>
                                <div class="text-muted small">{{ $order->user->email }}</div>
                            </td>
                            <td>
                                <ul class="mb-0 ps-3 small">
                                    @foreach ($order->detail as $item)
                                        <li>{{ $item->poster->judul ?? 'Poster dihapus' }} (x{{ $item->jumlah }})</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td><span class="badge-soft-primary">{{ $order->metode_pembayaran }}</span></td>
                            <td class="fw-bold" style="color: var(--pv-primary);">{{ $order->total_format }}</td>
                            <td>
                                @if ($order->status === 'dibatalkan')
                                    <span class="badge-soft-danger">Dibatalkan</span>
                                @else
                                    <span class="badge-soft-success">{{ ucfirst($order->status) }}</span>
                                @endif
                            </td>
                            <td class="small text-muted">{{ $order->created_at->format('d M Y, H:i') }} WIB</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-bag-x fs-2 d-block mb-2 opacity-50"></i>
                                Belum ada transaksi pesanan dari pembeli.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pesanan->hasPages())
            <div class="p-3 border-top d-flex justify-content-center">
                {{ $pesanan->links() }}
            </div>
        @endif
    </div>
@endsection
