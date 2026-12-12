@extends('layout.admin')

@section('title', 'Tambah Kategori')
@section('subtitle', 'Tambahkan kategori tema paket pernikahan baru di Niscala Royal')

@section('content')
  <div class="form-card-custom text-start">
    <form action="{{ route('admin.kategori.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="mb-3">
        <label for="nama_kategori" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
        <input type="text" name="nama_kategori" id="nama_kategori" class="form-control @error('nama_kategori') is-invalid @enderror" 
        value="{{ old('nama_kategori') }}" 
        placeholder="Contoh: Royal Luxury, Adat Tradisional, Intimate Wedding" required>
        @error('nama_kategori')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="gambar" class="form-label">Gambar Kategori</label>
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