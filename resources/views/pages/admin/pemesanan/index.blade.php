@extends('layouts.master')
{{-- Judul dinamis sesuai tipe unit --}}
@section('title', 'Daftar Pesanan ' . ($tipe == 'baru' ? 'Unit Baru' : 'Unit Reguler'))

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center bg-white {{ $tipe == 'baru' ? 'border-bottom-success' : 'border-bottom-primary' }}">
        <h6 class="m-0 font-weight-bold {{ $tipe == 'baru' ? 'text-success' : 'text-primary' }}">
            Daftar Pesanan {{ $tipe == 'baru' ? 'Unit Baru (Sistem Paket)' : 'Unit Reguler' }}
        </h6>
        @if(auth()->user()->role != 'sdm')
        {{-- Tombol tambah membawa parameter tipe agar form create tahu harus buka yang mana --}}
        <a href="{{ route('admin.pemesanan.create', ['tipe' => $tipe]) }}" class="btn {{ $tipe == 'baru' ? 'btn-success' : 'btn-primary' }} btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Pesanan {{ ucfirst($tipe) }}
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
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="bg-light text-dark font-weight-bold text-center">
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Unit</th>
                        @if($tipe == 'baru') <th>Paket</th> @endif
                        <th>Daftar Barang (Qty)</th>
                        <th>Foto Bukti</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pesanans as $p)
                    <tr>
                        <td class="text-center">{{ \Carbon\Carbon::parse($p->tanggal_pesan)->format('d/m/Y') }}</td>
                        <td class="font-weight-bold text-dark text-center">{{ $p->nama_unit }}</td>

                        {{-- Kolom Paket hanya muncul di menu Unit Baru --}}
                        @if($tipe == 'baru')
                        <td class="text-center"><span class="badge badge-info">{{ $p->paket ?? '-' }}</span></td>
                        @endif

                        <td>
                            <ul class="pl-3 mb-0 small">
                                @foreach($p->details as $d)
                                    <li>{{ $d->nama_barang }} <span class="badge badge-light border ml-1">{{ $d->qty }}</span></li>
                                @endforeach
                            </ul>
                        </td>

                        {{-- Kolom Foto --}}
                        <td class="text-center">
                            @if($p->foto)
                                <a href="{{ asset('storage/' . $p->foto) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $p->foto) }}" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                                </a>
                            @else
                                <small class="text-muted">No Photo</small>
                            @endif
                        </td>

                        <td class="small">
                            <div class="mb-1">
                                <i class="fas fa-truck-loading fa-fw text-muted"></i>
                                Ambil: {!! $p->tgl_pengambilan ? \Carbon\Carbon::parse($p->tgl_pengambilan)->format('d/m/y') : '<span class="text-danger font-italic">Belum</span>' !!}
                            </div>
                            <div>
                                <i class="fas fa-money-bill-wave fa-fw text-muted"></i>
                                Bayar: {!! $p->tgl_pembayaran ? \Carbon\Carbon::parse($p->tgl_pembayaran)->format('d/m/y') : '<span class="text-danger font-italic">Belum</span>' !!}
                            </div>
                        </td>

                        <td class="text-center">
                            @if($p->status == 'Belum')
                                <span class="badge badge-danger shadow-sm px-3 py-2">Belum Selesai</span>
                            @elseif($p->status == 'Proses')
                                <span class="badge badge-warning shadow-sm px-3 py-2 text-dark">Proses</span>
                            @else
                                <span class="badge badge-success shadow-sm px-3 py-2">Selesai</span>
                            @endif
                        </td>

                        <td class="text-center">
                            <div class="btn-group">
                                @if(auth()->user()->role != 'sdm')
                                <a href="{{ route('admin.pemesanan.edit', $p->id) }}" class="btn btn-info btn-sm shadow-sm" title="Update">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.pemesanan.destroy', $p->id) }}" method="POST" class="d-inline ml-1">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Hapus pesanan ini?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @else
                                <span class="badge badge-secondary">View Only</span>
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
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Indonesian.json"
            },
            "order": [[0, "desc"]]
        });
    });
</script>
@endpush
