@extends('layouts.admin')

@section('title', 'Data Karyawan')

@section('content')
<div class="container-fluid">

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- HEADER (3 KOLOM: Judul - Search - Tombol) --}}
    <div class="row align-items-center mb-4">
        {{-- 1. JUDUL --}}
        <div class="col-md-4">
            <h3 class="fw-bold text-primary mb-0">
                <i class="bi bi-person-badge-fill me-2"></i> Data Karyawan
            </h3>
        </div>

        {{-- 2. SEARCH BAR --}}
        <div class="col-md-4 my-2 my-md-0">
            <form action="{{ route('admin.karyawan.index') }}" method="GET">
                <div class="input-group shadow-sm">
                    <input type="text" name="search" class="form-control border-0" 
                           placeholder="Cari Nama / Jabatan..." 
                           value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>

        {{-- 3. TOMBOL TAMBAH --}}
        <div class="col-md-4 text-md-end text-start">
            <a href="{{ route('admin.karyawan.create') }}" class="btn btn-primary shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Karyawan
            </a>
        </div>
    </div>

    {{-- TABEL --}}
    <div class="card shadow mb-4 border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th>Nama Karyawan</th>
                            <th>Jabatan</th>
                            <th>Email</th>
                            <th>No Telepon</th>
                            <th>Cabang</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($karyawan as $k)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            
                            {{-- Nama --}}
                            <td class="fw-bold">{{ $k->nama }}</td>
                            
                            {{-- Jabatan (Badge Warna Warni) --}}
                            <td>
                                @if(strtolower($k->jabatan) == 'admin')
                                    <span class="badge bg-primary">Admin</span>
                                @elseif(strtolower($k->jabatan) == 'supir' || strtolower($k->jabatan) == 'driver')
                                    <span class="badge bg-info text-dark">Supir</span>
                                @else
                                    <span class="badge bg-secondary">{{ $k->jabatan }}</span>
                                @endif
                            </td>

                            {{-- Email (Perbaikan: pastikan nama kolom 'email' di DB) --}}
                            <td>{{ $k->email ?? '-' }}</td>

                            {{-- Telepon (Perbaikan: diganti 'no_telepon') --}}
                            <td>{{ $k->no_telepon ?? '-' }}</td>

                            {{-- Cabang (Relasi) --}}
                            <td>{{ $k->cabang->nama_cabang ?? 'Pusat' }}</td>

                            {{-- AKSI HORIZONTAL --}}
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    {{-- Edit --}}
                                    <a href="{{ route('admin.karyawan.edit', $k->id_karyawan) }}" 
                                       class="btn btn-warning btn-sm text-white"
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    {{-- Hapus --}}
                                    <form action="{{ route('admin.karyawan.destroy', $k->id_karyawan) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin hapus karyawan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="bi bi-emoji-neutral fs-4 d-block mb-2"></i>
                                @if(request('search'))
                                    Karyawan dengan kata kunci "<strong>{{ request('search') }}</strong>" tidak ditemukan.
                                @else
                                    Belum ada data karyawan.
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection