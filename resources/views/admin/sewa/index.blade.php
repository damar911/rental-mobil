@extends('layouts.admin')

@section('title', 'Data Sewa')

@section('content')
<div class="container-fluid">

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- HEADER (3 KOLOM) --}}
    <div class="row align-items-center mb-4">
        {{-- 1. JUDUL --}}
        <div class="col-md-4">
            <h3 class="fw-bold text-primary mb-0">
                <i class="bi bi-card-checklist me-2"></i> Data Sewa
            </h3>
        </div>

        {{-- 2. SEARCH BAR --}}
        <div class="col-md-4 my-2 my-md-0">
            <form action="{{ route('admin.sewa.index') }}" method="GET">
                <div class="input-group shadow-sm">
                    <input type="text" name="search" class="form-control border-0" 
                           placeholder="Cari Pelanggan / Plat / Status..." 
                           value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>

        {{-- 3. TOMBOL TAMBAH --}}
        <div class="col-md-4 text-md-end text-start">
            <a href="{{ route('admin.sewa.create') }}" class="btn btn-primary shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Sewa
            </a>
        </div>
    </div>

    {{-- TABEL DATA SEWA --}}
    <div class="card shadow mb-4 border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle" width="100%" cellspacing="0">
                    <thead class="table-dark text-center text-uppercase small">
                        <tr>
                            <th>Pelanggan</th>
                            <th>Mobil</th>
                            <th>Tgl Sewa</th>
                            <th>Rencana Kembali</th>
                            <th>Aktual Kembali</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th width="18%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sewa as $s)
                        <tr>
                            {{-- Pelanggan --}}
                            <td class="fw-bold text-primary">
                                {{ $s->pelanggan->nama ?? 'Guest' }}
                            </td>

                            {{-- Mobil --}}
                            <td>
                                <span class="fw-bold">{{ $s->mobil->merek ?? '-' }} {{ $s->mobil->model ?? '' }}</span><br>
                                <small class="text-muted">{{ $s->mobil->no_plat ?? '' }}</small>
                            </td>

                            {{-- Tanggal --}}
                            <td>{{ \Carbon\Carbon::parse($s->tanggal_sewa)->format('d M Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($s->tanggal_rencana_kembali)->format('d M Y') }}</td>
                            
                            {{-- Aktual Kembali (Cek kosong atau tidak) --}}
                            <td class="text-center">
                                @if($s->tanggal_aktual_kembali)
                                    {{ \Carbon\Carbon::parse($s->tanggal_aktual_kembali)->format('d M Y') }}
                                @else
                                    <span class="badge bg-secondary">-</span>
                                @endif
                            </td>

                            {{-- Total Harga --}}
                            <td class="fw-bold text-success">
                                Rp {{ number_format($s->total_tagihan, 0, ',', '.') }}
                            </td>

                            {{-- Status --}}
                            <td class="text-center">
                                @php $status = strtolower($s->status); @endphp
                                @if($status == 'selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @elseif($status == 'aktif')
                                    <span class="badge bg-primary">Aktif</span>
                                @else
                                    <span class="badge bg-warning text-dark">{{ $s->status }}</span>
                                @endif
                            </td>

                            {{-- KOLOM AKSI HORIZONTAL --}}
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    
                                    {{-- 1. Detail (Info) --}}
                                    <a href="{{ route('admin.sewa.show', $s->id_sewa) }}" 
                                       class="btn btn-info btn-sm text-white" 
                                       title="Detail Transaksi">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    {{-- 2. TOMBOL PEMBAYARAN --}}
                                    <a href="{{ route('admin.pembayaran.bySewa', $s->id_sewa) }}" 
                                        class="btn btn-primary btn-sm" 
                                        title="Riwayat Pembayaran">
                                            <i class="bi bi-wallet2"></i>
                                    </a>

                                    {{-- 3. Edit (Kuning) --}}
                                    <a href="{{ route('admin.sewa.edit', $s->id_sewa) }}" 
                                       class="btn btn-warning btn-sm text-white"
                                       title="Edit Data">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    {{-- 4. Hapus (Merah) --}}
                                    <form action="{{ route('admin.sewa.destroy', $s->id_sewa) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin hapus data sewa ini?')">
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
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                @if(request('search'))
                                    Transaksi dengan kata kunci "<strong>{{ request('search') }}</strong>" tidak ditemukan.
                                @else
                                    Belum ada data transaksi sewa.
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