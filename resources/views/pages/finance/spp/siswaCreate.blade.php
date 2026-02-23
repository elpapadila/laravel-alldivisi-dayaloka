@extends('layouts.master')
@section('title', 'Tambah Data Siswa')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow mb-4 border-left-primary">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-user-plus mr-2"></i>Tambah Data Anak Didik Baru
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('finance.spp.siswa.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 border-right">
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark"><i class="fas fa-child mr-1"></i> Nama Lengkap Anak</label>
                                    <input type="text" name="nama_anak" class="form-control" placeholder="Masukkan nama anak didik..." required>
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold text-dark"><i class="fas fa-school mr-1"></i> Unit Bimba</label>
                                    <select name="unit_bimba" class="form-control custom-select" required>
                                        <option value="">-- Pilih Unit Lokasi --</option>
                                        <option value="De Paris">De Paris</option>
                                        <option value="Inkopad 2">Inkopad 2</option>
                                        <option value="Kalisuren">Kalisuren</option>
                                        <option value="Amarta">Amarta</option>
                                        <option value="Villa Citayam">Villa Citayam</option>
                                        <option value="Puri Bukit Depok">Puri Bukit Depok</option>
                                    </select>
                                </div>

                                <div class="alert alert-light border small mt-4">
                                    <i class="fas fa-info-circle text-primary mr-1"></i>
                                    Pastikan unit dipilih sesuai dengan lokasi pendaftaran anak.
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark"><i class="fas fa-tags mr-1"></i> Kategori Kelas & Harga SPP</label>
                                    <select name="kategori_id" class="form-control custom-select" required>
                                        <option value="">-- Pilih Paket Kelas --</option>
                                        @foreach($kategori as $k)
                                            <option value="{{ $k->id }}">
                                                {{ $k->nama_kelas }} — (Rp {{ number_format($k->harga, 0, ',', '.') }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold text-dark"><i class="fas fa-toggle-on mr-1"></i> Status Awal</label>
                                    <select name="status" class="form-control custom-select">
                                        <option value="Aktif" selected>Aktif (Langsung Belajar)</option>
                                        <option value="Cuti">Cuti (Titip Nama)</option>
                                    </select>
                                </div>

                                <div class="alert alert-light border small mt-4">
                                    <i class="fas fa-lightbulb text-warning mr-1"></i>
                                    Data kategori kelas akan otomatis menjadi acuan tagihan di laporan bulanan.
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('finance.spp.siswa.index') }}" class="btn btn-secondary mr-2">
                                <i class="fas fa-arrow-left mr-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm">
                                <i class="fas fa-save mr-1"></i> Simpan Data Siswa
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
