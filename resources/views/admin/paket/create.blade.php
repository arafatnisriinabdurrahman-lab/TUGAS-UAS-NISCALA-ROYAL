@extends('layout.admin')

@section('title', 'Tambah Paket Pernikahan')
@section('subtitle', 'Isi formulir berikut untuk menambah paket pernikahan baru')

@section('content')
  <div class="text-start">
    <form action="{{ route('admin.paket.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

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