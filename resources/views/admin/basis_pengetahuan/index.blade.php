@extends('admin.layouts.admin')

@section('title', 'Basis Pengetahuan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="color: var(--rs-dark);">Basis Pengetahuan</h4>
    <a href="{{ route('admin.basis-pengetahuan.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Rule
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Gejala</th>
                        <th>Gangguan</th>
                        <th>Nilai CF Pakar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($basisPengetahuans as $index => $bp)
                    <tr>
                        <td>{{ $basisPengetahuans->firstItem() + $index }}</td>
                        <td>
                            <span class="badge badge-rs" style="background: rgba(11,110,79,0.1); color: var(--rs-primary);">{{ $bp->gejala->kode_gejala ?? '-' }}</span>
                            {{ $bp->gejala->nama_gejala ?? '-' }}
                        </td>
                        <td>
                            <span class="badge badge-rs" style="background: rgba(239,68,68,0.1); color: #EF4444;">{{ $bp->gangguan->kode_gangguan ?? '-' }}</span>
                            {{ $bp->gangguan->nama_gangguan ?? '-' }}
                        </td>
                        <td><span class="badge badge-rs" style="background: rgba(59,130,246,0.1); color: #3B82F6;">{{ $bp->nilai_cf_pakar }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.basis-pengetahuan.edit', $bp->id) }}" class="btn btn-sm btn-warning" style="border-radius:8px;">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.basis-pengetahuan.destroy', $bp->id) }}" method="POST" class="d-inline"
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
                            Tidak ada data basis pengetahuan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($basisPengetahuans->hasPages())
    <div class="card-footer border-0 bg-transparent">
        {{ $basisPengetahuans->links() }}
    </div>
    @endif
</div>
@endsection