@extends('layout.admin')

@section('title', 'Ubah Poster Digital')
@section('subtitle', 'Perbarui informasi, harga, lisensi, atau gambar preview poster')

@section('content')
    <div class="card-lynk p-4">
        <form action="{{ route('admin.poster.update', $poster) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('admin.poster._form')

            <div class="d-flex gap-2">
                <button type="submit" class="btn-lynk">
                    <i class="bi bi-check-lg"></i> Simpan Perubahan
                </button>
                <a href="{{ route('admin.poster.index') }}" class="btn-lynk-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection
