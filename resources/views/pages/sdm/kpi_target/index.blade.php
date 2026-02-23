@extends('layouts.master')
@section('title', 'Manajemen Target & Penugasan KPI')

@section('content')
<ul class="nav nav-tabs mb-3" id="targetTab" role="tablist">
    <li class="nav-item">
        <a class="nav-link active font-weight-bold" id="umum-tab" data-toggle="tab" href="#umum" role="tab">
            <i class="fas fa-tasks mr-1"></i> Penugasan Umum (Semua Divisi)
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link font-weight-bold text-success" id="marketing-tab" data-toggle="tab" href="#marketing" role="tab">
            <i class="fas fa-chart-line mr-1"></i> Khusus Marketing & OS
        </a>
    </li>
</ul>

<div class="tab-content" id="targetTabContent">

    <div class="tab-pane fade show active" id="umum" role="tabpanel">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center bg-white border-bottom-primary">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Job Desk & Penugasan</h6>
                <a href="{{ route('sdm.target.create') }}" class="btn btn-primary btn-sm shadow-sm">
                    <i class="fas fa-plus fa-sm"></i> Set Penugasan Baru
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover dataTable" width="100%" cellspacing="0">
                        <thead class="bg-light text-dark">
                            <tr>
                                <th>Karyawan (Role)</th>
                                <th>Periode</th>
                                <th>Detail Tugas</th>
                                <th class="text-center">Deadline</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($targets as $t)
                            @if(!empty($t->detail_tugas) && $t->detail_tugas != '-') {{-- Filter data kosong --}}
                            <tr>
                                <td class="font-weight-bold">{{ $t->nama_karyawan }} <br> <small class="text-muted">{{ strtoupper($t->user->role ?? '-') }}</small></td>
                                <td>{{ date('F', mktime(0, 0, 0, $t->bulan, 1)) }} {{ $t->tahun }}</td>
                                <td>{{ Str::limit($t->detail_tugas, 100) }}</td>
                                <td class="text-center">
                                    <small><i class="fas fa-calendar-times text-danger mr-1"></i> {{ $t->deadline_tugas ? date('d/m/Y', strtotime($t->deadline_tugas)) : '-' }}</small>
                                </td>
                                <td class="text-center">
                                    @if($t->status_tugas == 'Selesai')
                                        <span class="badge badge-success">Selesai</span>
                                    @elseif($t->status_tugas == 'Revisi')
                                        <span class="badge badge-warning text-dark">Revisi</span>
                                    @else
                                        <span class="badge badge-danger">Belum</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="{{ route('sdm.target.edit', $t->id) }}" class="btn btn-info btn-sm"><i class="fas fa-edit"></i></a>
                                        <form action="{{ route('sdm.target.destroy', $t->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger btn-sm ml-1"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="marketing" role="tabpanel">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center bg-white border-bottom-success">
                <h6 class="m-0 font-weight-bold text-success">Target Angka Marketing & OS</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover dataTable" width="100%" cellspacing="0">
                        <thead class="bg-success text-white">
                            <tr>
                                <th>Karyawan</th>
                                <th>Periode</th>
                                <th class="text-center">Target Sosialisasi</th>
                                <th class="text-center">Target Celengan</th>
                                <th class="text-center">Target Nominal</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($targets->whereIn('role_karyawan', ['marketing', 'os']) as $t)
                            @if($t->target_nominal > 0 || $t->target_sosialisasi > 0 || $t->target_celengan > 0 ) {{-- Filter hanya yang ada target angkanya --}}
                            <tr>
                                <td class="font-weight-bold text-dark">{{ $t->nama_karyawan }}</td>
                                <td>{{ date('F Y', mktime(0, 0, 0, $t->bulan, 1, $t->tahun)) }}</td>
                                <td class="text-center font-weight-bold text-primary">{{ number_format($t->target_sosialisasi) }}</td>
                                <td class="text-center font-weight-bold text-primary">{{ number_format($t->target_celengan) }}</td>
                                <td class="text-center font-weight-bold text-success">Rp {{ number_format($t->target_nominal, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('sdm.target.edit', $t->id) }}" class="btn btn-info btn-sm"><i class="fas fa-edit"></i></a>
                                        <form action="{{ route('sdm.target.destroy', $t->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger btn-sm ml-1"><i class="fas fa-trash"></i></button>
                                        </form>
                                </td>
                            </tr>
                            @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.dataTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Indonesian.json"
            }
        });
    });
</script>
@endpush
