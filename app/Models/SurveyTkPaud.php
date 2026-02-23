<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyTkPaud extends Model
{
    protected $table = 'survey_tk_paud';
    protected $fillable = ['nama_sekolah', 'kepala_sekolah', 'alamat', 'nomor_telpon', 'jumlah_murid', 'foto', 'maps'];

    // Agar Laravel otomatis mengubah array foto menjadi teks saat simpan ke DB
    protected $casts = [
        'foto' => 'array'
    ];
}
