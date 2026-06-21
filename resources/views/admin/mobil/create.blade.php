@extends('layouts.admin')

@section('title', 'Tambah Mobil')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="fw-bold text-primary mb-4">
            <i class="bi bi-car-front-fill me-2"></i> Tambah Mobil
        </h4>

        {{-- ALERT ERROR --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show shadow-sm">
                <i class="bi bi-exclamation-triangle me-2"></i> Terdapat kesalahan input:
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('admin.mobil.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Cabang --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Cabang</label>
                <select name="id_cabang" class="form-select" required>
                    <option value="">-- Pilih Cabang --</option>
                    @foreach ($cabang as $c)
                        <option value="{{ $c->id_cabang }}">{{ $c->nama_cabang }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">No Plat</label>
                <input type="text" name="no_plat" class="form-control" placeholder="Masukkan nomor plat" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Merek</label>
                <input type="text" name="merek" class="form-control" placeholder="Masukkan merek mobil" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Model</label>
                <input type="text" name="model" class="form-control" placeholder="Masukkan model mobil" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Tahun</label>
                <input type="number" name="tahun" class="form-control" placeholder="Masukkan tahun produksi" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Transmisi</label>
                <select name="transmisi" class="form-control @error('transmisi') is-invalid @enderror" required>
                    <option value="" selected disabled>-- Pilih Transmisi --</option>
                    <option value="Manual" {{ old('transmisi') == 'Manual' ? 'selected' : '' }}>Manual</option>
                    <option value="Matic" {{ old('transmisi') == 'Matic' ? 'selected' : '' }}>Matic</option>
                </select>
                @error('transmisi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Warna</label>
                <input type="text" name="warna" class="form-control" placeholder="Masukkan warna mobil" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Harga Sewa / Hari</label>
                <input type="number" name="harga_sewa_per_hari" class="form-control" placeholder="Masukkan harga sewa per hari" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="Tersedia">Tersedia</option>
                    <option value="Disewa">Disewa</option>
                </select>
            </div>

            {{-- FOTO MOBIL --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Foto Mobil</label>
                <input type="file" name="foto" class="form-control" accept="image/*" onchange="previewFoto(event)">
            </div>

            {{-- PREVIEW FOTO --}}
            <div class="mb-3">
                <img id="preview" src="#" class="rounded shadow d-none" width="200">
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.mobil.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle me-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- SCRIPT PREVIEW --}}
<script>
function previewFoto(event) {
    const img = document.getElementById('preview');
    img.src = URL.createObjectURL(event.target.files[0]);
    img.classList.remove('d-none');
}
</script>
@endsection