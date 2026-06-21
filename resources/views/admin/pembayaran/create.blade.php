@extends('layouts.admin')

@section('content')
<h4>Tambah Pembayaran</h4>

<form action="{{ route('admin.pembayaran.store') }}" method="POST">
@csrf

<input type="hidden" name="id_sewa" value="{{ $sewa->id_sewa }}">

<div class="mb-3">
    <label>Tanggal Bayar</label>
    <input type="date" name="tanggal_bayar" class="form-control" required>
</div>

<div class="mb-3">
    <label>Jumlah Bayar</label>
    <input type="number" name="jumlah_bayar" class="form-control" required>
</div>

<div class="mb-3">
    <label>Metode Pembayaran</label>
    <select name="metode_pembayaran" class="form-control" required>
        <option value="">-- Pilih --</option>
        <option value="Cash">Cash</option>
        <option value="Transfer">Transfer</option>
        <option value="QRIS">QRIS</option>
    </select>
</div>

<div class="mb-3">
    <label>Jenis Pembayaran</label>
    <select name="jenis_pembayaran" class="form-control" required>
        <option value="">-- Pilih --</option>
        <option value="dp">DP</option>
        <option value="lunas">Lunas</option>
        <option value="denda">Denda</option>
    </select>
</div>

<button class="btn btn-primary">Simpan</button>
<a href="{{ route('admin.pembayaran.bySewa', $sewa->id_sewa) }}"
   class="btn btn-secondary">Batal</a>

</form>
@endsection
