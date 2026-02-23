@extends('layouts.master')
@section('title', 'Manajemen Gaji')

@section('content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Slip Gaji</h6>

            <div class="d-flex align-items-center">
                {{-- Form Filter Bulan --}}
                {{-- Form Filter Bulan --}}
                <form action="{{ route('sdm.gaji.index') }}" method="GET" class="d-flex mr-3 align-items-center">
                    <span class="small font-weight-bold mr-2 text-dark">Periode:</span>
                    <input type="text"
                        name="filter_bulan"
                        class="form-control form-control-sm mr-2"
                        value="{{ request('filter_bulan') }}"
                        placeholder="Pilih Bulan & Tahun"
                        onfocus="(this.type='month')"
                        onblur="if(!this.value)this.type='text'"
                        style="width: 160px;"> {{-- Ukuran tetap agar tidak melar saat berubah type --}}

                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-search fa-sm"></i>
                    </button>
                </form>

                <a href="{{ route('sdm.gaji.create') }}" class="btn btn-primary btn-sm shadow-sm">
                    <i class="fas fa-plus fa-sm text-white-50"></i> Buat Slip Baru
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTableGaji" width="100%" cellspacing="0">
                    <thead class="bg-light text-dark">
                        <tr>
                            <th>Nama Karyawan</th>
                            <th>Jabatan</th>
                            <th>Periode</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($gajis as $g)
                        <tr>
                            <td class="font-weight-bold text-dark">{{ $g->nama_karyawan }}</td>
                            <td><span class="badge badge-info">{{ $g->jabatan }}</span></td>
                            <td>{{ \Carbon\Carbon::parse($g->periode)->translatedFormat('d F Y') }}</td>
                            <td class="text-center">
                                <a href="{{ route('sdm.gaji.show', $g->id) }}" class="btn btn-sm btn-success" title="Cetak Slip" target="_blank">
                                    <i class="fas fa-print"></i>
                                </a>

                                <a href="{{ route('sdm.gaji.edit', $g->id) }}" class="btn btn-sm btn-warning" title="Edit Data">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('sdm.gaji.destroy', $g->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus data slip {{ $g->nama_karyawan }}?')" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>

<script>
    $(document).ready(function() {
        // Inisialisasi DataTables pada ID tabel kita
        $('#dataTableGaji').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json" // Opsional: Bahasa Indonesia
            },
            "order": [[ 2, "desc" ]] // Urutkan berdasarkan Periode secara default
        });
    });
</script>
@endpush
