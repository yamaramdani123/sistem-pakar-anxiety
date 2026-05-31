@extends('layouts.user')

@section('title', 'Riwayat Konsultasi')

@section('content')
<div class="page-header text-white py-5">
    <div class="container position-relative" style="z-index:1;">
        <span class="badge bg-white text-dark badge-rs mb-3 px-3 py-2" style="color: var(--rs-primary) !important;">
            <i class="bi bi-clock-history"></i> Riwayat
        </span>
        <h2 class="fw-bold display-5 mb-2">Riwayat Konsultasi</h2>
        <p class="mb-0 lead" style="opacity: 0.9;">The Boys Care — Riwayat diagnosis yang telah Anda lakukan</p>
    </div>
</div>

<div class="container py-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center shadow-sm rounded-4 border-0 py-2">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card content-card shadow-sm mb-4" data-aos="fade-up">
        <div class="card-body p-3">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-muted">Cari Nama/Hasil</label>
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted">Dari Tanggal</label>
                    <input type="date" name="tanggal_mulai" class="form-control form-control-sm" value="{{ request('tanggal_mulai') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted">Sampai Tanggal</label>
                    <input type="date" name="tanggal_selesai" class="form-control form-control-sm" value="{{ request('tanggal_selesai') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        <option value="L" {{ request('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ request('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted">Tingkat Keparahan</label>
                    <select name="tingkat" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        <option value="Normal" {{ request('tingkat') == 'Normal' ? 'selected' : '' }}>Normal</option>
                        <option value="Ringan" {{ request('tingkat') == 'Ringan' ? 'selected' : '' }}>Ringan</option>
                        <option value="Sedang" {{ request('tingkat') == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                        <option value="Berat" {{ request('tingkat') == 'Berat' ? 'selected' : '' }}>Berat</option>
                        <option value="Sangat Berat" {{ request('tingkat') == 'Sangat Berat' ? 'selected' : '' }}>Sangat Berat</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-search"></i> Filter</button>
                    <a href="{{ route('riwayat.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-x-circle"></i> Reset</a>
                </div>
            </form>
        </div>
    </div>

    @if($riwayat->isEmpty())
        <div class="card content-card shadow-sm" data-aos="fade-up" data-aos-delay="100">
            <div class="card-body text-center py-5">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width:80px;height:80px;background: rgba(11,110,79,0.08);">
                    <i class="bi bi-inbox display-4" style="color: var(--rs-primary); opacity: 0.5;"></i>
                </div>
                <h5 class="mt-3 fw-bold" style="color: var(--rs-dark);">Belum Ada Riwayat Konsultasi</h5>
                <p class="text-muted">Anda belum melakukan konsultasi diagnosis. Silakan mulai konsultasi terlebih dahulu.</p>
                <a href="{{ route('konsultasi.index') }}" class="btn btn-primary btn-lg px-5 mt-2 shadow" style="border-radius: 14px;">
                    <i class="bi bi-chat-dots"></i> Mulai Konsultasi
                </a>
            </div>
        </div>
    @else
        <div class="card content-card shadow-sm" data-aos="fade-up" data-aos-delay="100">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-3">No</th>
                                <th>Nama Pasien</th>
                                <th>Usia</th>
                                <th>JK</th>
                                <th>Hasil Diagnosa</th>
                                <th>CF</th>
                                <th>DASS-42</th>
                                <th>Tanggal</th>
                                <th class="text-center pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $severityColors = [
                                    'Normal' => '#10B981',
                                    'Ringan' => '#F59E0B',
                                    'Sedang' => '#F97316',
                                    'Berat' => '#EF4444',
                                    'Sangat Berat' => '#DC2626',
                                ];
                            @endphp
                            @foreach($riwayat as $index => $r)
                            <tr>
                                <td class="ps-3 fw-medium text-muted">{{ $riwayat->firstItem() + $index }}</td>
                                <td class="fw-semibold" style="color: var(--rs-dark);">{{ $r->nama_user }}</td>
                                <td>{{ $r->usia }} thn</td>
                                <td>{{ $r->jenis_kelamin == 'L' ? 'L' : 'P' }}</td>
                                <td>
                                    <span class="badge badge-rs" style="background: rgba(11,110,79,0.12); color: var(--rs-primary);">
                                        {{ $r->hasil_gangguan }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 6px; max-width: 60px;">
                                            <div class="progress-bar" style="width: {{ $r->nilai_cf * 100 }}%; background: var(--rs-primary);"></div>
                                        </div>
                                        <span class="fw-bold small" style="color: var(--rs-primary);">{{ number_format($r->nilai_cf * 100, 0) }}%</span>
                                    </div>
                                </td>
                                <td>
                                    @if($r->dass_depression_score !== null)
                                        <div class="d-flex gap-1 flex-wrap">
                                            @foreach(['depression' => 'Dep', 'anxiety' => 'Anx', 'stress' => 'Str'] as $key => $label)
                                                @php
                                                    $sev = $r->{'dass_' . $key . '_severity'};
                                                    $score = $r->{'dass_' . $key . '_score'};
                                                @endphp
                                                <span class="badge badge-rs px-2" style="background: {{ $severityColors[$sev] ?? '#6B7280' }}; font-size: 9px;" title="{{ $label }}: {{ $score }}/42">
                                                    {{ $label }}:{{ $score }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td><span class="text-muted small">{{ $r->created_at->format('d/m/Y') }}</span></td>
                                <td class="text-center pe-3">
                                    <a href="{{ route('riwayat.show', $r->id) }}" class="btn btn-sm btn-primary badge-rs px-3">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $riwayat->links() }}
        </div>
    @endif
</div>
@endsection