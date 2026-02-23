@extends('layouts.master')
@section('title', 'Manajemen Marketing')

@section('content')

<div class="row">
    <x-card
        title="Total Database"
        value="{{ $total }}"
        color="primary"
        icon="fa-database"
        link="{{ route('marketing.index') }}" />

    <x-card
        title="Belum Sosialisasi"
        value="{{ $belum }}"
        color="warning"
        icon="fa-clipboard-list"
        link="{{ route('marketing.index', ['status' => 'Belum']) }}" />

    <x-card
        title="Goals (Mitra)"
        value="{{ $goals }} Majelis"
        color="success"
        icon="fa-handshake"
        link="{{ route('marketing.index', ['status' => 'Goals']) }}" />

    <x-card
        title="Donasi Langsung"
        value="{{ $donasi }}"
        color="info"
        icon="fa-donate"
        link="{{ route('marketing.index', ['status' => 'Donasi']) }}" />
</div>

{{-- FORM FILTER & EXCEL --}}
<div class="card shadow mb-4">
    <div class="card-body">
        {{-- Hapus align-items-end, ganti dengan align-items-center --}}
        <form action="{{ route('marketing.index') }}" method="GET" class="row align-items-center">
            <div class="col-md-3">
                <label class="font-weight-bold small text-dark">Nama Petugas</label>
                <select name="petugas_id" class="form-control form-control-sm">
                    <option value="">-- Semua Petugas --</option>
                    @foreach($marketings as $user)
                        <option value="{{ $user->id }}" {{ request('petugas_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="font-weight-bold small text-dark">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}">
            </div>
            <div class="col-md-2">
                <label class="font-weight-bold small text-dark">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}">
            </div>

            {{-- Bagian Tombol sekarang akan naik ke tengah --}}
            <div class="col-md-5 text-right mt-3"> {{-- mt-3 ditambahkan untuk menyeimbangkan posisi dengan label di atas --}}
                <button type="submit" class="btn btn-primary btn-sm px-3 shadow-sm">
                    <i class="fas fa-filter fa-sm mr-1"></i> Filter
                </button>
                <a href="{{ route('marketing.index') }}" class="btn btn-secondary btn-sm px-3 shadow-sm">
                    <i class="fas fa-undo fa-sm"></i> Reset
                </a>
                <a href="{{ route('marketing.export', request()->all()) }}" class="btn btn-success btn-sm px-3 shadow-sm ml-1">
                    <i class="fas fa-file-excel fa-sm mr-1"></i> Export Excel
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center bg-white">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-table mr-2"></i>Data Majelis
            @if(request('status'))
                <span class="badge badge-primary ml-2">Status: {{ request('status') }}</span>
            @endif
        </h6>

        @if(auth()->user()->role != 'sdm')
        <a href="{{ route('marketing.create') }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Data Majelis
        </a>
        @endif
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
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
            <thead class="bg-light text-dark">
                <tr>
                    <th>Nama Petugas</th>
                    <th>Nama Majelis</th>
                    <th>Alamat Lengkap</th>
                    <th>Jadwal Ta'lim</th>
                    <th class="text-center">Sosialisasi</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Peta</th>
                    <th class="text-center">SPK</th>
                    <th class="text-right">Goals/Donasi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($majelis as $m)
                <tr>
                    <td class="font-weight-bold text-primary">{{ $m->user->name ?? '-' }}</td>
                    <td>
                        <div class="font-weight-bold">{{ $m->nama_majelis }}</div>
                        <div class="small text-muted">Ketua: {{ $m->ketua_majelis }}</div>
                    </td>
                    <td style="min-width: 200px;">{{ $m->alamat }}</td>
                    <td class="text-info">{{ $m->jadwal_talim }}</td>
                    <td class="text-center">
                        <div class="font-weight-bold">{{ date('d/m/Y', strtotime($m->jadwal_sosialisasi)) }}</div>
                        <div class="small text-primary"><i class="fas fa-clock mr-1"></i>{{ date('H:i', strtotime($m->jadwal_sosialisasi)) }} WIB</div>
                    </td>
                    <td class="text-center">
                        @if($m->status == 'Goals')
                            <span class="badge badge-success px-2">Goals</span>
                        @elseif($m->status == 'Donasi')
                            <span class="badge badge-info px-2">Donasi</span>
                        @elseif($m->status == 'Menolak')
                            <span class="badge badge-danger px-2">Menolak</span>
                        @else
                            <span class="badge badge-warning text-dark px-2">Belum</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($m->maps)
                            <a href="{{ $m->maps }}" target="_blank" class="text-danger">
                                <i class="fas fa-map-marker-alt fa-lg"></i>
                            </a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($m->foto)
                            <a href="{{ asset('storage/' . $m->foto) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-image"></i>
                            </a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-right font-weight-bold">
                        @if($m->status == 'Goals')
                            <span class="text-success">{{ $m->jumlah_goals }} Goals</span>
                        @elseif($m->status == 'Donasi')
                            <span class="text-info">Rp {{ number_format($m->jumlah_donasi, 0, ',', '.') }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center">
                            @if(auth()->user()->role != 'sdm')
                                <a href="{{ route('marketing.edit', $m->id) }}" class="btn btn-info btn-sm mr-1">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('marketing.hapus', $m->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus data majelis ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @else
                                <span class="badge badge-light border">ReadOnly</span>
                            @endif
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
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Indonesian.json",
                "emptyTable": "Belum ada data majelis yang terdaftar.",
                "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
                "zeroRecords": "Data yang kamu cari tidak ditemukan"
            },
            "order": [[ 2, "desc" ]] // Urutkan berdasarkan jadwal sosialisasi terbaru
        });
    });
</script>
@endpush
@endsection
