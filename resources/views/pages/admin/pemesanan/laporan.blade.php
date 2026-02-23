@extends('layouts.master')
@section('title', 'Laporan Logistik Terpadu')

@section('content')
<div class="container-fluid">
    <h5 class="mb-4 font-weight-bold text-gray-800"><i class="fas fa-file-invoice mr-2"></i>Rekap Produksi & Riwayat Pesanan</h5>

    {{-- SECTION 1: ANTREAN PRODUKSI (Hanya yang belum selesai) --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary text-white">
            <h6 class="m-0 font-weight-bold">Antrean Barang yang Harus Disiapkan (Belum Selesai)</h6>
        </div>
        <div class="card-body">
            <div class="row">
                @forelse($rekapBarang as $rekap)
                <div class="col-xl-2 col-md-4 mb-3">
                    <div class="card border-bottom-primary shadow-sm h-100 py-2 bg-light">
                        <div class="card-body py-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">{{ $rekap->nama_barang }}</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $rekap->total_qty }} <small class="text-muted">qty</small></div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-3">
                    <p class="text-muted font-italic mb-0">Semua produksi barang sudah selesai!</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- SECTION 2: TABEL RIWAYAT PESANAN (SEMUA STATUS) --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <ul class="nav nav-tabs card-header-tabs" id="myTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active font-weight-bold" id="baru-tab" data-toggle="tab" href="#baru" role="tab">Pesanan UNIT BARU</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold" id="lama-tab" data-toggle="tab" href="#lama" role="tab">Pesanan UNIT REGULER</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="myTabContent">
                {{-- TAB UNIT BARU --}}
                <div class="tab-pane fade show active" id="baru" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm small" id="tableBaru" width="100%">
                            <thead class="bg-success text-white">
                                <tr>
                                    <th>Unit</th> <th>Paket</th> <th>Tanggal</th> <th>Daftar Barang</th> <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($laporanBaru as $p)
                                <tr>
                                    <td class="font-weight-bold text-dark">{{ $p->nama_unit }}</td>
                                    <td><span class="badge badge-info">{{ $p->paket }}</span></td>
                                    <td>{{ \Carbon\Carbon::parse($p->tanggal_pesan)->format('d/m/Y') }}</td>
                                    <td>
                                        @foreach($p->details as $d)
                                            {{ $d->nama_barang }} ({{ $d->qty }}),
                                        @endforeach
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $p->status == 'Selesai' ? 'success' : ($p->status == 'Proses' ? 'warning' : 'danger') }}">
                                            {{ $p->status }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- TAB UNIT LAMA --}}
                <div class="tab-pane fade" id="lama" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm small" id="tableLama" width="100%">
                            <thead class="bg-primary text-white">
                                <tr>
                                    <th>Unit</th> <th>Tanggal</th> <th>Daftar Barang</th> <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($laporanLama as $p)
                                <tr>
                                    <td class="font-weight-bold text-dark">{{ $p->nama_unit }}</td>
                                    <td>{{ \Carbon\Carbon::parse($p->tanggal_pesan)->format('d/m/Y') }}</td>
                                    <td>
                                        @foreach($p->details as $d)
                                            {{ $d->nama_barang }} ({{ $d->qty }}),
                                        @endforeach
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $p->status == 'Selesai' ? 'success' : ($p->status == 'Proses' ? 'warning' : 'danger') }}">
                                            {{ $p->status }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
