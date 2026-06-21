@extends('layouts.admin')

@section('title', 'Edit Mobil')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="fw-bold text-warning mb-4">
            <i class="bi bi-pencil-square me-2"></i> Edit Mobil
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

        <form action="{{ route('admin.mobil.update', $mobil->id_mobil) }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- CABANG --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Cabang</label>
                <select name="id_cabang" class="form-select" required>
                    @foreach ($cabang as $c)
                        <option value="{{ $c->id_cabang }}"
                            {{ $mobil->id_cabang == $c->id_cabang ? 'selected' : '' }}>
                            {{ $c->nama_cabang }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- NO PLAT --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">No Plat</label>
                <input type="text" name="no_plat" class="form-control"
                       value="{{ $mobil->no_plat }}" placeholder="Masukkan nomor plat" required>
            </div>

            {{-- MEREK --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Merek</label>
                <input type="text" name="merek" class="form-control"
                       value="{{ $mobil->merek }}" placeholder="Masukkan merek mobil" required>
            </div>

            {{-- MODEL --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Model</label>
                <input type="text" name="model" class="form-control"
                       value="{{ $mobil->model }}" placeholder="Masukkan model mobil" required>
            </div>

            {{-- TRANSMISI --}}
            <div class="mb-3">
                <label class="form-label">Transmisi</label>
                <select name="transmisi" class="form-control @error('transmisi') is-invalid @enderror" required>
                    <option value="Manual" {{ $mobil->transmisi == 'Manual' ? 'selected' : '' }}>Manual</option>
                    <option value="Matic" {{ $mobil->transmisi == 'Matic' ? 'selected' : '' }}>Matic</option>
                </select>
                @error('transmisi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- TAHUN --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Tahun</label>
                <input type="number" name="tahun" class="form-control"
                       value="{{ $mobil->tahun }}" placeholder="Masukkan tahun produksi" required>
            </div>

            {{-- WARNA --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Warna</label>
                <input type="text" name="warna" class="form-control"
                       value="{{ $mobil->warna }}" placeholder="Masukkan warna mobil" required>
            </div>

            {{-- HARGA --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Harga Sewa / Hari</label>
                <input type="number" name="harga_sewa_per_hari" class="form-control"
                       value="{{ $mobil->harga_sewa_per_hari }}" placeholder="Masukkan harga sewa per hari" required>
            </div>

            {{-- STATUS --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="Tersedia" {{ $mobil->status == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Disewa" {{ $mobil->status == 'Disewa' ? 'selected' : '' }}>Disewa</option>
                </select>
            </div>

            {{-- FOTO --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Foto Mobil</label>
                <input type="file" name="foto" class="form-control"
                       accept="image/*" onchange="previewFoto(event)">
            </div>

            {{-- FOTO LAMA --}}
            <div class="mb-3">
                <p class="mb-1 fw-semibold">Foto Saat Ini:</p>
                @if ($mobil->foto)
                    <img src="{{ asset('uploads/mobil/'.$mobil->foto) }}"
                         width="200" class="rounded shadow">
                @else
                    <p class="text-muted">Tidak ada foto</p>
                @endif
            </div>

            {{-- PREVIEW FOTO BARU --}}
            <div class="mb-3">
                <img id="preview" class="rounded shadow d-none" width="200">
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.mobil.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle me-1"></i> Update
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewFoto(event) {
    const img = document.getElementById('preview');
    img.src = URL.createObjectURL(event.target.files[0]);
    img.classList.remove('d-none');
}
</script>
@endsection