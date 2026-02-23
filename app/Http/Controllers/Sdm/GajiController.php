<?php

namespace App\Http\Controllers\Sdm;

use App\Http\Controllers\Controller;
use App\Models\Gaji;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class GajiController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\Gaji::query();

        // Filter berdasarkan Bulan dan Tahun
        if ($request->has('filter_bulan') && $request->filter_bulan != '') {
            $date = \Carbon\Carbon::parse($request->filter_bulan);
            $query->whereMonth('periode', $date->month)
                ->whereYear('periode', $date->year);
        }

        $gajis = $query->latest('periode')->get();
        return view('pages.sdm.gaji.index', compact('gajis'));
    }

    public function create()
    {
        $karyawan = User::all();
        return view('pages.sdm.gaji.create', compact('karyawan'));
    }

    public function store(Request $request)
    {
        // Menggunakan all() sudah cukup selama fillable di Model Gaji sudah lengkap
        Gaji::create($request->all());
        return redirect()->route('sdm.gaji.index')->with('success', 'Slip Gaji berhasil dibuat!');
    }

    public function show($id)
    {
        $gaji = Gaji::findOrFail($id);

        // PERBAIKAN: Tambahkan variabel baru ke dalam perhitungan
        $total_penghasilan = $gaji->gaji_pokok +
                             $gaji->makan +
                             $gaji->transport +
                             $gaji->tunjangan_jabatan +
                             $gaji->mengajar_rtq +
                             $gaji->kursus +
                             $gaji->private +
                             $gaji->keaktifan;

        // PERBAIKAN: Tambahkan potongan SP dan Keterlambatan
        $total_potongan = $gaji->pot_pertanggungan +
                          $gaji->pot_payroll +
                          $gaji->pot_kehadiran +
                          $gaji->pot_keterlambatan +
                          $gaji->pot_sp +
                          $gaji->pot_kasbon;

        $penerimaan_bersih = $total_penghasilan - $total_potongan;
        $terbilang = $this->terbilang($penerimaan_bersih) . " Rupiah";

        $pdf = Pdf::loadView('pages.sdm.gaji.show', compact(
            'gaji', 'penerimaan_bersih', 'terbilang'
        ))->setPaper('a4', 'portrait');

        $pdf->getDomPDF()->set_option("isRemoteEnabled", true);

        return $pdf->stream('Slip_Gaji_'.$gaji->nama_karyawan.'_'.$gaji->periode.'.pdf');
    }

    public function edit($id)
    {
        $gaji = Gaji::findOrFail($id);
        return view('pages.sdm.gaji.edit', compact('gaji'));
    }

    public function update(Request $request, $id)
    {
        $gaji = Gaji::findOrFail($id);
        $gaji->update($request->all());
        return redirect()->route('sdm.gaji.index')->with('success', 'Data slip gaji berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $gaji = Gaji::findOrFail($id);
        $gaji->delete();
        return redirect()->route('sdm.gaji.index')->with('success', 'Data slip gaji berhasil dihapus!');
    }

    private function terbilang($angka) {
        $angka = abs($angka);
        $baca = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
        $terbilang = "";

        if ($angka < 12) {
            $terbilang = " " . $baca[$angka];
        } elseif ($angka < 20) {
            $terbilang = $this->terbilang($angka - 10) . " belas";
        } elseif ($angka < 100) {
            $terbilang = $this->terbilang($angka / 10) . " puluh" . $this->terbilang($angka % 10);
        } elseif ($angka < 200) {
            $terbilang = " seratus" . $this->terbilang($angka - 100);
        } elseif ($angka < 1000) {
            $terbilang = $this->terbilang($angka / 100) . " ratus" . $this->terbilang($angka % 100);
        } elseif ($angka < 2000) {
            $terbilang = " seribu" . $this->terbilang($angka - 1000);
        } elseif ($angka < 1000000) {
            $terbilang = $this->terbilang($angka / 1000) . " ribu" . $this->terbilang($angka % 1000);
        } elseif ($angka < 1000000000) {
            $terbilang = $this->terbilang($angka / 1000000) . " juta" . $this->terbilang($angka % 1000000);
        }

        return $terbilang;
    }
}
