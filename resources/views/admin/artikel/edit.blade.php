@extends('admin.layouts.admin')

@section('title', 'Edit Artikel')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="color: var(--rs-dark);">Edit Artikel</h4>
    <a href="{{ route('admin.artikel.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.artikel.update', $artikel->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Judul Artikel <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title', $artikel->title) }}" required>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                    <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                        @foreach(App\Models\Artikel::categories() as $key => $label)
                            <option value="{{ $key }}" {{ old('category', $artikel->category) == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">URL Gambar (opsional)</label>
                    <input type="url" name="image_url" class="form-control @error('image_url') is-invalid @enderror"
                           value="{{ old('image_url', $artikel->image_url) }}" placeholder="https://...">
                    @error('image_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Penulis</label>
                    <input type="text" name="author" class="form-control" value="{{ old('author', $artikel->author) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="draft" {{ old('status', $artikel->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $artikel->status) == 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Konten <span class="text-danger">*</span></label>
                    <textarea name="content" rows="15"
                              class="form-control @error('content') is-invalid @enderror"
                              required>{{ old('content', $artikel->content) }}</textarea>
                    @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Ringkasan (opsional)</label>
                    <textarea name="excerpt" rows="3" class="form-control" placeholder="Ringkasan singkat artikel">{{ old('excerpt', $artikel->excerpt) }}</textarea>
                </div>
            </div>
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-warning"><i class="bi bi-save"></i> Update</button>
                <a href="{{ route('admin.artikel.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x"></i> Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection