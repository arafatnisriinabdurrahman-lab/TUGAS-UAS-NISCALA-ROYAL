<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\PaketPernikahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaketController extends Controller
{
    public function index()
    {
        $pakets = PaketPernikahan::with('kategori')->orderBy('nama_paket')->get();
        return view('admin.data-paket', compact('pakets'));

        $search = $request->input('search');
        $pakets = PaketPernikahan::with('kategori')->when($search, function ($query, $search) {
            $query->where('nama_paket', 'like', "%{$search}%");
        })
        ->latest()->paginate(6)->withQueryString();
        
        return view('admin.paket.index', compact('pakets', 'search'));
    }

    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
        $paket = new PaketPernikahan();

        return view('admin.paket.create', compact('kategori', 'paket'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('paket', 'public');
        }

        PaketPernikahan::create($data);

        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket pernikahan berhasil ditambahkan.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'nama_paket'  => 'required|string|max:150',
            'harga'       => 'required|numeric|min:0',
            'deskripsi'   => 'required|string',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:8048',
        ], [
            'required' => ':attribute wajib diisi.',
            'exists'   => 'Kategori yang dipilih tidak valid.',
            'string'   => ':attribute harus berupa teks.',
            'numeric'  => ':attribute harus berupa angka.',
            'min'      => ':attribute kurang dari batas yang diizinkan.',
            'max'      => ':attribute melebihi batas yang diizinkan.',
            'image'    => ':attribute harus berupa file gambar.',
            'mimes'    => ':attribute harus berformat jpg, jpeg, png, atau webp.',
        ], [
            'kategori_id' => 'Kategori paket',
            'nama_paket'  => 'Nama paket',
            'harga'       => 'Harga paket',
            'deskripsi'   => 'Deskripsi / fasilitas paket',
            'gambar'      => 'Foto paket',
        ]);
    }

    public function show(PaketPernikahan $paket)
    {
        return view('admin.paket.show', compact('paket'));
    }

    public function edit(PaketPernikahan $paket)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.paket.edit', compact('paket', 'kategori'));
    }

    public function update(Request $request, PaketPernikahan $paket)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('gambar')) {
            if ($paket->gambar && Storage::disk('public')->exists($paket->gambar)) {
                Storage::disk('public')->delete($paket->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('paket', 'public');
        }

        $paket->update($data);

        return redirect()->route('admin.paket.index')
            ->with('success', 'Data paket pernikahan berhasil diperbarui.');
    }

    public function destroy(PaketPernikahan $paket)
    {
        if ($paket->gambar && Storage::disk('public')->exists($paket->gambar)) {
            Storage::disk('public')->delete($paket->gambar);
        }

        $nama = $paket->nama_paket;
        $paket->delete();

        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket "' . $nama . '" berhasil dihapus.');
    }
}