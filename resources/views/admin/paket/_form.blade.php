<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label for="nama_paket" class="form-label">Nama Paket</label>
        <input type="text" id="nama_paket" name="nama_paket"
               value="{{ old('nama_paket', $paket->nama_paket) }}"
               class="form-control @error('nama_paket') is-invalid @enderror">
        @error('nama_paket')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="harga" class="form-label">Harga Paket (Rp)</label>
        <input type="number" id="harga" name="harga" min="0"
               value="{{ old('harga', $paket->harga) }}"
               class="form-control @error('harga') is-invalid @enderror">
        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="gambar" class="form-label">Foto / Gambar Paket</label>
        <input type="file" id="gambar" name="gambar" accept="image/*"
               class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="deskripsi" class="form-label">Deskripsi & Fasilitas Paket</label>
        <textarea id="deskripsi" name="deskripsi" rows="3"
                  class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $paket->deskripsi) }}</textarea>
        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

    <div class="col-12">
            <label for="deskripsi" class="form-label">Deskripsi & Fasilitas Paket</label>
            <textarea id="deskripsi" name="deskripsi" rows="3"
                    class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $paket->deskripsi) }}</textarea>
            @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>