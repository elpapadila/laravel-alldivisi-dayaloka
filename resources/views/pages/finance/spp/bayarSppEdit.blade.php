@extends('layouts.master')
@section('title', 'Koreksi Transaksi SPP')

@push('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" rel="stylesheet" />
@endpush

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow mb-4 border-left-warning">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-warning">
                        <i class="fas fa-edit mr-2"></i>Koreksi Data Pembayaran
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('finance.spp.bayar.update', $pembayaran->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6 border-right">
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark"><i class="fas fa-user mr-1"></i> Nama Anak</label>
                                    <select name="siswa_id" id="siswaSelectEdit" class="form-control select2" required>
                                        @foreach($siswa as $s)
                                            <option value="{{ $s->id }}"
                                                data-harga="{{ $s->kategori->harga }}"
                                                {{ $pembayaran->siswa_id == $s->id ? 'selected' : '' }}>
                                                {{ $s->nama_anak }} ({{ $s->unit_bimba }} - {{ $s->kategori->nama_kelas }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold text-dark"><i class="fas fa-calendar-alt mr-1"></i> Tanggal Bayar (Koreksi jika salah)</label>
                                    <input type="date" name="tanggal_bayar" class="form-control" value="{{ $pembayaran->tanggal_bayar }}" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-dark">Untuk Bulan</label>
                                            <select name="bulan_bayar" class="form-control custom-select">
                                                @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $bulan)
                                                    <option value="{{ $bulan }}" {{ $pembayaran->bulan_bayar == $bulan ? 'selected' : '' }}>{{ $bulan }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-dark">Tahun</label>
                                            <input type="number" name="tahun_bayar" class="form-control" value="{{ $pembayaran->tahun_bayar }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold text-success"><i class="fas fa-coins mr-1"></i> Nominal Bayar</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-warning text-white">Rp</span>
                                        </div>
                                        <input type="number" name="nominal_bayar" id="nominalInputEdit" class="form-control font-weight-bold text-dark" value="{{ $pembayaran->nominal_bayar }}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark">Keterangan</label>
                                    <textarea name="keterangan" class="form-control" rows="3" placeholder="Contoh: Koreksi nominal / salah input">{{ $pembayaran->keterangan }}</textarea>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('finance.spp.bayar.index') }}" class="btn btn-secondary mr-2">Batal</a>
                            <button type="submit" class="btn btn-warning px-4 shadow-sm text-white font-weight-bold">
                                <i class="fas fa-save mr-1"></i> Update Data Transaksi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('#siswaSelectEdit').select2({
        theme: 'bootstrap4'
    });

    // Otomatis update nominal kalau ganti nama anak (jika mau)
    $('#siswaSelectEdit').on('change', function() {
        let harga = $(this).find(':selected').data('harga');
        $('#nominalInputEdit').val(harga);
    });
});
</script>
@endpush
