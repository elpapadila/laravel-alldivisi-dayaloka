@extends('layouts.master')
@section('title', 'Catat Penukaran Celengan')

@section('content')
<div class="container-fluid">
    <div class="card shadow mb-4 border-left-primary">
        <div class="card-header py-3 bg-white">
            <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-coins mr-2"></i>Input Hasil Penukaran Celengan</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('finance.celengan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6 border-right">
                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Pilih Majelis (Cek Alamat & Ketua)</label>
                            <select name="majelis_id" id="majelisSelect" class="form-control select2" required>
                                <option value="">-- Ketik Nama, Alamat, atau Ketua --</option>
                                @foreach($majelis as $m)
                                    <option value="{{ $m->id }}" data-awal="{{ $m->jumlah_goals }}">
                                        {{ $m->nama_majelis }} | {{ $m->alamat }} | ({{ $m->ketua_majelis }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Tanggal Tukar</label>
                            <input type="date" name="tanggal_tukar" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold text-success">Total Uang (Nominal)</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                                <input type="text" id="input_mask" class="form-control form-control-lg" placeholder="Contoh: 100.000" required>
                                <input type="hidden" name="nominal" id="nominal_asli">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Jumlah Awal</label>
                                    <input type="number" name="jumlah_celengan" id="jumlah_awal" class="form-control bg-light" readonly>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Terambil</label>
                                    <input type="number" name="terambil" id="terambil" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Baru (Tukar Kosong)</label>
                                    <input type="number" name="baru" id="baru" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Sisa (Belum Terambil)</label>
                                    <input type="number" name="sisa" id="sisa" class="form-control bg-light" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Total Tersebar Sekarang</label>
                            <input type="number" name="total_sebar" id="total_sebar" class="form-control bg-light font-weight-bold" readonly>
                        </div>

                        <div class="form-group">
                            <label>Status Kerjasama</label>
                            <select name="status_kerjasama" class="form-control">
                                <option value="Lanjut">Lanjut</option>
                                <option value="Tidak Lanjut">Tidak Lanjut</option>
                            </select>
                        </div>
                        <div class="form-group mt-3">
                            <label class="font-weight-bold text-dark"><i class="fas fa-image mr-1"></i> Upload Foto / Dokumentasi</label>
                            <input type="file" name="foto" class="form-control-file border p-1 rounded shadow-sm" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG. Maksimal 2MB.</small>
                        </div>
                        <div class="form-group">
                            <label>Petugas yang Menukar (Marketing)</label>
                            <select name="user_id" class="form-control select2" required>
                                <option value="">-- Pilih Marketing/OS --</option>
                                @foreach($marketings as $m)
                                    <option value="{{ $m->id }}">{{ $m->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('finance.celengan.index') }}" class="btn btn-secondary mr-2">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary px-4 shadow-sm">
                        <i class="fas fa-save mr-1"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    // Gunakan jQuery.noConflict() agar tidak bentrok dengan JQuery bawaan master
    var $j = jQuery.noConflict();

    $j(document).ready(function() {
        console.log("Mencoba mengaktifkan Select2...");

        $j('#majelisSelect').select2({
            placeholder: "-- Ketik Nama, Alamat, atau Ketua --",
            allowClear: true,
            width: '100%'
        });

        // Sihir otomatis hitungan
        $j('#majelisSelect').on('select2:select', function (e) {
            var majelisId = $j(this).val();

            if(majelisId) {
                // Panggil route AJAX yang baru kita buat di web.php
                $j.ajax({
                    url: '/finance/get-jumlah-awal/' + majelisId,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        // Sekarang 'jumlah_awal' otomatis berisi stok terakhir di lapangan
                        $j('#jumlah_awal').val(data.jumlah_awal);
                        hitung(); // Jalankan hitungan otomatis sisa & total sebar
                    }
                });
            }
        });

        function hitung() {
            var awal = parseInt($j('#jumlah_awal').val()) || 0;
            var terambil = parseInt($j('#terambil').val()) || 0;
            var baru = parseInt($j('#baru').val()) || 0;

            var sisa = awal - terambil;
            $j('#sisa').val(sisa);
            $j('#total_sebar').val(sisa + baru);
        }

        $j('#terambil, #baru').on('input', hitung);
    });

    var mask = document.getElementById('input_mask');
    var asli = document.getElementById('nominal_asli');

    mask.addEventListener('keyup', function(e) {
        // 1. Ambil angka saja, buang semua titik/huruf
        var angkaBersih = this.value.replace(/[^0-9]/g, '');

        // 2. Masukkan angka bersih ke input hidden untuk dikirim ke DB
        asli.value = angkaBersih;

        // 3. Tampilkan angka dengan titik di layar
        this.value = formatRibuan(angkaBersih);
    });

    function formatRibuan(angka) {
        return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
</script>
@endsection
