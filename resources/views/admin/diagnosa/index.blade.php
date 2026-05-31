@extends('admin.layouts.admin')

@section('title', 'Hasil Diagnosa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h4 class="fw-bold mb-0" style="color: var(--rs-dark);">Data Hasil Diagnosa</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.diagnosa.export-csv') }}" class="btn btn-success">
            <i class="bi bi-file-earmark-excel"></i> Export Semua CSV
        </a>
        <button class="btn btn-outline-success" data-bs-toggle="collapse" data-bs-target="#filterExport">
            <i class="bi bi-funnel"></i> Export Filter
        </button>
    </div>
</div>

<div class="collapse mb-4" id="filterExport">
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.diagnosa.export-csv-filtered') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Hasil Gangguan</label>
                    <input type="text" name="hasil_gangguan" class="form-control form-control-sm" placeholder="Cari gangguan...">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="bi bi-download"></i> Export CSV
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Usia</th>
                        <th>JK</th>
                        <th>Hasil Diagnosa</th>
                        <th>Nilai CF</th>
                        <th>DASS Dep</th>
                        <th>DASS Anx</th>
                        <th>DASS Str</th>
                        <th>Jml Gejala</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($diagnosas as $index => $d)
                    @php
                        $sevColors = [
                            'Normal' => '#10B981', 'Ringan' => '#F59E0B', 'Sedang' => '#F97316',
                            'Berat' => '#EF4444', 'Sangat Berat' => '#DC2626',
                        ];
                    @endphp
                    <tr>
                        <td>{{ $diagnosas->firstItem() + $index }}</td>
                        <td class="fw-bold">{{ $d->nama_user }}</td>
                        <td>{{ $d->usia }} thn</td>
                        <td>{{ $d->jenis_kelamin }}</td>
                        <td><span class="badge badge-rs" style="background: rgba(11,110,79,0.1); color: var(--rs-primary);">{{ $d->hasil_gangguan }}</span></td>
                        <td><span class="fw-bold" style="color: var(--rs-primary);">{{ number_format($d->nilai_cf * 100, 1) }}%</span></td>
                        <td>
                            @if($d->dass_depression_score !== null)
                                <span class="badge badge-rs" style="background: {{ $sevColors[$d->dass_depression_severity] ?? '#6B7280' }};">
                                    {{ $d->dass_depression_score }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($d->dass_anxiety_score !== null)
                                <span class="badge badge-rs" style="background: {{ $sevColors[$d->dass_anxiety_severity] ?? '#6B7280' }};">
                                    {{ $d->dass_anxiety_score }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($d->dass_stress_score !== null)
                                <span class="badge badge-rs" style="background: {{ $sevColors[$d->dass_stress_severity] ?? '#6B7280' }};">
                                    {{ $d->dass_stress_score }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td><span class="badge badge-rs" style="background: rgba(46,196,182,0.1); color: var(--rs-accent);">{{ $d->detail_diagnosas_count }}</span></td>
                        <td class="text-muted small">{{ $d->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.diagnosa.show', $d->id) }}" class="btn btn-sm btn-primary" style="border-radius:8px;">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <form action="{{ route('admin.diagnosa.destroy', $d->id) }}" method="POST" class="d-inline"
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
                        <td colspan="12" class="text-center text-muted py-5">
                            <i class="bi bi-inbox display-6 d-block mb-2" style="opacity:0.3;"></i>
                            Belum ada data diagnosa
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($diagnosas->hasPages())
    <div class="card-footer border-0 bg-transparent">
        {{ $diagnosas->links() }}
    </div>
    @endif
</div>
@endsection