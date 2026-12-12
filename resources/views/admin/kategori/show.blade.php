@extends('layout.admin')

@section('title', 'Detail Kategori')
@section('subtitle', 'Informasi lengkap satu kategori dan daftar paket di dalamnya')

@section('content')
  <div class="text-start">
    <h4 class="mb-3">{{ $kategori->nama_kategori }}</h4>

    <table class="table table-borderless" style="max-width: 560px;">
      <tr>
        <th style="width: 160px;">Nama Kategori</th>
        <td>{{ $kategori->nama_kategori }}</td>
      </tr>
      <tr>
        <th>Foto Kategori</th>
        <td>
          @if ($kategori->gambar)
            <img src="{{ asset('storage/' . $kategori->gambar) }}" alt="{{ $kategori->nama_kategori }}" class="img-fluid rounded" style="max-height: 200px;">
          @else
            <span class="badge-table failed">Belum ada foto</span>
          @endif
        </td>
      </tr>
      <tr>
        <th>Jumlah Paket</th>
        <td>
          <span class="badge-table success">{{ $kategori->paketPernikahan->count() }} Paket</span>
        </td>
      </tr>
      <tr>
        <th>Daftar Paket</th>
        <td>
          @forelse ($kategori->paketPernikahan as $paket)
            <div class="mb-1">
              <a href="{{ route('admin.paket.show', $paket) }}" class="text-decoration-none fw-semibold">
                {{ $paket->nama_paket }}
              </a>
              — Rp {{ number_format($paket->harga, 0, ',', '.') }}
            </div>
          @empty
            <span class="text-muted">Belum ada paket pada kategori ini.</span>
          @endforelse
        </td>
      </tr>
    </table>

    <div class="d-flex gap-2">
      <a href="{{ route('admin.kategori.edit', $kategori) }}" class="btn-custom btn-custom-warning">
        <i class="bi bi-pencil"></i> Edit
      </a>
      <a href="{{ route('admin.kategori.index') }}" class="btn-custom btn-custom-secondary">
        Kembali
      </a>
    </div>
  </div>
@endsection