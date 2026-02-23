@extends('layouts.master')
@section('title', 'Laporan Keuangan SPP')

@section('content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('finance.spp.laporan.index') }}" method="GET" class="row align-items-end">
                <div class="col-md-3">
                    <label class="font-weight-bold">Unit Bimba</label>
                    <select name="unit" class="form-control custom-select shadow-sm">
                        <option value="">-- Semua Unit --</option>
                        @foreach(['De Paris', 'Inkopad 2', 'Kalisuren', 'Amarta', 'Villa Citayam', 'Puri Bukit Depok'] as $u)
                            <option value="{{ $u }}" {{ $unit == $u ? 'selected' : '' }}>{{ $u }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="font-weight-bold">Bulan</label>
                    <select name="bulan_angka" class="form-control custom-select shadow-sm">
                        @php
                            $namaBulan = ['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'];
                        @endphp
                        @foreach($namaBulan as $key => $val)
                            <option value="{{ $key }}" {{ request('bulan_angka', date('m')) == $key ? 'selected' : '' }}>{{ $val }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="font-weight-bold">Tahun</label>
                    <input type="number" name="tahun" class="form-control shadow-sm" value="{{ $tahun }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary shadow-sm px-3"><i class="fas fa-search mr-1"></i> Tampilkan</button>
                    @if($unit)
                        <a href="{{ route('finance.spp.laporan.download', ['unit' => $unit, 'bulan_angka' => request('bulan_angka', date('m')), 'tahun' => $tahun]) }}"
                        class="btn btn-danger shadow-sm ml-2 px-3"
                        target="_blank"> <i class="fas fa-file-pdf mr-1"></i> PDF {{ $unit }}
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body px-lg-5 py-4"> <div class="text-center mb-4">
                <h4 class="font-weight-bold text-dark mb-1">LAPORAN PEMBAYARAN SPP BIMBA</h4>
                <p class="text-uppercase mb-0 text-muted" style="letter-spacing: 1px; font-size: 0.9rem;">
                    UNIT: {{ $unit ?? 'SEMUA UNIT' }} | PERIODE: {{ $bulanTeks }} {{ $tahun }}
                </p>
            </div>

            <hr class="mb-5">

            <div class="card mb-4 border-left-success shadow-sm">
                <div class="card-header bg-success text-white py-2">
                    <h6 class="mb-0 font-weight-bold"><i class="fas fa-check-circle mr-2"></i>Bayar SPP {{ $bulanTeks }} (Uang Masuk)</h6>
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0 table-hover">
                        <thead class="bg-light">
                            <tr class="small text-uppercase font-weight-bold text-muted">
                                <th class="pl-4">Kelompok Kelas</th>
                                <th class="text-right">Rincian Perhitungan</th>
                                <th class="text-right pr-4">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bayarBulanIni->groupBy('siswa.kategori.nama_kelas') as $kelas => $items)
                            <tr>
                                <td class="pl-4 font-weight-bold text-dark">{{ count($items) }} Siswa Kelas {{ $kelas }}</td>
                                <td class="text-right text-muted small">{{ count($items) }} x Rp {{ number_format($items[0]->nominal_bayar, 0, ',', '.') }}</td>
                                <td class="text-right font-weight-bold pr-4 text-success">Rp {{ number_format($items->sum('nominal_bayar'), 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center py-4 text-muted italic">Tidak ada transaksi untuk periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card mb-4 border-left-info shadow-sm">
                <div class="card-header bg-info text-white py-2">
                    <h6 class="mb-0 font-weight-bold"><i class="fas fa-history mr-2"></i>Bayar Piutang (Tagihan Bulan Sebelumnya)</h6>
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0 table-hover table-sm">
                        <thead class="bg-light border-bottom">
                            <tr class="small text-uppercase font-weight-bold text-muted">
                                <th class="pl-4">Nama Siswa</th>
                                <th class="text-center">Untuk Periode</th>
                                <th class="text-right pr-4">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bayarPiutang as $p)
                            <tr>
                                <td class="pl-4 font-weight-bold text-dark">{{ $p->siswa->nama_anak }} ({{ $p->siswa->kategori->nama_kelas }})</td>
                                <td class="text-center text-muted small">{{ $p->bulan_bayar }} {{ $p->tahun_bayar }}</td>
                                <td class="text-right font-weight-bold pr-4 text-info">Rp {{ number_format($p->nominal_bayar, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center py-3 text-muted">Tidak ada pembayaran piutang.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card mb-4 border-left-danger shadow-sm">
                <div class="card-header bg-danger text-white py-2">
                    <h6 class="mb-0 font-weight-bold"><i class="fas fa-exclamation-triangle mr-2"></i>Belum Bayar SPP {{ $bulanTeks }}</h6>
                </div>
                <div class="card-body bg-light">
                    <div class="row px-2">
                        @forelse($belumBayar as $b)
                            <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-2">
                                <div class="bg-white p-2 border rounded shadow-sm text-center">
                                    <span class="small text-danger font-weight-bold text-truncate d-block">
                                        • {{ $b->nama_anak }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center text-success font-weight-bold py-2">
                                <i class="fas fa-star mr-1"></i> Luar Biasa! Semua siswa sudah bayar.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="alert alert-dark shadow-sm d-flex justify-content-between align-items-center py-3 px-4 mt-5">
                <span class="h6 mb-0 font-weight-bold text-uppercase" style="letter-spacing: 1px;">Total Pemasukan Bulan Ini:</span>
                <span class="h3 mb-0 font-weight-bold">
                    Rp {{ number_format($bayarBulanIni->sum('nominal_bayar') + $bayarPiutang->sum('nominal_bayar'), 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>
</div>
@endsection
