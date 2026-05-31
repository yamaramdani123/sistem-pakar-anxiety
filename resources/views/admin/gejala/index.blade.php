@extends('admin.layouts.admin')

@section('title', 'Data Gejala')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="color: var(--rs-dark);">Data Gejala</h4>
    <a href="{{ route('admin.gejala.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Gejala
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Gejala</th>
                        <th>Jumlah Relasi</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($gejalas as $index => $g)
                    <tr>
                        <td>{{ $gejalas->firstItem() + $index }}</td>
                        <td><span class="badge badge-rs" style="background: rgba(11,110,79,0.1); color: var(--rs-primary);">{{ $g->kode_gejala }}</span></td>
                        <td>{{ $g->nama_gejala }}</td>
                        <td><span class="badge badge-rs" style="background: rgba(46,196,182,0.1); color: var(--rs-accent);">{{ $g->basis_pengetahuans_count }}</span></td>
                        <td class="text-muted small">{{ $g->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.gejala.edit', $g->id) }}" class="btn btn-sm btn-warning" style="border-radius:8px;">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.gejala.destroy', $g->id) }}" method="POST" class="d-inline"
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
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-inbox display-6 d-block mb-2" style="opacity:0.3;"></i>
                            Tidak ada data gejala
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($gejalas->hasPages())
    <div class="card-footer border-0 bg-transparent">
        {{ $gejalas->links() }}
    </div>
    @endif
</div>
@endsection