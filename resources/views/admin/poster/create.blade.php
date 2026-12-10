@extends('layout.admin')

@section('title', 'Tambah Poster Digital')
@section('subtitle', 'Unggah produk poster digital baru ke etalase PosterLynk')

@section('content')
    <div class="card-lynk p-4">
        <form action="{{ route('admin.poster.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @include('admin.poster._form')

            <div class="d-flex gap-2">
                <button type="submit" class="btn-lynk">
                    <i class="bi bi-check-lg"></i> Simpan Poster
                </button>
                <a href="{{ route('admin.poster.index') }}" class="btn-lynk-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection
