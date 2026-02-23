@extends('layouts.master')
@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Survey TK/PAUD</h6>
        <a href="{{ route('surveyor.tk.create') }}" class="btn btn-primary btn-sm">Tambah Survey</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Sekolah</th>
                        <th>Kepala Sekolah</th>
                        <th>Nomor Telpon</th>
                        <th>Murid</th>
                        <th>Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($surveys as $key => $item)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $item->nama_sekolah }}</td>
                        <td>{{ $item->kepala_sekolah }}</td>
                        <td>{{ $item->nomor_telpon }}</td>
                        <td>{{ $item->jumlah_murid }}</td>
                        <td>
                            @if($item->foto && count($item->foto) > 0)
                                <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#fotoModal{{ $item->id }}">
                                    <i class="fas fa-images"></i> {{ count($item->foto) }} Foto
                                </button>
                            @else
                                <small class="text-muted">No Photo</small>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('surveyor.tk.edit', $item->id) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('surveyor.tk.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>

                    <div class="modal fade" id="fotoModal{{ $item->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Dokumentasi: {{ $item->nama_sekolah }}</h5>
                                    <button class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        @foreach($item->foto as $img)
                                        <div class="col-md-4 mb-3">
                                            <img src="{{ asset('uploads/tk_paud/'.$img) }}" class="img-fluid rounded shadow-sm">
                                        </div>
                                        @endforeach
                                    </div>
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
@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json"
            },
            "responsive": true,
            "order": [[0, "asc"]] // Urutkan berdasarkan kolom No
        });
    });
</script>
@endpush
