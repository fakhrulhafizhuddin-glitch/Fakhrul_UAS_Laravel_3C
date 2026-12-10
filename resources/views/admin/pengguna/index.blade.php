@extends('layout.admin')

@section('title', 'Data Pengguna')
@section('subtitle', 'Daftar seluruh akun admin dan pembeli yang terdaftar di PosterLynk')

@section('content')
    <div class="card-lynk p-3 mb-3">
        <form action="{{ route('admin.pengguna.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control border-start-0"
                           placeholder="Cari nama atau email pengguna...">
                </div>
            </div>
            <div class="col-md-4">
                <select name="role" class="form-select">
                    <option value="">Semua Role</option>
                    <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                    <option value="user" @selected(request('role') === 'user')>Pembeli (User)</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn-lynk flex-grow-1 justify-content-center">
                    <i class="bi bi-funnel"></i> Filter
                </button>
                @if (request('q') || request('role'))
                    <a href="{{ route('admin.pengguna.index') }}" class="btn-lynk-outline">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-lynk overflow-hidden">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pengguna</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Total Pesanan</th>
                        <th>Tanggal Daftar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengguna as $item)
                        <tr>
                            <td>{{ $pengguna->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge rounded-circle d-inline-flex align-items-center justify-content-center"
                                          style="width: 34px; height: 34px; background: {{ $item->isAdmin() ? '#1656b6' : '#e2e7ff' }}; color: {{ $item->isAdmin() ? '#fff' : '#1656b6' }};">
                                        {{ strtoupper(substr($item->name, 0, 1)) }}
                                    </span>
                                    <span class="fw-bold">{{ $item->name }}</span>
                                </div>
                            </td>
                            <td>{{ $item->email }}</td>
                            <td>
                                @if ($item->isAdmin())
                                    <span class="badge-soft-purple"><i class="bi bi-shield-lock me-1"></i>Admin</span>
                                @else
                                    <span class="badge-soft-success"><i class="bi bi-bag me-1"></i>Pembeli (user)</span>
                                @endif
                            </td>
                            <td>{{ $item->pesanan_count }} transaksi</td>
                            <td>{{ $item->created_at->format('d M Y, H:i') }} WIB</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada pengguna terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pengguna->hasPages())
            <div class="p-3 border-top d-flex justify-content-center">
                {{ $pengguna->links() }}
            </div>
        @endif
    </div>
@endsection
