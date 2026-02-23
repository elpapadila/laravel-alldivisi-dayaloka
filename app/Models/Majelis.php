<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Majelis extends Model
{
    // 1. Kasih tahu nama tabelnya (jika nama tabel di DB bukan 'majelis')
    protected $table = 'majelis';

    // 2. Kasih izin kolom mana saja yang boleh diisi lewat form
    protected $fillable = [
        'nama_majelis',
        'alamat',
        'ketua_majelis',
        'jadwal_talim',
        'jadwal_sosialisasi',
        'maps',
        'status',
        'jumlah_donasi',
        'jumlah_goals',
        'foto',
        'user_id'
    ];

    public function keuangan()
    {
        return $this->hasMany(KeuanganCelengan::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
