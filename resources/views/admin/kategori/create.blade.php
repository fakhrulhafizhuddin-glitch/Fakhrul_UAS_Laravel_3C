@extends('layout.admin')

@section('title', 'Tambah Jenis Poster')
@section('subtitle', 'Tambahkan kategori baru untuk mengelompokkan poster digital')

@section('content')
    <div class="card-lynk p-4">
        <form action="{{ route('admin.kategori.store') }}" method="POST">
            @csrf

            @include('admin.kategori._form')

            <div class="d-flex gap-2">
                <button type="submit" class="btn-lynk">
                    <i class="bi bi-check-lg"></i> Simpan
                </button>
                <a href="{{ route('admin.kategori.index') }}" class="btn-lynk-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection
