@extends('layouts.admin')

@section('title', 'Edit Sewa')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-warning text-white">
        <h4 class="fw-bold mb-0">
            <i class="bi bi-pencil-square me-2"></i> Edit Sewa
        </h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.sewa.update', $sewa->id_sewa) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- CABANG --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Cabang</label>
                <select id="cabang" name="id_cabang" class="form-select" required>
                    @foreach($cabang as $c)
                        <option value="{{ $c->id_cabang }}"
                            {{ $c->id_cabang == $sewa->mobil->id_cabang ? 'selected' : '' }}>
                            {{ $c->nama_cabang }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- PELANGGAN --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Pelanggan</label>
                <select name="id_pelanggan" class="form-select" required>
                    @foreach($pelanggan as $p)
                        <option value="{{ $p->id_pelanggan }}"
                            {{ $p->id_pelanggan == $sewa->id_pelanggan ? 'selected' : '' }}>
                            {{ $p->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- KARYAWAN --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Karyawan</label>
                <select name="id_karyawan" id="karyawan" class="form-select" required></select>
            </div>

            {{-- MOBIL --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Mobil</label>
                <select name="id_mobil" id="mobil" class="form-select" required></select>
            </div>

            {{-- TANGGAL SEWA --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Tanggal Sewa</label>
                <input type="date" name="tanggal_sewa"
                       value="{{ $sewa->tanggal_rencana_sewa }}" class="form-control" required>
            </div>

            {{-- TANGGAL KEMBALI --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Tanggal Kembali</label>
                <input type="date" name="tanggal_rencana_kembali"
                       value="{{ $sewa->tanggal_kembali }}" class="form-control" required>
            </div>

            {{-- TANGGAL AKTUAL KEMBALI --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Tanggal Aktual Kembali</label>
                <input type="date" name="tanggal_aktual_kembali"
                       value="{{ $sewa->tanggal_aktual_kembali }}" class="form-control">
            </div>

            {{-- DENDA --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Denda</label>
                <input type="text" id="denda" class="form-control" readonly
                       value="Rp {{ number_format($sewa->denda ?? 0, 0, ',', '.') }}">
            </div>

            {{-- STATUS --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Status</label>
                @if($sewa->status == 'Selesai')
                    <input type="hidden" name="status_sewa" value="Selesai">
                    <input type="text" class="form-control" value="Selesai" readonly>
                @else
                    <select name="status_sewa" class="form-select">
                        <option value="Aktif" {{ $sewa->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Selesai" {{ $sewa->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="Dibatalkan" {{ $sewa->status == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        <option value="Pending" {{ $sewa->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                    </select>
                @endif
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('admin.sewa.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle me-1"></i> Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    function loadData(idCabang, selectedMobil = null, selectedKaryawan = null) {
        $('#mobil').html('<option value="">-- Pilih Mobil --</option>');
        $('#karyawan').html('<option value="">-- Pilih Karyawan --</option>');

        $.get('/admin/ajax/mobil/' + idCabang, function (data) {
            data.forEach(m => {
                $('#mobil').append(`
                    <option value="${m.id_mobil}" ${m.id_mobil == selectedMobil ? 'selected' : ''}>
                        ${m.merek} ${m.model}
                    </option>
                `);
            });
        });

        $.get('/admin/ajax/karyawan/' + idCabang, function (data) {
            data.forEach(k => {
                $('#karyawan').append(`
                    <option value="${k.id_karyawan}" ${k.id_karyawan == selectedKaryawan ? 'selected' : ''}>
                        ${k.nama}
                    </option>
                `);
            });
        });
    }

    // LOAD AWAL EDIT
    loadData(
        $('#cabang').val(),
        {{ $sewa->id_mobil }},
        {{ $sewa->id_karyawan }}
    );

    // GANTI CABANG
    $('#cabang').change(function () {
        loadData($(this).val());
    });
});
</script>
@endpush