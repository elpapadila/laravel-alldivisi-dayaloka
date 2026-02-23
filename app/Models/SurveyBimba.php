<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyBimba extends Model
{
    protected $table = 'survey_bimba'; // Nama tabel

    protected $fillable = [
        'alamat_lengkap', 'google_maps', 'bangunan', 'nama_pemilik', 'hp_pemilik',
        'jumlah_kk_sekitar', 'anak_usia_315', 'mata_pencaharian', 'tingkat_ekonomi',
        'pendidikan_terdekat', 'perumahan_terdekat', 'pusat_keramaian',
        'jarak_alfamart', 'jarak_indomaret', 'jarak_alfa_indo', 'jarak_lain',
        'posisi_jalan', 'bisa_mobil', 'area_parkir', 'rawan_banjir',
        'fasilitas', 'listrik', 'air', 'sinyal_internet',
        'kelebihan_lokasi', 'kekurangan_lokasi'
    ];
}
