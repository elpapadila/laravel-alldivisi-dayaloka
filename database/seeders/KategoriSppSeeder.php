<?php

namespace Database\Seeders;

use App\Models\KategoriSpp;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSppSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $data = [
            ['nama_kelas' => 'Smart 1', 'harga' => 250000],
            ['nama_kelas' => 'Smart 2', 'harga' => 300000],
            ['nama_kelas' => 'Smart 3', 'harga' => 350000],
            ['nama_kelas' => 'Tahfidz Smart 1', 'harga' => 150000],
            ['nama_kelas' => 'Tahfidz Smart 2', 'harga' => 175000],
            ['nama_kelas' => 'Tahfidz Smart 3', 'harga' => 200000],
            ['nama_kelas' => 'Private', 'harga' => 400000],
            ['nama_kelas' => 'Cuti', 'harga' => 50000],
        ];

        foreach ($data as $d) {
            KategoriSpp::create($d);
        }
    }
}
