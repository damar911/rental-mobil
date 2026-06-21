@extends('layouts.admin')

@section('content')
<h4>Pembayaran Sewa</h4>

<div class="card mb-3">
    <div class="card-body">
        <strong class="text-info ms-3">Pelanggan:</strong> {{ $sewa->pelanggan->nama }} <br>
        <strong class="text-info ms-3">Mobil:</strong> {{ $sewa->mobil->merek }} {{ $sewa->mobil->model }} <br>
        <strong class="text-info ms-3">Total Tagihan:</strong>
        Rp {{ number_format($sewa->total_tagihan,0,',','.') }}<br>
        <strong class="text-danger ms-3">Denda:</strong>
        Rp {{ number_format($sewa->denda,0,',','.') }}<br>
        <strong class="text-success ms-3">Total Dibayar:</strong>
        Rp {{ number_format($sewa->total_tagihan + $sewa->denda,0,',','.') }}<br>
    </div>
</div>

<a href="{{ route('admin.pembayaran.create', $sewa->id_sewa) }}"
   class="btn btn-primary mb-3">
   + Tambah Pembayaran
</a>

<table class="table table-bordered">
    <tr>
        <th>Tanggal</th>
        <th>Jenis</th>
        <th>Metode</th>
        <th>Jumlah</th>
        <th>Status</th>
        <th>aksi</th>
    </tr>

    @foreach($sewa->pembayaran as $p)
    <tr>
        <td>{{ $p->tanggal_bayar }}</td>
        <td>{{ strtoupper($p->jenis_pembayaran) }}</td>
        <td>{{ $p->metode_pembayaran }}</td>
        <td>Rp {{ number_format($p->jumlah_bayar,0,',','.') }}</td>
        <td>{{ $p->status_pembayaran }}</td>
        <td>
            <a href="{{ route('admin.pembayaran.edit', $p->id_pembayaran) }}"
               class="btn btn-sm btn-warning">
               Edit
            </a>
            <form action="{{ route('admin.pembayaran.destroy', $p->id_pembayaran) }}"
                  method="POST"
                  style="display:inline-block;">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="btn btn-sm btn-danger"
                        onclick="return confirm('Yakin ingin menghapus pembayaran ini?')">
                    Hapus
                </button>
        </td>
        
    </tr>
    @endforeach
</table>
@endsection
