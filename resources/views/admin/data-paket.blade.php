@extends('layout.admin')
 
@section('title', 'Data Paket Pernikahan')
@section('subtitle', 'Data-data paket pernikahan yang tersedia di Niscala Royal')
 
@section('content')
  @include('admin._alert')
 
  <div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.paket.create') }}" class="btn-custom btn-custom-primary">
      <i class="bi bi-plus-lg"></i> Tambah Paket
    </a>
  </div>
 
  <div class="table-card-custom">
    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Paket</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Deskripsi</th>
            <th>Gambar</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($pakets as $item)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td class="table-product-name">{{ $item->nama_paket }}</td>
              <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
              <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
              <td>{{ Str::limit($item->deskripsi, 60) }}</td>
              <td>
                @if ($item->gambar)
                  <span class="badge-table success">Ada Gambar</span>
                @else
                  <span class="badge-table failed">Belum Ada</span>
                @endif
              </td>
              <td>
                <div class="d-flex justify-content-center gap-2">
                  <a href="{{ route('admin.paket.show', $item) }}"
                     class="btn-custom btn-custom-primary btn-custom-sm">
                    <i class="bi bi-eye"></i> Detail
                  </a>
                  <a href="{{ route('admin.paket.edit', $item) }}"
                     class="btn-custom btn-custom-warning btn-custom-sm">
                    <i class="bi bi-pencil"></i> Edit
                  </a>
                  <form action="{{ route('admin.paket.destroy', $item) }}" method="POST"
                        onsubmit="return confirm('Hapus paket pernikahan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-custom btn-custom-danger btn-custom-sm">
                      <i class="bi bi-trash"></i> Hapus
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center">Belum ada data paket pernikahan.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection