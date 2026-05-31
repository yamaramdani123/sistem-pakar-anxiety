@extends('admin.layouts.admin')

@section('title', 'Edit Gejala')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="color: var(--rs-dark);">Edit Gejala</h4>
    <a href="{{ route('admin.gejala.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.gejala.update', $gejalum->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Kode Gejala <span class="text-danger">*</span></label>
                <input type="text" name="kode_gejala" class="form-control @error('kode_gejala') is-invalid @enderror"
                       value="{{ old('kode_gejala', $gejalum->kode_gejala) }}">
                @error('kode_gejala')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Gejala <span class="text-danger">*</span></label>
                <textarea name="nama_gejala" rows="3" class="form-control @error('nama_gejala') is-invalid @enderror">{{ old('nama_gejala', $gejalum->nama_gejala) }}</textarea>
                @error('nama_gejala')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-save"></i> Update
                </button>
                <a href="{{ route('admin.gejala.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection