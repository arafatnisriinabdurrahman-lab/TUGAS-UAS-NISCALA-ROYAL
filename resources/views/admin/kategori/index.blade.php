@extends('layout.admin')
 
@section('title', 'Data Kategori')
@section('subtitle', 'Data-data kategori paket pernikahan')
 
@section('content')
  @include('admin._alert')
 
  <div class="d-flex justify-content-start mb-2">
  <form action="{{ route('admin.kategori.index') }}" method="GET" class="d-flex gap-2" >
    <input type="text" name="search" class="form-control" placeholder="Cari nama kategori..."
          value="{{ request('search') }}">
    <button type="submit" class="btn-custom btn-custom-primary">
      <i class="bi bi-search"></i> Cari
    </button>
    @if (request('search'))
      <a href="{{ route('admin.kategori.index') }}" class="btn-custom btn-custom-secondary">
        Reset
      </a>
    @endif
  </form>

  <a href="{{ route('admin.kategori.create') }}" class="btn-custom btn-custom-primary ms-auto">
    <i class="bi bi-plus-lg"></i> Tambah
  </a>
</div>

  <div class="table-card-custom">
    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Jumlah Paket</th>
            <th>Gambar</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($kategori as $item)
            <tr>
              <td>{{ $kategori->firstItem() + $loop->index }}</td>
              <td class="table-product-name">{{ $item->nama_kategori }}</td>
              <td>{{ $item->paket_pernikahan_count }} Paket</td>
              <td>
                @if ($item->gambar)
                  <img src="{{ asset('storage/' . $item->gambar) }}"
                       alt="{{ $item->nama_kategori }}"
                       class="rounded"
                       style="width: 60px; height: 60px; object-fit: cover;">
                @else
                  <span class="badge-table failed">Belum Ada</span>
                @endif
              </td>
              <td>
                <div class="d-flex justify-content-center gap-2">
                  <a href="{{ route('admin.kategori.show', $item) }}"
                     class="btn-custom btn-custom-primary btn-custom-sm">
                    <i class="bi bi-eye"></i> Detail
                  </a>
                  <a href="{{ route('admin.kategori.edit', $item) }}"
                     class="btn-custom btn-custom-warning btn-custom-sm">
                    <i class="bi bi-pencil"></i> Edit
                  </a>
                  <form action="{{ route('admin.kategori.destroy', $item) }}" method="POST"
                        onsubmit="return confirm('Hapus kategori ini?')">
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
              <td colspan="5" class="text-center">Belum ada data kategori.</td>
            </tr>
          @endforelse
        </tbody>
      </table>

      <div class="d-flex justify-content-between align-items-center mt-3 px-2">
          <small class="text-muted">
               {{ $kategori->firstItem() ?? 0 }} - {{ $kategori->lastItem() ?? 0 }} dari {{ $kategori->total() }} 
          </small>
          <div>
              {{ $kategori->links() }}
          </div>
      </div>
    </div>
  </div>
@endsection