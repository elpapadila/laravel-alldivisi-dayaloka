@extends('layouts.master')
@section('title', 'Riwayat Pembayaran SPP')

@section('content')
<style>
    #tableBayar {
        font-size: 16px !important; /* Agar tetap nyaman dibaca */
    }
    #tableBayar th {
        white-space: nowrap;
        background-color: #f8f9fc;
    }
</style>

<div class="container-fluid">
    <div class="card shadow mb-4 border-left-success">
        <div class="card-header py-3 d-flex justify-content-between align-items-center bg-white">
            <h6 class="m-0 font-weight-bold text-success">
                <i class="fas fa-history mr-2"></i>Riwayat Transaksi SPP
            </h6>
            @if(auth()->user()->role != 'sdm')
            <a href="{{ route('finance.spp.bayar.create') }}" class="btn btn-success btn-sm shadow-sm">
                <i class="fas fa-plus fa-sm text-white-50"></i> Catat Bayar Baru
            </a>
            @endif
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
                <table class="table table-bordered table-hover" id="tableBayar" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal Bayar</th>
                            <th>Nama Anak</th>
                            <th>Unit</th>
                            <th>Periode SPP</th>
                            <th>Nominal</th>
                            <th>Ket</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pembayaran as $key => $p)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal_bayar)->format('d/m/Y') }}</td>
                            <td class="font-weight-bold text-dark">{{ $p->siswa->nama_anak }}</td>
                            <td><span class="badge badge-light border">{{ $p->siswa->unit_bimba }}</span></td>
                            <td>{{ $p->bulan_bayar }} {{ $p->tahun_bayar }}</td>
                            <td class="text-right font-weight-bold text-success">
                                Rp {{ number_format($p->nominal_bayar, 0, ',', '.') }}
                            </td>
                            <td><small>{{ $p->keterangan ?? '-' }}</small></td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center">
                                    @if(auth()->user()->role != 'sdm')
                                    <a href="{{ route('finance.spp.bayar.edit', $p->id) }}" class="btn btn-info btn-sm mr-2 shadow-sm" title="Edit Transaksi">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('finance.spp.bayar.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan transaksi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm shadow-sm" title="Hapus">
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
        $('#tableBayar').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Indonesian.json"
            },
            "order": [[ 1, "desc" ]] // Urutkan berdasarkan tanggal terbaru
        });
    });
</script>
@endpush
@endsection
