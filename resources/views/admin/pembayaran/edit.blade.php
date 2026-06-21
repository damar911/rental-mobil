@extends('layouts.admin')

@section('content')
<h4>Edit Pembayaran</h4>

<div class="card mb-3">
    <div class="card-body">
        <strong>Pelanggan:</strong> {{ $pembayaran->sewa->pelanggan->nama }} <br>
        <strong>Mobil:</strong>
        {{ $pembayaran->sewa->mobil->merek }}
        {{ $pembayaran->sewa->mobil->model }} <br>
        <strong>Total Sewa:</strong>
        Rp {{ number_format($pembayaran->sewa->total_harga,0,',','.') }}
    </div>
</div>

<form action="{{ route('admin.pembayaran.update', $pembayaran->id_pembayaran) }}"
      method="POST">
@csrf
@method('PUT')

<div class="mb-3">
    <label>Tanggal Bayar</label>
    <input type="date" name="tanggal_bayar"
           class="form-control"
           value="{{ $pembayaran->tanggal_bayar }}"
           required>
</div>

<div class="mb-3">
    <label>Jumlah Bayar</label>
    <input type="number" name="jumlah_bayar"
           class="form-control"
           value="{{ $pembayaran->jumlah_bayar }}"
           required>
</div>

<div class="mb-3">
    <label>Metode Pembayaran</label>
    <select name="metode_pembayaran" class="form-control" required>
        <option value="Cash" {{ $pembayaran->metode_pembayaran=='Cash'?'selected':'' }}>
            Cash
        </option>
        <option value="Transfer" {{ $pembayaran->metode_pembayaran=='Transfer'?'selected':'' }}>
            Transfer
        </option>
        <option value="QRIS" {{ $pembayaran->metode_pembayaran=='QRIS'?'selected':'' }}>
            QRIS
        </option>
    </select>
</div>

<div class="mb-3">
    <label>Jenis Pembayaran</label>
    <select name="jenis_pembayaran" class="form-control" required>
        <option value="dp" {{ $pembayaran->jenis_pembayaran=='dp'?'selected':'' }}>
            DP
        </option>
        <option value="lunas" {{ $pembayaran->jenis_pembayaran=='lunas'?'selected':'' }}>
            Lunas
        </option>
        <option value="denda" {{ $pembayaran->jenis_pembayaran=='denda'?'selected':'' }}>
            Denda
        </option>
    </select>
</div>

<div class="mb-3">
    <label>Status Pembayaran</label>
    <p>Status Pembayaran:
        <span class="badge bg-info">
            {{ $pembayaran->status_pembayaran }}
        </span>
    </p>

</div>

<button class="btn btn-primary">Update</button>
<a href="{{ route('admin.pembayaran.bySewa', $pembayaran->id_sewa) }}"
   class="btn btn-secondary">
   Batal
</a>
</form>
@endsection
