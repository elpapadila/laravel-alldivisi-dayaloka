<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PembayaranSpp extends Model
{
    use HasFactory;

    protected $table = 'pembayaran_spps';
    protected $fillable = [
        'siswa_id',
        'tanggal_bayar',
        'bulan_bayar',
        'tahun_bayar',
        'nominal_bayar',
        'keterangan'
    ];

    // Relasi: Setiap transaksi pembayaran adalah milik satu siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}
