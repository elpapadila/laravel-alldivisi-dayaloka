<?php

namespace App\Http\Controllers;

use App\Models\Donatur;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class DonaturController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = Donatur::with('user');

        // Jika marketing, hanya lihat data sendiri. Jika admin, lihat semua.
        if ($user->role == 'marketing' || $user->role == 'admin' || $user->role == 'finance') {
            $query->where('user_id', $user->id);
        }

        $donaturs = $query->latest()->get();
        return view('pages.donatur.index', compact('donaturs'));
    }

    public function create()
    {
        $marketings = User::latest()->get();
        return view('pages.donatur.create', compact('marketings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'nama_donatur' => 'required',
            'nomor_hp' => 'required',
            'tanggal_donasi' => 'required|date',
            'jumlah_donasi' => 'required|numeric',
            'foto_spk' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto_spk')) {
            $data['foto_spk'] = $request->file('foto_spk')->store('assets/spk', 'public');
        }

        Donatur::create($data);
        return redirect()->route('marketing.donatur.index')->with('success', 'Data Donatur berhasil disimpan!');
    }

    public function edit($id)
    {
        $donatur = Donatur::findOrFail($id);
        $marketings = User::latest()->get();
        return view('pages.donatur.edit', compact('donatur', 'marketings'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_donatur' => 'required',
            'tanggal_donasi' => 'required|date',
            'jumlah_donasi' => 'required|numeric',
            'foto_spk' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $donatur = Donatur::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('foto_spk')) {
            // Hapus foto lama jika ada
            if ($donatur->foto_spk) {
                Storage::disk('public')->delete($donatur->foto_spk);
            }
            $data['foto_spk'] = $request->file('foto_spk')->store('assets/spk', 'public');
        }

        $donatur->update($data);
        return redirect()->route('marketing.donatur.index')->with('success', 'Data Donatur berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $donatur = Donatur::findOrFail($id);

        if ($donatur->foto_spk) {
            Storage::disk('public')->delete($donatur->foto_spk);
        }

        $donatur->delete();
        return redirect()->route('marketing.donatur.index')->with('success', 'Data Donatur berhasil dihapus!');
    }
}
