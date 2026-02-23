<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $fillable = [
        'tanggal_pesan',
        'nama_unit',
        'status',
        'tgl_pengambilan',
        'tgl_pembayaran',
        'tipe_unit',
        'paket',
        'foto'
    ];

    // Relasi: Satu pemesanan punya banyak barang detail
    public function details()
    {
        return $this->hasMany(PemesananDetail::class, 'pemesanan_id');
    }
}
