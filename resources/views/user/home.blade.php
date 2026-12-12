@extends('layout.user')

@section('title', 'Beranda - Niscala Royal Wedding Organizer')

@section('content')
		<!-- START HOME -->
		<section class="home_bg hb_height" style="background-image: url({{ asset('assetsUser/img/bg/home-bg.jpg') }}); background-size:cover; background-position: center center;">
			<div class="container">
				<div class="row">
				  <div class="col-lg-6 col-sm-12 col-xs-12">
					<div class="hero-text ht_top">
						<h1><span>Niscala Royal</span> Wujudkan Pernikahan Impian Anda</h1>
						<p>Layanan perencanaan, dekorasi, dan koordinasi acara pernikahan elegan yang dirancang khusus untuk hari istimewa Anda.</p>
					</div>
					<div class="home_sb">
						<form action="{{ route('user.katalog-paket') }}" method="GET" class="banner_subs">
							<input type="text" name="search" class="form-control home_si" placeholder="Cari paket pernikahan impian Anda..." value="{{ request('search') }}">
							<button type="submit" class="subscribe__btn">Cari <i class="fa fa-paper-plane-o"></i></button>
						</form>
					</div>					
				  </div><!--- END COL -->
				  <div class="col-lg-6 col-sm-12 col-xs-12">
					<div class="hero-text-img">
						<img src="{{ asset('assetsUser/img/home.png') }}" class="img-fluid" alt="" style="max-height: 750px; width: auto; object-fit: contain;">
					</div>					
				  </div><!--- END COL -->						  
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END  HOME -->			

		<!-- START COUNTER -->
		<section class="count_area counter_feature">
			<div class="container">
				<div class="row">
					<div class="col-lg-3 col-sm-6 col-xs-12">
						<div class="single-counter">
							<span class="ti-gift sc_one"></span>
							<h2 class="counter-num">{{ $totalPaket ?? 12 }}</h2>
							<p>Pilihan Paket Eksklusif</p>
						</div>							
					</div>
					<div class="col-lg-3 col-sm-6 col-xs-12">
						<div class="single-counter">
							<span class="ti-medall-alt sc_two"></span>
							<h2 class="counter-num">{{ $totalKategori ?? 6 }}</h2>
							<p>Kategori Tema Acara</p>
						</div>
					</div><!-- END COL -->
					<div class="col-lg-3 col-sm-6 col-xs-12">
						<div class="single-counter">
							<span class="ti-calendar sc_three"></span>
							<h2 class="counter-num">350</h2>
							<p>Pernikahan Terlaksana</p>
						</div>
					</div><!-- END COL -->
					<div class="col-lg-3 col-sm-6 col-xs-12">
						<div class="single-counter">
							<span class="ti-user sc_four"></span>
							<h2 class="counter-num">45</h2>
							<p>Vendor & Tim Profesional</p>
						</div>
					</div><!-- END COL -->						
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->		
		</section>
		<!-- END COUNTER -->
@endsection