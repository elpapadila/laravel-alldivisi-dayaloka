@extends('layouts.master')
@section('title', 'Input Slip Gaji')

@section('content')
<div class="container-fluid">
    <form action="{{ route('sdm.gaji.store') }}" method="POST">
        @csrf

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 d-flex flex-row align-items-center justify-content-between border-bottom">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-file-invoice-dollar mr-2"></i>Formulir Data Gaji Karyawan
                </h6>
                <div class="btn-group-action">
                    <a href="{{ route('sdm.gaji.index') }}" class="btn btn-light btn-sm mr-2 text-secondary">
                        <i class="fas fa-times mr-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary btn-sm px-3 shadow-sm">
                        <i class="fas fa-save mr-1"></i> Simpan Data
                    </button>
                </div>
            </div>

            <div class="card-body text-dark">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="font-weight-bold"><i class="fas fa-user-circle mr-1"></i> Nama Karyawan</label>
                        <input type="text" name="nama_karyawan" class="form-control shadow-sm" required placeholder="Contoh: Salsabila Azzahra">
                    </div>
                    <div class="col-md-3">
                        <label class="font-weight-bold"><i class="fas fa-id-badge mr-1"></i> Jabatan</label>
                        <select name="jabatan" id="jabatan" class="form-control shadow-sm" onchange="setGajiDefault()" required>
                            <option value="">-- Pilih Jabatan --</option>
                            <option value="SDM">SDM</option>
                            <option value="Marketing">Marketing</option>
                            <option value="Finance">Finance</option>
                            <option value="Admin">Admin</option>
                            <option value="Pengajar">Pengajar</option>
                            <option value="Kepala Kurikulum">Kepala Kurikulum</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="font-weight-bold"><i class="fas fa-calendar-alt mr-1"></i> Periode</label>
                        <input type="date" name="periode" id="periode" class="form-control shadow-sm" value="{{ date('Y-m-d') }}" required>
                        <small class="text-muted">Klik ikon kalender untuk memilih tanggal.</small>
                    </div>
                    <div class="col-md-3">
                        <label class="font-weight-bold"><i class="fas fa-calendar-check mr-1"></i> Hari Kerja</label>
                        <input type="number" name="hari_kerja" id="hari_kerja" class="form-control shadow-sm" placeholder="Contoh: 25" value="22" oninput="setGajiDefault()">
                        <small class="text-muted">Total hari kerja bulan ini.</small>
                    </div>
                </div>

                <div class="row">
                    {{-- RINCIAN PENGHASILAN --}}
                    <div class="col-md-6">
                        <div class="p-3 rounded border-left-success bg-light shadow-sm mb-4">
                            <h6 class="font-weight-bold text-success mb-4"><i class="fas fa-plus-circle mr-1"></i> Rincian Penghasilan</h6>

                            <div class="form-group row">
                                <label class="col-sm-5 col-form-label">Gaji Pokok</label>
                                <div class="col-sm-7">
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text bg-white">Rp</span></div>
                                        <input type="number" name="gaji_pokok" id="gaji_pokok" class="form-control font-weight-bold text-right" value="0" oninput="hitungPotongan()">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-5 col-form-label">Uang Makan</label>
                                <div class="col-sm-7">
                                    <input type="number" name="makan" class="form-control text-right shadow-sm" value="0">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-5 col-form-label">Transport</label>
                                <div class="col-sm-7">
                                    <input type="number" name="transport" class="form-control text-right shadow-sm" value="0">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-5 col-form-label">Tunjangan Jabatan</label>
                                <div class="col-sm-7">
                                    <input type="number" name="tunjangan_jabatan" class="form-control text-right shadow-sm" value="0">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-5 col-form-label">Mengajar RTQ</label>
                                <div class="col-sm-7">
                                    <input type="number" name="mengajar_rtq" class="form-control text-right shadow-sm" value="0">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-5 col-form-label">Bimbel</label>
                                <div class="col-sm-7">
                                    <input type="number" name="kursus" class="form-control text-right shadow-sm" value="0">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-5 col-form-label">Private</label>
                                <div class="col-sm-7">
                                    <input type="number" name="private" class="form-control text-right shadow-sm" value="0">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-5 col-form-label">Keaktifan</label>
                                <div class="col-sm-7">
                                    <input type="number" name="keaktifan" class="form-control text-right shadow-sm" value="0">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- RINCIAN POTONGAN --}}
                    <div class="col-md-6">
                        <div class="p-3 rounded border-left-danger bg-light shadow-sm mb-4">
                            <h6 class="font-weight-bold text-danger mb-4"><i class="fas fa-minus-circle mr-1"></i> Rincian Potongan</h6>

                            <div class="form-group row">
                                <label class="col-sm-6 col-form-label text-muted">Dana Pertanggungan</label>
                                <div class="col-sm-6">
                                    <input type="number" name="pot_pertanggungan" class="form-control bg-white text-right border-0 shadow-sm" value="50000" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-6 col-form-label text-muted">Admin Payroll</label>
                                <div class="col-sm-6">
                                    <input type="number" name="pot_payroll" class="form-control bg-white text-right border-0 shadow-sm" value="2500" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-6 col-form-label font-weight-bold text-danger">Tidak Hadir (Hari)</label>
                                <div class="col-sm-6">
                                    <input type="number" name="hari_tidak_hadir" id="hari_tidak_hadir" class="form-control border-danger shadow-sm font-weight-bold" value="0" oninput="hitungPotongan()">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-6 col-form-label">Potongan Kehadiran</label>
                                <div class="col-sm-6">
                                    <input type="number" name="pot_kehadiran" id="pot_kehadiran" class="form-control text-right bg-white border-0 shadow-sm" value="0" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-6 col-form-label text-danger font-weight-bold">Keterlambatan (Menit)</label>
                                <div class="col-sm-6">
                                    <div class="input-group">
                                        <input type="number" name="menit_lambat" id="menit_lambat" class="form-control border-danger shadow-sm" value="0" oninput="hitungPotongan()">
                                        <div class="input-group-append"><span class="input-group-text">Min</span></div>
                                    </div>
                                    <input type="hidden" name="pot_keterlambatan" id="pot_keterlambatan" value="0">
                                    <small class="text-muted" id="label_pot_lambat">Potongan: Rp 0</small>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-6 col-form-label">Surat Peringatan (SP)</label>
                                <div class="col-sm-6">
                                    <select name="sp_level" id="sp_level" class="form-control shadow-sm" onchange="hitungPotongan()">
                                        <option value="0">- Tidak Ada -</option>
                                        <option value="1">SP 1 (Rp 200.000)</option>
                                        <option value="2">SP 2 (Rp 400.000)</option>
                                        <option value="3">SP 3 (Rp 600.000)</option>
                                    </select>
                                    <input type="hidden" name="pot_sp" id="pot_sp" value="0">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-6 col-form-label">Kasbon</label>
                                <div class="col-sm-6">
                                    <input type="number" name="pot_kasbon" class="form-control text-right shadow-sm" value="0">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function setGajiDefault() {
        const jabatan = document.getElementById('jabatan').value;
        const inputGaji = document.getElementById('gaji_pokok');
        const inputMakan = document.getElementsByName('makan')[0];
        const hariKerja = parseFloat(document.getElementById('hari_kerja').value) || 0;

        const listGaji = {
            'SDM': 2500000, 'Marketing': 2300000, 'Finance': 2400000,
            'Admin': 2200000, 'Pengajar': 850000, 'Kepala Kurikulum': 3000000
        };

        if(jabatan !== "") {
            inputMakan.value = hariKerja * 12500;
        }

        if(listGaji[jabatan]) {
            inputGaji.value = listGaji[jabatan];
        }

        hitungPotongan();
    }

    function hitungPotongan() {
        const jabatan = document.getElementById('jabatan').value;
        const gajiPokok = parseFloat(document.getElementById('gaji_pokok').value) || 0;
        const hariTidakHadir = parseFloat(document.getElementById('hari_tidak_hadir').value) || 0;
        const menitLambat = parseFloat(document.getElementById('menit_lambat').value) || 0;
        const spLevel = document.getElementById('sp_level').value;

        // 1. Logika Potongan Kehadiran (Gaji Pokok & Makan)
        let pembagi = (jabatan === 'Pengajar' || jabatan === 'Kepala Kurikulum') ? 26 : 22;
        const potGaji = (gajiPokok / pembagi) * hariTidakHadir;
        const potMakan = 12500 * hariTidakHadir;
        document.getElementById('pot_kehadiran').value = Math.round(potGaji + potMakan);

        // 2. Logika Keterlambatan (Menit x 500)
        const totalPotLambat = menitLambat * 500;
        document.getElementById('pot_keterlambatan').value = totalPotLambat;
        document.getElementById('label_pot_lambat').innerText = "Potongan: Rp " + totalPotLambat.toLocaleString('id-ID');

        // 3. Logika SP (Level x 200.000)
        const totalPotSP = spLevel * 200000;
        document.getElementById('pot_sp').value = totalPotSP;
    }
</script>
@endpush
