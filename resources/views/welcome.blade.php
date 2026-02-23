@extends('layouts.master')
@section('title', 'Pusat Kendali')

@section('content')
<div class="container-fluid text-dark">
    {{-- Header Dashboard --}}
    <div class="d-flex justify-content-end mb-4">
        <span class="badge badge-primary shadow-sm px-3 py-2">
            <i class="fas fa-calendar-alt mr-1"></i> {{ date('F Y') }}
        </span>
    </div>

    {{-- 1. BAGIAN MARKETING (Card Statistik) --}}
    {{-- Muncul jika user adalah Marketing ATAU Bos (SDM/Admin/Finance) yang memantau --}}
    @if(auth()->user()->role == 'marketing' || in_array(auth()->user()->role, ['sdm', 'finance', 'superAdmin']))
    <div class="row">
        {{-- Target Sosialisasi --}}
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Target Sosialisasi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($realisasiSosialisasi) }} / {{ number_format($targetSosialisasi) }}
                            </div>
                            <div class="progress progress-sm mr-2 mt-2">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $persenSosialisasi }}%"></div>
                            </div>
                            <small class="text-muted">{{ number_format($persenSosialisasi, 1) }}% Tercapai</small>
                        </div>
                        <div class="col-auto"><i class="fas fa-users fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Celengan Terambil --}}
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Celengan Terambil</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($realisasiCelengan) }} / {{ number_format($targetCelengan) }}
                            </div>
                            <div class="progress progress-sm mr-2 mt-2">
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $persenCelengan }}%"></div>
                            </div>
                            <small class="text-muted">{{ number_format($persenCelengan, 1) }}% Tercapai</small>
                        </div>
                        <div class="col-auto"><i class="fas fa-piggy-bank fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pemasukan (Current) --}}
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Pemasukan (Current)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp {{ number_format($realisasiNominal, 0, ',', '.') }} / {{ number_format($targetNominal, 0, ',', '.') }}
                            </div>
                            <div class="progress progress-sm mr-2 mt-2">
                                <div class="progress-bar bg-info" role="progressbar" style="width: {{ $persenNominal }}%"></div>
                            </div>
                            <small class="text-muted">{{ number_format($persenNominal, 1) }}% Tercapai</small>
                        </div>
                        <div class="col-auto"><i class="fas fa-money-bill-wave fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

