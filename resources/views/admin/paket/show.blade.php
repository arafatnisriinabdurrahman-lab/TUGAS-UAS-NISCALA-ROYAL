@extends('layout.admin')

@section('title', 'Detail Paket Pernikahan')
@section('subtitle', 'Informasi lengkap satu paket pernikahan')

@section('content')
  <div class="text-start">
    <h4 class="mb-3">{{ $paket->nama_paket }}</h4>

    <table class="table table-borderless" style="max-width: 560px;">
      <tr>
        <th style="width: 160px;">Harga Paket</th>
        <td>Rp {{ number_format($paket->harga, 0, ',', '.') }}</td>
      </tr>
      <tr>
        <th>Deskripsi & Fasilitas</th>
        <td>{!! nl2br(e($paket->deskripsi)) !!}</td>
      </tr>
      <tr>
        <th>Foto Paket</th>
        <td>
          @if ($paket->gambar)
            <img src="{{ asset('storage/' . $paket->gambar) }}" alt="{{ $paket->nama_paket }}" class="img-fluid rounded" style="max-height: 200px;">
          @else
            <span class="badge-table failed">Belum ada foto</span>
          @endif
        </td>
      </tr>
      <tr>
        <th>Status</th>
        <td>
          <span class="badge-table success">Tersedia</span>
        </td>
      </tr>
    </table>

    <div class="d-flex gap-2">
      <a href="{{ route('admin.paket.edit', $paket) }}" class="btn-custom btn-custom-warning">
        <i class="bi bi-pencil"></i> Edit
      </a>
      <a href="{{ route('admin.paket.index') }}" class="btn-custom btn-custom-secondary">
        Kembali
      </a>
    </div>
  </div>
@endsection