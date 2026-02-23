<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\KeuanganCelengan;
use App\Models\Majelis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CelenganController extends Controller
{
    public function index()
    {
        $hariIni = \Carbon\Carbon::today()->format('Y-m-d');
        $bulanIni = \Carbon\Carbon::now()->format('m');
        $tahunIni = \Carbon\Carbon::now()->format('Y');

        // 1. Data untuk Tabel Riwayat (Semua Data)
        $penukaran = KeuanganCelengan::with('majelis')->latest()->get();

        // 2. Data untuk Card (Rekap Bulan Ini)
        $card['uang_bulan_ini'] = KeuanganCelengan::whereMonth('tanggal_tukar', $bulanIni)
                                    ->whereYear('tanggal_tukar', $tahunIni)->sum('nominal');
        $card['terambil_bulan_ini'] = KeuanganCelengan::whereMonth('tanggal_tukar', $bulanIni)
                                    ->whereYear('tanggal_tukar', $tahunIni)->sum('terambil');
        $card['total_sebar'] = KeuanganCelengan::sum('total_sebar');

        // 3. Data untuk Laporan Harian (Sesuai format yang kamu mau)
        $laporanHarian = KeuanganCelengan::whereDate('tanggal_tukar', $hariIni)
                            ->with('majelis')
                            ->get();

        $totalHarian = $laporanHarian->sum('nominal');

        // Membuat teks laporan untuk WhatsApp
        $teksWA = "Laporan Penukaran Hari Ini (" . date('d/m/Y') . "):\n\n";
        foreach ($laporanHarian as $key => $lh) {
            $no = $key + 1;
            $nominal = number_format($lh->nominal, 0, ',', '.');
            $teksWA .= "{$no}. {$lh->majelis->nama_majelis} {$lh->terambil}/{$lh->jumlah_celengan} | Rp {$nominal}\n";
        }
        $teksWA .= "\nTotal: Rp " . number_format($totalHarian, 0, ',', '.');

        // Encode teks agar aman dikirim lewat link URL
        $urlWA = "https://wa.me/?text=" . urlencode($teksWA);

        return view('pages.finance.celengan.index', compact(
            'penukaran', 'card', 'laporanHarian', 'totalHarian', 'urlWA'
        ));
    }

    // Fungsi helper untuk menentukan stok awal celengan di lapangan
    private function tentukanJumlahAwal($majelis_id)
    {
        // 1. Cek apakah majelis ini sudah pernah melakukan penukaran sebelumnya
        $penukaranTerakhir = KeuanganCelengan::where('majelis_id', $majelis_id)
            ->orderBy('tanggal_tukar', 'desc')
            ->orderBy('id', 'desc')
            ->first();

        if ($penukaranTerakhir) {
            // Jika ada data sebelumnya, maka stok awal hari ini adalah 'total_sebar' terakhir
            return $penukaranTerakhir->total_sebar;
        }

        // 2. Jika belum pernah tukar, ambil angka 'goals' dari tabel majelis
        $majelis = Majelis::find($majelis_id);
        return $majelis ? $majelis->goals : 0;
    }

    // Fungsi untuk melayani permintaan AJAX dari view
    public function getJumlahAwal($majelis_id)
    {
        $jumlah = $this->tentukanJumlahAwal($majelis_id);
        return response()->json(['jumlah_awal' => $jumlah]);
    }

    public function create()
    {
        $majelis = Majelis::whereIn('status', ['Goals', 'Donasi'])->get();
        $marketings = \App\Models\User::whereIn('role', ['marketing', 'os'])->get();
        return view('pages.finance.celengan.create', compact('majelis','marketings'));
    }

    public function store(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'foto' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $jumlahAwal = $this->tentukanJumlahAwal($request->majelis_id);
        $sisa = $jumlahAwal - $request->terambil;
        $total_sebar = $sisa + $request->baru;

        // 2. Siapkan data
        $data = [
            'majelis_id'      => $request->majelis_id,
            'tanggal_tukar'   => $request->tanggal_tukar,
            'jumlah_celengan' => $jumlahAwal,
            'terambil'        => $request->terambil,
            'baru'            => $request->baru,
            'sisa'            => $sisa,
            'total_sebar'     => $total_sebar,
            'nominal'         => $request->nominal,
            'status_kerjasama'=> $request->status_kerjasama,
            'catatan'         => $request->catatan,
            'user_id'         => $request->user_id,
        ];

        // 3. Logika Upload Foto
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('assets/keuangan', 'public');
        }

        KeuanganCelengan::create($data);

        return redirect()->route('finance.celengan.index')->with('success', 'Data penukaran berhasil disimpan!');
    }

    public function edit($id)
    {
        $penukaran = KeuanganCelengan::findOrFail($id);
        $majelis = Majelis::whereIn('status', ['Goals', 'Donasi'])->get();
        $marketings = \App\Models\User::whereIn('role', ['marketing', 'os'])->get();

        return view('pages.finance.celengan.edit', compact('penukaran', 'majelis', 'marketings'));
    }

    public function update(Request $request, $id)
    {
        $penukaran = KeuanganCelengan::findOrFail($id);

        // 1. Validasi
        $request->validate([
            'foto' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $sisa = $request->jumlah_celengan - $request->terambil;
        $total_sebar = $sisa + $request->baru;

        $data = [
            'majelis_id'      => $request->majelis_id,
            'user_id'         => $request->user_id,
            'tanggal_tukar'   => $request->tanggal_tukar,
            'jumlah_celengan' => $request->jumlah_celengan,
            'terambil'        => $request->terambil,
            'baru'            => $request->baru,
            'sisa'            => $sisa,
            'total_sebar'     => $total_sebar,
            'nominal'         => $request->nominal,
            'status_kerjasama'=> $request->status_kerjasama,
            'catatan'         => $request->catatan,
        ];

        // 2. Logika Update Foto (Hapus yang lama jika ada yang baru)
        if ($request->hasFile('foto')) {
            if ($penukaran->foto) {
                Storage::disk('public')->delete($penukaran->foto);
            }
            $data['foto'] = $request->file('foto')->store('assets/keuangan', 'public');
        }

        $penukaran->update($data);

        return redirect()->route('finance.celengan.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function hapus($id)
    {
        $penukaran = KeuanganCelengan::findOrFail($id);

        // Hapus file fisik foto sebelum data dihapus dari database
        if ($penukaran->foto) {
            Storage::disk('public')->delete($penukaran->foto);
        }

        $penukaran->delete();
        return redirect()->route('finance.celengan.index')->with('success', 'Data berhasil dihapus!');
    }
}
