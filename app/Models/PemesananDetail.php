<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemesananDetail extends Model
{
    protected $fillable = [
        'pemesanan_id',
        'nama_barang',
        'qty'
    ];

    // Relasi: Detail ini milik sebuah Pemesanan
    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class, 'pemesanan_id');
    }
}
