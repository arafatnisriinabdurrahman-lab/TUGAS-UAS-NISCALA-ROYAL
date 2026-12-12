<?php

namespace Database\Seeders;

use App\Models\PaketPernikahan;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class PaketPernikahanSeeder extends Seeder
{
    public function run(): void
    {
        $intimate = Kategori::where('nama_kategori', 'Intimate Wedding')->first();
        $adat     = Kategori::where('nama_kategori', 'Adat Tradisional')->first();
        $royal    = Kategori::where('nama_kategori', 'Royal Luxury')->first();

        PaketPernikahan::create([
            'kategori_id' => $intimate?->id,
            'nama_paket'  => 'Niscala Intimate Silver',
            'harga'       => 15000000,
            'deskripsi'   => "Dekorasi pelaminan minimalis elegan (6 meter)\nRias & busana pengantin akad + resepsi (1 pasang)\nDokumentasi foto & video cinematic (1 hari acara)\nMC & 3 orang tim Wedding Organizer profesional",
            'gambar'      => null,
        ]);

        PaketPernikahan::create([
            'kategori_id' => $adat?->id,
            'nama_paket'  => 'Niscala Heritage Gold',
            'harga'       => 35000000,
            'deskripsi'   => "Dekorasi pelaminan megah adat/modern (10 meter) + taman\nRias & busana pengantin + 2 pasang orang tua + 4 pagar ayu\nCatering prasmanan 300 porsi + 3 gubukan spesial\nDokumentasi foto, video cinematic & album eksklusif\nFull band akustik, MC & 6 orang tim Wedding Organizer",
            'gambar'      => null,
        ]);

        PaketPernikahan::create([
            'kategori_id' => $royal?->id,
            'nama_paket'  => 'Niscala Royal Platinum',
            'harga'       => 65000000,
            'deskripsi'   => "All-in Gedung / Ballroom + dekorasi full tema Royal Luxury\nRias & busana pengantin premium (3 kali ganti) + keluarga besar\nCatering VIP 600 porsi + 6 gubukan & dessert corner\nDokumentasi prewedding, foto, video drone & same-day edit\nEntertainment lengkap, MC profesional & 10 tim WO penuh",
            'gambar'      => null,
        ]);
    }
}