@extends('layouts.master')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Edit Survei Lokasi Bimba: {{ $survey->nama_pemilik }}</h6>
        <a href="{{ route('surveyor.bimba.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ route('surveyor.bimba.update', $survey->id) }}" method="POST">
            @csrf
            @method('PUT')

            <h5 class="text-info border-bottom pb-2">I. Identitas Lokasi</h5>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Alamat Lengkap</label>
                    <textarea name="alamat_lengkap" class="form-control" rows="2" required>{{ $survey->alamat_lengkap }}</textarea>
                </div>
                <div class="col-md-4">
                    <label>Titik Google Maps (Link)</label>
                    <input type="text" name="google_maps" class="form-control" value="{{ $survey->google_maps }}">
                </div>
                <div class="col-md-4">
                    <label>Status Bangunan</label>
                    <select name="bangunan" class="form-control">
                        <option value="sewa" {{ $survey->bangunan == 'sewa' ? 'selected' : '' }}>Sewa</option>
                        <option value="milik" {{ $survey->bangunan == 'milik' ? 'selected' : '' }}>Milik Sendiri</option>
                    </select>
                </div>
            </div>
            <div class="row mb-4">
                <div class="col-md-4">
                    <label>Nama Pemilik</label>
                    <input type="text" name="nama_pemilik" class="form-control" value="{{ $survey->nama_pemilik }}" required>
                </div>
                <div class="col-md-4">
                    <label>HP Pemilik</label>
                    <input type="text" name="hp_pemilik" class="form-control" value="{{ $survey->hp_pemilik }}" required>
                </div>
                <div class="col-md-4">
                    <label>Jumlah KK Sekitar</label>
                    <input type="number" name="jumlah_kk_sekitar" class="form-control" value="{{ $survey->jumlah_kk_sekitar }}">
                </div>
            </div>

            <h5 class="text-info border-bottom pb-2">II. Kependudukan & Lingkungan</h5>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Anak Usia 3-15 Thn</label>
                    <input type="text" name="anak_usia_315" class="form-control" value="{{ $survey->anak_usia_315 }}">
                </div>
                <div class="col-md-4">
                    <label>Mata Pencaharian</label>
                    <input type="text" name="mata_pencaharian" class="form-control" value="{{ $survey->mata_pencaharian }}">
                </div>
                <div class="col-md-4">
                    <label>Tingkat Ekonomi</label>
                    <select name="tingkat_ekonomi" class="form-control">
                        <option value="bawah" {{ $survey->tingkat_ekonomi == 'bawah' ? 'selected' : '' }}>Bawah</option>
                        <option value="menengah" {{ $survey->tingkat_ekonomi == 'menengah' ? 'selected' : '' }}>Menengah</option>
                        <option value="atas" {{ $survey->tingkat_ekonomi == 'atas' ? 'selected' : '' }}>Atas</option>
                    </select>
                </div>
            </div>

            <h5 class="text-info border-bottom pb-2">III. Jarak ke Minimarket</h5>
            <div class="row mb-3">
                <div class="col-md-3">
                    <label>Jarak ke Indomaret</label>
                    <input type="text" name="jarak_indomaret" class="form-control" value="{{ $survey->jarak_indomaret }}">
                </div>
                <div class="col-md-3">
                    <label>Jarak ke Alfamart</label>
                    <input type="text" name="jarak_alfamart" class="form-control" value="{{ $survey->jarak_alfamart }}">
                </div>
                <div class="col-md-3">
                    <label>Jarak Alfa - Indo</label>
                    <input type="text" name="jarak_alfa_indo" class="form-control" value="{{ $survey->jarak_alfa_indo }}">
                </div>
                <div class="col-md-3">
                    <label>Waralaba Lain</label>
                    <input type="text" name="jarak_lain" class="form-control" value="{{ $survey->jarak_lain }}">
                </div>
            </div>

            <h5 class="text-info border-bottom pb-2">IV. Akses & Fasilitas</h5>
            <div class="row mb-3">
                <div class="col-md-3">
                    <label>Bisa Masuk Mobil?</label>
                    <select name="bisa_mobil" class="form-control">
                        <option value="ya" {{ $survey->bisa_mobil == 'ya' ? 'selected' : '' }}>Ya</option>
                        <option value="tidak" {{ $survey->bisa_mobil == 'tidak' ? 'selected' : '' }}>Tidak</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Area Parkir?</label>
                    <select name="area_parkir" class="form-control">
                        <option value="ada" {{ $survey->area_parkir == 'ada' ? 'selected' : '' }}>Ada</option>
                        <option value="tidak" {{ $survey->area_parkir == 'tidak' ? 'selected' : '' }}>Tidak</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Rawan Banjir?</label>
                    <select name="rawan_banjir" class="form-control">
                        <option value="ya" {{ $survey->rawan_banjir == 'ya' ? 'selected' : '' }}>Ya</option>
                        <option value="tidak" {{ $survey->rawan_banjir == 'tidak' ? 'selected' : '' }}>Tidak</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Listrik</label>
                    <input type="text" name="listrik" class="form-control" value="{{ $survey->listrik }}">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Kelebihan Lokasi</label>
                    <textarea name="kelebihan_lokasi" class="form-control" rows="2">{{ $survey->kelebihan_lokasi }}</textarea>
                </div>
                <div class="col-md-6">
                    <label>Kekurangan Lokasi</label>
                    <textarea name="kekurangan_lokasi" class="form-control" rows="2">{{ $survey->kekurangan_lokasi }}</textarea>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <button type="submit" class="btn btn-success btn-block">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
