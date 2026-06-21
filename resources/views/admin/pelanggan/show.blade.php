@extends('layouts.admin')

@section('title', 'Detail Pelanggan')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-info text-white">
        <h4 class="fw-bold mb-0">
            <i class="bi bi-person-badge me-2"></i> Detail Pelanggan
        </h4>
    </div>
    <div class="card-body">
        <div class="row">
            {{-- Kolom Kiri --}}
            <div class="col-md-6 mb-3">
                <table class="table table-hover align-middle">
                    <tr>
                        <th width="40%">Nama Lengkap</th>
                        <td>{{ $pelanggan->nama }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $pelanggan->email }}</td>
                    </tr>
                    <tr>
                        <th>No. Telepon</th>
                        <td>{{ $pelanggan->no_telepon }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $pelanggan->alamat }}</td>
                    </tr>
                </table>
            </div>

            {{-- Kolom Kanan --}}
            <div class="col-md-6 mb-3">
                <table class="table table-hover align-middle table-pelanggan">
                    <tr>
                        <th width="40%">No. SIM</th>
                        <td>{{ $pelanggan->no_sim }}</td>
                    </tr>
                    <tr>
                        <th>No. KTP</th>
                        <td>{{ $pelanggan->no_ktp }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Daftar</th>
                        <td>{{ $pelanggan->created_at->format('d-m-Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Terakhir Update</th>
                        <td>{{ $pelanggan->updated_at->format('d-m-Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Tombol Aksi --}}
        <div class="mt-4 d-flex justify-content-between">
            <a href="{{ route('admin.pelanggan.edit', $pelanggan->id_pelanggan) }}" class="btn btn-warning">
                <i class="bi bi-pencil-square me-1"></i> Edit
            </a>
            <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
            </a>
        </div>
    </div>
</div>
@endsection