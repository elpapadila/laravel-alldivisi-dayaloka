@extends('layouts.master')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Form Survei Lokasi Bimba</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('surveyor.bimba.store') }}" method="POST">
            @csrf

            <h5 class="text-info border-bottom pb-2">I. Identitas Lokasi</h5>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Alamat Lengkap</label>
                    <textarea name="alamat_lengkap" class="form-control" rows="2" required></textarea>
                </div>
                <div class="col-md-4">
                    <label>Titik Google Maps (Link)</label>
                    <input type="text" name="google_maps" class="form-control" placeholder="Tempel link maps di sini...">
                </div>

                <div class="col-md-4">
                    <label>Status Bangunan</label>
                    <select name="bangunan" class="form-control">
                        <option value="sewa">Sewa</option>
                        <option value="milik">Milik Sendiri</option>
                    </select>
                </div>
            </div>
            <div class="row mb-4">
                <div class="col-md-4">
                    <label>Nama Pemilik</label>
                    <input type="text" name="nama_pemilik" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label>HP Pemilik</label>
                    <input type="text" name="hp_pemilik" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label>Jumlah KK Sekitar</label>
                    <input type="number" name="jumlah_kk_sekitar" class="form-control">
                </div>
            </div>

            <h5 class="text-info border-bottom pb-2">II. Kependudukan & Lingkungan</h5>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Anak Usia 3-15 Thn</label>
                    <input type="text" name="anak_usia_315" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>Mata Pencaharian</label>
                    <input type="text" name="mata_pencaharian" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>Tingkat Ekonomi</label>
                    <select name="tingkat_ekonomi" class="form-control">
                        <option value="bawah">Bawah</option>
                        <option value="menengah">Menengah</option>
                        <option value="atas">Atas</option>
                    </select>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Bimba/Bimbel/TPQ/PAUD/TK/SD terdekat</label>
                    <input type="text" name="pendidikan_terdekat" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>Perumahan Terdekat</label>
                    <input type="text" name="perumahan_terdekat" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>Pusat Keramaian</label>
                    <input type="text" name="pusat_keramaian" class="form-control">
                </div>
            </div>

            <h5 class="text-info border-bottom pb-2">III. Jarak ke Minimarket</h5>
            <div class="row mb-3">
                <div class="col-md-3">
                    <label>Jarak Lokasi ke Indomaret</label>
                    <input type="text" name="jarak_indomaret" class="form-control">
                </div>
                <div class="col-md-3">
                    <label>Jarak Lokasi ke Alfamart</label>
                    <input type="text" name="jarak_alfamart" class="form-control">
                </div>
                <div class="col-md-3">
                    <label>Jarak Alfamart ke Indomaret</label>
                    <input type="text" name="jarak_alfa_indo" class="form-control">
                </div>
                <div class="col-md-3">
                    <label>Jarak Waralaba Lain</label>
                    <input type="text" name="jarak_lain" class="form-control">
                </div>
            </div>

            <h5 class="text-info border-bottom pb-2">IV. Akses & Fasilitas</h5>
            <div class="row mb-3">
                <div class="col-md-3">
                    <label>Posisi Jalan</label>
                    <select name="posisi_jalan" class="form-control">
                        <option value="ya">Jalan Besar</option>
                        <option value="tidak">Gang</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Bisa Masuk Mobil?</label>
                    <select name="bisa_mobil" class="form-control">
                        <option value="ya">Ya</option>
                        <option value="tidak">Tidak</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Area Parkir?</label>
                    <select name="area_parkir" class="form-control">
                        <option value="ada">Ada</option>
                        <option value="tidak">Tidak</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Rawan Banjir?</label>
                    <select name="rawan_banjir" class="form-control">
                        <option value="ya">Ya</option>
                        <option value="tidak">Tidak</option>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3">
                    <label>Fasilitas</label>
                    <input type="text" name="fasilitas" class="form-control">
                </div>
                <div class="col-md-3">
                    <label>Listrik</label>
                    <input type="text" name="listrik" class="form-control" placeholder="Contoh: 1300 Watt">
                </div>
                <div class="col-md-3">
                    <label>Air</label>
                    <input type="text" name="air" class="form-control" placeholder="Contoh: Sumur/PAM">
                </div>
                <div class="col-md-3">
                    <label>Signal/Internet</label>
                    <input type="text" name="sinyal_internet" class="form-control" placeholder="Contoh: Lancar">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Kelebihan Lokasi</label>
                    <input type="text" name="kelebihan_lokasi" class="form-control">
                </div>
                <div class="col-md-6">
                    <label>Kekurangan Lokasi</label>
                    <input type="text" name="kekurangan_lokasi" class="form-control">
                </div>
            </div>

            <div class="row mt-4">
                <button type="submit" class="btn btn-primary btn-block">Simpan Data Survey</button>
                <a href="{{ route('surveyor.bimba.index') }}" class="btn btn-secondary btn-block">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
