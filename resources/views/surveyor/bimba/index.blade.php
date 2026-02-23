@extends('layouts.master')

@section('content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Survey Lokasi Bimba</h6>
            <a href="{{ route('surveyor.bimba.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Survey
            </a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Alamat</th>
                            <th>Pemilik</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($surveys as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $item->created_at->format('d/m/Y') }}</td>
                            <td>{{ Str::limit($item->alamat_lengkap, 50) }}</td>
                            <td>{{ $item->nama_pemilik }}</td>
                            <td>
                                <span class="badge {{ $item->bangunan == 'milik' ? 'badge-success' : 'badge-info' }}">
                                    {{ ucfirst($item->bangunan) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('surveyor.bimba.edit', $item->id) }}" class="btn btn-warning btn-sm" title="Edit Data">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('surveyor.bimba.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus Data">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#detailModal{{ $item->id }}" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @if($item->google_maps)
                                <a href="{{ $item->google_maps }}" target="_blank" class="btn btn-secondary btn-sm" title="Buka Maps">
                                    <i class="fas fa-map-marker-alt"></i>
                                </a>
                                @endif
                            </td>
                        </tr>
                        <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">Detail Survey: {{ $item->nama_pemilik }}</h5>
                                        <button class="close text-white" type="button" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">×</span>
                                        </button>
                                    </div>
                                    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                                        <div class="row">
                                            <div class="col-12"><h6 class="font-weight-bold text-info border-bottom">I. Identitas Lokasi</h6></div>
                                            <div class="col-md-6"><p><strong>Alamat:</strong> {{ $item->alamat_lengkap }}</p></div>
                                            <div class="col-md-6"><p><strong>Bangunan:</strong> {{ ucfirst($item->bangunan) }}</p></div>
                                            <div class="col-md-6"><p><strong>Pemilik:</strong> {{ $item->nama_pemilik }} ({{ $item->hp_pemilik }})</p></div>

                                            <div class="col-12 mt-3"><h6 class="font-weight-bold text-info border-bottom">II. Kependudukan</h6></div>
                                            <div class="col-md-4"><p><strong>KK Sekitar:</strong> {{ $item->jumlah_kk_sekitar }}</p></div>
                                            <div class="col-md-4"><p><strong>Anak 3-15 Thn:</strong> {{ $item->anak_usia_315 }}</p></div>
                                            <div class="col-md-4"><p><strong>Ekonomi:</strong> {{ ucfirst($item->tingkat_ekonomi) }}</p></div>

                                            <div class="col-12 mt-3"><h6 class="font-weight-bold text-info border-bottom">III. Fasilitas & Akses</h6></div>
                                            <div class="col-md-4"><p><strong>Masuk Mobil:</strong> {{ ucfirst($item->bisa_mobil) }}</p></div>
                                            <div class="col-md-4"><p><strong>Parkir:</strong> {{ ucfirst($item->area_parkir) }}</p></div>
                                            <div class="col-md-4"><p><strong>Banjir:</strong> {{ ucfirst($item->rawan_banjir) }}</p></div>
                                            <div class="col-md-4"><p><strong>Listrik:</strong> {{ $item->listrik }}</p></div>
                                            <div class="col-md-4"><p><strong>Air:</strong> {{ $item->air }}</p></div>

                                            <div class="col-12 mt-3"><h6 class="font-weight-bold text-info border-bottom">IV. Catatan Surveyor</h6></div>
                                            <div class="col-md-6 text-success"><p><strong>Kelebihan:</strong> {{ $item->kelebihan_lokasi }}</p></div>
                                            <div class="col-md-6 text-danger"><p><strong>Kekurangan:</strong> {{ $item->kekurangan_lokasi }}</p></div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Tutup</button>
                                        @if($item->google_maps)
                                        <a href="{{ $item->google_maps }}" target="_blank" class="btn btn-primary">Buka di Maps</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json" // Opsional: Agar bahasa Indonesia
            }
        });
    });
</script>
@endpush
