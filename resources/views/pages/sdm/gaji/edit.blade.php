@extends('layouts.master')
@section('title', 'Edit Slip Gaji')

@section('content')

<div class="container-fluid">
    <form action="{{ route('sdm.gaji.update', $gaji->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 d-flex flex-row align-items-center justify-content-between border-bottom-warning">
                <h6 class="m-0 font-weight-bold text-warning">
                    <i class="fas fa-edit mr-2"></i>Edit Data Gaji: {{ $gaji->nama_karyawan }}
                </h6>
                <div class="btn-group-action">
                    <a href="{{ route('sdm.gaji.index') }}" class="btn btn-light btn-sm mr-2 text-secondary">
                        <i class="fas fa-times mr-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-warning btn-sm px-3 shadow-sm font-weight-bold text-dark">
                        <i class="fas fa-check mr-1"></i> Perbarui Data
                    </button>
                </div>
            </div>

            <div class="card-body text-dark">
                <div class="row mb-4">
                    <div class="col-md-3">
                        <label class="font-weight-bold"><i class="fas fa-user-circle mr-1"></i> Nama Karyawan</label>
                        <input type="text" name="nama_karyawan" class="form-control shadow-sm" value="{{ $gaji->nama_karyawan }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="font-weight-bold"><i class="fas fa-id-badge mr-1"></i> Jabatan</label>
                        <select name="jabatan" id="jabatan" class="form-control shadow-sm" onchange="hitungPotongan()" required>
                            <option value="SDM" {{ $gaji->jabatan == 'SDM' ? 'selected' : '' }}>SDM</option>
                            <option value="Marketing" {{ $gaji->jabatan == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                            <option value="Finance" {{ $gaji->jabatan == 'Finance' ? 'selected' : '' }}>Finance</option>
                            <option value="Admin" {{ $gaji->jabatan == 'Admin' ? 'selected' : '' }}>Admin</option>
                            <option value="Pengajar" {{ $gaji->jabatan == 'Pengajar' ? 'selected' : '' }}>Pengajar</option>
                            <option value="Kepala Kurikulum" {{ $gaji->jabatan == 'Kepala Kurikulum' ? 'selected' : '' }}>Kepala Kurikulum</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="font-weight-bold"><i class="fas fa-calendar-alt mr-1"></i> Periode</label>
                        <input type="date" name="periode" id="periode" class="form-control shadow-sm" value="{{ $gaji->periode }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="font-weight-bold"><i class="fas fa-calendar-check mr-1"></i> Hari Kerja</label>
                        <input type="number" name="hari_kerja" id="hari_kerja" class="form-control shadow-sm" value="{{ $gaji->hari_kerja ?? 22 }}" oninput="hitungPotongan()">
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
                                        <input type="number" name="gaji_pokok" id="gaji_pokok" class="form-control font-weight-bold text-right" value="{{ $gaji->gaji_pokok }}" oninput="hitungPotongan()">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-5 col-form-label">Uang Makan</label>
                                <div class="col-sm-7">
                                    <input type="number" name="makan" class="form-control text-right shadow-sm" value="{{ $gaji->makan }}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-5 col-form-label">Transport</label>
                                <div class="col-sm-7">
                                    <input type="number" name="transport" class="form-control text-right shadow-sm" value="{{ $gaji->transport }}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-5 col-form-label">Tunjangan Jabatan</label>
                                <div class="col-sm-7">
                                    <input type="number" name="tunjangan_jabatan" class="form-control text-right shadow-sm" value="{{ $gaji->tunjangan_jabatan }}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-5 col-form-label">Mengajar RTQ</label>
                                <div class="col-sm-7">
                                    <input type="number" name="mengajar_rtq" class="form-control text-right shadow-sm" value="{{ $gaji->mengajar_rtq }}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-5 col-form-label">Bimbel</label>
                                <div class="col-sm-7">
                                    <input type="number" name="kursus" class="form-control text-right shadow-sm" value="{{ $gaji->kursus }}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-5 col-form-label">Private</label>
                                <div class="col-sm-7">
                                    <input type="number" name="private" class="form-control text-right shadow-sm" value="{{ $gaji->private }}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-5 col-form-label">Keaktifan</label>
                                <div class="col-sm-7">
                                    <input type="number" name="keaktifan" class="form-control text-right shadow-sm" value="{{ $gaji->keaktifan }}">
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
                                    <input type="number" name="pot_pertanggungan" class="form-control bg-white text-right border-0 shadow-sm" value="{{ $gaji->pot_pertanggungan }}" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-6 col-form-label text-muted">Admin Payroll</label>
                                <div class="col-sm-6">
                                    <input type="number" name="pot_payroll" class="form-control bg-white text-right border-0 shadow-sm" value="{{ $gaji->pot_payroll }}" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-6 col-form-label font-weight-bold text-danger">Tidak Hadir (Hari)</label>
                                <div class="col-sm-6">
                                    <input type="number" name="hari_tidak_hadir" id="hari_tidak_hadir" class="form-control border-danger shadow-sm font-weight-bold" value="{{ $gaji->hari_tidak_hadir }}" oninput="hitungPotongan()">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-6 col-form-label text-muted">Potongan Kehadiran</label>
                                <div class="col-sm-6">
                                    <input type="number" name="pot_kehadiran" id="pot_kehadiran" class="form-control text-right bg-white border-0 shadow-sm" value="{{ $gaji->pot_kehadiran }}" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-6 col-form-label text-danger font-weight-bold">Keterlambatan (Menit)</label>
                                <div class="col-sm-6">
                                    <div class="input-group">
                                        <input type="number" name="menit_lambat" id="menit_lambat" class="form-control border-danger shadow-sm" value="{{ $gaji->menit_lambat ?? 0 }}" oninput="hitungPotongan()">
                                        <div class="input-group-append"><span class="input-group-text">Min</span></div>
                                    </div>
                                    <input type="hidden" name="pot_keterlambatan" id="pot_keterlambatan" value="{{ $gaji->pot_keterlambatan }}">
                                    <small class="text-muted" id="label_pot_lambat">Potongan: Rp {{ number_format($gaji->pot_keterlambatan, 0, ',', '.') }}</small>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-6 col-form-label">Surat Peringatan (SP)</label>
                                <div class="col-sm-6">
                                    <select name="sp_level" id="sp_level" class="form-control shadow-sm" onchange="hitungPotongan()">
                                        <option value="0" {{ $gaji->sp_level == 0 ? 'selected' : '' }}>- Tidak Ada -</option>
                                        <option value="1" {{ $gaji->sp_level == 1 ? 'selected' : '' }}>SP 1 (Rp 200.000)</option>
                                        <option value="2" {{ $gaji->sp_level == 2 ? 'selected' : '' }}>SP 2 (Rp 400.000)</option>
                                        <option value="3" {{ $gaji->sp_level == 3 ? 'selected' : '' }}>SP 3 (Rp 600.000)</option>
                                    </select>
                                    <input type="hidden" name="pot_sp" id="pot_sp" value="{{ $gaji->pot_sp }}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-6 col-form-label">Kasbon</label>
                                <div class="col-sm-6">
                                    <input type="number" name="pot_kasbon" class="form-control text-right shadow-sm" value="{{ $gaji->pot_kasbon }}">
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
    function hitungPotongan() {
        const jabatan = document.getElementById('jabatan').value;
        const gajiPokok = parseFloat(document.getElementById('gaji_pokok').value) || 0;
        const hariTidakHadir = parseFloat(document.getElementById('hari_tidak_hadir').value) || 0;
        const menitLambat = parseFloat(document.getElementById('menit_lambat').value) || 0;
        const spLevel = document.getElementById('sp_level').value;
        const hariKerja = parseFloat(document.getElementById('hari_kerja').value) || 22;

        // 1. Potongan Kehadiran (Proporsional terhadap Hari Kerja)
        let pembagi = (jabatan === 'Pengajar' || jabatan === 'Kepala Kurikulum') ? 26 : hariKerja;
        const potGaji = (gajiPokok / pembagi) * hariTidakHadir;
        const potMakan = 12500 * hariTidakHadir;
        document.getElementById('pot_kehadiran').value = Math.round(potGaji + potMakan);

        // 2. Potongan Keterlambatan (Menit x 500)
        const totalPotLambat = menitLambat * 500;
        document.getElementById('pot_keterlambatan').value = totalPotLambat;
        document.getElementById('label_pot_lambat').innerText = "Potongan: Rp " + totalPotLambat.toLocaleString('id-ID');

        // 3. Potongan SP (Level x 200.000)
        const totalPotSP = spLevel * 200000;
        document.getElementById('pot_sp').value = totalPotSP;
    }

    document.addEventListener('DOMContentLoaded', function() {
        hitungPotongan();
    });
</script>
@endpush
