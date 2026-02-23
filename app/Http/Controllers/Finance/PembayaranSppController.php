<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\PembayaranSpp;
use Illuminate\Http\Request;

class PembayaranSppController extends Controller
{
    public function index()
    {
        // Mengambil riwayat bayar, urutkan dari yang terbaru
        $pembayaran = PembayaranSpp::with('siswa.kategori')->orderBy('tanggal_bayar', 'desc')->get();
        return view('pages.finance.spp.bayarSppIndex', compact('pembayaran'));
    }

    public function getSiswaByUnit($unit)
    {
        // Mengambil siswa aktif di unit tertentu beserta harga SPP-nya
        $siswa = Siswa::with('kategori')
                    ->where('unit_bimba', $unit)
                    ->where('status', 'Aktif')
                    ->get();

        return response()->json($siswa);
    }

    public function create()
    {
        // Hanya siswa aktif yang bisa bayar SPP
        $siswa = Siswa::with('kategori')->where('status', 'Aktif')->get();
        return view('pages.finance.spp.bayarSppCreate', compact('siswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required',
            'tanggal_bayar' => 'required',
            'bulan_bayar' => 'required',
            'tahun_bayar' => 'required',
            'nominal_bayar' => 'required|numeric',
        ]);

        PembayaranSpp::create($request->all());

        return redirect()->route('finance.spp.bayar.index')->with('success', 'Pembayaran berhasil dicatat!');
    }

    public function edit($id)
    {
        $pembayaran = PembayaranSpp::findOrFail($id);
        $siswa = Siswa::all(); // Untuk pilihan jika salah pilih anak
        return view('pages.finance.spp.bayarSppEdit', compact('pembayaran', 'siswa'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nominal_bayar' => 'required|numeric',
            'bulan_bayar' => 'required',
            'tahun_bayar' => 'required',
        ]);

        $pembayaran = PembayaranSpp::findOrFail($id);
        $pembayaran->update($request->all());

        return redirect()->route('finance.spp.bayar.index')->with('success', 'Data pembayaran berhasil diubah!');
    }

    public function destroy($id)
    {
        $pembayaran = PembayaranSpp::findOrFail($id);
        $pembayaran->delete();

        return redirect()->route('finance.spp.bayar.index')->with('success', 'Transaksi telah dibatalkan/dihapus!');
    }
}
