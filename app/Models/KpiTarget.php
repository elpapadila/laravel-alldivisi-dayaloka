<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KpiTarget extends Model
{
    protected $table = 'kpi_targets';

    protected $fillable = ['user_id', 'bulan', 'tahun', 'target_sosialisasi', 'target_celengan', 'target_nominal', 'detail_tugas', 'tgl_diberi_tugas', 'deadline_tugas', 'tgl_selesai', 'status_tugas'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
