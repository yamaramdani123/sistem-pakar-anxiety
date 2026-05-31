@extends('admin.layouts.admin')

@section('title', 'Edit Basis Pengetahuan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="color: var(--rs-dark);">Edit Rule Basis Pengetahuan</h4>
    <a href="{{ route('admin.basis-pengetahuan.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.basis-pengetahuan.update', $basis_pengetahuan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Gejala <span class="text-danger">*</span></label>
                <select name="gejala_id" class="form-select @error('gejala_id') is-invalid @enderror">
                    <option value="">-- Pilih Gejala --</option>
                    @foreach($gejalas as $g)
                    <option value="{{ $g->id }}" {{ old('gejala_id', $basis_pengetahuan->gejala_id) == $g->id ? 'selected' : '' }}>
                        {{ $g->kode_gejala }} - {{ $g->nama_gejala }}
                    </option>
                    @endforeach
                </select>
                @error('gejala_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Gangguan <span class="text-danger">*</span></label>
                <select name="gangguan_id" class="form-select @error('gangguan_id') is-invalid @enderror">
                    <option value="">-- Pilih Gangguan --</option>
                    @foreach($gangguans as $g)
                    <option value="{{ $g->id }}" {{ old('gangguan_id', $basis_pengetahuan->gangguan_id) == $g->id ? 'selected' : '' }}>
                        {{ $g->kode_gangguan }} - {{ $g->nama_gangguan }}
                    </option>
                    @endforeach
                </select>
                @error('gangguan_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nilai CF Pakar <span class="text-danger">*</span></label>
                <input type="number" name="nilai_cf_pakar" step="0.01" min="0" max="1"
                       class="form-control @error('nilai_cf_pakar') is-invalid @enderror"
                       value="{{ old('nilai_cf_pakar', $basis_pengetahuan->nilai_cf_pakar) }}">
                @error('nilai_cf_pakar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-save"></i> Update
                </button>
                <a href="{{ route('admin.basis-pengetahuan.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection