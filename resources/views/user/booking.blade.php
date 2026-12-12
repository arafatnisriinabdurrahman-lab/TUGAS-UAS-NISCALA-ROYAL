@extends('layout.user')

@section('title', 'Booking Paket Pernikahan - Niscala Royal')

@section('content')
<section class="pb-5" style="background-color: #F5F0EB; min-height: 85vh;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">

        <!-- Header Form  -->
        <div class="text-center mb-4">
          <span class="badge px-3 py-2 mb-2" style="background-color: rgba(212, 175, 55, 0.18); color: #3B0D11; border: 1px solid #D4AF37;">
            Formulir Reservasi
          </span>
          <h2 class="fw-bold" style="color: #3B0D11;">Booking Paket Pernikahan</h2>
          <p class="text-muted">Lengkapi detail rencana hari istimewa Anda bersama Niscala Royal Wedding Organizer.</p>
        </div>

         <!-- Notifikasi Sukses  -->
        @if (session('success'))
          <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

         <!-- Notifikasi Error  -->
        @if ($errors->any())
          <div class="alert alert-danger shadow-sm border-0" role="alert">
            <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i> Periksa kembali isian formulir Anda:</div>
            <ul class="mb-0 ps-3">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

         <!-- Card Form Pemesanan  -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
          <div style="height: 5px; background: linear-gradient(90deg, #3B0D11, #D4AF37);"></div>
          <div class="card-body p-4 p-md-5 bg-white">
            <form action="{{ route('booking.store') }}" method="POST">
              @csrf

              <div class="mb-3">
                <label for="paket_pernikahan_id" class="form-label fw-semibold" style="color: #3B0D11;">
                  Pilihan Paket Pernikahan <span class="text-danger">*</span>
                </label>
                <select name="paket_pernikahan_id"
                        id="paket_pernikahan_id"
                        class="form-select @error('paket_pernikahan_id') is-invalid @enderror"
                        required>
                  <option value="">-- Pilih Paket Pernikahan --</option>
                  @foreach ($pakets as $paket)
                    <option value="{{ $paket->id }}" {{ (old('paket_pernikahan_id', $selectedPaket?->id) == $paket->id) ? 'selected' : '' }}>
                      {{ $paket->nama_paket }} — Rp {{ number_format($paket->harga, 0, ',', '.') }}
                    </option>
                  @endforeach
                </select>
                @error('paket_pernikahan_id')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="row g-3">
                 <!-- 2. Nama Pemesan  -->
                <div class="col-md-6">
                  <label for="nama_pemesan" class="form-label fw-semibold" style="color: #3B0D11;">
                    Nama Pemesan <span class="text-danger">*</span>
                  </label>
                  <input type="text"
                         name="nama_pemesan"
                         id="nama_pemesan"
                         class="form-control @error('nama_pemesan') is-invalid @enderror"
                         value="{{ old('nama_pemesan', Auth::user()->name) }}"
                         placeholder="Masukkan nama lengkap Anda"
                         required>
                  @error('nama_pemesan')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-md-6">
                  <label for="no_whatsapp" class="form-label fw-semibold" style="color: #3B0D11;">
                    Nomor WhatsApp <span class="text-danger">*</span>
                  </label>
                  <input type="text"
                         name="no_whatsapp"
                         id="no_whatsapp"
                         class="form-control @error('no_whatsapp') is-invalid @enderror"
                         value="{{ old('no_whatsapp') }}"
                         placeholder="081234567890"
                         required>
                  @error('no_whatsapp')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-md-4">
                  <label for="tanggal_acara" class="form-label fw-semibold" style="color: #3B0D11;">
                    Tanggal Acara <span class="text-danger">*</span>
                  </label>
                  <input type="date"
                         name="tanggal_acara"
                         id="tanggal_acara"
                         class="form-control @error('tanggal_acara') is-invalid @enderror"
                         value="{{ old('tanggal_acara') }}"
                         required>
                  @error('tanggal_acara')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-md-4">
                  <label for="sesi_waktu" class="form-label fw-semibold" style="color: #3B0D11;">
                    Sesi Waktu <span class="text-danger">*</span>
                  </label>
                  <select name="sesi_waktu"
                          id="sesi_waktu"
                          class="form-select @error('sesi_waktu') is-invalid @enderror"
                          required>
                    <option value="">-- Pilih Sesi --</option>
                    <option value="Pagi (08.00 - 12.00 WIB)" {{ old('sesi_waktu') == 'Pagi (08.00 - 12.00 WIB)' ? 'selected' : '' }}>
                      Pagi (08.00 - 12.00 WIB)
                    </option>
                    <option value="Siang (11.00 - 15.00 WIB)" {{ old('sesi_waktu') == 'Siang (11.00 - 15.00 WIB)' ? 'selected' : '' }}>
                      Siang (11.00 - 15.00 WIB)
                    </option>
                    <option value="Malam (18.30 - 22.00 WIB)" {{ old('sesi_waktu') == 'Malam (18.30 - 22.00 WIB)' ? 'selected' : '' }}>
                      Malam (18.30 - 22.00 WIB)
                    </option>
                  </select>
                  @error('sesi_waktu')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-md-4">
                  <label for="estimasi_jumlah_tamu" class="form-label fw-semibold" style="color: #3B0D11;">
                    Estimasi Jumlah Tamu <span class="text-danger">*</span>
                  </label>
                  <select name="estimasi_jumlah_tamu"
                          id="estimasi_jumlah_tamu"
                          class="form-select @error('estimasi_jumlah_tamu') is-invalid @enderror"
                          required>
                    <option value="">-- Pilih Estimasi Tamu --</option>
                    <option value="100 - 200 Tamu" {{ old('estimasi_jumlah_tamu') == '100 - 200 Tamu' ? 'selected' : '' }}>
                      100 - 200 Tamu
                    </option>
                    <option value="300 - 500 Tamu" {{ old('estimasi_jumlah_tamu') == '300 - 500 Tamu' ? 'selected' : '' }}>
                      300 - 500 Tamu
                    </option>
                    <option value="500+ Tamu" {{ old('estimasi_jumlah_tamu') == '500+ Tamu' ? 'selected' : '' }}>
                      500+ Tamu
                    </option>
                  </select>
                  @error('estimasi_jumlah_tamu')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>

              <div class="mb-4 mt-3">
                <label for="lokasi_acara" class="form-label fw-semibold" style="color: #3B0D11;">
                  Lokasi Acara <span class="text-danger">*</span>
                </label>
                <textarea name="lokasi_acara"
                          id="lokasi_acara"
                          rows="3"
                          class="form-control @error('lokasi_acara') is-invalid @enderror"
                          placeholder="Tuliskan nama gedung, hotel, atau alamat lengkap lokasi acara pernikahan"
                          required>{{ old('lokasi_acara') }}</textarea>
                @error('lokasi_acara')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('user.katalog-paket') }}" class="btn btn-outline-secondary px-4">
                  Kembali ke Katalog
                </a>
                <button type="submit" class="btn px-4 text-white fw-semibold" style="background-color: #3B0D11; border-color: #3B0D11;">
                  Kirim Pemesanan
                </button>
              </div>
            </form>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>
@endsection