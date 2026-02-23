@extends('layouts.master')
@section('title', 'Input Pesanan ' . ($tipe == 'baru' ? 'Unit Baru' : 'Unit Reguler'))

@section('content')
<div class="container-fluid">
    {{-- Tambahkan enctype untuk upload foto --}}
    <form action="{{ route('admin.pemesanan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        {{-- Hidden input untuk menandai tipe unit --}}
        <input type="hidden" name="tipe_unit" value="{{ $tipe }}">

        <div class="card shadow mb-4">
            <div class="card-header py-3 {{ $tipe == 'baru' ? 'bg-success' : 'bg-primary' }} text-white">
                <h6 class="m-0 font-weight-bold">Form Pesanan {{ $tipe == 'baru' ? 'Unit Baru (Sistem Paket)' : 'Unit Reguler' }}</h6>
            </div>
            <div class="card-body text-dark">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="font-weight-bold">Nama Unit</label>
                        <input type="text" name="nama_unit" class="form-control border-left-primary" placeholder="Contoh: Waru" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="font-weight-bold">Tanggal Pesan</label>
                        <input type="date" name="tanggal_pesan" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    {{-- INPUT PAKET (Hanya muncul jika tipe == baru) --}}
                    @if($tipe == 'baru')
                    <div class="col-md-3 mb-3">
                        <label class="font-weight-bold text-success">Pilih Paket Unit Baru</label>
                        <select name="paket" class="form-control font-weight-bold border-left-success" required>
                            <option value="">-- Pilih Paket --</option>
                            <option value="Premium">Paket Premium</option>
                            <option value="VVIP">Paket VIP</option>
                        </select>
                    </div>
                    @endif

                    <div class="col-md-3 mb-3">
                        <label class="font-weight-bold">Status Awal</label>
                        <select name="status" class="form-control font-weight-bold">
                            <option value="Belum" selected>Belum Selesai</option>
                            <option value="Proses">Proses</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4 mb-3">
                        <label class="font-weight-bold text-muted small">Keterangan Pengambilan (Opsional)</label>
                        <input type="date" name="tgl_pengambilan" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="font-weight-bold text-muted small">Keterangan Pembayaran (Opsional)</label>
                        <input type="date" name="tgl_pembayaran" class="form-control">
                    </div>
                    {{-- INPUT FOTO BARU --}}
                    <div class="col-md-4 mb-3">
                        <label class="font-weight-bold small">Foto Bukti / SPK</label>
                        <input type="file" name="foto" class="form-control">
                        <small class="text-danger">*Maksimal 2MB (JPG, PNG)</small>
                    </div>
                </div>

                {{-- TAMPILAN TABEL BARANG (Hanya muncul jika tipe == lama) --}}
                @if($tipe == 'lama')
                <hr>
                <h5 class="mb-3 text-primary font-weight-bold">
                    <i class="fas fa-list-ul mr-2"></i>Daftar Barang Manual
                </h5>

                <div class="table-responsive">
                    <table class="table table-bordered" id="tableBarang">
                        <thead class="bg-light">
                            <tr>
                                <th>Pesanan (Nama Barang)</th>
                                <th width="150">Qty</th>
                                <th width="50"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="text" name="barang[]" class="form-control" placeholder="Contoh: Kaos Uk. 12" required></td>
                                <td><input type="number" name="qty[]" class="form-control" min="1" value="1" required></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <button type="button" class="btn btn-outline-success btn-sm mt-2" id="addRow">
                    <i class="fas fa-plus mr-1"></i> Tambah Baris Barang
                </button>
                @else
                {{-- Info Paket untuk Unit Baru --}}
                <div class="alert alert-info shadow-sm border-left-info">
                    <i class="fas fa-info-circle mr-2"></i>
                    Daftar barang akan otomatis terisi oleh sistem sesuai dengan <strong>Paket</strong> yang Anda pilih di atas. Anda tidak perlu menginput barang secara manual.
                </div>
                @endif

                <div class="text-right mt-5 pt-3 border-top">
                    <a href="{{ route('admin.pemesanan.index', ['tipe' => $tipe]) }}" class="btn btn-secondary mr-2">Batal</a>
                    <button type="submit" class="btn {{ $tipe == 'baru' ? 'btn-success' : 'btn-primary' }} px-5 shadow font-weight-bold">
                        <i class="fas fa-save mr-2"></i>Simpan Pesanan {{ ucfirst($tipe) }}
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Fungsi Tambah Baris (Hanya jalan jika tabel ada)
        $("#addRow").click(function() {
            var html = `<tr>
                <td><input type="text" name="barang[]" class="form-control" placeholder="Barang lainnya..." required></td>
                <td><input type="number" name="qty[]" class="form-control" min="1" value="1" required></td>
                <td class="text-center"><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button></td>
            </tr>`;
            $("#tableBarang tbody").append(html);
        });

        // Fungsi Hapus Baris
        $(document).on('click', '.remove-row', function() {
            if ($("#tableBarang tbody tr").length > 1) {
                $(this).closest('tr').remove();
            } else {
                alert("Minimal harus ada satu jenis barang dalam pesanan!");
            }
        });
    });
</script>
@endpush
