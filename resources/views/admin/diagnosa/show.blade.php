@extends('admin.layouts.admin')

@section('title', 'Detail Diagnosa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="color: var(--rs-dark);">Detail Diagnosa</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.laporan.pdf', $diagnosa->id) }}" class="btn btn-danger">
            <i class="bi bi-file-earmark-pdf"></i> Export PDF
        </a>
        <a href="{{ route('admin.diagnosa.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header fw-bold d-flex align-items-center gap-2 bg-transparent">
                <i class="bi bi-person" style="color: var(--rs-primary);"></i>
                Data Pasien
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr><td class="text-muted">Nama</td><td class="fw-bold">{{ $diagnosa->nama_user }}</td></tr>
                    <tr><td class="text-muted">Usia</td><td class="fw-bold">{{ $diagnosa->usia }} tahun</td></tr>
                    <tr><td class="text-muted">Jenis Kelamin</td><td class="fw-bold">{{ $diagnosa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
                    <tr><td class="text-muted">Tanggal</td><td class="fw-bold">{{ $diagnosa->created_at->format('d/m/Y H:i') }}</td></tr>
                </table>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header fw-bold d-flex align-items-center gap-2 bg-transparent">
                <i class="bi bi-bar-chart" style="color: var(--rs-primary);"></i>
                Hasil CF
            </div>
            <div class="card-body text-center">
                <h5 class="fw-bold" style="color: var(--rs-primary);">{{ $diagnosa->hasil_gangguan }}</h5>
                <div class="progress mb-2" style="height: 25px; border-radius: 12px;">
                    <div class="progress-bar fw-bold"
                         style="width: {{ $diagnosa->nilai_cf * 100 }}%; background: linear-gradient(135deg, var(--rs-primary), var(--rs-accent)); border-radius: 12px;">
                        {{ number_format($diagnosa->nilai_cf * 100, 1) }}%
                    </div>
                </div>
            </div>
        </div>

        @if($diagnosa->dass_depression_score !== null)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header fw-bold d-flex align-items-center gap-2 bg-transparent">
                <i class="bi bi-clipboard-data" style="color: var(--rs-primary);"></i>
                Skoring DASS-42
            </div>
            <div class="card-body">
                @php
                    $severityColors = [
                        'Normal' => '#10B981',
                        'Ringan' => '#F59E0B',
                        'Sedang' => '#F97316',
                        'Berat' => '#EF4444',
                        'Sangat Berat' => '#DC2626',
                    ];
                    $dassItems = [
                        'depression' => ['Depresi', '#8B5CF6'],
                        'anxiety' => ['Kecemasan', '#EF4444'],
                        'stress' => ['Stres', '#F59E0B'],
                    ];
                @endphp
                @foreach($dassItems as $key => [$label, $color])
                    @php
                        $score = $diagnosa->{'dass_' . $key . '_score'};
                        $severity = $diagnosa->{'dass_' . $key . '_severity'};
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mb-2 p-2 rounded-3" style="background: {{ $color }}08;">
                        <span style="color: {{ $color }}; font-weight:600;">{{ $label }}</span>
                        <div class="d-flex align-items-center gap-2">
                            <strong>{{ $score }}</strong>
                            <span class="badge badge-rs" style="background: {{ $severityColors[$severity] ?? '#6B7280' }};">
                                {{ $severity }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header fw-bold d-flex align-items-center gap-2 bg-transparent">
                <i class="bi bi-list-check" style="color: var(--rs-primary);"></i>
                Detail Jawaban
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Gejala</th>
                                <th>Jawaban</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($diagnosa->detailDiagnosas as $index => $detail)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><span class="badge badge-rs" style="background: rgba(11,110,79,0.1); color: var(--rs-primary);">{{ $detail->gejala->kode_gejala }}</span></td>
                                <td>{{ $detail->gejala->nama_gejala }}</td>
                                <td>
                                    @php
                                        $labels = ['Tidak Pernah', 'Kadang-kadang', 'Sering', 'Sangat Sering'];
                                        $jawaban = (int)$detail->jawaban_user;
                                        $colors = ['#10B981', '#F59E0B', '#EF4444', '#DC2626'];
                                    @endphp
                                    <span class="badge badge-rs" style="background: {{ $colors[$jawaban] ?? '#6B7280' }}; {{ $jawaban == 1 ? 'color:#000;' : '' }}">
                                        {{ $labels[$jawaban] ?? 'Tidak diketahui' }}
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
</div>
@endsection