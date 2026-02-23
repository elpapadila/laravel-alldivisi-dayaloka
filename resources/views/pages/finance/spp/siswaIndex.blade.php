@extends('layouts.master')
@section('title', 'Data Siswa Bimba')

@section('content')
<style>
    #tableSiswa {
        font-size: 16px !important;
    }
    #tableSiswa th {
        white-space: nowrap;
        background-color: #f8f9fc;
    }
    /* Tambahan agar card terlihat lebih rapi */
    .card-rekap {
        transition: transform 0.2s;
    }
    .card-rekap:hover {
        transform: scale(1.03);
    }
</style>

<div class="container-fluid">
    <div class="row mb-2">
        @foreach($rekapUnit as $unit)
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-rekap border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Unit {{ $unit->unit_bimba }}</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $unit->total }} Siswa</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center bg-white">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Anak Didik</h6>

            <div class="d-flex align-items-center">
                <label class="mr-2 mb-0 d-none d-md-block">Filter:</label>
                <select id="filterUnit" class="form-control form-control-sm mr-3" style="width: 180px;">
                    <option value="">-- Semua Unit --</option>
                    <option value="De Paris">De Paris</option>
                    <option value="Inkopad 2">Inkopad 2</option>
                    <option value="Kalisuren">Kalisuren</option>
                    <option value="Amarta">Amarta</option>
                    <option value="Villa Citayam">Villa Citayam</option>
                    <option value="Puri Bukit Depok">Puri Bukit Depok</option>
                </select>

                @if(auth()->user()->role != 'sdm')
                <a href="{{ route('finance.spp.siswa.create') }}" class="btn btn-primary btn-sm shadow-sm">
                    <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Siswa
                </a>
                @endif
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="tableSiswa" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Anak</th>
                            <th>Unit Bimba</th>
                            <th>Kategori Kelas</th>
                            <th>Biaya SPP</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($siswa as $key => $s)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td class="font-weight-bold text-dark">{{ $s->nama_anak }}</td>
                            <td>{{ $s->unit_bimba }}</td>
                            <td>{{ $s->kategori->nama_kelas }}</td>
                            <td class="text-right">Rp {{ number_format($s->kategori->harga, 0, ',', '.') }}</td>
                            <td class="text-center">
                                @if($s->status == 'Aktif')
                                    <span class="badge badge-success">Aktif</span>
                                @elseif($s->status == 'Cuti')
                                    <span class="badge badge-warning text-dark">Cuti</span>
                                @else
                                    <span class="badge badge-secondary text-white">Lulus</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center">
                                    @if(auth()->user()->role != 'sdm')
                                    <a href="{{ route('finance.spp.siswa.edit', $s->id) }}" class="btn btn-info btn-sm mr-2 shadow-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('finance.spp.siswa.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm shadow-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        @else
                                            <span class="badge badge-secondary">View Only</span>
                                        @endif
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Inisialisasi DataTable
        var table = $('#tableSiswa').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Indonesian.json"
            }
        });

        // Event Listener untuk Filter Unit (Kolom ke-3, index 2)
        $('#filterUnit').on('change', function() {
            table.column(2).search(this.value).draw();
        });
    });
</script>
@endpush
@endsection
