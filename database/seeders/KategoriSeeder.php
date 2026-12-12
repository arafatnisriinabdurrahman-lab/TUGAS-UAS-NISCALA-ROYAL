<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            'Intimate Wedding',
            'Adat Tradisional',
            'Royal Luxury',
            'Garden Party',
            'Rustic',
            'Modern Minimalist',
            'Modern Nasional',
            'Industrial',
            'Bohemian',
            'Vintage',
            'Beach Wedding',
            'Fairytale',
        ];

        foreach ($kategoris as $nama) {
            Kategori::create([
                'nama_kategori' => $nama,
            ]);
        }
    }
}