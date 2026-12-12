@extends('layout.admin')

@section('title', 'Detail Pemesanan')
@section('subtitle', 'Rincian lengkap pemesanan paket pernikahan di Niscala Royal')

@section('content')
  <div class="form-card-custom text-start">
    {{-- Tombol Navigasi Atas --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
      <a href="{{ route('admin.booking.index') }}" class="btn-custom btn-custom-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>
      <span class="badge bg-dark fs-6 px-3 py-2 text-capitalize">
        Status: {{ $booking->status }}
      </span>
    </div>

    {{-- Informasi Pemesan & Paket --}}
    <div class="row g-4">
      <div class="col-md-6">
        <h6 class="fw-bold text-uppercase text-muted mb-3">Data Pemesan</h6>
        <table class="table table-borderless">
          <tr>
            <th width="40%">Nama Pemesan</th>
            <td>: {{ $booking->user->name ?? '-' }}</td>
          </tr>
          <tr>
            <th>Email</th>
            <td>: {{ $booking->user->email ?? '-' }}</td>
          </tr>
          <tr>
            <th>Tanggal Acara</th>
            <td>: {{ \Carbon\Carbon::parse($booking->tanggal_acara)->translatedFormat('d F Y') }}</td>
          </tr>
          <tr>
            <th>Catatan Klien</th>
            <td>: {{ $booking->catatan ?? 'Tidak ada catatan' }}</td>
          </tr>
        </table>
      </div>

      <div class="col-md-6">
        <h6 class="fw-bold text-uppercase text-muted mb-3">Rincian Paket</h6>
        <table class="table table-borderless">
          <tr>
            <th width="40%">Nama Paket</th>
            <td>: {{ $booking->paketPernikahan->nama_paket ?? '-' }}</td>
          </tr>
          <tr>
            <th>Total Harga</th>
            <td class="fw-bold text-success">Rp {{ number_format($booking->paketPernikahan->harga ?? $booking->total_harga ?? 0, 0, ',', '.') }}</td>
          </tr>
          <tr>
            <th>Tanggal Pesan</th>
            <td>: {{ $booking->created_at->format('d/m/Y H:i') }}</td>
          </tr>
          
        </table>
      </div>
    </div>

    <hr class="my-4">

    {{-- Form Ubah Status Pemesanan oleh Admin --}}
    <form action="{{ route('admin.booking.update', $booking) }}" method="POST" class="row align-items-end g-3">
      @csrf
      @method('PUT')

      <div class="col-md-6">
        <label for="status" class="form-label fw-semibold">Perbarui Status Pemesanan</label>
        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
          <option value="menunggu" {{ $booking->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
          <option value="dikonfirmasi" {{ $booking->status == 'dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
          <option value="selesai" {{ $booking->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
        </select>
        @error('status')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="col-md-6">
        <button type="submit" class="btn-custom btn-custom-primary">
          <i class="bi bi-check-circle"></i> Simpan Status
        </button>
      </div>
    </form>
  </div>
@endsection