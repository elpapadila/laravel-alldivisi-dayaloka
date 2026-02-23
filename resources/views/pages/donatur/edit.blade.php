@extends('layouts.master')
@section('content')
<div class="container-fluid">
    <form action="{{ route('marketing.donatur.update', $donatur->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-lg-6">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Edit Data Donatur</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Petugas</label>
                            <select name="user_id" class="form-control" required>
                                @foreach($marketings as $m)
                                    <option value="{{ $m->id }}" {{ $donatur->user_id == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Nama Donatur</label>
                            <input type="text" name="nama_donatur" class="form-control" value="{{ $donatur->nama_donatur }}" required>
                        </div>
                        <div class="form-group">
                            <label>Nomor HP</label>
                            <input type="text" name="nomor_hp" class="form-control" value="{{ $donatur->nomor_hp }}" required>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3">{{ $donatur->alamat }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Detail Donasi</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Tanggal Donasi</label>
                            <input type="date" name="tanggal_donasi" class="form-control" value="{{ $donatur->tanggal_donasi }}" required>
                        </div>
                        <div class="form-group">
                            <label>Jumlah Donasi (Rp)</label>
                            <input type="number" name="jumlah_donasi" class="form-control" value="{{ $donatur->jumlah_donasi }}" required>
                        </div>
                        <div class="form-group">
                            <label>Foto SPK Baru (Kosongkan jika tidak ganti)</label>
                            <input type="file" name="foto_spk" class="form-control-file">
                            @if($donatur->foto_spk)
                                <small class="text-info">Ada foto tersimpan</small>
                            @endif
                        </div>
                        <button type="submit" class="btn btn-success btn-block mt-4">Update Data Donatur</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
