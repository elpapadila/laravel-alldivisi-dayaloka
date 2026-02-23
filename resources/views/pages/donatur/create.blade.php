@extends('layouts.master')
@section('content')
<div class="container-fluid">
    <form action="{{ route('marketing.donatur.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-lg-6">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Data Donatur</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Petugas (PJ)</label>
                            <select name="user_id" class="form-control" required>
                                <option value="">-- Pilih Petugas --</option>
                                @foreach($marketings as $m)
                                    <option value="{{ $m->id }}">{{ $m->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Nama Donatur</label>
                            <input type="text" name="nama_donatur" class="form-control" placeholder="Contoh: Bpk. Haji Ahmad" required>
                        </div>
                        <div class="form-group">
                            <label>Nomor HP</label>
                            <input type="text" name="nomor_hp" class="form-control" placeholder="0812..." required>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap..."></textarea>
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
                            <input type="date" name="tanggal_donasi" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Jumlah Donasi (Rp)</label>
                            <input type="number" name="jumlah_donasi" class="form-control" placeholder="Contoh: 500000" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-camera"></i> Upload Foto SPK / Dokumentasi</label>
                            <input type="file" name="foto_spk" class="form-control-file">
                            <small class="text-muted">Format: JPG, PNG. Maksimal 2MB.</small>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block mt-4">Simpan Data Donatur</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
