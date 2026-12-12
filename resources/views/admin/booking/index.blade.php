@extends('layout.admin')

@section('title', 'Data Pemesanan')
@section('subtitle', 'Daftar pesanan paket pernikahan yang masuk di Niscala Royal')

@section('content')
  @include('admin._alert')

  <div class="table-card-custom">
    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Pemesan</th>
            <th>Paket Pernikahan</th>
            <th>Tanggal Acara</th>
            <th>Total Harga</th>
            <th>Status</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($bookings as $item)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td class="table-product-name">{{ $item->user->name ?? '-' }}</td>
              <td>{{ $item->paketPernikahan->nama_paket ?? '-' }}</td>
              <td>{{ \Carbon\Carbon::parse($item->tanggal_acara)->format('d M Y') }}</td>
              <td>Rp {{ number_format($item->total_harga ?? ($item->paketPernikahan->harga ?? 0), 0, ',', '.') }}</td>
              <td>
                  @if ($item->status == 'menunggu')
                      <span class="badge-table warning">Menunggu</span>
                  @elseif ($item->status == 'dikonfirmasi')
                      <span class="badge-table info">Dikonfirmasi</span>
                  @elseif ($item->status == 'selesai')
                      <span class="badge-table success">Selesai</span>
                  @else
                      <span class="badge-table secondary">{{ ucfirst($item->status ?? 'menunggu') }}</span>
                  @endif
              </td>
              <td>
                <div class="d-flex justify-content-center gap-2">
                  <a href="{{ route('admin.booking.show', $item) }}"
                     class="btn-custom btn-custom-primary btn-custom-sm">
                    <i class="bi bi-eye"></i> Detail
                  </a>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center">Belum ada data pemesanan masuk</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection

