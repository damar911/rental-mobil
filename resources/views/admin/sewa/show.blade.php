@extends('layouts.admin')

@section('title', 'Detail Sewa')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-info text-white">
        <h4 class="fw-bold mb-0">
            <i class="bi bi-receipt me-2"></i> Detail Sewa
        </h4>
    </div>
    <div class="card-body">
        <table class="table table-hover align-middle">
            <tr>
                <th width="30%">Pelanggan</th>
                <td>{{ $sewa->pelanggan->nama }}</td>
            </tr>
            <tr>
                <th>Mobil</th>
                <td>{{ $sewa->mobil->merek }} {{ $sewa->mobil->model }}</td>
            </tr>
            <tr>
                <th>Tanggal Sewa</th>
                <td>{{ $sewa->tanggal_sewa }}</td>
            </tr>
            <tr>
                <th>Rencana Kembali</th>
                <td>{{ $sewa->tanggal_rencana_kembali }}</td>
            </tr>
            <tr>
                <th>Aktual Kembali</th>
                <td>{{ $sewa->tanggal_aktual_kembali ?? '-' }}</td>
            </tr>
            <tr>
                <th>Total Tagihan</th>
                <td>Rp {{ number_format($sewa->total_tagihan,0,',','.') }}</td>
            </tr>
            <tr>
                <th>Denda</th>
                <td class="text-danger">
                    Rp {{ number_format($sewa->denda,0,',','.') }}
                </td>
            </tr>
            <tr>
                <th>Total Dibayar</th>
                <td>Rp {{ number_format($sewa->totalDibayar(),0,',','.') }}</td>
            </tr>
            <tr>
                <th>Sisa Tagihan</th>
                <td class="fw-bold">
                    Rp {{ number_format($sewa->sisaTagihan(),0,',','.') }}
                </td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    <span class="badge 
                        @if($sewa->status == 'Pending') bg-secondary
                        @elseif($sewa->status == 'Aktif') bg-warning
                        @elseif($sewa->status == 'Selesai') bg-success
                        @else bg-danger
                        @endif">
                        {{ ucfirst($sewa->status) }}
                    </span>
                </td>
            </tr>
        </table>

        <div class="mt-3">
            <a href="{{ route('admin.sewa.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
</div>
@endsection