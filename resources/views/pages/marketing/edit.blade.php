@extends('layouts.master')
@section('title', 'Edit Data Majelis')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow mb-4 border-left-primary">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-edit mr-2"></i>Edit Data: <span class="text-dark">{{ $majelis->nama_majelis }}</span>
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('marketing.update', $majelis->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 border-right">
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark">Petugas Marketing (PJ Majelis)</label>
                                    <select name="user_id" class="form-control select2" required>
                                        <option value="">-- Pilih Marketing --</option>
                                        @foreach($marketings as $m)
                                            <option value="{{ $m->id }}" {{ $majelis->user_id == $m->id ? 'selected' : '' }}>{{ $m->name }} ({{ $m->role }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark"><i class="fas fa-mosque mr-1"></i> Nama Majelis</label>
                                    <input type="text" name="nama_majelis" class="form-control" value="{{ $majelis->nama_majelis }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark"><i class="fas fa-user-tie mr-1"></i> Ketua Majelis</label>
                                    <input type="text" name="ketua_majelis" class="form-control" value="{{ $majelis->ketua_majelis }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark"><i class="fas fa-map-marker-alt mr-1"></i> Alamat Lengkap</label>
                                    <textarea name="alamat" class="form-control" rows="4" required>{{ $majelis->alamat }}</textarea>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark"><i class="fas fa-calendar-alt mr-1"></i> Rencana Sosialisasi</label>
                                    <input type="datetime-local" name="jadwal_sosialisasi" class="form-control"
                                           value="{{ date('Y-m-d\TH:i', strtotime($majelis->jadwal_sosialisasi)) }}" required>
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold text-dark"><i class="fas fa-info-circle mr-1"></i> Status Progres</label>
                                    <select name="status" id="statusSelect" class="form-control custom-select" required>
                                        <option value="Belum" {{ $majelis->status == 'Belum' ? 'selected' : '' }}>Belum</option>
                                        <option value="Goals" {{ $majelis->status == 'Goals' ? 'selected' : '' }}>Goals</option>
                                        <option value="Donasi" {{ $majelis->status == 'Donasi' ? 'selected' : '' }}>Donasi</option>
                                        <option value="Menolak" {{ $majelis->status == 'Menolak' ? 'selected' : '' }}>Menolak</option>
                                    </select>
                                </div>

                                <div class="form-group" id="inputGoalsWrapper" style="display: none;">
                                    <label class="font-weight-bold text-success"><i class="fas fa-box-open mr-1"></i> Jumlah Goals (Celengan)</label>
                                    <input type="number" name="jumlah_goals" class="form-control shadow-sm" value="{{ $majelis->jumlah_goals }}" placeholder="Masukkan jumlah celengan">
                                </div>

                                <div class="form-group" id="inputDonasiWrapper" style="display: none;">
                                    <label class="font-weight-bold text-primary"><i class="fas fa-hand-holding-usd mr-1"></i> Jumlah Donasi (Rp)</label>
                                    <input type="number" name="jumlah_donasi" class="form-control shadow-sm" value="{{ $majelis->jumlah_donasi }}" placeholder="Contoh: 500000">
                                </div>

                                <div class="form-group mt-3">
                                    <label class="font-weight-bold text-dark"><i class="fas fa-image mr-1"></i> Update Foto SPK / Dokumentasi</label>
                                    @if($majelis->foto)
                                        <div class="mb-2">
                                            <img src="{{ asset('storage/' . $majelis->foto) }}" class="img-thumbnail" style="height: 100px;">
                                            <small class="text-muted d-block">Foto saat ini</small>
                                        </div>
                                    @endif
                                    <input type="file" name="foto" class="form-control-file border p-1 rounded">
                                    <small class="text-muted">Pilih file baru jika ingin mengganti foto.</small>
                                </div>

                                <div class="alert alert-light border small mt-4">
                                    <i class="fas fa-history mr-1"></i>
                                    Terakhir diperbarui: <span class="text-muted">{{ $majelis->updated_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('marketing.index') }}" class="btn btn-secondary mr-2 shadow-sm">
                                <i class="fas fa-times mr-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm">
                                <i class="fas fa-save mr-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const statusSelect = document.getElementById('statusSelect');
    const inputGoalsWrapper = document.getElementById('inputGoalsWrapper');
    const inputDonasiWrapper = document.getElementById('inputDonasiWrapper');

    function toggleInputs() {
        // Sembunyikan semua dulu
        inputGoalsWrapper.style.display = 'none';
        inputDonasiWrapper.style.display = 'none';

        if (statusSelect.value === 'Goals') {
            inputGoalsWrapper.style.display = 'block';
        } else if (statusSelect.value === 'Donasi') {
            inputDonasiWrapper.style.display = 'block';
        }
    }

    statusSelect.addEventListener('change', toggleInputs);
    // Jalankan saat load agar data lama langsung muncul
    toggleInputs();
</script>
@endsection
