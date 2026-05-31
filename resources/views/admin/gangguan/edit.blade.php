@extends('admin.layouts.admin')

@section('title', 'Edit Gangguan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="color: var(--rs-dark);">Edit Gangguan</h4>
    <a href="{{ route('admin.gangguan.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.gangguan.update', $gangguan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Kode Gangguan <span class="text-danger">*</span></label>
                <input type="text" name="kode_gangguan" class="form-control @error('kode_gangguan') is-invalid @enderror"
                       value="{{ old('kode_gangguan', $gangguan->kode_gangguan) }}">
                @error('kode_gangguan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Gangguan <span class="text-danger">*</span></label>
                <input type="text" name="nama_gangguan" class="form-control @error('nama_gangguan') is-invalid @enderror"
                       value="{{ old('nama_gangguan', $gangguan->nama_gangguan) }}">
                @error('nama_gangguan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
                <textarea name="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $gangguan->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Solusi <span class="text-danger">*</span></label>
                <textarea name="solusi" rows="4" class="form-control @error('solusi') is-invalid @enderror">{{ old('solusi', $gangguan->solusi) }}</textarea>
                @error('solusi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-save"></i> Update
                </button>
                <a href="{{ route('admin.gangguan.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection