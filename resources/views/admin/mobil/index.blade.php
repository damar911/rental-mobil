@extends('layouts.admin')

@section('title', 'Data Mobil')

@section('content')
<div class="container">

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- HEADER (MODIFIKASI: Menggunakan Grid System agar Search Bar di Tengah) --}}
    <div class="row align-items-center mb-4">
        
        {{-- 1. JUDUL (Kiri) --}}
        <div class="col-md-4">
            <h3 class="fw-bold text-primary mb-0">
                <i class="bi bi-car-front-fill me-2"></i> Data Mobil
            </h3>
        </div>

        {{-- 2. SEARCH BAR (Tengah - FITUR BARU) --}}
        <div class="col-md-4">
            <form action="{{ route('admin.mobil.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Cari Plat / Merek..." 
                           value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>

        {{-- 3. TOMBOL TAMBAH (Kanan) --}}
        <div class="col-md-4 text-md-end text-start mt-2 mt-md-0">
            <a href="{{ route('admin.mobil.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Tambah Mobil
            </a>
        </div>
    </div>
    {{-- END HEADER --}}

    {{-- LIST MOBIL --}}
    <div class="row">
        @forelse ($mobil as $m)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100 border-0">

                    {{-- FOTO --}}
                    @if ($m->foto)
                        <img src="{{ asset('uploads/mobil/'.$m->foto) }}"
                             class="card-img-top"
                             style="height:200px; object-fit:cover; border-top-left-radius:12px; border-top-right-radius:12px;">
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-light"
                             style="height:200px; border-top-left-radius:12px; border-top-right-radius:12px;">
                            <span class="text-muted">No Image</span>
                        </div>
                    @endif

                    {{-- BODY --}}
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-primary">
                            {{ $m->merek }} {{ $m->model }}
                        </h5>
                        <p class="mb-1"><strong>No Plat:</strong> {{ $m->no_plat }}</p>
                        <p class="mb-1"><strong>Tahun:</strong> {{ $m->tahun }}</p>
                        <p class="mb-1"><strong>Transmisi:</strong> {{ $m->transmisi }}</p>
                        <p class="mb-1"><strong>Cabang:</strong> {{ $m->cabang->nama_cabang ?? '-' }}</p>

                        <p class="mb-2">
                            <strong>Harga / Hari:</strong><br>
                            <span class="text-success fw-bold">
                                Rp {{ number_format($m->harga_sewa_per_hari,0,',','.') }}
                            </span>
                        </p>

                        <span class="badge 
                            @if($m->status == 'Tersedia') bg-success 
                            @elseif($m->status == 'Disewa') bg-danger 
                            @else bg-secondary 
                            @endif">
                            {{ $m->status }}
                        </span>
                    </div>

                    {{-- ACTION --}}
                    <div class="card-footer bg-white d-flex justify-content-between">
                        <a href="{{ route('admin.mobil.edit', $m->id_mobil) }}"
                           class="btn btn-warning btn-sm w-50 me-1">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>

                        <form action="{{ route('admin.mobil.destroy', $m->id_mobil) }}"
                              method="POST" class="w-50 ms-1"
                              onsubmit="return confirm('Yakin hapus mobil ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm w-100">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning text-center shadow-sm">
                    <i class="bi bi-exclamation-triangle me-2"></i> 
                    @if(request('search'))
                        Mobil dengan kata kunci "<strong>{{ request('search') }}</strong>" tidak ditemukan.
                    @else
                        Data mobil belum tersedia.
                    @endif
                </div>
            </div>
        @endforelse
    </div>

</div>
@endsection