<?php

namespace App\Http\Controllers;

use App\Models\SurveyBimba;
use App\Models\SurveyTkPaud;
use Illuminate\Http\Request;

class SurveyBimbaController extends Controller
{
    public function indexBimba()
    {
        $surveys = SurveyBimba::latest()->get();
        return view('surveyor.bimba.index', compact('surveys'));
    }

    public function createBimba()
    {
        return view('surveyor.bimba.create');
    }

    public function storeBimba(Request $request)
    {
        // Validasi kolom wajib saja agar surveyor tidak terhambat
        $request->validate([
            'alamat_lengkap' => 'required',
            'nama_pemilik'   => 'required',
            'hp_pemilik'     => 'required',
        ]);

        // Simpan semua data
        SurveyBimba::create($request->all());

        return redirect()->route('surveyor.bimba.index')->with('success', 'Data Survey Berhasil Disimpan!');
    }
    public function editBimba($id)
    {
        $survey = SurveyBimba::findOrFail($id);
        return view('surveyor.bimba.edit', compact('survey'));
    }

    public function updateBimba(Request $request, $id)
    {
        // Validasi data penting
        $request->validate([
            'alamat_lengkap' => 'required',
            'nama_pemilik' => 'required',
            'hp_pemilik' => 'required',
        ]);

        $survey = SurveyBimba::findOrFail($id);

        // Update data menggunakan Mass Assignment
        $survey->update($request->all());

        return redirect()->route('surveyor.bimba.index')->with('success', 'Data Survey Berhasil Diperbarui!');
    }

    public function destroyBimba($id)
    {
        $survey = SurveyBimba::findOrFail($id);
        $survey->delete();

        return redirect()->route('surveyor.bimba.index')->with('success', 'Data Survey Berhasil Dihapus!');
    }


    // Menampilkan daftar survey TK/PAUD
    public function indexTk()
    {
        $surveys = SurveyTkPaud::latest()->get();
        return view('surveyor.paud.index', compact('surveys'));
    }

    // Menampilkan form tambah survey TK/PAUD
    public function createTk()
    {
        return view('surveyor.paud.create');
    }

    // Menyimpan data survey TK/PAUD baru
    public function storeTk(Request $request)
    {
        $request->validate([
            'nama_sekolah' => 'required',
            'foto.*' => 'image|mimes:jpeg,png,jpg|max:2048' // Validasi file foto
        ]);

        $data = $request->all();
        $simpan_nama_foto = [];

        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                $nama_file = time() . '_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/tk_paud'), $nama_file);
                $simpan_nama_foto[] = $nama_file;
            }
        }

        $data['foto'] = $simpan_nama_foto; // Disimpan sebagai array (karena sudah ada $casts di model)

        \App\Models\SurveyTkPaud::create($data);

        return redirect()->route('surveyor.tk.index')->with('success', 'Data TK/PAUD Berhasil Disimpan!');
    }

    public function editTk($id)
    {
        $survey = \App\Models\SurveyTkPaud::findOrFail($id);
        return view('surveyor.paud.edit', compact('survey'));
    }

    public function updateTk(Request $request, $id)
    {
        $survey = \App\Models\SurveyTkPaud::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('foto')) {
            // 1. Hapus file lama dari folder fisik
            if ($survey->foto) {
                foreach ($survey->foto as $img_lama) {
                    $path = public_path('uploads/tk_paud/' . $img_lama);
                    if (file_exists($path)) {
                        unlink($path);
                    }
                }
            }

            // 2. Upload file baru
            $files = [];
            foreach ($request->file('foto') as $file) {
                $nama = time() . '_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/tk_paud'), $nama);
                $files[] = $nama;
            }
            $data['foto'] = $files;
        }

        $survey->update($data);
        return redirect()->route('surveyor.tk.index')->with('success', 'Data TK/PAUD berhasil diperbarui!');
    }

    public function destroyTk($id)
    {
        $survey = \App\Models\SurveyTkPaud::findOrFail($id);

        // Hapus file foto dari folder fisik sebelum hapus database
        if ($survey->foto) {
            foreach ($survey->foto as $img) {
                $path = public_path('uploads/tk_paud/' . $img);
                if (file_exists($path)) {
                    unlink($path);
                }
            }
        }

        $survey->delete();
        return redirect()->back()->with('success', 'Data survey berhasil dihapus!');
    }
}
