@extends('layout.user')

@section('title', 'Katalog Paket Pernikahan - Niscala Royal')

@section('content')
	<!-- START SECTION TOP -->
	<section class="section-top">
		<div class="container">
			<div class="col-lg-10 offset-lg-1 text-center">
				<div class="section-top-title wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.3s" data-wow-offset="0">
					<h1>Katalog Paket</h1>
					<ul>
						<li><a href="{{ route('user.beranda') }}">Home</a></li>
						<li> / Katalog Paket</li>
					</ul>
				</div>
			</div>
		</div>
	</section>	
	<!-- END SECTION TOP -->
	
	<!-- START KATALOG PAKET -->
	<section class=" section-padding">
		<div class="container">			
			<div class="row">
				@forelse ($pakets as $item)
					<div class="col-lg-4 col-sm-6 col-xs-12">
						<div class="single_course">
							<div class="single_c_img">
								<img src="{{ $item->gambar ? asset('storage/' . $item->gambar) : asset('assetsUser/img/course/1.png') }}" class="img-fluid" alt="{{ $item->nama_paket }}" />
								<span>{{ $item->kategori->nama_kategori ?? 'Umum' }}</span>
							</div>
							<h4>
								<a href="{{ route('booking.create', ['paket_id' => $item->id]) }}">
									{{ $item->nama_paket }}
								</a>
							</h4>
							<p><span class="ti-user"> </span> Kapasitas {{ number_format($item->kapasitas_tamu ?? 0, 0, ',', '.') }} Tamu</p>
							<p><span class="ti-heart"> </span> {{ \Illuminate\Support\Str::limit($item->deskripsi, 75) }}</p>
							<div class="price">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
							<div class="mt-3">
								<a href="{{ route('booking.create', ['paket_id' => $item->id]) }}" class="btn btn-sm w-100 text-white fw-semibold" style="background-color: #3B0D11; border-color: #3B0D11;">
									Pesan Paket Ini
								</a>
							</div>
						</div>
					</div><!-- END COL -->
				@empty
					<div class="col-12 text-center">
						<p>Belum ada paket pernikahan pada katalog.</p>
					</div>
				@endforelse
			</div><!--- END ROW -->
		</div><!--- END CONTAINER -->		
	</section>
	<!-- END KATALOG PAKET -->
@endsection