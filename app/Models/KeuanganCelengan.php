<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KeuanganCelengan extends Model
{
    protected $table = 'keuangan_celengans';

    protected $fillable = [
        'majelis_id', 'tanggal_tukar', 'jumlah_celengan',
        'terambil', 'baru', 'sisa', 'total_sebar',
        'nominal', 'status_kerjasama', 'catatan', 'user_id', 'foto'
    ];

    // Relasi: Satu data keuangan ini "Milik" satu Majelis
    public function majelis(): BelongsTo
    {
        return $this->belongsTo(Majelis::class);
    }
    public function user(): BelongsTo
    {
        // Hubungkan user_id di tabel ini ke tabel User
        return $this->belongsTo(User::class, 'user_id');
    }
}
