@extends('layouts.master')
@section('title', 'Set Target Performa')

@section('content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-white d-flex justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-bullseye mr-2"></i>Form Set Target & Penugasan</h6>
        </div>
        <div class="card-body text-dark">
            <form action="{{ route('sdm.target.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label class="font-weight-bold">Pilih Karyawan</label>
                        <select name="user_id" id="userSelect" class="form-control" required onchange="toggleFormByRole()">
                            <option value="">-- Pilih Nama --</option>
                            @foreach($marketings as $m)
                                <option value="{{ $m->id }}" data-role="{{ strtolower($m->role) }}">
                                    {{ $m->name }} ({{ strtoupper($m->role) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 form-group">
                        <label class="font-weight-bold">Bulan</label>
                        <select name="bulan" class="form-control">
                            @for($i=1; $i<=12; $i++)
                                <option value="{{ $i }}" {{ date('m') == $i ? 'selected' : '' }}>{{ date('F', mktime(0,0,0,$i,1)) }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-4 form-group">
                        <label class="font-weight-bold">Tahun</label>
                        <input type="number" name="tahun" class="form-control" value="{{ date('Y') }}">
                    </div>
                </div>

                <hr>

                <div id="formMarketing" style="display: none;">
                    <h5 class="text-success font-weight-bold mb-3"><i class="fas fa-chart-line mr-2"></i>Target Angka (Khusus Marketing/OS)</h5>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label class="text-success font-weight-bold">Target Sosialisasi (Jumlah)</label>
                            <input type="number" name="target_sosialisasi" class="form-control border-left-success" placeholder="Contoh: 200">
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="text-success font-weight-bold">Target Celengan Kembali (Jumlah)</label>
                            <input type="number" name="target_celengan" class="form-control border-left-success" placeholder="Contoh: 2500">
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="text-success font-weight-bold">Target Nominal (Rp)</label>
                            <input type="number" name="target_nominal" class="form-control border-left-success" placeholder="Contoh: 10000000">
                        </div>
                    </div>
                    <hr>
                </div>

                <div id="formLainnya" style="display: none;">
                    <h5 class="text-primary font-weight-bold mb-3"><i class="fas fa-tasks mr-2"></i>Detail Penugasan Umum</h5>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label class="text-primary font-weight-bold">Detail Tugas / Job Desk</label>
                            <textarea name="detail_tugas" class="form-control border-left-primary" rows="3" placeholder="Jelaskan detail tugas yang diberikan..."></textarea>
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="font-weight-bold">Tanggal Diberi Tugas</label>
                            <input type="date" name="tgl_diberi_tugas" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="font-weight-bold">Deadline Selesai</label>
                            <input type="date" name="deadline_tugas" class="form-control">
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="font-weight-bold">Tanggal Selesai (Opsional)</label>
                            <input type="date" name="tgl_selesai" class="form-control">
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="font-weight-bold">Status Awal</label>
                            <select name="status_tugas" class="form-control">
                                <option value="Belum">Belum</option>
                                <option value="Selesai">Selesai</option>
                                <option value="Revisi">Revisi</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary px-4 shadow-sm"><i class="fas fa-save mr-1"></i> Simpan Target</button>
                    <a href="{{ route('sdm.target.index') }}" class="btn btn-secondary px-4 shadow-sm">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleFormByRole() {
        const select = document.getElementById('userSelect');
        const option = select.options[select.selectedIndex];

        if (!option || option.value === "") {
            document.getElementById('formMarketing').style.display = 'none';
            document.getElementById('formLainnya').style.display = 'none';
            return;
        }

        const role = option.getAttribute('data-role');
        const formMarketing = document.getElementById('formMarketing');
        const formLainnya = document.getElementById('formLainnya');

        // 1. Form Umum (Lainnya) selalu muncul
        formLainnya.style.display = 'block';

        // UBAH DISINI: Set ke false agar tidak wajib diisi
        formLainnya.querySelector('textarea[name="detail_tugas"]').required = false;
        formLainnya.querySelector('input[name="deadline_tugas"]').required = false;

        // 2. Form Marketing hanya muncul untuk marketing & os
        if (role === 'marketing' || role === 'os') {
            formMarketing.style.display = 'block';
            // UBAH DISINI: Set ke false agar target angka tidak wajib diisi
            formMarketing.querySelectorAll('input').forEach(i => i.required = false);
        } else {
            formMarketing.style.display = 'none';
            formMarketing.querySelectorAll('input').forEach(i => i.required = false);
        }
    }

    document.addEventListener('DOMContentLoaded', toggleFormByRole);
</script>
@endpush
@endsection
