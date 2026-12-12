<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $table = 'pemesanan';

    protected $fillable = [
        'user_id',
        'paket_pernikahan_id',
        'nama_pemesan',
        'lokasi_acara',
        'tanggal_acara',
        'sesi_waktu',
        'estimasi_jumlah_tamu',
        'no_whatsapp',
        'status_pembayaran',
        'status',
];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function paketPernikahan()
    {
        return $this->belongsTo(PaketPernikahan::class, 'paket_pernikahan_id');
    }
}