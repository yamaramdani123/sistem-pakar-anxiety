@extends('admin.layouts.admin')

@section('title', 'Laporan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h4 class="fw-bold mb-0" style="color: var(--rs-dark);">Laporan Diagnosa</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.export.excel') }}" class="btn btn-success">
            <i class="bi bi-file-earmark-excel"></i> Export Excel
        </a>
        <a href="{{ route('admin.diagnosa.export-csv') }}" class="btn btn-outline-success">
            <i class="bi bi-file-earmark-spreadsheet"></i> Export CSV
        </a>
        <a href="{{ route('admin.laporan.pdf-all') }}" class="btn btn-danger" target="_blank">
            <i class="bi bi-download"></i> Export Semua PDF
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Hasil</th>
                        <th>Nilai CF</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($diagnosas as $index => $d)
                    <tr>
                        <td>{{ $diagnosas->firstItem() + $index }}</td>
                        <td class="fw-bold">{{ $d->nama_user }}</td>
                        <td><span class="badge badge-rs" style="background: rgba(11,110,79,0.1); color: var(--rs-primary);">{{ $d->hasil_gangguan }}</span></td>
                        <td><span class="fw-bold" style="color: var(--rs-primary);">{{ number_format($d->nilai_cf * 100, 1) }}%</span></td>
                        <td class="text-muted small">{{ $d->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('admin.laporan.pdf', $d->id) }}" class="btn btn-sm btn-danger" style="border-radius:8px;" target="_blank">
                                <i class="bi bi-file-earmark-pdf"></i> PDF
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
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

<div class="card border-0 shadow-sm">
    <div class="card-header fw-bold d-flex align-items-center gap-2 bg-transparent">
        <i class="bi bi-funnel" style="color: var(--rs-primary);"></i>
        Export Berdasarkan Filter
    </div>
    <div class="card-body">
        <form action="{{ route('admin.export.excel-filtered') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select">
                    <option value="">Semua</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Hasil Gangguan</label>
                <input type="text" name="hasil_gangguan" class="form-control" placeholder="Cari gangguan...">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-download"></i> Export Excel
                </button>
                <button type="submit" formaction="{{ route('admin.diagnosa.export-csv-filtered') }}" class="btn btn-outline-success">
                    <i class="bi bi-file-earmark-spreadsheet"></i> Export CSV
                </button>
            </div>
        </form>
    </div>
</div>
@endsection