<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label for="judul" class="form-label fw-semibold">Judul Poster</label>
        <input type="text" id="judul" name="judul"
               value="{{ old('judul', $poster->judul) }}"
               placeholder="Contoh: Infografis Roadmap Laravel 12"
               class="form-control @error('judul') is-invalid @enderror">
        @error('judul')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="kategori_poster_id" class="form-label fw-semibold">Jenis Poster</label>
        <select id="kategori_poster_id" name="kategori_poster_id"
                class="form-select @error('kategori_poster_id') is-invalid @enderror">
            <option value="">-- Pilih jenis poster --</option>
            @foreach ($kategori as $item)
                <option value="{{ $item->id }}"
                    @selected(old('kategori_poster_id', $poster->kategori_poster_id) == $item->id)>
                    {{ $item->nama_kategori }}
                </option>
            @endforeach
        </select>
        @error('kategori_poster_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="desainer" class="form-label fw-semibold">Nama Desainer / Studio</label>
        <input type="text" id="desainer" name="desainer"
               value="{{ old('desainer', $poster->desainer) }}"
               placeholder="Contoh: Nadia Pratama Studio"
               class="form-control @error('desainer') is-invalid @enderror">
        @error('desainer')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="harga" class="form-label fw-semibold">Harga (Rp)</label>
        <input type="number" id="harga" name="harga" min="1000" step="1000"
               value="{{ old('harga', $poster->harga) }}"
               placeholder="49000"
               class="form-control @error('harga') is-invalid @enderror">
        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="stok_lisensi" class="form-label fw-semibold">Kuota Lisensi</label>
        <input type="number" id="stok_lisensi" name="stok_lisensi" min="0"
               value="{{ old('stok_lisensi', $poster->stok_lisensi ?? 50) }}"
               class="form-control @error('stok_lisensi') is-invalid @enderror">
        @error('stok_lisensi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="format_file" class="form-label fw-semibold">Format File Digital</label>
        <input type="text" id="format_file" name="format_file"
               value="{{ old('format_file', $poster->format_file ?? 'PNG, PDF & AI (300 DPI)') }}"
               class="form-control @error('format_file') is-invalid @enderror">
        @error('format_file')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="ukuran" class="form-label fw-semibold">Ukuran Cetak</label>
        <input type="text" id="ukuran" name="ukuran"
               value="{{ old('ukuran', $poster->ukuran ?? 'A3 (297 x 420 mm)') }}"
               class="form-control @error('ukuran') is-invalid @enderror">
        @error('ukuran')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label fw-semibold">Deskripsi Poster</label>
        <textarea id="deskripsi" name="deskripsi" rows="4"
                  placeholder="Jelaskan konsep visual, kegunaan, dan kelengkapan file poster..."
                  class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $poster->deskripsi) }}</textarea>
        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="gambar" class="form-label fw-semibold">Preview Gambar Poster (opsional, JPG/PNG/WEBP maks 2 MB)</label>
        <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg,image/webp"
               class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if ($poster->exists)
            <div class="mt-3">
                <div class="small text-muted mb-1">Preview saat ini:</div>
                <img src="{{ $poster->gambar_url }}" alt="Preview {{ $poster->judul }}"
                     class="rounded-3 border shadow-sm" style="max-height: 170px;">
            </div>
        @endif
    </div>
</div>
