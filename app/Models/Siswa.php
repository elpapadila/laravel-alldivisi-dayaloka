<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswas';

    protected $fillable = [
        'nama_anak',
        'unit_bimba',
        'kategori_id',
        'status'
    ];

    // Relasi: Siswa "memiliki" satu kategori/harga kelas
    public function kategori()
    {
        return $this->belongsTo(KategoriSpp::class, 'kategori_id');
    }

    // Relasi: Satu siswa bisa punya banyak riwayat pembayaran
    public function pembayaran()
    {
        return $this->hasMany(PembayaranSpp::class, 'siswa_id');
    }
}
