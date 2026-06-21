@extends('layouts.admin')

@section('title', 'Tambah Cabang')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="fw-bold text-primary mb-4">
            <i class="bi bi-building me-2"></i> Tambah Cabang
        </h4>

        <form action="{{ route('admin.cabang.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Cabang</label>
                <input type="text" name="nama_cabang" class="form-control" placeholder="Masukkan nama cabang" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat cabang" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kota</label>
                <input type="text" name="kota" class="form-control" placeholder="Masukkan kota cabang" required>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.cabang.index') }}" class="btn btn-secondary">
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