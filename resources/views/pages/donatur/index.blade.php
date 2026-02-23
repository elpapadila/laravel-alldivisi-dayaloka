@extends('layouts.master')
@section('title', 'Manajemen Donatur')

@section('content')

{{-- STATISTIK CARD --}}
<div class="row">
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Donatur</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ count($donaturs) }} Orang</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Dana Donasi</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($donaturs->sum('jumlah_donasi'), 0, ',', '.') }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-hand-holding-usd fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center bg-white">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-table mr-2"></i>Data Donatur Marketing
        </h6>

        <a href="{{ route('marketing.donatur.create') }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Donatur Baru
        </a>
    </div>

    <div class="card-body text-dark">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTableDonatur" width="100%" cellspacing="0">
                <thead class="bg-light text-dark">
                    <tr>
                        <th width="5%">No</th>
                        <th>Petugas</th>
                        <th>Nama Donatur</th>
                        <th>Kontak & Alamat</th>
                        <th class="text-center">Tgl Donasi</th>
                        <th class="text-right">Jumlah</th>
                        <th class="text-center">SPK</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donaturs as $key => $item)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td class="font-weight-bold text-primary">{{ $item->user->name ?? '-' }}</td>
                        <td>
                            <div class="font-weight-bold text-dark">{{ $item->nama_donatur }}</div>
                        </td>
                        <td>
                            <div class="small">
                                {{-- Link otomatis ke WhatsApp --}}
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $item->nomor_hp) }}"
                                target="_blank"
                                class="text-success font-weight-bold"
                                style="text-decoration: none;">
                                    <i class="fab fa-whatsapp mr-1"></i>{{ $item->nomor_hp }}
                                </a>
                            </div>
                            <div class="small text-muted text-truncate" style="max-width: 150px;" title="{{ $item->alamat }}">
                                {{ $item->alamat }}
                            </div>
                        </td>
                        <td class="text-center">{{ date('d/m/Y', strtotime($item->tanggal_donasi)) }}</td>
                        <td class="text-right font-weight-bold text-success">
                            Rp {{ number_format($item->jumlah_donasi, 0, ',', '.') }}
                        </td>
                        <td class="text-center">
                            @if($item->foto_spk)
                                <a href="{{ asset('storage/' . $item->foto_spk) }}" target="_blank" class="btn btn-outline-info btn-sm">
                                    <i class="fas fa-image"></i>
                                </a>
                            @else
                                <span class="text-muted small">No File</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center">
                                <a href="{{ route('marketing.donatur.edit', $item->id) }}" class="btn btn-info btn-sm mr-1 shadow-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('marketing.donatur.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus data donatur ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm shadow-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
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

{{-- Script disamakan dengan gaya Majelis --}}
@push('scripts')
<script>
    $(document).ready(function() {
        $('#dataTableDonatur').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Indonesian.json",
                "emptyTable": "Belum ada data donatur yang terdaftar.",
                "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
                "zeroRecords": "Data donatur tidak ditemukan"
            },
            "order": [[ 0, "asc" ]]
        });
    });
</script>
@endpush
@endsection
