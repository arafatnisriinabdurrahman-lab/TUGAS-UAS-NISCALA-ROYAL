<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaketPernikahan;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PemesananController extends Controller
{
    public function index()
    {
        $bookings = Pemesanan::with(['paketPernikahan', 'user'])->latest()->get();

        return view('admin.booking.index', compact('bookings'));
    }

    public function show($id)
    {
        $booking = Pemesanan::with(['paketPernikahan', 'user'])->findOrFail($id);

        return view('admin.booking.show', compact('booking'));
    }

    public function create(Request $request)
    {
        $pakets = PaketPernikahan::orderBy('nama_paket')->get();
        $selectedPaket = $request->has('paket_id')
            ? PaketPernikahan::find($request->paket_id)
            : null;

        return view('user.booking', compact('pakets', 'selectedPaket'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'paket_pernikahan_id'  => 'required|exists:paket_pernikahan,id',
            'nama_pemesan'         => 'required|string|max:255',
            'lokasi_acara'         => 'required|string',
            'tanggal_acara'        => 'required|date',
            'sesi_waktu'           => 'required|string|max:255',
            'estimasi_jumlah_tamu' => 'required|string|max:255',
            'no_whatsapp'          => 'required|string|max:25',
        ], [
            'required' => ':attribute wajib diisi.',
            'exists'   => 'Paket pernikahan yang dipilih tidak valid.',
            'date'     => 'Format tanggal acara tidak valid.',
        ], [
            'paket_pernikahan_id'  => 'Paket pernikahan',
            'nama_pemesan'         => 'Nama pemesan',
            'lokasi_acara'         => 'Lokasi acara',
            'tanggal_acara'        => 'Tanggal acara',
            'sesi_waktu'           => 'Sesi waktu',
            'estimasi_jumlah_tamu' => 'Estimasi jumlah tamu',
            'no_whatsapp'          => 'Nomor WhatsApp',
        ]);

        $catatanLengkap = "Nama Pemesan: {$validated['nama_pemesan']}\n"
            . "No. WhatsApp: {$validated['no_whatsapp']}\n"
            . "Sesi Waktu: {$validated['sesi_waktu']}\n"
            . "Estimasi Tamu: {$validated['estimasi_jumlah_tamu']}\n"
            . "Lokasi Acara: {$validated['lokasi_acara']}";

        Pemesanan::create([
            'user_id'             => Auth::id(),
            'paket_pernikahan_id' => $validated['paket_pernikahan_id'],
            'tanggal_acara'       => $validated['tanggal_acara'],
            'catatan'             => $catatanLengkap,
            'status'              => 'menunggu',
        ]);

        return redirect()->back()->with('success', 'Pemesanan berhasil dikirim! Admin kami akan segera menghubungi Anda via WhatsApp.');
    }

    public function update(Request $request, $id)
    {
        $booking = Pemesanan::with('user')->findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:menunggu,dikonfirmasi,lunas,ditolak',
        ], [
            'status.required' => 'Status pemesanan wajib dipilih.',
            'status.in'       => 'Pilihan status tidak valid.',
        ]);

        $booking->update([
            'status' => $validated['status'],
        ]);

        $namaPemesan = $booking->user->name ?? 'Pelanggan';

        return redirect()->route('admin.booking.index')
            ->with('success', 'Status pemesanan atas nama ' . $namaPemesan . ' berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $booking = Pemesanan::with('user')->findOrFail($id);
        $namaPemesan = $booking->user->name ?? 'Pelanggan';
        $booking->delete();

        return redirect()->route('admin.booking.index')
            ->with('success', 'Data pemesanan atas nama ' . $namaPemesan . ' berhasil dihapus.');
    }
}