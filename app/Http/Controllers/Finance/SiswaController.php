<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;

use App\Models\Siswa;
use App\Models\KategoriSpp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::with('kategori')->get();

        // Sekarang \DB::raw tidak akan error lagi
        $rekapUnit = Siswa::select('unit_bimba', DB::raw('count(*) as total'))
                          ->where('status', 'Aktif')
                          ->groupBy('unit_bimba')
                          ->get();

        return view('pages.finance.spp.siswaIndex', compact('siswa', 'rekapUnit'));
    }

    public function create()
    {
        // Mengambil daftar kategori untuk pilihan dropdown di form
        $kategori = KategoriSpp::all();
        return view('pages.finance.spp.siswaCreate', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_anak' => 'required',
            'unit_bimba' => 'required',
            'kategori_id' => 'required',
        ]);

        Siswa::create($request->all());

        return redirect()->route('finance.spp.siswa.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }


    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        $kategori = KategoriSpp::all();
        return view('pages.finance.spp.siswaEdit', compact('siswa', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_anak' => 'required',
            'unit_bimba' => 'required',
            'kategori_id' => 'required',
            'status' => 'required',
        ]);

        $siswa = Siswa::findOrFail($id);
        $siswa->update($request->all());

        return redirect()->route('finance.spp.siswa.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('finance.spp.siswa.index')->with('success', 'Data siswa telah dihapus!');
    }
}
