@extends('layouts.master')
@section('title', 'Dashboard Finance')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-end mb-4 mt-n2">
        <span class="badge badge-success shadow-sm px-3 py-2">
            <i class="fas fa-calendar-alt mr-1"></i> Periode: {{ date('F Y') }}
        </span>
    </div>

    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2 bg-light">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Pemasukan Celengan</div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($totalCelengan, 0, ',', '.') }}</div>
                            <small class="text-muted">Bulan ini</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-piggy-bank fa-2x text-success border p-2 rounded-circle bg-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2 bg-light">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Pemasukan Donasi</div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($totalDonasi, 0, ',', '.') }}</div>
                            <small class="text-muted">Bulan ini</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-hand-holding-heart fa-2x text-success border p-2 rounded-circle bg-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2 bg-light">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total SPP Bimba</div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($totalSpp, 0, ',', '.') }}</div>
                            <small class="text-muted">Sudah tervalidasi</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-graduation-cap fa-2x text-info border p-2 rounded-circle bg-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-7 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white border-bottom-primary">
                    <h6 class="m-0 font-weight-bold text-primary">Tren Pemasukan Celengan (12 Bulan Terakhir)</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area" style="height: 320px;">
                        <canvas id="myAreaChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-5 col-lg-5">
            <div class="card shadow mb-4 border-left-danger">
                <div class="card-header py-3 bg-white d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-danger">
                        <i class="fas fa-exclamation-triangle mr-1"></i> Pantauan Tunggakan
                    </h6>
                </div>
                <div class="card-body" style="height: 358px; overflow-y: auto;">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead class="bg-light small">
                                <tr>
                                    <th>Nama Siswa</th>
                                    <th>Unit</th>
                                    <th>Periode</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @forelse($tunggakan as $item)
                                <tr>
                                    <td class="font-weight-bold text-dark">{{ $item['nama_anak'] }}</td>
                                    <td>{{ $item['unit_bimba'] ?? 'Pusat' }}</td>
                                    <td><span class="text-danger">{{ $item['periode'] }}</span></td>
                                </tr>
                                @empty
                                <tr><td colspan="3" class="text-center text-muted">Tidak ada tunggakan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>
<script>
    Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
    Chart.defaults.global.defaultFontColor = '#858796';

    var ctx = document.getElementById("myAreaChart");
    var myLineChart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: @json($labels),
        datasets: [{
          label: "Total Masuk",
          lineTension: 0.3,
          backgroundColor: "rgba(78, 115, 223, 0.05)",
          borderColor: "rgba(78, 115, 223, 1)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(78, 115, 223, 1)",
          pointBorderColor: "rgba(78, 115, 223, 1)",
          pointHoverRadius: 3,
          pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
          pointHoverBorderColor: "rgba(78, 115, 223, 1)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: @json($dataCelengan),
        }],
      },
      options: {
        maintainAspectRatio: false,
        layout: { padding: { left: 10, right: 25, top: 25, bottom: 0 } },
        scales: {
            xAxes: [{
                gridLines: { display: false, drawBorder: false },
                ticks: {
                    maxTicksLimit: 6, // Ini akan membuat Januari, Maret, Mei, dst yang muncul
                    autoSkip: true,
                    maxRotation: 0,
                    minRotation: 0
                }
            }],
          yAxes: [{
            ticks: {
              maxTicksLimit: 5,
              padding: 10,
              callback: function(value) { return 'Rp ' + value.toLocaleString(); }
            },
            gridLines: { color: "rgb(234, 236, 244)", zeroLineColor: "rgb(234, 236, 244)", drawBorder: false, borderDash: [2], zeroLineBorderDash: [2] }
          }],
        },
        tooltips: {
          backgroundColor: "rgb(255,255,255)",
          bodyFontColor: "#858796",
          titleMarginBottom: 10,
          titleFontColor: '#6e707e',
          titleFontSize: 14,
          borderColor: '#dddfeb',
          borderWidth: 1,
          xPadding: 15,
          yPadding: 15,
          displayColors: false,
          intersect: false,
          mode: 'index',
          caretPadding: 10,
          callbacks: {
            label: function(tooltipItem, chart) {
              return 'Total: Rp ' + tooltipItem.yLabel.toLocaleString();
            }
          }
        }
      }
    });
</script>
@endpush
