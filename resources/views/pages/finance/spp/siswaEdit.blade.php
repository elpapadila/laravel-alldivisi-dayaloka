@extends('layouts.master')
@section('title', 'Edit Data Siswa')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow mb-4 border-left-info">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-user-edit mr-2"></i>Edit Data Anak Didik: {{ $siswa->nama_anak }}
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('finance.spp.siswa.update', $siswa->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6 border-right">
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark"><i class="fas fa-child mr-1"></i> Nama Lengkap Anak</label>
                                    <input type="text" name="nama_anak" class="form-control" value="{{ $siswa->nama_anak }}" required>
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold text-dark"><i class="fas fa-school mr-1"></i> Unit Bimba</label>
                                    <select name="unit_bimba" class="form-control custom-select" required>
                                        @foreach(['De Paris', 'Inkopad 2', 'Kalisuren', 'Amarta', 'Villa Citayam', 'Puri Bukit Depok'] as $unit)
                                            <option value="{{ $unit }}" {{ $siswa->unit_bimba == $unit ? 'selected' : '' }}>{{ $unit }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="alert alert-light border small mt-4">
                                    <i class="fas fa-info-circle text-info mr-1"></i>
                                    Pastikan unit dipilih sesuai dengan lokasi belajar anak saat ini.
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark"><i class="fas fa-tags mr-1"></i> Kategori Kelas & Harga SPP</label>
                                    <select name="kategori_id" class="form-control custom-select" required>
                                        @foreach($kategori as $k)
                                            <option value="{{ $k->id }}" {{ $siswa->kategori_id == $k->id ? 'selected' : '' }}>
                                                {{ $k->nama_kelas }} — (Rp {{ number_format($k->harga, 0, ',', '.') }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold text-dark"><i class="fas fa-toggle-on mr-1"></i> Status Keaktifan</label>
                                    <select name="status" class="form-control custom-select">
                                        <option value="Aktif" {{ $siswa->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                        <option value="Cuti" {{ $siswa->status == 'Cuti' ? 'selected' : '' }}>Cuti</option>
                                    </select>
                                </div>

                                <div class="alert alert-light border small mt-4">
                                    <i class="fas fa-lightbulb text-warning mr-1"></i>
                                    Jika anak <strong>Cuti</strong>, pastikan untuk mencatat biaya cuti (50rb) di menu Pembayaran.
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('finance.spp.siswa.index') }}" class="btn btn-secondary mr-2">
                                <i class="fas fa-times mr-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-info px-4 shadow-sm text-white font-weight-bold">
                                <i class="fas fa-check-circle mr-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
