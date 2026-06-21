@extends('layouts.admin')

@section('title', 'Edit Pelanggan')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-warning text-white">
        <h4 class="fw-bold mb-0">
            <i class="bi bi-pencil-square me-2"></i> Edit Data Pelanggan
        </h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.pelanggan.update', $pelanggan->id_pelanggan) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nama" class="form-label fw-semibold">Nama Lengkap *</label>
                    <input type="text" class="form-control @error('nama') is-invalid @enderror"
                           id="nama" name="nama" value="{{ old('nama', $pelanggan->nama) }}" placeholder="Masukkan nama lengkap" required>
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label fw-semibold">Email *</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                           id="email" name="email" value="{{ old('email', $pelanggan->email) }}" placeholder="Masukkan email" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                           id="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah">
                    <small class="text-muted">Minimal 6 karakter</small>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="no_telepon" class="form-label fw-semibold">No. Telepon *</label>
                    <input type="text" class="form-control @error('no_telepon') is-invalid @enderror"
                           id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $pelanggan->no_telepon) }}" placeholder="Masukkan nomor telepon" required>
                    @error('no_telepon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label fw-semibold">Alamat *</label>
                <textarea class="form-control @error('alamat') is-invalid @enderror"
                          id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap" required>{{ old('alamat', $pelanggan->alamat) }}</textarea>
                @error('alamat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="no_sim" class="form-label fw-semibold">No. SIM *</label>
                    <input type="text" class="form-control @error('no_sim') is-invalid @enderror"
                           id="no_sim" name="no_sim" value="{{ old('no_sim', $pelanggan->no_sim) }}" placeholder="Masukkan nomor SIM" required>
                    @error('no_sim')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="no_ktp" class="form-label fw-semibold">No. KTP *</label>
                    <input type="text" class="form-control @error('no_ktp') is-invalid @enderror"
                           id="no_ktp" name="no_ktp" value="{{ old('no_ktp', $pelanggan->no_ktp) }}" placeholder="Masukkan nomor KTP" required>
                    @error('no_ktp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle me-1"></i> Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection