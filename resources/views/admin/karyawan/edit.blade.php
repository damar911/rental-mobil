@extends('layouts.admin')

@section('title', 'Edit Karyawan')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="fw-bold text-warning mb-4">
            <i class="bi bi-pencil-square me-2"></i> Edit Karyawan
        </h4>

        <form method="POST" action="{{ route('admin.karyawan.update', $karyawan->id_karyawan) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama</label>
                <input type="text" name="nama" class="form-control" 
                       value="{{ $karyawan->nama }}" 
                       placeholder="Masukkan nama karyawan" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Cabang</label>
                <select name="id_cabang" class="form-select" required>
                    @foreach ($cabang as $c)
                        <option value="{{ $c->id_cabang }}"
                            {{ $karyawan->id_cabang == $c->id_cabang ? 'selected' : '' }}>
                            {{ $c->nama_cabang }} - {{ $c->kota }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Jabatan</label>
                <input type="text" name="jabatan" class="form-control" 
                       value="{{ $karyawan->jabatan }}" 
                       placeholder="Masukkan jabatan karyawan" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">No Telepon</label>
                <input type="text" name="no_telepon" class="form-control" 
                       value="{{ $karyawan->no_telepon }}" 
                       placeholder="Masukkan nomor telepon" required>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.karyawan.index') }}" class="btn btn-secondary">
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