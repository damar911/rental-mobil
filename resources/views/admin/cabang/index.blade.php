@extends('layouts.admin')

@section('title', 'Data Cabang')

@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show shadow-sm">
    <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold text-primary">Data Cabang</h4>
    <a href="{{ route('admin.cabang.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Tambah Cabang
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover table-striped align-middle">
            <thead class="table-primary">
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama Cabang</th>
                    <th>Alamat</th>
                    <th>Kota</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cabang as $c)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $c->nama_cabang }}</td>
                    <td>{{ $c->alamat }}</td>
                    <td>{{ $c->kota }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection