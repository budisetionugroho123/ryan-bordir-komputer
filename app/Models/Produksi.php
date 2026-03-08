<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produksi extends Model
{
    protected $fillable = [
        'kode_pesanan',
        'nama_pelanggan',
        'jenis_kain',
        'ukuran_desain',
        'jumlah_warna',
        'stitch_count',
        'jumlah_pesanan',
        'kompleksitas',
        'aktual_jam',
        'prediksi_jam',
        'error',
        'status',
    ];
}
