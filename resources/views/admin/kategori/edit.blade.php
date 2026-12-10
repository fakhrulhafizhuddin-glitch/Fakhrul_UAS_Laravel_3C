@extends('layout.admin')

@section('title', 'Ubah Jenis Poster')
@section('subtitle', 'Perbarui nama, ikon, atau deskripsi jenis poster')

@section('content')
    <div class="card-lynk p-4">
        <form action="{{ route('admin.kategori.update', $kategori) }}" method="POST">
            @csrf
            @method('PUT')

            @include('admin.kategori._form')

            <div class="d-flex gap-2">
                <button type="submit" class="btn-lynk">
                    <i class="bi bi-check-lg"></i> Simpan Perubahan
                </button>
                <a href="{{ route('admin.kategori.index') }}" class="btn-lynk-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection
