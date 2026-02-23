@extends('layouts.master')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Edit Survey TK/PAUD: {{ $survey->nama_sekolah }}</h6>
        <a href="{{ route('surveyor.tk.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ route('surveyor.tk.update', $survey->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="font-weight-bold">Nama Sekolah</label>
                    <input type="text" name="nama_sekolah" class="form-control" value="{{ $survey->nama_sekolah }}" required>
                </div>
                <div class="col-md-6">
                    <label class="font-weight-bold">Kepala Sekolah</label>
                    <input type="text" name="kepala_sekolah" class="form-control" value="{{ $survey->kepala_sekolah }}">
                </div>
            </div>

            <div class="form-group mb-3">
                <label class="font-weight-bold">Alamat Sekolah</label>
                <textarea name="alamat" class="form-control" rows="3">{{ $survey->alamat }}</textarea>
            </div>

            <div class="row mb-4">
                <div class="col-md-4">
                    <label class="font-weight-bold">Titik Google Maps</label>
                    <input type="text" name="maps" class="form-control" value="{{ $survey->maps }}">
                </div>
                <div class="col-md-4">
                    <label class="font-weight-bold">Nomor Telpon</label>
                    <input type="text" name="nomor_telpon" class="form-control" value="{{ $survey->nomor_telpon }}">
                </div>
                <div class="col-md-4">
                    <label class="font-weight-bold">Jumlah Murid</label>
                    <input type="number" name="jumlah_murid" class="form-control" value="{{ $survey->jumlah_murid }}">
                </div>
            </div>

            <div class="form-group mb-4">
                <label class="font-weight-bold text-danger">Ganti Foto Dokumentasi (Opsional)</label>
                <input type="file" name="foto[]" class="form-control" multiple accept="image/*">
                <small class="text-muted italic">Pilih file baru jika ingin mengganti semua foto lama. Abaikan jika tidak ingin diubah.</small>
            </div>

            @if($survey->foto)
            <div class="alert alert-light border mb-4">
                <label class="font-weight-bold mb-2">Foto Saat Ini:</label>
                <div class="row">
                    @foreach($survey->foto as $img)
                    <div class="col-4 col-md-2 mb-2">
                        <img src="{{ asset('uploads/tk_paud/'.$img) }}" class="img-fluid rounded shadow-sm border" style="height: 100px; object-fit: cover;">
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <button type="submit" class="btn btn-success btn-block shadow">
                <i class="fas fa-save mr-1"></i> Simpan Perubahan
            </button>
        </form>
    </div>
</div>
@endsection
