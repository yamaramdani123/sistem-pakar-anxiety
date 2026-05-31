@extends('admin.layouts.admin')

@section('title', 'Artikel')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="color: var(--rs-dark);">Artikel Edukasi</h4>
    <a href="{{ route('admin.artikel.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Artikel
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Penulis</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($artikels as $index => $a)
                    <tr>
                        <td>{{ $artikels->firstItem() + $index }}</td>
                        <td class="fw-semibold" style="max-width:300px;white-space:normal;">{{ $a->title }}</td>
                        <td>
                            <span class="badge badge-rs" style="background:rgba(11,110,79,0.1);color:var(--rs-primary);">
                                {{ $a->category }}
                            </span>
                        </td>
                        <td>
                            @if($a->status === 'published')
                                <span class="badge badge-rs" style="background:#10B981;">Published</span>
                            @else
                                <span class="badge badge-rs" style="background:#F59E0B;color:#000;">Draft</span>
                            @endif
                        </td>
                        <td>{{ $a->author }}</td>
                        <td class="text-muted small">{{ $a->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('artikel.show', $a->slug) }}" class="btn btn-sm btn-info text-white" target="_blank" style="border-radius:8px;">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.artikel.edit', $a->id) }}" class="btn btn-sm btn-warning" style="border-radius:8px;">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.artikel.destroy', $a->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" style="border-radius:8px;">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="bi bi-inbox display-6 d-block mb-2" style="opacity:0.3;"></i>
                            Belum ada artikel
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($artikels->hasPages())
    <div class="card-footer border-0 bg-transparent">
        {{ $artikels->links() }}
    </div>
    @endif
</div>
@endsection