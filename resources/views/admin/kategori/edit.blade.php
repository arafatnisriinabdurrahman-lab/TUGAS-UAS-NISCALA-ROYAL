@extends('layout.admin')

@section('title', 'Edit Kategori')
@section('subtitle', 'Perbarui data kategori tema paket pernikahan di Niscala Royal')

@section('content')
  <div class="form-card-custom text-start">
    <form action="{{ route('admin.kategori.update', $kategori) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="nama_kategori" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
        <input type="text" name="nama_kategori" id="nama_kategori" class="form-control @error('nama_kategori') is-invalid @enderror" 
        value="{{ old('nama_kategori', $kategori->nama_kategori) }}" 
        placeholder="Contoh: Royal Luxury, Adat Tradisional, Intimate Wedding" required>
        @error('nama_kategori')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="gambar" class="form-label">Gambar Kategori</label>
        @if ($kategori->gambar)
          <div class="mb-2">
            <img src="{{ asset('storage/' . $kategori->gambar) }}"
                 alt="{{ $kategori->nama_kategori }}"
                 class="rounded border"
                 style="max-height: 120px; object-fit: cover;">
          </div>
        @endif
        <input type="file" name="gambar" id="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('admin.kategori.index') }}" class="btn-custom btn-custom-secondary">
                Batal
            </a>
            <button type="submit" class="btn-custom btn-custom-primary">
                <i class="bi bi-check-lg"></i> Simpan
            </button>
        </div>
    </form>
  </div>
@endsection