@extends('layout.admin')

@section('title', 'Ubah Paket Pernikahan')
@section('subtitle', 'Perbarui data paket pernikahan yang dipilih')

@section('content')
  <div class="text-start">
    <form action="{{ route('admin.paket.update', $paket) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

      @include('admin.paket._form')

      <div class="d-flex justify-content-end gap-2 mt-4">
          <a href="{{ route('admin.paket.index') }}" class="btn-custom btn-custom-secondary">
              Batal
          </a>
          <button type="submit" class="btn-custom btn-custom-primary">
              <i class="bi bi-check-lg"></i> Simpan
          </button>
      </div>
    </form>
  </div>
@endsection