{{-- 2. BAGIAN PENUGASAN (Tugas Teks & Target) --}}
    @if(auth()->user()->role != 'sdm')
    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card shadow border-left-warning">
                <div class="card-header py-3 bg-white d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-warning"><i class="fas fa-tasks mr-2"></i>Daftar Tugas & Penugasan Anda</h6>
                    <span class="badge badge-warning text-dark font-weight-bold">{{ $myKpis->count() }} Tugas</span>
                </div>
                <div class="card-body">
                    @if($myKpis->count() > 0)
                        @foreach($myKpis as $kpi)
                            <div class="mb-4 p-3 border-left-secondary bg-light rounded shadow-sm">
                                {{-- Judul Tugas Dinamis --}}
                                <div class="d-flex justify-content-between">
                                    <h5 class="font-weight-bold text-dark">
                                        <i class="fas fa-clipboard-check text-primary mr-2"></i>Rincian Pekerjaan:
                                    </h5>
                                    <span class="badge badge-{{ $kpi->status_tugas == 'Selesai' ? 'success' : ($kpi->status_tugas == 'Revisi' ? 'warning' : 'danger') }} px-3 py-2">
                                        {{ $kpi->status_tugas }}
                                    </span>
                                </div>

                                {{-- Detail Tugas --}}
                                <p class="lead text-dark font-weight-bold mt-2 ml-4">
                                    {{ !empty($kpi->detail_tugas) && $kpi->detail_tugas != '-' ? $kpi->detail_tugas : 'Target Performa Marketing' }}
                                </p>

                                {{-- Jika Marketing, tampilkan rincian target angka di dalam kotak tugas --}}
                                @if($kpi->target_nominal > 0 || $kpi->target_sosialisasi > 0)
                                    <div class="ml-4 mt-2 small">
                                        <span class="mr-3"><i class="fas fa-bullhorn text-success mr-1"></i> Sosialisasi: <strong>{{ number_format($kpi->target_sosialisasi) }}</strong></span>
                                        <span class="mr-3"><i class="fas fa-piggy-bank text-success mr-1"></i> Celengan: <strong>{{ number_format($kpi->target_celengan) }}</strong></span>
                                        <span><i class="fas fa-money-bill-wave text-success mr-1"></i> Nominal: <strong>Rp {{ number_format($kpi->target_nominal, 0, ',', '.') }}</strong></span>
                                    </div>
                                @endif

                                <hr>
                                <div class="text-right">
                                    <span class="text-danger font-weight-bold small">
                                        <i class="fas fa-calendar-times mr-1"></i> Deadline Pengerjaan: {{ $kpi->deadline_tugas ? date('d/m/Y', strtotime($kpi->deadline_tugas)) : 'Hingga Akhir Bulan' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-smile fa-3x text-gray-300 mb-3"></i>
                            <p class="text-muted lead italic">Belum ada rincian tugas khusus untuk Anda di periode ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- 3. BAGIAN TABEL MONITORING (Hanya untuk SDM/Admin/Finance) --}}
    @if(in_array(auth()->user()->role, ['sdm', 'finance', 'superAdmin']))
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-white">
            <h6 class="m-0 font-weight-bold text-primary">Detail Progres Per Marketing ({{ date('F Y') }})</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead class="bg-light text-dark">
                        <tr>
                            <th>Marketing</th>
                            <th class="text-center">Progres Sosialisasi</th>
                            <th class="text-center">Realisasi Pemasukan</th>
                            <th>Status Capaian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($marketingProgress as $p)
                        @if($p['role'] == 'marketing') {{-- Filter hanya marketing yang masuk tabel ini --}}
                        <tr>
                            <td class="font-weight-bold text-primary">{{ $p['nama'] }}</td>
                            <td class="text-center">{{ $p['realisasi_sosialisasi'] }} / {{ $p['target_sosialisasi'] }}</td>
                            <td class="text-center">
                                <div class="font-weight-bold text-dark">{{ $p['realisasi_celengan'] ?? 0 }} Celengan / {{ $p['target_celengan'] ?? 0 }} Celengan</div>
                                <div class="text-success small">Rp {{ number_format($p['realisasi_nominal'], 0, ',', '.') }} / Rp {{ number_format($p['target_nominal'], 0, ',', '.') }}</div>
                            </td>
                            <td>
                                @php
                                    $persenIndividu = $p['target_sosialisasi'] > 0 ? ($p['realisasi_sosialisasi'] / $p['target_sosialisasi']) * 100 : 0;
                                @endphp
                                <div class="progress progress-sm mb-1">
                                    <div class="progress-bar {{ $persenIndividu >= 100 ? 'bg-success' : 'bg-info' }}" style="width: {{ $persenIndividu }}%"></div>
                                </div>
                                <small class="font-weight-bold text-dark">{{ number_format($persenIndividu, 1) }}% Tercapai</small>
                            </td>
                        </tr>
                        @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 4. FOOTER MOTIVASI --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary font-italic text-center">
                @if($persenNominal < 50)
                    "Semangat! Fokus pada pengambilan celengan minggu ini agar target tercapai."
                @else
                    "Luar biasa! Pertahankan ritme kerja untuk melampaui target bulan ini."
                @endif
            </h6>
        </div>
    </div>
    @endif


{{-- 5. RINGKASAN TUGAS DIVISI LAIN (Versi Laravel Collection) --}}
    @if(in_array(auth()->user()->role, ['sdm', 'admin', 'finance', 'superAdmin']))
    <div class="row">
        {{-- Card Total Tugas --}}
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-dark shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">Total Tugas Divisi Lain</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ \App\Models\KpiTarget::whereHas('user', function($q){ $q->where('role', '!=', 'marketing'); })->where('bulan', date('n'))->where('tahun', date('Y'))->count() }} Tugas
                            </div>
                        </div>
                        <div class="col-auto"><i class="fas fa-clipboard-list fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card Tugas Belum Selesai --}}
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Tugas Belum Selesai</div>
                            <div class="h5 mb-0 font-weight-bold text-danger">
                                {{ \App\Models\KpiTarget::whereHas('user', function($q){ $q->where('role', '!=', 'marketing'); })->where('status_tugas', '!=', 'Selesai')->where('bulan', date('n'))->where('tahun', date('Y'))->count() }} Orang
                            </div>
                        </div>
                        <div class="col-auto"><i class="fas fa-exclamation-circle fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Link Cepat ke Manajemen KPI --}}
        <div class="col-xl-4 col-md-6 mb-4">
            <a href="{{ route('sdm.target.index') }}" class="text-decoration-none">
                <div class="card bg-primary text-white shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center text-center">
                            <div class="col mr-2">
                                <div class="text-white-50 small font-weight-bold">Pantau Detail Tugas</div>
                                <div class="h6 mb-0 font-weight-bold">Buka Manajemen KPI <i class="fas fa-arrow-right ml-1"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
    @endif
</div>
@endsection
