@extends('layouts.user')

@section('title', 'Detail Riwayat')

@section('content')
<div class="page-header text-white py-5">
    <div class="container">
        <span class="badge bg-white text-dark badge-rs mb-3 px-3 py-2" style="color: var(--rs-primary) !important;">
            <i class="bi bi-file-text"></i> Detail Riwayat
        </span>
        <h2 class="fw-bold display-5 mb-2">Detail Riwayat Konsultasi</h2>
        <p class="mb-0 lead" style="opacity: 0.9;">The Boys Care — Detail lengkap hasil diagnosis {{ $diagnosa->nama_user }}</p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card content-card shadow-sm mb-4 bg-white">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="rounded-3 p-3 me-3" style="background: linear-gradient(135deg, var(--rs-primary), #0A8F7C);">
                            <i class="bi bi-list-check fs-4 text-white"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0" style="color: var(--rs-dark);">Detail Jawaban Konsultasi</h5>
                            <p class="text-muted small mb-0">{{ $diagnosa->detailDiagnosas->count() }} pertanyaan telah dijawab</p>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-3">No</th>
                                    <th>Kode</th>
                                    <th>Gejala</th>
                                    <th class="text-center pe-3">Jawaban</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($diagnosa->detailDiagnosas as $index => $detail)
                                <tr>
                                    <td class="ps-3 text-muted">{{ $index + 1 }}</td>
                                    <td><span class="badge badge-rs" style="background: var(--rs-primary);">{{ $detail->gejala->kode_gejala }}</span></td>
                                    <td>{{ $detail->gejala->nama_gejala }}</td>
                                    <td class="text-center pe-3">
                                        @php
                                            $labels = ['Tidak Pernah', 'Kadang-kadang', 'Sering', 'Sangat Sering'];
                                            $jawaban = (int)$detail->jawaban_user;
                                            $colors = ['#10B981', '#F59E0B', '#EF4444', '#1E293B'];
                                            $textColors = ['text-white', 'text-dark', 'text-white', 'text-white'];
                                        @endphp
                                        <span class="badge badge-rs px-3" style="background: {{ $colors[$jawaban] ?? '#6B7280' }}; {{ $textColors[$jawaban] ?? 'color:#fff' }}">
                                            {{ $labels[$jawaban] ?? '-' }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card content-card shadow-sm mb-4 bg-white">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-person-badge fs-3 me-2" style="color: var(--rs-primary);"></i>
                        <h6 class="fw-bold mb-0" style="color: var(--rs-dark);">Data Pasien</h6>
                    </div>
                    <table class="table table-sm table-borderless">
                        <tr><td class="text-muted ps-0">Nama</td><td class="fw-bold text-end" style="color: var(--rs-dark);">{{ $diagnosa->nama_user }}</td></tr>
                        <tr><td class="text-muted ps-0">Usia</td><td class="fw-bold text-end" style="color: var(--rs-dark);">{{ $diagnosa->usia }} tahun</td></tr>
                        <tr><td class="text-muted ps-0">Jenis Kelamin</td><td class="fw-bold text-end" style="color: var(--rs-dark);">{{ $diagnosa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
                        <tr><td class="text-muted ps-0">Tanggal</td><td class="fw-bold text-end" style="color: var(--rs-dark);">{{ $diagnosa->created_at->format('d/m/Y H:i') }}</td></tr>
                    </table>
                </div>
            </div>

            <div class="card content-card shadow-sm mb-4 bg-white">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-bar-chart fs-3 me-2" style="color: var(--rs-accent);"></i>
                        <h6 class="fw-bold mb-0" style="color: var(--rs-dark);">Hasil Diagnosis (CF)</h6>
                    </div>
                    <div class="text-center">
                        <div class="rounded-3 p-3 mb-3" style="background: rgba(11,110,79,0.06);">
                            <h5 class="fw-bold mb-0" style="color: var(--rs-primary);">{{ $diagnosa->hasil_gangguan }}</h5>
                        </div>
                        <div class="progress mb-2" style="height: 28px;">
                            <div class="progress-bar fw-bold" role="progressbar"
                                 style="width: {{ $diagnosa->nilai_cf * 100 }}%; background: linear-gradient(135deg, var(--rs-primary), var(--rs-accent)); font-size: 13px;">
                                {{ number_format($diagnosa->nilai_cf * 100, 1) }}%
                            </div>
                        </div>
                        <p class="text-muted small mb-0">Tingkat keyakinan sistem</p>
                    </div>
                </div>
            </div>

            @if($diagnosa->dass_depression_score !== null)
            @php
                $severityColors = [
                    'Normal' => '#10B981',
                    'Ringan' => '#F59E0B',
                    'Sedang' => '#F97316',
                    'Berat' => '#EF4444',
                    'Sangat Berat' => '#DC2626',
                ];
                $dassLabels = ['depression' => 'Depresi', 'anxiety' => 'Kecemasan', 'stress' => 'Stres'];
                $dassColors = ['depression' => '#8B5CF6', 'anxiety' => '#EF4444', 'stress' => '#F59E0B'];
            @endphp
            <div class="card content-card shadow-sm mb-4 bg-white">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-clipboard-data fs-3 me-2" style="color: #8B5CF6;"></i>
                        <h6 class="fw-bold mb-0" style="color: var(--rs-dark);">Skoring DASS-42</h6>
                    </div>
                    @foreach(['depression', 'anxiety', 'stress'] as $key)
                        @php
                            $score = $diagnosa->{'dass_' . $key . '_score'};
                            $severity = $diagnosa->{'dass_' . $key . '_severity'};
                        @endphp
                        <div class="d-flex justify-content-between align-items-center mb-2 p-2 rounded-2" style="background: rgba({{ $key == 'depression' ? '139,92,246' : ($key == 'anxiety' ? '239,68,68' : '245,158,11') }},0.06);">
                            <div>
                                <span class="badge badge-rs px-2" style="background: {{ $dassColors[$key] }};">{{ $dassLabels[$key] }}</span>
                            </div>
                            <div class="text-end">
                                <strong>{{ $score }}</strong>
                                <span class="badge badge-rs ms-1 px-2" style="background: {{ $severityColors[$severity] ?? '#6B7280' }}; font-size: 9px;">
                                    {{ $severity }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="d-grid gap-2">
                <a href="{{ route('riwayat.pdf', $diagnosa->id) }}" class="btn btn-danger btn-lg shadow" style="border-radius: 12px;">
                    <i class="bi bi-file-earmark-pdf"></i> Download PDF
                </a>
                <a href="{{ route('konsultasi.index') }}" class="btn btn-primary btn-lg shadow" style="border-radius: 12px;">
                    <i class="bi bi-arrow-repeat"></i> Konsultasi Baru
                </a>
                <a href="{{ route('riwayat.index') }}" class="btn btn-outline-secondary" style="border-radius: 12px;">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
