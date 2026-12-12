<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\PaketPernikahan;
use App\Models\Pemesanan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPaket      = PaketPernikahan::count();
        $totalKategori   = Kategori::count();
        $totalPengguna   = User::count();
        $totalPelanggan = User::where('role', 'user')->count();
        $totalPesanan = Pemesanan::count();

        $totalBooking    = $totalPesanan;
        $bookingMenunggu = Pemesanan::where('status', 'menunggu')->count();

        $totalPendapatan = Pemesanan::with('paketPernikahan')->where(function ($query) {
                $query->where('status', 'dikonfirmasi');
            })
            ->get()
            ->sum(fn ($booking) => $booking->paketPernikahan->harga ?? 0);

        $recentBookings = Pemesanan::with('paketPernikahan')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalPaket',
            'totalKategori',
            'totalPesanan',
            'totalPengguna',
            'totalBooking',
            'bookingMenunggu',
            'totalPendapatan',
            'recentBookings',
            'totalPelanggan'
        ));
    }
}