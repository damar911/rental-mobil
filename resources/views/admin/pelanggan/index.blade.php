@extends('layouts.admin')

@section('title', 'Data Pelanggan')

@section('content')
<div class="container-fluid">

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- HEADER (3 KOLOM: Judul - Search - Tombol) --}}
    <div class="row align-items-center mb-4">
        
        {{-- 1. JUDUL (Kiri) --}}
        <div class="col-md-4">
            <h3 class="fw-bold text-primary mb-0">
                <i class="bi bi-people-fill me-2"></i> Data Pelanggan
            </h3>
        </div>

        {{-- 2. SEARCH BAR (Tengah) --}}
        <div class="col-md-4 my-2 my-md-0">
            <form action="{{ route('admin.pelanggan.index') }}" method="GET">
                <div class="input-group shadow-sm">
                    <input type="text" name="search" class="form-control border-0" 
                           placeholder="Cari Nama / Email / KTP..." 
                           value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>

        {{-- 3. TOMBOL TAMBAH (Kanan) --}}
        <div class="col-md-4 text-md-end text-start">
            <a href="{{ route('admin.pelanggan.create') }}" class="btn btn-primary shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Pelanggan
            </a>
        </div>
    </div>

    {{-- TABEL PELANGGAN --}}
    <div class="card shadow mb-4 border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No KTP</th>
                            <th>No SIM</th>
                            <th>Telepon</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pelanggan as $p)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="fw-bold">{{ $p->nama }}</td>
                            <td>{{ $p->email }}</td>
                            <td>{{ $p->no_ktp }}</td>
                            <td>{{ $p->no_sim }}</td>
                            <td>{{ $p->no_telepon }}</td>
                            
                            {{-- KOLOM AKSI (Dibuat Horizontal) --}}
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    
                                    {{-- Tombol Detail/Show (Biru) --}}
                                    <a href="{{ route('admin.pelanggan.show', $p->id_pelanggan) }}" 
                                       class="btn btn-info btn-sm text-white" 
                                       title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    {{-- Tombol Edit (Kuning) --}}
                                    <a href="{{ route('admin.pelanggan.edit', $p->id_pelanggan) }}" 
                                       class="btn btn-warning btn-sm text-white"
                                       title="Edit Data">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    {{-- Tombol Hapus (Merah) --}}
                                    <form action="{{ route('admin.pelanggan.destroy', $p->id_pelanggan) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus data pelanggan ini? Data transaksi terkait mungkin akan error.')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" title="Hapus Data">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="bi bi-emoji-frown fs-4 d-block mb-2"></i>
                                @if(request('search'))
                                    Data pelanggan dengan kata kunci "<strong>{{ request('search') }}</strong>" tidak ditemukan.
                                @else
                                    Belum ada data pelanggan.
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