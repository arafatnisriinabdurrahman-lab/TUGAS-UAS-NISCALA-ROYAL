<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaketPernikahan extends Model
{
    use HasFactory;

    protected $table = 'paket_pernikahan';

    protected $fillable = [
        'kategori_id',
        'nama_paket',
        'harga',
        'deskripsi',
        'gambar',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class, 'paket_pernikahan_id');
    }
}