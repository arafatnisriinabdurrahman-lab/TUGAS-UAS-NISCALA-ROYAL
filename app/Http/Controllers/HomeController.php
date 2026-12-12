<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\PaketPernikahan;

class HomeController extends Controller
{
    public function home()
    {
        $pakets = PaketPernikahan::with('kategori')->latest()->take(3)->get();
        return view('user.home', compact('pakets'));
    }

    public function katalogPaket()
    {

    $pakets = PaketPernikahan::with('kategori')->latest()->get();
    $kategoris = Kategori::all();
    return view('user.katalog', compact('pakets', 'kategoris'));

    }
}