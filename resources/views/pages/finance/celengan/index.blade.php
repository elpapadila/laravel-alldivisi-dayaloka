@extends('layouts.master')
@section('title', 'Keuangan Celengan')

@section('content')

<style>
    #dataTable {
        font-size: 16px !important; /* Sama dengan menu Marketing */
    }
    #dataTable th {
        white-space: nowrap; /* Header tidak tertekuk */
        background-color: #f8f9fc;
    }
</style>

<div class="row">
    <x-card
        color="success"
        title="UANG MASUK (BULAN INI)"
        value="Rp {{ number_format($card['uang_bulan_ini'], 0, ',', '.') }}"
        icon="fa-wallet"
    />
    <x-card
        color="primary"
        title="TERAMBIL (BULAN INI)"
        value="{{ $card['terambil_bulan_ini'] }} Box"
        icon="fa-box-open"
    />
    <x-card
        color="info"
        title="TOTAL TERSEBAR (SAAT INI)"
        value="{{ $card['total_sebar'] }} Box"
        icon="fa-boxes"
    />
</div>

<div class="card shadow mb-4 border-left-warning">
    <div class="card-header py-3 d-flex justify-content-between align-items-center bg-white">
        <h6 class="m-0 font-weight-bold text-warning">
            <i class="fas fa-clipboard-list mr-2"></i>Laporan Penukaran Hari Ini ({{ date('d/m/Y') }})
        </h6>
        <a href="{{ $urlWA }}" target="_blank" class="btn btn-success btn-sm shadow-sm">
            <i class="fab fa-whatsapp mr-1"></i> Kirim ke WhatsApp
        </a>
    </div>
    <div class="card-body bg-light">
        <div class="text-dark">
            @forelse($laporanHarian as $key => $lh)
                <p class="mb-1">{{ $key + 1 }}. {{ $lh->majelis->nama_majelis }} <strong>{{ $lh->terambil }}/{{ $lh->jumlah_celengan }}</strong> | Nominal: <strong>Rp {{ number_format($lh->nominal, 0, ',', '.') }}</strong></p>
            @empty
                <p class="text-muted small italic">Belum ada data penukaran masuk hari ini.</p>
            @endforelse
            <hr>
            <h6 class="font-weight-bold">Total Pemasukan Hari Ini: <span class="text-success">Rp {{ number_format($totalHarian, 0, ',', '.') }}</span></h6>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center bg-white">
        <h6 class="m-0 font-weight-bold text-primary">Riwayat Penukaran Celengan</h6>
        @if(auth()->user()->role != 'sdm')
        <a href="{{ route('finance.celengan.create') }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Catat Penukaran
        </a>
        @endif
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0" style="min-width: 1200px;">
                <thead class="text-dark">
                <tr>
                    <th>Tanggal</th>
                    <th>Nama Majelis</th>
                    <th>Alamat</th>
                    <th>Ketua</th>
                    <th class="text-center">Awal</th>
                    <th class="text-center">Terambil</th>
                    <th class="text-center">Baru</th>
                    <th class="text-center">Sisa</th>
                    <th class="text-center">Total</th>
                    <th class="text-right">Nominal</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Foto</th>
                    <th class="text-center">Nama Petugas</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($penukaran as $p)
                <tr>
                    <td class="small">{{ date('d/m/Y', strtotime($p->tanggal_tukar)) }}</td>
                    <td class="font-weight-bold text-primary">{{ $p->majelis->nama_majelis }}</td>

                    <td>
                        <div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $p->majelis->alamat }}">
                            {{ $p->majelis->alamat }}
                        </div>
                    </td>

                    <td>{{ $p->majelis->ketua_majelis }}</td>
                    <td class="text-center">{{ $p->jumlah_celengan }}</td>
                    <td class="text-center text-danger font-weight-bold">{{ $p->terambil }}</td>
                    <td class="text-center text-success font-weight-bold">{{ $p->baru }}</td>
                    <td class="text-center">{{ $p->sisa }}</td>
                    <td class="text-center font-weight-bold">{{ $p->total_sebar }}</td>
                    <td class="font-weight-bold text-dark text-right">
                        {{ number_format($p->nominal, 0, ',', '.') }}
                    </td>
                    <td class="text-center">
                        @if($p->status_kerjasama == 'Lanjut')
                            <span class="badge badge-success">Lanjut</span>
                        @else
                            <span class="badge badge-danger">Berhenti</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($p->foto)
                            <a href="{{ asset('storage/' . $p->foto) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-image"></i>
                            </a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="font-weight-bold text-primary">{{ $p->user->name ?? 'Tidak Ada Petugas' }}</td>
                    <td>
                        <div class="d-flex justify-content-center">
                            @if(auth()->user()->role != 'sdm')
                            <a href="{{ route('finance.celengan.edit', $p->id) }}" class="btn btn-warning btn-sm mr-1 shadow-sm">
                                <i class="fas fa-edit fa-xs"></i>
                            </a>

                            <form action="{{ route('finance.celengan.hapus', $p->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm shadow-sm">
                                    <i class="fas fa-trash fa-xs"></i>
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

@push('scripts')
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "scrollX": true,        // Aktifkan geser horizontal
            "autoWidth": false,     // Matikan hitung lebar otomatis agar font tidak mengecil
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Indonesian.json",
                "emptyTable": "Belum ada data penukaran celengan nih!",
                "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
                "zeroRecords": "Data yang kamu cari tidak ketemu"
            },
            "order": [[ 0, "desc" ]] // Tanggal terbaru di atas
        });
    });
</script>
@endpush
@endsection
