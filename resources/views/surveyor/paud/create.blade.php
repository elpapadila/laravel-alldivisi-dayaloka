@extends('layouts.master')
@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Tambah Survey TK/PAUD</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('surveyor.tk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Nama Sekolah</label>
                    <input type="text" name="nama_sekolah" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label>Kepala Sekolah</label>
                    <input type="text" name="kepala_sekolah" class="form-control">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Alamat Sekolah</label>
                    <textarea name="alamat" class="form-control" rows="3"></textarea>
                </div>
                <div class="col-md-6">
                    <label>Titik Google Maps</label>
                    <input type="text" name="maps" class="form-control" placeholder="Link maps...">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Nomor Telpon</label>
                    <input type="text" name="nomor_telpon" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>Jumlah Murid</label>
                    <input type="number" name="jumlah_murid" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="font-weight-bold">Upload Foto Dokumentasi</label>
                    <input type="file" name="foto[]" class="form-control" multiple accept="image/*">
                    <small class="text-muted">Bisa pilih banyak foto sekaligus.</small>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Simpan Survey</button>
        </form>
    </div>
</div>
@endsection
