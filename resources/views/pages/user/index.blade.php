@extends('layouts.master')
@section('title', 'Manajemen User')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center bg-white border-bottom-primary">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Akun Marketing & Staff</h6>
        <button class="btn btn-primary btn-sm shadow-sm" data-toggle="modal" data-target="#modalTambahUser">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah User Baru
        </button>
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
                <thead class="bg-light">
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th> <th>Dibuat Pada</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                    <tr>
                        <td class="font-weight-bold text-dark">{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>
                            @if($u->role == 'admin')
                                <span class="badge badge-danger">Admin</span>
                            @elseif($u->role == 'finance')
                                <span class="badge badge-success">Finance</span>
                            @elseif($u->role == 'sdm')
                                <span class="badge badge-success">SDM</span>
                            @elseif($u->role == 'os')
                                <span class="badge badge-warning">OS</span>
                            @elseif($u->role == 'superAdmin')
                                <span class="badge badge-info">Super Admin</span>
                            @elseif($u->role == 'surveyor')
                                <span class="badge badge-info">Surveyor</span>
                            @else
                                <span class="badge badge-primary">Marketing</span>
                            @endif
                        </td>
                        <td>{{ $u->created_at->format('d/m/Y') }}</td>
                        <td class="text-center">
                            <button class="btn btn-info btn-sm shadow-sm" data-toggle="modal" data-target="#modalEditUser{{ $u->id }}">
                                <i class="fas fa-edit"></i>
                            </button>

                            <form action="{{ route('user.destroy', $u->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm shadow-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <div class="modal fade" id="modalEditUser{{ $u->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content text-left">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Akun: {{ $u->name }}</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form action="{{ route('user.update', $u->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label>Nama Lengkap</label>
                                            <input type="text" name="name" class="form-control" value="{{ $u->name }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Email</label>
                                            <input type="email" name="email" class="form-control" value="{{ $u->email }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Role</label>
                                            <select name="role" class="form-control" required>
                                                <option value="marketing" {{ $u->role == 'marketing' ? 'selected' : '' }}>Marketing</option>
                                                <option value="finance" {{ $u->role == 'finance' ? 'selected' : '' }}>Finance</option>
                                                <option value="admin" {{ $u->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                                <option value="sdm" {{ $u->role == 'sdm' ? 'selected' : '' }}>SDM</option>
                                                <option value="os" {{ $u->role == 'os' ? 'selected' : '' }}>OS</option>
                                                <option value="surveyor" {{ $u->role == 'surveyor' ? 'selected' : '' }}>Surveyor</option>
                                                <option value="superAdmin" {{ $u->role == 'superAdmin' ? 'selected' : '' }}>Super Admin</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Password Baru (Kosongkan jika tidak ganti)</label>
                                            <input type="password" name="password" class="form-control" placeholder="Isi hanya jika ingin ganti password">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-info">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahUser" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Akun Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('user.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" placeholder="Masukkan nama pengguna" required>
                    </div>
                    <div class="form-group">
                        <label>Email (Username)</label>
                        <input type="email" name="email" class="form-control" placeholder="user@gmail.com" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>
                    <div class="form-group">
                        <label>Role / Divisi</label>
                        <select name="role" class="form-control" required>
                            <option value="marketing">Marketing</option>
                            <option value="finance">Finance</option>
                            <option value="admin">Admin</option>
                            <option value="sdm">SDM</option>
                            <option value="os">OS</option>
                            <option value="superAdmin">Super Admin</option>
                            <option value="surveyor">Surveyor</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable();
    });
</script>
@endpush
@endsection
