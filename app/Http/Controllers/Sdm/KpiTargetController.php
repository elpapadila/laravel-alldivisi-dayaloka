<?php

namespace App\Http\Controllers\Sdm;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KpiTargetController extends Controller
{
    public function index()
    {
        $targets = DB::table('kpi_targets')
                    ->join('users', 'kpi_targets.user_id', '=', 'users.id')
                    ->select(
                        'kpi_targets.*',
                        'users.name as nama_karyawan',
                        'users.role as role_karyawan' // Kita ambil role di sini
                    )
                    ->orderBy('tahun', 'desc')
                    ->orderBy('bulan', 'desc')
                    ->get();

        return view('pages.sdm.kpi_target.index', compact('targets'));
    }

    public function create()
    {
        // Ambil semua user agar SDM bisa pilih siapa saja dari divisi mana saja
        $marketings = User::all();
        return view('pages.sdm.kpi_target.create', compact('marketings'));
    }

    public function store(Request $request)
    {
        // Menyimpan data secara dinamis
        DB::table('kpi_targets')->insert([
            'user_id'            => $request->user_id,
            'bulan'              => $request->bulan,
            'tahun'              => $request->tahun,
            // Data Marketing
            'target_sosialisasi' => $request->target_sosialisasi,
            'target_celengan'    => $request->target_celengan,
            'target_nominal'     => $request->target_nominal,
            // Data Divisi Lain (Penugasan)
            'detail_tugas'       => $request->detail_tugas,
            'tgl_diberi_tugas'   => $request->tgl_diberi_tugas,
            'deadline_tugas'     => $request->deadline_tugas,
            'tgl_selesai'        => $request->tgl_selesai,
            'status_tugas'       => $request->status_tugas ?? 'Belum',
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        return redirect()->route('marketing.target.index')->with('success', 'Target atau Penugasan berhasil ditetapkan!');
    }

    public function edit($id)
    {
        // Tambahkan join agar data nama dan role tersedia saat edit
        $target = DB::table('kpi_targets')
                    ->join('users', 'kpi_targets.user_id', '=', 'users.id')
                    ->select('kpi_targets.*', 'users.name as nama_karyawan', 'users.role')
                    ->where('kpi_targets.id', $id)
                    ->first();

        $marketings = User::all();
        return view('pages.sdm.kpi_target.edit', compact('target', 'marketings'));
    }

    public function update(Request $request, $id)
    {
        DB::table('kpi_targets')->where('id', $id)->update([
            'user_id'            => $request->user_id,
            'bulan'              => $request->bulan,
            'tahun'              => $request->tahun,
            // Data Marketing
            'target_sosialisasi' => $request->target_sosialisasi,
            'target_celengan'    => $request->target_celengan,
            'target_nominal'     => $request->target_nominal,
            // Data Divisi Lain
            'detail_tugas'       => $request->detail_tugas,
            'tgl_diberi_tugas'   => $request->tgl_diberi_tugas,
            'deadline_tugas'     => $request->deadline_tugas,
            'tgl_selesai'        => $request->tgl_selesai,
            'status_tugas'       => $request->status_tugas,
            'updated_at'         => now(),
        ]);

        return redirect()->route('marketing.target.index')->with('success', 'Data berhasil diperbarui!');
    }

    // Fungsi Hapus yang kamu minta
    public function destroy($id)
    {
        DB::table('kpi_targets')->where('id', $id)->delete();
        return redirect()->route('marketing.target.index')->with('success', 'Data target berhasil dihapus!');
    }
}
