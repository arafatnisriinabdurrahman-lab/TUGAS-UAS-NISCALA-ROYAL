@extends ('layout.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Selamat datang di halaman dashboard admin')

@section('content')
    <div class="row g-4">
        <div class="col-sm-6 col-lg-3">
        <div class="card card-custom card-hover-shadow h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
            <div>
                <h6 class="card-title">Total Paket Pernikahan</h6>
                <h3 class="card-value">{{ $totalPaket }}</h3>
            </div>
            <i class="bi bi-gem card-icon text-primary"></i>
            </div>
        </div>
        </div>
        <div class="col-sm-6 col-lg-3">
        <div class="card card-custom card-hover-shadow h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
            <div>
                <h6 class="card-title">Total Kategori</h6>
                <h3 class="card-value">{{ $totalKategori }}</h3>
            </div>
            <i class="bi bi-tags card-icon text-success"></i>
            </div>
        </div>
        </div>
        <div class="col-sm-6 col-lg-3">
        <div class="card card-custom card-hover-shadow h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
            <div>
                <h6 class="card-title">Pesanan Masuk</h6>
                <h3 class="card-value">{{ $totalPelanggan }}</h3>
            </div>
            <i class="bi bi-calendar-check card-icon text-danger"></i>
            </div>
        </div>
        </div>
        <div class="col-sm-6 col-lg-3">
        <div class="card card-custom card-hover-shadow h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
            <div>
                <h6 class="card-title">Total Pengguna</h6>
                <h3 class="card-value">{{ $totalPengguna }}</h3>
            </div>
            <i class="bi bi-people card-icon text-info"></i>
            </div>
        </div>
        </div>
    
    </div>
@endsection