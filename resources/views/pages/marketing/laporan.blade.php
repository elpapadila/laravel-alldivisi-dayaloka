@extends('layouts.master')
@section('title', 'Dashboard Marketing')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-end mb-4">
        <span class="badge badge-primary shadow-sm px-3 py-2">
            <i class="fas fa-calendar-alt mr-1"></i> {{ date('F Y') }}
        </span>
    </div>

    <div class="row">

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
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Celengan Terambil</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($realisasiCelengan) }} / {{ number_format($targetCelengan) }}
                            </div>
                            <div class="progress progress-sm mr-2 mt-2">
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $persenCelengan }}%"></div>
                            </div>
                            <small class="text-muted">{{ number_format($persenCelengan, 1) }}% Tercapai</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-piggy-bank fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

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
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if(auth()->user()->role == 'sdm' || auth()->user()->role == 'admin' || auth()->user()->role == 'finance' || auth()->user()->role == 'superAdmin')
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
                    <tr>
                        <td class="font-weight-bold text-primary">{{ $p['nama'] }}</td>
                        <td class="text-center">{{ $p['realisasi_sosialisasi'] }} / {{ $p['target_sosialisasi'] }}</td>
                        <td class="text-center">
                            <div class="font-weight-bold text-dark">{{ $p['realisasi_celengan'] }} Celengan / {{ $p['target_celengan'] }} Celengan</div>
                            <div class="text-success small">Rp {{ number_format($p['realisasi_nominal'], 0, ',', '.') }} / Rp {{ number_format($p['target_nominal'], 0, ',', '.') }}</div>
                        </td>
                        <td>
                            @php
                                $persenIndividu = $p['target_sosialisasi'] > 0 ? ($p['realisasi_sosialisasi'] / $p['target_sosialisasi']) * 100 : 0;
                            @endphp
                            <div class="progress progress-sm mb-1">
                                <div class="progress-bar {{ $persenIndividu >= 100 ? 'bg-success' : 'bg-info' }}"
                                    style="width: {{ $persenIndividu }}%"></div>
                            </div>
                            <small class="font-weight-bold text-dark">{{ number_format($persenIndividu, 1) }}% Tercapai</small>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
        </div>
    </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary font-italic">
                @if($persenNominal < 50)
                    "Semangat! Fokus pada pengambilan celengan minggu ini agar target tercapai."
                @else
                    "Luar biasa! Pertahankan ritme kerja untuk melampaui target bulan ini."
                @endif
            </h6>
        </div>
    </div>
</div>
@endsection
