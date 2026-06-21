@extends('layouts.admin')

@section('title', 'Tambah Sewa')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h4 class="fw-bold mb-0">
            <i class="bi bi-journal-plus me-2"></i> Tambah Sewa
        </h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.sewa.store') }}" method="POST">
            @csrf

            {{-- CABANG --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Cabang</label>
                <select id="cabang" class="form-select" required>
                    <option value="">-- Pilih Cabang --</option>
                    @foreach($cabang as $c)
                        <option value="{{ $c->id_cabang }}">{{ $c->nama_cabang }}</option>
                    @endforeach
                </select>
            </div>

            {{-- PELANGGAN --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Pelanggan</label>
                <select name="id_pelanggan" class="form-select" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($pelanggan as $p)
                        <option value="{{ $p->id_pelanggan }}">{{ $p->nama }}</option>
                    @endforeach
                </select>
            </div>

            {{-- KARYAWAN --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Karyawan</label>
                <select name="id_karyawan" id="karyawan" class="form-select" required>
                    <option value="">-- Pilih Karyawan --</option>
                </select>
            </div>

            {{-- MOBIL --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Mobil</label>
                <select name="id_mobil" id="mobil" class="form-select" required>
                    <option value="">-- Pilih Mobil --</option>
                </select>
            </div>

            {{-- TANGGAL SEWA --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Tanggal Sewa</label>
                <input type="date" name="tanggal_sewa" class="form-control" required>
            </div>

            {{-- TANGGAL KEMBALI --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" class="form-control" required>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('admin.sewa.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle me-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('cabang').addEventListener('change', function () {
    let cabangId = this.value;

    let mobilSelect = document.getElementById('mobil');
    let karyawanSelect = document.getElementById('karyawan');

    mobilSelect.innerHTML = '<option>Loading...</option>';
    karyawanSelect.innerHTML = '<option>Loading...</option>';

    // FETCH MOBIL
    fetch(`/admin/ajax/mobil/${cabangId}`)
        .then(res => res.json())
        .then(data => {
            mobilSelect.innerHTML = '<option value="">-- Pilih Mobil --</option>';
            data.forEach(m => {
                mobilSelect.innerHTML += `
                    <option value="${m.id_mobil}">
                        ${m.merek} ${m.model}
                    </option>`;
            });
        });

    // FETCH KARYAWAN
    fetch(`/admin/ajax/karyawan/${cabangId}`)
        .then(res => res.json())
        .then(data => {
            karyawanSelect.innerHTML = '<option value="">-- Pilih Karyawan --</option>';
            data.forEach(k => {
                karyawanSelect.innerHTML += `
                    <option value="${k.id_karyawan}">
                        ${k.nama}
                    </option>`;
            });
        });
});
</script>
@endpush