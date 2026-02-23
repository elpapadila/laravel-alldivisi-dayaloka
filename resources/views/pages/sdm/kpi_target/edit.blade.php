@extends('layouts.master')
@section('title', 'Edit Target & Penugasan')

@section('content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-white">
            <h6 class="m-0 font-weight-bold text-warning">
                <i class="fas fa-edit mr-2"></i>Edit Data: <span class="text-dark">{{ $target->nama_karyawan }}</span>
            </h6>
        </div>
        <div class="card-body text-dark">
            <form action="{{ route('sdm.target.update', $target->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-4 form-group">
                        <label class="font-weight-bold">Karyawan</label>
                        <select name="user_id" id="userSelect" class="form-control" required onchange="toggleFormByRole()">
                            @foreach($marketings as $m)
                                <option value="{{ $m->id }}" data-role="{{ strtolower($m->role) }}" {{ $target->user_id == $m->id ? 'selected' : '' }}>
                                    {{ $m->name }} ({{ strtoupper($m->role) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 form-group">
                        <label class="font-weight-bold">Bulan</label>
                        <select name="bulan" class="form-control">
                            @for($i=1; $i<=12; $i++)
                                <option value="{{ $i }}" {{ $target->bulan == $i ? 'selected' : '' }}>
                                    {{ date('F', mktime(0,0,0,$i,1)) }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-4 form-group">
                        <label class="font-weight-bold">Tahun</label>
                        <input type="number" name="tahun" class="form-control" value="{{ $target->tahun }}">
                    </div>
                </div>

                <hr>

                <div id="formMarketing" style="display: none;">
                    <h5 class="text-success font-weight-bold mb-3"><i class="fas fa-chart-line mr-2"></i>Target Angka (Khusus Marketing/OS)</h5>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label class="text-success font-weight-bold">Target Sosialisasi</label>
                            <input type="number" name="target_sosialisasi" class="form-control border-left-success" value="{{ $target->target_sosialisasi }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="text-success font-weight-bold">Target Celengan</label>
                            <input type="number" name="target_celengan" class="form-control border-left-success" value="{{ $target->target_celengan }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="text-success font-weight-bold">Target Nominal (Rp)</label>
                            <input type="number" name="target_nominal" class="form-control border-left-success" value="{{ $target->target_nominal }}">
                        </div>
                    </div>
                    <hr>
                </div>

                <div id="formLainnya" style="display: none;">
                    <h5 class="text-primary font-weight-bold mb-3"><i class="fas fa-tasks mr-2"></i>Detail Penugasan Umum</h5>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label class="text-primary font-weight-bold">Detail Tugas / Job Desk</label>
                            <textarea name="detail_tugas" class="form-control border-left-primary" rows="3">{{ $target->detail_tugas }}</textarea>
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="font-weight-bold">Tgl Diberi Tugas</label>
                            <input type="date" name="tgl_diberi_tugas" class="form-control" value="{{ $target->tgl_diberi_tugas }}">
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="font-weight-bold">Deadline Selesai</label>
                            <input type="date" name="deadline_tugas" class="form-control" value="{{ $target->deadline_tugas }}">
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="font-weight-bold">Tanggal Selesai</label>
                            <input type="date" name="tgl_selesai" class="form-control" value="{{ $target->tgl_selesai }}">
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="font-weight-bold">Status Tugas</label>
                            <select name="status_tugas" class="form-control">
                                <option value="Belum" {{ $target->status_tugas == 'Belum' ? 'selected' : '' }}>Belum</option>
                                <option value="Selesai" {{ $target->status_tugas == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="Revisi" {{ $target->status_tugas == 'Revisi' ? 'selected' : '' }}>Revisi</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-warning px-4 shadow-sm font-weight-bold text-dark">
                        <i class="fas fa-save mr-1"></i> Perbarui Data
                    </button>
                    <a href="{{ route('sdm.target.index') }}" class="btn btn-secondary px-4 shadow-sm">Batal</a>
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

        // Diubah menjadi false agar bisa edit salah satu saja
        formLainnya.querySelector('textarea[name="detail_tugas"]').required = false;
        formLainnya.querySelector('input[name="deadline_tugas"]').required = false;

        // 2. Form Marketing hanya muncul untuk marketing & os
        if (role === 'marketing' || role === 'os') {
            formMarketing.style.display = 'block';
            // Diubah menjadi false agar target angka tidak wajib diisi
            formMarketing.querySelectorAll('input').forEach(i => i.required = false);
        } else {
            formMarketing.style.display = 'none';
            formMarketing.querySelectorAll('input').forEach(i => i.required = false);
        }
    }

    // Tetap jalankan saat halaman dimuat untuk mendeteksi role data yang ada
    document.addEventListener('DOMContentLoaded', toggleFormByRole);
</script>
@endpush
@endsection
