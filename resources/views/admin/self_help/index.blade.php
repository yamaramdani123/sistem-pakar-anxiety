@extends('admin.layouts.admin')

@section('title', 'Self-Help')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="color: var(--rs-dark);">Rekomendasi Self-Help</h4>
    <a href="{{ route('admin.self_help.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Rekomendasi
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
                        <th>Tipe</th>
                        <th>Gangguan Terkait</th>
                        <th>Urutan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($selfHelps as $index => $sh)
                    <tr>
                        <td>{{ $selfHelps->firstItem() + $index }}</td>
                        <td class="fw-semibold">
                            @if($sh->icon) <i class="bi {{ $sh->icon }} me-1"></i> @endif
                            {{ $sh->judul }}
                        </td>
                        <td>
                            @php
                                $tipeColors = [
                                    'tip' => ['bg' => 'rgba(16,185,129,0.1)', 'color' => '#10B981'],
                                    'exercise' => ['bg' => 'rgba(139,92,246,0.1)', 'color' => '#8B5CF6'],
                                    'video' => ['bg' => 'rgba(239,68,68,0.1)', 'color' => '#EF4444'],
                                    'article' => ['bg' => 'rgba(245,158,11,0.1)', 'color' => '#F59E0B'],
                                    'resource' => ['bg' => 'rgba(59,130,246,0.1)', 'color' => '#3B82F6'],
                                ];
                                $c = $tipeColors[$sh->tipe] ?? ['bg' => 'rgba(0,0,0,0.05)', 'color' => '#6B7280'];
                            @endphp
                            <span class="badge badge-rs" style="background:{{ $c['bg'] }};color:{{ $c['color'] }};">
                                {{ ucfirst($sh->tipe) }}
                            </span>
                        </td>
                        <td>
                            @foreach($sh->gangguans as $g)
                                <span class="badge badge-rs me-1" style="background:var(--rs-primary);">{{ $g->kode_gangguan }}</span>
                            @endforeach
                        </td>
                        <td class="text-muted small">{{ $sh->urutan }}</td>
                        <td>
                            @if($sh->is_active)
                                <span class="badge badge-rs" style="background:#10B981;">Active</span>
                            @else
                                <span class="badge badge-rs" style="background:#EF4444;">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.self_help.edit', $sh->id) }}" class="btn btn-sm btn-warning" style="border-radius:8px;">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.self_help.destroy', $sh->id) }}" method="POST" class="d-inline"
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
                            Belum ada rekomendasi self-help
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($selfHelps->hasPages())
    <div class="card-footer border-0 bg-transparent">
        {{ $selfHelps->links() }}
    </div>
    @endif
</div>
@endsection