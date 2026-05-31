@extends('admin.layouts.admin')

@section('title', 'Tambah Gejala')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="color: var(--rs-dark);">Tambah Gejala Baru</h4>
    <a href="{{ route('admin.gejala.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.gejala.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Kode Gejala <span class="text-danger">*</span></label>
                <input type="text" name="kode_gejala" class="form-control @error('kode_gejala') is-invalid @enderror"
                       value="{{ old('kode_gejala') }}" placeholder="Contoh: G43">
                @error('kode_gejala')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Gejala <span class="text-danger">*</span></label>
                <textarea name="nama_gejala" rows="3" class="form-control @error('nama_gejala') is-invalid @enderror"
                          placeholder="Masukkan nama gejala">{{ old('nama_gejala') }}</textarea>
                @error('nama_gejala')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
                <a href="{{ route('admin.gejala.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection