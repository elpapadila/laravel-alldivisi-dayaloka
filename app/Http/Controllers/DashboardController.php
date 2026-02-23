<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(){
        return view('welcome');
    }

    public function financeDashboard()
    {
        $bulanIni = date('m');
        $tahunIni = date('Y');

        // 1. Ringkasan Kas
        $totalCelengan = \App\Models\KeuanganCelengan::whereMonth('tanggal_tukar', $bulanIni)
                            ->whereYear('tanggal_tukar', $tahunIni)
                            ->sum('nominal');

        // Mengambil sum 'jumlah_donasi' dari tabel Majelis yang memiliki transaksi celengan bulan ini
        $totalDonasi = \App\Models\Majelis::whereMonth('jadwal_sosialisasi', $bulanIni)
                            ->whereYear('jadwal_sosialisasi', $tahunIni)
                            ->sum('jumlah_donasi');

        $totalSpp = \App\Models\PembayaranSpp::whereMonth('created_at', $bulanIni)
                            ->whereYear('created_at', $tahunIni)
                            ->sum('nominal_bayar');


        // --- LOGIKA GRAFIK CELENGAN ---
        $labels = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $dataCelengan = [];

        for ($m = 1; $m <= 12; $m++) {
            if ($m <= (int)date('m')) {
                $totalPerBulan = \App\Models\KeuanganCelengan::whereMonth('tanggal_tukar', $m)
                                    ->whereYear('tanggal_tukar', $tahunIni)
                                    ->sum('nominal');
                $dataCelengan[] = $totalPerBulan;
            } else {
                $dataCelengan[] = 0;
            }
        }

        // --- LOGIKA TUNGGAKAN SISWA ---
        $siswaAktif = \App\Models\Siswa::where('status', 'Aktif')->get();
        $tunggakan = [];
        foreach ($siswaAktif as $siswa) {
            $bulanNunggak = [];
            for ($i = 0; $i < 2; $i++) {
                $date = now()->subMonths($i);
                $m = $date->format('m');
                $y = $date->format('Y');
                $cekBayar = $siswa->pembayaran()->whereMonth('created_at', $m)
                                ->whereYear('created_at', $y)
                                ->exists();
                if (!$cekBayar) { $bulanNunggak[] = $date->translatedFormat('F'); }
            }
            if (count($bulanNunggak) > 0) {
                $tunggakan[] = [
                    'nama_anak' => $siswa->nama_anak,
                    'unit_bimba' => $siswa->unit_bimba,
                    'no_hp' => $siswa->no_hp_ortu,
                    'periode' => implode(', ', $bulanNunggak)
                ];
            }
        }
        $tunggakan = collect($tunggakan)->take(10);

        return view('pages.finance.dashboard', compact(
            'totalCelengan', 'totalDonasi', 'totalSpp', 'tunggakan', 'labels', 'dataCelengan'
        ));
    }

    public function dashboard()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $namaBulanIni = date('n');
        $tahunIni = date('Y');
        $bulanAngka = date('m');

        $marketingProgress = collect([]);
        $myKpis = null;
        $targetSosialisasi = $targetCelengan = $targetNominal = 0;
        $realisasiSosialisasi = $realisasiCelengan = $realisasiNominal = 0;

        $myKpis = \App\Models\KpiTarget::where('user_id', $user->id)
                    ->where('bulan', $namaBulanIni)
                    ->where('tahun', $tahunIni)
                    ->get();

        if (in_array($user->role, ['sdm', 'admin', 'finance', 'superAdmin'])) {
            // --- DATA KUMULATIF UNTUK CARD ATAS ---
            $targetSosialisasi = \App\Models\KpiTarget::where('bulan', $namaBulanIni)->where('tahun', $tahunIni)->sum('target_sosialisasi');
            $targetCelengan    = \App\Models\KpiTarget::where('bulan', $namaBulanIni)->where('tahun', $tahunIni)->sum('target_celengan');
            $targetNominal     = \App\Models\KpiTarget::where('bulan', $namaBulanIni)->where('tahun', $tahunIni)->sum('target_nominal');

            $realisasiSosialisasi = \App\Models\Majelis::whereMonth('created_at', $bulanAngka)->whereYear('created_at', $tahunIni)->count();
            $realisasiCelengan    = \App\Models\KeuanganCelengan::whereMonth('tanggal_tukar', $bulanAngka)->whereYear('tanggal_tukar', $tahunIni)->sum('terambil');
            $realisasiNominal     = \App\Models\KeuanganCelengan::whereMonth('tanggal_tukar', $bulanAngka)->whereYear('tanggal_tukar', $tahunIni)->sum('nominal')
            + \App\Models\Donatur::whereMonth('tanggal_donasi', $bulanAngka)->whereYear('tanggal_donasi', $tahunIni)->sum('jumlah_donasi');;

            $marketingProgress = \App\Models\User::all()->map(function($m) use ($namaBulanIni, $tahunIni, $bulanAngka) {
                // 1. Ambil query target untuk user ini di bulan & tahun berjalan
                $tasksQuery = \App\Models\KpiTarget::where('user_id', $m->id)
                            ->where('bulan', $namaBulanIni)
                            ->where('tahun', $tahunIni);

                // 2. Jumlahkan semua target (biar kalau ada 2 input target, hasilnya otomatis terjumlahkan)
                $targetSos = $tasksQuery->sum('target_sosialisasi');
                $targetCel = $tasksQuery->sum('target_celengan');
                $targetNom = $tasksQuery->sum('target_nominal');

                return [
                    'nama' => $m->name,
                    'role' => $m->role,
                    'status_tugas' => $tasksQuery->count() > 0 ? 'Aktif' : 'Belum Set',

                    // Target hasil penjumlahan (sum)
                    'target_sosialisasi' => $targetSos,
                    'target_celengan' => $targetCel,
                    'target_nominal' => $targetNom,

                    // Realisasi Sosialisasi
                    'realisasi_sosialisasi' => \App\Models\Majelis::where('user_id', $m->id)
                        ->whereMonth('created_at', $bulanAngka)
                        ->whereYear('created_at', $tahunIni)->count(),

                    // Realisasi Celengan
                    'realisasi_celengan' => \App\Models\KeuanganCelengan::where('user_id', $m->id)
                        ->whereMonth('tanggal_tukar', $bulanAngka)
                        ->whereYear('tanggal_tukar', $tahunIni)->sum('terambil'),

                    // Realisasi Nominal (Celengan + Donatur Baru)
                    'realisasi_nominal' => (\App\Models\KeuanganCelengan::whereHas('majelis', function($q) use ($m) {
                        $q->where('user_id', $m->id);
                    })->whereMonth('tanggal_tukar', $bulanAngka)
                    ->whereYear('tanggal_tukar', $tahunIni)->sum('nominal'))
                    + \App\Models\Donatur::where('user_id', $m->id)
                    ->whereMonth('tanggal_donasi', $bulanAngka)
                    ->whereYear('tanggal_donasi', $tahunIni)->sum('jumlah_donasi'),
                ];
            });
        } else {
            // --- LOGIKA UNTUK MARKETING/KARYAWAN INDIVIDU ---
            // Gunakan sum() pada collection $myKpis agar semua target dari semua tugas terjumlahkan
            $targetSosialisasi = $myKpis->sum('target_sosialisasi');
            $targetCelengan    = $myKpis->sum('target_celengan');
            $targetNominal     = $myKpis->sum('target_nominal');

            $realisasiSosialisasi = \App\Models\Majelis::where('user_id', $user->id)->whereMonth('created_at', $bulanAngka)->whereYear('created_at', $tahunIni)->count();
            $realisasiCelengan    = \App\Models\KeuanganCelengan::where('user_id', $user->id)->whereMonth('tanggal_tukar', $bulanAngka)->whereYear('tanggal_tukar', $tahunIni)->sum('terambil');

            $realisasiNominal = (\App\Models\KeuanganCelengan::whereHas('majelis', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->whereMonth('tanggal_tukar', $bulanAngka)->whereYear('tanggal_tukar', $tahunIni)->sum('nominal'))
            + \App\Models\Donatur::where('user_id', $user->id)->whereMonth('tanggal_donasi', $bulanAngka)->whereYear('tanggal_donasi', $tahunIni)->sum('jumlah_donasi');
        }

        $persenSosialisasi = ($targetSosialisasi > 0) ? ($realisasiSosialisasi / $targetSosialisasi) * 100 : 0;
        $persenCelengan    = ($targetCelengan > 0) ? ($realisasiCelengan / $targetCelengan) * 100 : 0;
        $persenNominal     = ($targetNominal > 0) ? ($realisasiNominal / $targetNominal) * 100 : 0;

        return view('welcome', compact(
            'user', 'myKpis', 'marketingProgress', 'targetSosialisasi', 'targetCelengan', 'targetNominal',
            'realisasiSosialisasi', 'realisasiCelengan', 'realisasiNominal', 'persenSosialisasi', 'persenCelengan', 'persenNominal'
        ));
    }
}
