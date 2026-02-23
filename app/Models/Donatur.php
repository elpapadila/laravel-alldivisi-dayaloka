<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donatur extends Model
{
    protected $table = 'donaturs';

    protected $fillable = [
        'nama_donatur',
        'nomor_hp',
        'alamat',
        'tanggal_donasi',
        'jumlah_donasi',
        'foto_spk',
        'user_id'
    ];

    // Menghubungkan donatur ke user (petugas)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
