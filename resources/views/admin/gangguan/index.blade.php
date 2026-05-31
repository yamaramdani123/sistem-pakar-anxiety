@extends('admin.layouts.admin')

@section('title', 'Data Gangguan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="color: var(--rs-dark);">Data Gangguan</h4>
    <a href="{{ route('admin.gangguan.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Gangguan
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
                        <th>Nama Gangguan</th>
                        <th>Jumlah Relasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($gangguans as $index => $g)
                    <tr>
                        <td>{{ $gangguans->firstItem() + $index }}</td>
                        <td><span class="badge badge-rs" style="background: rgba(239,68,68,0.1); color: #EF4444;">{{ $g->kode_gangguan }}</span></td>
                        <td>{{ $g->nama_gangguan }}</td>
                        <td><span class="badge badge-rs" style="background: rgba(46,196,182,0.1); color: var(--rs-accent);">{{ $g->basis_pengetahuans_count }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.gangguan.edit', $g->id) }}" class="btn btn-sm btn-warning" style="border-radius:8px;">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.gangguan.destroy', $g->id) }}" method="POST" class="d-inline"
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
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="bi bi-inbox display-6 d-block mb-2" style="opacity:0.3;"></i>
                            Tidak ada data gangguan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($gangguans->hasPages())
    <div class="card-footer border-0 bg-transparent">
        {{ $gangguans->links() }}
    </div>
    @endif
</div>
@endsection