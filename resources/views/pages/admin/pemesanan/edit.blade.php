@extends('layouts.master')
@section('title', 'Update Pesanan ' . ucfirst($pesanan->tipe_unit))

@section('content')
<div class="container-fluid">
    <form action="{{ route('admin.pemesanan.update', $pesanan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow mb-4 border-left-info">
                    <div class="card-header py-3 bg-info text-white d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold">Revisi Pesanan: {{ $pesanan->nama_unit }}</h6>
                        <span class="badge badge-light text-info">{{ \Carbon\Carbon::parse($pesanan->tanggal_pesan)->format('d M Y') }}</span>
                    </div>
                    <div class="card-body text-dark">

                        <div class="row mb-4">
                            <div class="col-md-3">
                                <label class="font-weight-bold text-primary">Status</label>
                                <select name="status" class="form-control border-info">
                                    <option value="Belum" {{ $pesanan->status == 'Belum' ? 'selected' : '' }}>Belum Selesai</option>
                                    <option value="Proses" {{ $pesanan->status == 'Proses' ? 'selected' : '' }}>Proses</option>
                                    <option value="Selesai" {{ $pesanan->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </div>

                            {{-- TAMBAHAN: Pilihan Paket untuk Unit Baru agar bisa direvisi --}}
                            @if($pesanan->tipe_unit == 'baru')
                            <div class="col-md-3">
                                <label class="font-weight-bold text-success">Revisi Paket</label>
                                <select name="paket" class="form-control border-success font-weight-bold">
                                    <option value="Premium" {{ $pesanan->paket == 'Premium' ? 'selected' : '' }}>Paket Premium</option>
                                    <option value="VVIP" {{ $pesanan->paket == 'VVIP' ? 'selected' : '' }}>Paket VIP</option>
                                </select>
                                <small class="text-muted">*Barang akan update otomatis</small>
                            </div>
                            @endif

                            <div class="col-md-3">
                                <label class="font-weight-bold">Tgl. Ambil/Bayar</label>
                                <input type="date" name="tgl_pengambilan" class="form-control mb-1" value="{{ $pesanan->tgl_pengambilan }}" title="Tgl Ambil">
                                <input type="date" name="tgl_pembayaran" class="form-control" value="{{ $pesanan->tgl_pembayaran }}" title="Tgl Bayar">
                            </div>

                            <div class="col-md-3">
                                <label class="font-weight-bold">Foto Bukti</label>
                                <input type="file" name="foto" class="form-control-file">
                                @if($pesanan->foto)
                                    <small class="text-success">*Ada foto. Upload untuk ganti.</small>
                                @endif
                            </div>
                        </div>

                        <hr>

                        @if($pesanan->tipe_unit == 'lama')
                            {{-- Bagian Unit Lama tetap bisa edit barang manual --}}
                            <h6 class="font-weight-bold text-dark mb-3"><i class="fas fa-edit mr-2"></i>Edit Daftar Barang</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered" id="tableBarang">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Nama Barang</th>
                                            <th width="120">Qty</th>
                                            <th width="50"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($pesanan->details as $d)
                                        <tr>
                                            <td><input type="text" name="barang[]" class="form-control" value="{{ $d->nama_barang }}" required></td>
                                            <td><input type="number" name="qty[]" class="form-control" value="{{ $d->qty }}" min="1" required></td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <button type="button" class="btn btn-outline-success btn-sm mt-2" id="addRow">
                                <i class="fas fa-plus mr-1"></i> Tambah Barang
                            </button>
                        @else
                            {{-- Bagian Unit Baru: Tampilkan list barang paket saat ini --}}
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle mr-2"></i>
                                Menampilkan detail barang untuk <strong>Paket {{ $pesanan->paket }}</strong> saat ini. Jika Anda mengubah pilihan paket di atas, daftar ini akan diperbarui setelah disimpan.
                            </div>
                            <table class="table table-sm table-striped border">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Nama Barang (Sesuai Paket)</th>
                                        <th class="text-center">Qty</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pesanan->details as $d)
                                    <tr>
                                        <td>{{ $d->nama_barang }}</td>
                                        <td class="text-center">{{ $d->qty }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif

                        <div class="mt-5 pt-3 border-top">
                            <button type="submit" class="btn btn-info btn-block shadow font-weight-bold text-white">
                                <i class="fas fa-save mr-2"></i> Simpan Semua Perubahan
                            </button>
                            <a href="{{ route('admin.pemesanan.index', ['tipe' => $pesanan->tipe_unit]) }}" class="btn btn-outline-secondary btn-block mt-2 btn-sm">Batal</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
