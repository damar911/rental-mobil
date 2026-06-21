@extends('layouts.admin')

@section('title', 'Tambah Karyawan')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="fw-bold text-primary mb-4">
            <i class="bi bi-person-plus me-2"></i> Tambah Karyawan
        </h4>

        <form action="{{ route('admin.karyawan.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama</label>
                <input type="text" name="nama" class="form-control" 
                       placeholder="Masukkan nama karyawan" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Cabang</label>
                <select name="id_cabang" class="form-select" required>
                    <option value="">-- Pilih Cabang --</option>
                    @foreach ($cabang as $c)
                        <option value="{{ $c->id_cabang }}">
                            {{ $c->nama_cabang }} - {{ $c->kota }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Jabatan</label>
                <input type="text" name="jabatan" class="form-control" 
                       placeholder="Masukkan jabatan karyawan" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">No Telepon</label>
                <input type="text" name="no_telepon" class="form-control" 
                       placeholder="Masukkan nomor telepon" required>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.karyawan.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle me-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection