@extends('layouts.master')
@section('title', 'Input Pembayaran SPP')

@push('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" rel="stylesheet" />
@endpush

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow mb-4 border-left-success">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="fas fa-money-bill-wave mr-2"></i>Transaksi Pembayaran SPP
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('finance.spp.bayar.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 border-right">
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark"><i class="fas fa-school mr-1"></i> 1. Pilih Unit</label>
                                    <select id="unitSelect" class="form-control custom-select">
                                        <option value="">-- Pilih Unit Terlebih Dahulu --</option>
                                        <option value="De Paris">De Paris</option>
                                        <option value="Inkopad 2">Inkopad 2</option>
                                        <option value="Kalisuren">Kalisuren</option>
                                        <option value="Amarta">Amarta</option>
                                        <option value="Villa Citayam">Villa Citayam</option>
                                        <option value="Puri Bukit Depok">Puri Bukit Depok</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold text-dark"><i class="fas fa-user mr-1"></i> 2. Cari Nama Anak</label>
                                    <select name="siswa_id" id="siswaSelect" class="form-control select2" required disabled>
                                        <option value="">-- Pilih Unit Dulu --</option>
                                    </select>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-dark">Bulan</label>
                                            <select name="bulan_bayar" class="form-control custom-select" required>
                                                @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $bulan)
                                                    <option value="{{ $bulan }}" {{ date('F') == $bulan ? 'selected' : '' }}>{{ $bulan }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-dark">Tahun</label>
                                            <input type="number" name="tahun_bayar" class="form-control" value="{{ date('Y') }}" required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark"><i class="fas fa-calendar-check mr-1"></i> Tanggal Transaksi</label>
                                    <input type="date" name="tanggal_bayar" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold text-success"><i class="fas fa-coins mr-1"></i> Nominal yang Dibayar</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-success text-white">Rp</span>
                                        </div>
                                        <input type="number" name="nominal_bayar" id="nominalInput" class="form-control form-control-lg font-weight-bold text-success" placeholder="0" required>
                                    </div>
                                    <small class="text-muted">*Otomatis terisi, bisa diedit manual.</small>
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold text-dark">Keterangan (Opsional)</label>
                                    <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Bayar lunas / titip dulu">
                                </div>
                            </div>
                        </div>

                        <hr>
                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('finance.spp.bayar.index') }}" class="btn btn-secondary mr-2">Batal</a>
                            <button type="submit" class="btn btn-success px-4 shadow-sm">
                                <i class="fas fa-check-circle mr-1"></i> Simpan Pembayaran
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
    // Inisialisasi Select2
    $('.select2').select2({
        theme: 'bootstrap4',
        placeholder: "Ketik nama anak..."
    });

    // Fitur Filter Berdasarkan Unit
    $('#unitSelect').on('change', function() {
        let unit = $(this).val();
        let siswaSelect = $('#siswaSelect');

        if (unit) {
            siswaSelect.prop('disabled', false).html('<option value="">Searching...</option>');

            $.ajax({
                url: "/finance/spp/bayar/get-siswa/" + unit,
                type: "GET",
                success: function(data) {
                    let options = '<option value="">-- Pilih Nama Anak --</option>';
                    data.forEach(function(item) {
                        options += `<option value="${item.id}" data-harga="${item.kategori.harga}">${item.nama_anak} (${item.kategori.nama_kelas})</option>`;
                    });
                    siswaSelect.html(options);
                }
            });
        } else {
            siswaSelect.prop('disabled', true).html('<option value="">-- Pilih Unit Dulu --</option>');
            $('#nominalInput').val('');
        }
    });

    // Isi Nominal Otomatis saat Nama Anak dipilih
    $('#siswaSelect').on('change', function() {
        let harga = $(this).find(':selected').data('harga');
        $('#nominalInput').val(harga || 0);
    });
});
</script>
@endpush
