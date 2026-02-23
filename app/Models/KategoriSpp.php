<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriSpp extends Model
{
    use HasFactory;

    protected $table = 'kategori_spps'; // Nama tabel di database
    protected $fillable = ['nama_kelas', 'harga'];

    // Relasi: Satu kategori bisa punya banyak siswa
    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'kategori_id');
    }
}
