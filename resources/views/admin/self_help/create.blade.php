@extends('admin.layouts.admin')

@section('title', 'Tambah Rekomendasi Self-Help')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="color: var(--rs-dark);">Tambah Rekomendasi Self-Help</h4>
    <a href="{{ route('admin.self_help.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.self_help.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Judul <span class="text-danger">*</span></label>
                    <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror"
                           value="{{ old('judul') }}" required placeholder="e.g. Latihan Pernapasan 4-7-8">
                    @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tipe <span class="text-danger">*</span></label>
                    <select name="tipe" class="form-select @error('tipe') is-invalid @enderror" required>
                        <option value="">-- Pilih --</option>
                        <option value="tip" {{ old('tipe') == 'tip' ? 'selected' : '' }}>Tips</option>
                        <option value="exercise" {{ old('tipe') == 'exercise' ? 'selected' : '' }}>Latihan</option>
                        <option value="video" {{ old('tipe') == 'video' ? 'selected' : '' }}>Video</option>
                        <option value="article" {{ old('tipe') == 'article' ? 'selected' : '' }}>Artikel</option>
                        <option value="resource" {{ old('tipe') == 'resource' ? 'selected' : '' }}>Sumber Daya</option>
                    </select>
                    @error('tipe')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Icon (Bootstrap bi-*)</label>
                    <input type="text" name="icon" class="form-control" value="{{ old('icon') }}"
                           placeholder="e.g. bi-heart-pulse">
                    <small class="text-muted">Kosongkan untuk default</small>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Link / URL</label>
                    <input type="url" name="link" class="form-control" value="{{ old('link') }}"
                           placeholder="https://...">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Urutan</label>
                    <input type="number" name="urutan" class="form-control" value="{{ old('urutan', 0) }}" min="0">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" class="form-check-input" id="isActive"
                               value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="isActive">Aktif</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Embed URL (opsional, untuk video)</label>
                    <input type="url" name="embed_url" class="form-control" value="{{ old('embed_url') }}"
                           placeholder="https://www.youtube.com/embed/...">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
                    <textarea name="deskripsi" rows="6" class="form-control @error('deskripsi') is-invalid @enderror"
                              required placeholder="Tulis deskripsi rekomendasi...">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Hubungkan dengan Gangguan</label>
                    <div class="row g-2">
                        @foreach($gangguans as $g)
                        <div class="col-md-4">
                            <div class="form-check">
                                <input type="checkbox" name="gangguan_ids[]" class="form-check-input"
                                       id="gangguan{{ $g->id }}" value="{{ $g->id }}"
                                       {{ in_array($g->id, old('gangguan_ids', [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="gangguan{{ $g->id }}">
                                    {{ $g->kode_gangguan }} - {{ $g->nama_gangguan }}
                                </label>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('admin.self_help.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x"></i> Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection