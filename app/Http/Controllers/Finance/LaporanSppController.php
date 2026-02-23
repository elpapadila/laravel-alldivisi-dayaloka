<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\PembayaranSpp;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanSppController extends Controller
{
    public function index(Request $request)
    {
        $bulanNomor = $request->get('bulan_angka', date('m')); // 01-12
        $tahun = $request->get('tahun', date('Y'));
        $unit = $request->get('unit');

        // Nama bulan dalam Indonesia untuk perbandingan string
        $namaBulanIndo = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];
        $bulanTeks = $namaBulanIndo[$bulanNomor];

        // 1. Ambil SEMUA uang yang masuk di bulan kalender ini
        $query = PembayaranSpp::with('siswa.kategori')
            ->whereMonth('tanggal_bayar', $bulanNomor)
            ->whereYear('tanggal_bayar', $tahun);

        if ($unit) {
            $query->whereHas('siswa', function($q) use ($unit) {
                $q->where('unit_bimba', $unit);
            });
        }

        $semuaTransaksi = $query->get();

        // 2. Kelompokkan Transaksi
        $bayarBulanIni = $semuaTransaksi->filter(fn($item) => $item->bulan_bayar == $bulanTeks);
        $bayarPiutang = $semuaTransaksi->filter(fn($item) => $item->bulan_bayar != $bulanTeks);

        // 3. Cari Siswa yang BELUM BAYAR (Hanya untuk bulan ini)
        $siswaAktif = Siswa::where('status', 'Aktif');
        if ($unit) $siswaAktif->where('unit_bimba', $unit);

        $idSiswaSudahBayar = $bayarBulanIni->pluck('siswa_id')->toArray();
        $belumBayar = $siswaAktif->whereNotIn('id', $idSiswaSudahBayar)->with('kategori')->get();

        return view('pages.finance.spp.laporanIndex', compact(
            'bayarBulanIni', 'bayarPiutang', 'belumBayar',
            'bulanTeks', 'tahun', 'unit'
        ));
    }

    // Nanti di sini kita tambah fungsi download PDF/Excel per unit
    public function downloadPdf(Request $request)
    {
        $bulanNomor = $request->get('bulan_angka', date('m'));
        $tahun = $request->get('tahun', date('Y'));
        $unit = $request->get('unit');

        $namaBulanIndo = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];
        $bulanTeks = $namaBulanIndo[$bulanNomor];

        // Query data (sama seperti di fungsi index)
        $query = PembayaranSpp::with('siswa.kategori')
            ->whereMonth('tanggal_bayar', $bulanNomor)
            ->whereYear('tanggal_bayar', $tahun);

        if ($unit) {
            $query->whereHas('siswa', function($q) use ($unit) {
                $q->where('unit_bimba', $unit);
            });
        }

        $semuaTransaksi = $query->get();
        $bayarBulanIni = $semuaTransaksi->filter(fn($item) => $item->bulan_bayar == $bulanTeks);
        $bayarPiutang = $semuaTransaksi->filter(fn($item) => $item->bulan_bayar != $bulanTeks);

        $siswaAktif = Siswa::where('status', 'Aktif');
        if ($unit) $siswaAktif->where('unit_bimba', $unit);

        $idSiswaSudahBayar = $bayarBulanIni->pluck('siswa_id')->toArray();
        $belumBayar = $siswaAktif->whereNotIn('id', $idSiswaSudahBayar)->with('kategori')->get();

        // Load view khusus untuk PDF (kita buat filenya setelah ini)
        $pdf = Pdf::loadView('pages.finance.spp.laporanPdf', compact(
            'bayarBulanIni', 'bayarPiutang', 'belumBayar',
            'bulanTeks', 'tahun', 'unit'
        ))->setPaper('a4', 'portrait');

        $pdf->getDomPDF()->set_option("isRemoteEnabled", true);

        return $pdf->stream('Laporan_SPP_'.$unit.'_'.$bulanTeks.'.pdf');
    }
}
