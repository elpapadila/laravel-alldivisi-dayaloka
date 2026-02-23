<?php

namespace App\Http\Controllers;

use App\Models\Majelis;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // Wajib ditambah untuk urusan file
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MajelisExport;

    class MarketingController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // 1. Ambil Parameter Filter dari Request
        $statusFilter = $request->get('status');
        $petugasFilter = $request->get('petugas_id');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $query = Majelis::with('user');

        // 2. Filter Berdasarkan Role
        if ($user->role == 'marketing') {
            // Petugas marketing hanya melihat datanya sendiri
            $query->where('user_id', $user->id);
        } elseif ($petugasFilter) {
            // Admin bisa memfilter berdasarkan petugas tertentu
            $query->where('user_id', $petugasFilter);
        }

        // 3. Filter Berdasarkan Klik Card Status (Goals/Donasi/Belum)
        if ($statusFilter) {
            $query->where('status', $statusFilter);
        }

        // 4. Filter Rentang Tanggal (Filter Mingguan)
        if ($startDate && $endDate) {
            $query->whereBetween('jadwal_sosialisasi', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        }

        // Ambil data dengan urutan terbaru
        $data['majelis'] = $query->latest('jadwal_sosialisasi')->get();

        // 5. Logika Statistik untuk Card (Tetap konsisten dengan Role)
        $summary = Majelis::query();
        if ($user->role == 'marketing') {
            $summary->where('user_id', $user->id);
        }

        $data['total'] = (clone $summary)->count();
        $data['belum'] = (clone $summary)->where('status', 'Belum')->count();
        $data['goals'] = (clone $summary)->where('status', 'Goals')->count();
        $data['donasi'] = (clone $summary)->where('status', 'Donasi')->count();

        // Kirim daftar user marketing untuk dropdown filter admin
        $data['marketings'] = User::where('role', 'marketing')->get();

        return view('pages.marketing.index', $data);
    }

    public function create()
    {
        // Mengambil daftar user marketing untuk form input admin
        $marketings = User::where('role', 'marketing')->get();
        return view('pages.marketing.create', compact('marketings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'       => 'required',
            'nama_majelis'  => 'required',
            'status'        => 'required',
            'foto'          => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = $request->all();

        // Simpan foto SPK jika ada
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('assets/spk', 'public');
        }

        Majelis::create($data);

        return redirect()->route('marketing.index')->with('success', 'Majelis berhasil didaftarkan!');
    }

    public function edit($id)
    {
        $marketings = User::where('role', 'marketing')->get();
        $majelis = Majelis::findOrFail($id);
        return view('pages.marketing.edit', compact('majelis', 'marketings'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_majelis' => 'required',
            'status'       => 'required',
            'foto'         => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $majelis = Majelis::findOrFail($id);
        $data = $request->all();

        // Update foto: Hapus yang lama jika diganti baru
        if ($request->hasFile('foto')) {
            if ($majelis->foto) {
                Storage::disk('public')->delete($majelis->foto);
            }
            $data['foto'] = $request->file('foto')->store('assets/spk', 'public');
        }

        $majelis->update($data);

        return redirect()->route('marketing.index')->with('success', 'Data Majelis berhasil diperbarui!');
    }

    public function hapus($id)
    {
        $majelis = Majelis::findOrFail($id);

        // Hapus file fisik foto sebelum menghapus record database
        if ($majelis->foto) {
            Storage::disk('public')->delete($majelis->foto);
        }

        $majelis->delete();

        return redirect()->route('marketing.index')->with('success', 'Data Majelis berhasil dihapus!');
    }

    public function export(Request $request)
    {
        $filters = $request->all();
        $nama_file = 'Laporan_Marketing_' . date('d-m-Y') . '.xlsx';

        return Excel::download(new MajelisExport($filters), $nama_file);
    }
}
