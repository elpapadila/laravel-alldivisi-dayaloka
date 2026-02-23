@extends('layouts.master')
@section('title', 'Edit Penukaran Celengan')

@section('content')
<div class="container-fluid">
    <div class="card shadow mb-4 border-left-warning">
        <div class="card-header py-3 bg-white">
            <h6 class="m-0 font-weight-bold text-warning"><i class="fas fa-edit mr-2"></i>Edit Data Penukaran</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('finance.celengan.update', $penukaran->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 border-right">
                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Pilih Majelis</label>
                            <select name="majelis_id" id="majelisSelect" class="form-control select2" required>
                                @foreach($majelis as $m)
                                    <option value="{{ $m->id }}"
                                        data-awal="{{ $m->jumlah_goals }}"
                                        {{ $penukaran->majelis_id == $m->id ? 'selected' : '' }}>
                                        {{ $m->nama_majelis }} | {{ $m->alamat }} | ({{ $m->ketua_majelis }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Tanggal Tukar</label>
                            <input type="date" name="tanggal_tukar" class="form-control" value="{{ $penukaran->tanggal_tukar }}" required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold text-success">Total Uang (Nominal)</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                                <input type="text" id="input_mask" class="form-control form-control-lg"
                                    value="{{ number_format($penukaran->nominal, 0, ',', '.') }}">
                                <input type="hidden" name="nominal" id="nominal_asli" value="{{ $penukaran->nominal }}">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Jumlah Awal</label>
                                    <input type="number" name="jumlah_celengan" id="jumlah_awal"
                                        class="form-control bg-light" value="{{ $penukaran->jumlah_celengan }}" readonly>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Terambil</label>
                                    <input type="number" name="terambil" id="terambil" class="form-control"
                                        value="{{ $penukaran->terambil }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Baru (Tukar Kosong)</label>
                                    <input type="number" name="baru" id="baru" class="form-control"
                                        value="{{ $penukaran->baru }}" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Sisa (Belum Terambil)</label>
                                    <input type="number" name="sisa" id="sisa" class="form-control bg-light"
                                        value="{{ $penukaran->sisa }}" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Total Tersebar Sekarang</label>
                            <input type="number" name="total_sebar" id="total_sebar"
                                class="form-control bg-light font-weight-bold" value="{{ $penukaran->total_sebar }}" readonly>
                        </div>

                        <div class="form-group">
                            <label>Status Kerjasama</label>
                            <select name="status_kerjasama" class="form-control">
                                <option value="Lanjut" {{ $penukaran->status_kerjasama == 'Lanjut' ? 'selected' : '' }}>Lanjut</option>
                                <option value="Tidak Lanjut" {{ $penukaran->status_kerjasama == 'Tidak Lanjut' ? 'selected' : '' }}>Tidak Lanjut</option>
                            </select>
                        </div>
                        <div class="form-group mt-3">
                            <label class="font-weight-bold text-dark"><i class="fas fa-image mr-1"></i> Update Foto / Dokumentasi</label>
                            @if($penukaran->foto)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $penukaran->foto) }}" class="img-thumbnail" style="height: 100px;">
                                    <small class="text-muted d-block">Foto saat ini</small>
                                </div>
                            @endif
                            <input type="file" name="foto" class="form-control-file border p-1 rounded">
                            <small class="text-muted">Pilih file baru jika ingin mengganti foto.</small>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Petugas Marketing (PJ Majelis)</label>
                            <select name="user_id" class="form-control select2" required>
                                <option value="">-- Pilih Marketing/OS --</option>
                                @foreach($marketings as $m)
                                    <option value="{{ $m->id }}" {{ $penukaran->user_id == $m->id ? 'selected' : '' }}>
                                        {{ $m->name }} ({{ $m->role }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Pilih marketing yang bertanggung jawab atas majelis ini.</small>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('finance.celengan.index') }}" class="btn btn-secondary mr-2">Batal</a>
                    <button type="submit" class="btn btn-warning px-5 shadow text-white">Update Laporan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    var $j = jQuery.noConflict();
    $j(document).ready(function() {
        $j('#majelisSelect').select2({ width: '100%' });

        $j('#majelisSelect').on('select2:select', function (e) {
            var majelisId = $j(this).val();

            // Cek apakah majelis yang dipilih berbeda dengan majelis asli di data penukaran ini
            var originalMajelisId = "{{ $penukaran->majelis_id }}";

            if (majelisId == originalMajelisId) {
                // Jika dikembalikan ke majelis asli, kembalikan angka awal ke data asli database
                $j('#jumlah_awal').val("{{ $penukaran->jumlah_celengan }}");
                hitung();
            } else {
                // Jika pilih majelis lain, ambil stok terbaru mereka lewat AJAX
                $j.ajax({
                    url: '/finance/get-jumlah-awal/' + majelisId,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        $j('#jumlah_awal').val(data.jumlah_awal);
                        hitung();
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

    // Script Mask Rupiah
    var mask = document.getElementById('input_mask');
    var asli = document.getElementById('nominal_asli');

    mask.addEventListener('keyup', function(e) {
        var angkaBersih = this.value.replace(/[^0-9]/g, '');
        asli.value = angkaBersih;
        this.value = formatRibuan(angkaBersih);
    });

    function formatRibuan(angka) {
        return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
</script>
@endsection
