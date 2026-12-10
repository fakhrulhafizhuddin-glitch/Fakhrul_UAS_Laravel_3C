<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label for="nama_kategori" class="form-label fw-semibold">Nama Jenis Poster</label>
        <input type="text" id="nama_kategori" name="nama_kategori"
               value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
               placeholder="Contoh: Ilustrasi, Infografis, Publik, Ilmiah"
               class="form-control @error('nama_kategori') is-invalid @enderror">
        @error('nama_kategori')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="ikon" class="form-label fw-semibold">Ikon Bootstrap (opsional)</label>
        <input type="text" id="ikon" name="ikon"
               value="{{ old('ikon', $kategori->ikon ?? 'bi-palette') }}"
               placeholder="Contoh: bi-palette, bi-bar-chart-line, bi-megaphone, bi-mortarboard"
               class="form-control @error('ikon') is-invalid @enderror">
        @error('ikon')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label fw-semibold">Deskripsi Singkat</label>
        <textarea id="deskripsi" name="deskripsi" rows="3"
                  placeholder="Jelaskan karakteristik jenis poster ini..."
                  class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
