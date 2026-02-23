<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\PemesananDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PemesananController extends Controller
{
    // 1. Index yang bisa membedakan menu berdasarkan URL
    public function index(Request $request)
    {
        // Menentukan tipe berdasarkan query string (contoh: ?tipe=baru)
        $tipe = $request->query('tipe', 'lama');

        $pesanans = Pemesanan::with('details')
                    ->where('tipe_unit', $tipe)
                    ->orderBy('tanggal_pesan', 'desc')
                    ->get();

        return view('pages.admin.pemesanan.index', compact('pesanans', 'tipe'));
    }

    public function edit($id)
    {
        // Mengambil data pesanan beserta detail barangnya
        $pesanan = Pemesanan::with('details')->findOrFail($id);

        // Kita tetap mengirimkan variabel $tipe agar layout edit tahu gaya mana yang dipakai
        $tipe = $pesanan->tipe_unit;

        return view('pages.admin.pemesanan.edit', compact('pesanan', 'tipe'));
    }

    public function create(Request $request)
    {
        $tipe = $request->query('tipe', 'lama');
        return view('pages.admin.pemesanan.create', compact('tipe'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            // Logika Upload Foto
            $pathFoto = null;
            if ($request->hasFile('foto')) {
                $pathFoto = $request->file('foto')->store('assets/pemesanan', 'public');
            }

            // 1. Simpan data utama
            $pesanan = Pemesanan::create([
                'tanggal_pesan'   => $request->tanggal_pesan,
                'nama_unit'       => $request->nama_unit,
                'tipe_unit'       => $request->tipe_unit, // Baru
                'paket'           => $request->paket,     // Baru
                'status'          => $request->status ?? 'Belum',
                'foto'            => $pathFoto,           // Baru
                'tgl_pengambilan' => $request->tgl_pengambilan,
                'tgl_pembayaran'  => $request->tgl_pembayaran,
            ]);

            // 2. Simpan Detail Barang
            if ($request->tipe_unit == 'baru' && $request->paket) {
                // LOGIKA PAKET OTOMATIS
                $isiPaket = $this->getIsiPaket($request->paket);
                foreach ($isiPaket as $item) {
                    PemesananDetail::create([
                        'pemesanan_id' => $pesanan->id,
                        'nama_barang'  => $item['nama'],
                        'qty'          => $item['qty'],
                    ]);
                }
            } else {
                // LOGIKA MANUAL (Unit Lama)
                foreach ($request->barang as $key => $val) {
                    if ($val != null) {
                        PemesananDetail::create([
                            'pemesanan_id' => $pesanan->id,
                            'nama_barang'  => $val,
                            'qty'          => $request->qty[$key],
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('admin.pemesanan.index', ['tipe' => $request->tipe_unit])
                             ->with('success', 'Pesanan berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    // Helper untuk isi paket (bisa kamu ubah isinya di sini)
    private function getIsiPaket($paket)
    {
        $daftar = [
            'Premium' => [
                ['nama' => 'Kaos Bimba', 'qty' => 3],
                ['nama' => 'Modul Bimba Tahap 1', 'qty' => 30],
                ['nama' => 'Modul Bimba Tahap 2', 'qty' => 15],
                ['nama' => 'Modul Bimba Tahap 3', 'qty' => 15],
                ['nama' => 'Modul Tahfidz Tahap 1', 'qty' => 5],
                ['nama' => 'Modul Tahfidz Tahap 2', 'qty' => 5],
                ['nama' => 'Kartu Iuran', 'qty' => 30],
                ['nama' => 'Kartu Penilaian Bimba', 'qty' => 30],
                ['nama' => 'Kartu Penilaian Tahfidz', 'qty' => 30],
                ['nama' => 'Buku Abacaga', 'qty' => 1],
                ['nama' => 'Karpet', 'qty' => 2],
                ['nama' => 'Meja', 'qty' => 2],
                ['nama' => 'Formulir Pendaftaran', 'qty' => 50],
                ['nama' => 'Lembar Jadwal & Absensi Anak', 'qty' => 1],
                ['nama' => 'Brosur', 'qty' => 500],
                ['nama' => 'Stand Banner', 'qty' => 2],
                ['nama' => 'Banner jalan', 'qty' => 10],
                ['nama' => 'Banner Standar', 'qty' => 1],
                ['nama' => 'Backdrop Utama', 'qty' => 1, 'keterangan' => 'Disesuaikan'],
                ['nama' => 'Backdrop Kelas', 'qty' => 1, 'keterangan' => 'Disesuaikan'],
                ['nama' => 'Umbul-umbul', 'qty' => 2],
                ['nama' => 'Stiker Hiasan', 'qty' => 3],
                ['nama' => 'Lisensi Kemitraan', 'qty' => 1, 'keterangan' => 'Setelah 3 bulan'],
                ['nama' => 'Stempel', 'qty' => 1],
                ['nama' => 'Buku tajwid', 'qty' => 1],
                ['nama' => 'Panduan Kurikulum Tahfidz', 'qty' => 1],
                ['nama' => 'Panduan Tambahan Materi Bimba 1, 2 & 3', 'qty' => 0], // Di foto tidak ada qty spesifik
                ['nama' => 'Panduan bacaan do\'a, hadits pendek & mahfudzot', 'qty' => 1],
            ],

            'VIP' => [
                ['nama' => 'Kaos Bimba', 'qty' => 3],
                ['nama' => 'Modul Bimba Tahap 1', 'qty' => 30],
                ['nama' => 'Modul Bimba Tahap 2', 'qty' => 15],
                ['nama' => 'Modul Bimba Tahap 3', 'qty' => 15],
                ['nama' => 'Modul Tahfidz Tahap 1', 'qty' => 5],
                ['nama' => 'Modul Tahfidz Tahap 2', 'qty' => 5],
                ['nama' => 'Kartu Iuran', 'qty' => 30],
                ['nama' => 'Kartu Penilaian Bimba', 'qty' => 30],
                ['nama' => 'Kartu Penilaian Tahfidz', 'qty' => 30],
                ['nama' => 'Buku Abacaga', 'qty' => 1],
                ['nama' => 'Karpet', 'qty' => 2],
                ['nama' => 'Meja', 'qty' => 2],
                ['nama' => 'Formulir Pendaftaran', 'qty' => 50],
                ['nama' => 'Lembar Jadwal & Absensi Anak', 'qty' => 1],
                ['nama' => 'Brosur', 'qty' => 700],
                ['nama' => 'Stand Banner', 'qty' => 2],
                ['nama' => 'Banner jalan', 'qty' => 10],
                ['nama' => 'Banner Standar', 'qty' => 1],
                ['nama' => 'Backdrop Utama', 'qty' => 1, 'keterangan' => 'Disesuaikan'],
                ['nama' => 'Backdrop Kelas', 'qty' => 1, 'keterangan' => 'Disesuaikan'],
                ['nama' => 'Neonbox', 'qty' => 1],
                ['nama' => 'Stiker Hiasan', 'qty' => 3],
                ['nama' => 'Lisensi Kemitraan', 'qty' => 1, 'keterangan' => 'Setelah 3 bulan'],
                ['nama' => 'Stempel', 'qty' => 1],
                ['nama' => 'Buku tajwid', 'qty' => 1],
                ['nama' => 'Panduan Kurikulum Tahfidz', 'qty' => 1],
                ['nama' => 'Panduan Tambahan Materi Bimba 1, 2 & 3', 'qty' => 0], // Di foto tidak ada qty spesifik
                ['nama' => 'Panduan bacaan do\'a, hadits pendek & mahfudzot', 'qty' => 1],
            ],
        ];

        return $daftar[$paket] ?? [];
    }

    public function update(Request $request, $id)
    {
        $pesanan = Pemesanan::findOrFail($id);

        DB::beginTransaction();
        try {
            // 1. Handle Update Foto (Tetap sama)
            if ($request->hasFile('foto')) {
                if ($pesanan->foto) {
                    Storage::disk('public')->delete($pesanan->foto);
                }
                $pesanan->foto = $request->file('foto')->store('assets/pemesanan', 'public');
            }

            // Simpan nama paket lama untuk pengecekan nanti
            $paketLama = $pesanan->paket;

            // 2. Update data utama
            $pesanan->update([
                'status'          => $request->status,
                'paket'           => $request->paket, // Update paket baru di sini
                'tgl_pengambilan' => $request->tgl_pengambilan,
                'tgl_pembayaran'  => $request->tgl_pembayaran,
                'foto'            => $pesanan->foto,
            ]);

            // 3. LOGIKA REVISI BARANG BERDASARKAN TIPE
            if ($pesanan->tipe_unit == 'baru') {
                // Cek apakah paketnya berubah? Jika berubah, update daftar barangnya
                if ($paketLama != $request->paket) {
                    $pesanan->details()->delete(); // Hapus barang paket lama

                    $isiPaketBaru = $this->getIsiPaket($request->paket); // Ambil list barang paket baru
                    foreach ($isiPaketBaru as $item) {
                        PemesananDetail::create([
                            'pemesanan_id' => $pesanan->id,
                            'nama_barang'  => $item['nama'],
                            'qty'          => $item['qty'],
                        ]);
                    }
                }
            } else {
                // Logika Unit Lama: Update barang manual jika ada input
                if ($request->has('barang')) {
                    $pesanan->details()->delete();
                    foreach ($request->barang as $key => $val) {
                        if ($val != null) {
                            PemesananDetail::create([
                                'pemesanan_id' => $pesanan->id,
                                'nama_barang'  => $val,
                                'qty'          => $request->qty[$key],
                            ]);
                        }
                    }
                }
            }

            DB::commit();
            return redirect()->route('admin.pemesanan.index', ['tipe' => $pesanan->tipe_unit])
                            ->with('success', 'Data berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal memperbarui: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $pesanan = Pemesanan::findOrFail($id);
        if ($pesanan->foto) {
            Storage::disk('public')->delete($pesanan->foto);
        }
        $pesanan->delete();
        return redirect()->back()->with('success', 'Pesanan berhasil dihapus!');
    }

    public function laporan()
    {
        // 1. Tetap hitung Rekap Barang hanya untuk yang BELUM SELESAI (Antrean Produksi)
        $rekapBarang = PemesananDetail::whereHas('pemesanan', function($q) {
                            $q->where('status', '!=', 'Selesai');
                        })
                        ->select('nama_barang', DB::raw('SUM(qty) as total_qty'))
                        ->groupBy('nama_barang')
                        ->get();

        // 2. Ambil SEMUA pesanan unit LAMA (Segala Status)
        $laporanLama = Pemesanan::with('details')
                        ->where('tipe_unit', 'lama')
                        ->orderBy('tanggal_pesan', 'desc')
                        ->get();

        // 3. Ambil SEMUA pesanan unit BARU (Segala Status)
        $laporanBaru = Pemesanan::with('details')
                        ->where('tipe_unit', 'baru')
                        ->orderBy('tanggal_pesan', 'desc')
                        ->get();

        return view('pages.admin.pemesanan.laporan', compact('rekapBarang', 'laporanLama', 'laporanBaru'));
    }
}
