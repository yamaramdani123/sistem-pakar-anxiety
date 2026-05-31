@extends('layouts.user')

@section('title', 'Hasil Diagnosis')

@section('content')
<div class="text-white py-5" style="background: linear-gradient(135deg, var(--rs-dark), #0B6E4F); position: relative; overflow: hidden;">
    <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 30% 50%, rgba(46,196,182,0.12) 0%, transparent 50%);"></div>
    <div class="container position-relative" style="z-index:1;">
        <span class="badge bg-white text-dark badge-rs mb-3 px-3 py-2" style="color: var(--rs-primary) !important;" data-aos="fade-down">
            <i class="bi bi-check-circle"></i> Hasil Diagnosis
        </span>
        <h2 class="fw-bold display-5 mb-2" data-aos="fade-up">Diagnosis Berhasil Diproses</h2>
        <p class="mb-0 lead" style="opacity: 0.9;" data-aos="fade-up" data-aos-delay="100">The Boys Care — Berikut hasil diagnosis berdasarkan jawaban Anda</p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card content-card shadow-sm mb-4" data-aos="fade-up">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="d-flex align-items-center">
                            <div class="rounded-3 p-3 me-3" style="background: linear-gradient(135deg, var(--rs-primary), #0A8F7C);">
                                <i class="bi bi-file-text fs-4 text-white"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0" style="color: var(--rs-dark);">Hasil Diagnosis Tertinggi</h5>
                                <p class="text-muted small mb-0">Kode: {{ $tertinggi['kode_gangguan'] }}</p>
                            </div>
                        </div>
                        <span class="badge badge-rs px-3 py-2 fs-6" style="background: var(--rs-primary);">{{ $tertinggi['kode_gangguan'] }}</span>
                    </div>

                    <div class="text-center mb-4" data-aos="zoom-in" data-aos-delay="200">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                             style="width:80px;height:80px;background: {{ $tertinggi['tingkat'] == 'Berat' ? 'rgba(239,68,68,0.1)' : ($tertinggi['tingkat'] == 'Sedang' ? 'rgba(245,158,11,0.1)' : 'rgba(16,185,129,0.1)') }};">
                            <i class="bi bi-{{ $tertinggi['tingkat'] == 'Berat' ? 'exclamation-triangle' : ($tertinggi['tingkat'] == 'Sedang' ? 'exclamation-circle' : 'check-circle') }} display-5"
                               style="color: {{ $tertinggi['tingkat'] == 'Berat' ? '#EF4444' : ($tertinggi['tingkat'] == 'Sedang' ? '#F59E0B' : '#10B981') }};"></i>
                        </div>
                        <h3 class="fw-bold mb-2" style="color: {{ $tertinggi['tingkat'] == 'Berat' ? '#EF4444' : ($tertinggi['tingkat'] == 'Sedang' ? '#F59E0B' : '#10B981') }};">
                            {{ $tertinggi['nama_gangguan'] }}
                        </h3>
                        <p class="text-muted">Tingkat: <strong>{{ $tertinggi['tingkat'] }}</strong></p>
                    </div>

                    <div class="mb-4 p-4 rounded-3" style="background: var(--rs-primary-light);" data-aos="fade-up" data-aos-delay="100">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-semibold" style="color: var(--rs-dark);">Tingkat Keyakinan Sistem (CF)</span>
                            <span class="fw-bold fs-5" style="color: var(--rs-primary);" id="cfScore">{{ $tertinggi['persentase'] }}%</span>
                        </div>
                        <div class="progress" style="height: 32px;">
                            @php
                                $barClass = $tertinggi['tingkat'] == 'Berat' ? '#EF4444' : ($tertinggi['tingkat'] == 'Sedang' ? '#F59E0B' : '#10B981');
                            @endphp
                            <div class="progress-bar fw-bold" role="progressbar"
                                 id="cfProgressBar"
                                 style="width: 0%; font-size: 14px; background: {{ $barClass }}; transition: width 1.5s cubic-bezier(0.22, 1, 0.36, 1);">
                                {{ $tertinggi['persentase'] }}%
                            </div>
                        </div>
                    </div>

                    @if(isset($dass))
                    <div class="mb-4 p-4 rounded-3" style="background: rgba(139,92,246,0.06);" data-aos="fade-up" data-aos-delay="200">
                        <h6 class="fw-bold mb-3" style="color: var(--rs-dark);">
                            <i class="bi bi-bar-chart-line me-1" style="color: var(--rs-primary);"></i>
                            Skoring DASS-42
                        </h6>
                        <div class="row g-3">
                            @php
                                $dassConfig = [
                                    'depression' => ['label' => 'Depresi', 'color' => '#8B5CF6', 'bg' => 'rgba(139,92,246,0.08)'],
                                    'anxiety' => ['label' => 'Kecemasan', 'color' => '#EF4444', 'bg' => 'rgba(239,68,68,0.06)'],
                                    'stress' => ['label' => 'Stres', 'color' => '#F59E0B', 'bg' => 'rgba(245,158,11,0.06)'],
                                ];
                                $severityColors = [
                                    'Normal' => '#10B981',
                                    'Ringan' => '#F59E0B',
                                    'Sedang' => '#F97316',
                                    'Berat' => '#EF4444',
                                    'Sangat Berat' => '#DC2626',
                                ];
                            @endphp
                            @foreach(['depression', 'anxiety', 'stress'] as $key)
                                @php $cfg = $dassConfig[$key]; @endphp
                                <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 + 300 }}">
                                    <div class="p-3 rounded-3 text-center h-100" style="background: {{ $cfg['bg'] }};">
                                        <span class="badge badge-rs mb-2" style="background: {{ $cfg['color'] }};">{{ $cfg['label'] }}</span>
                                        <div class="display-6 fw-bold mb-0 score-animate" style="color: {{ $cfg['color'] }};" data-target="{{ $dass[$key]['score'] }}">0</div>
                                        <small class="text-muted">/ 42</small>
                                        <div class="mt-2">
                                            <span class="badge badge-rs px-3 py-1"
                                                  style="background: {{ $severityColors[$dass[$key]['severity']] ?? '#6B7280' }}; color: #fff;">
                                                {{ $dass[$key]['severity'] }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <div class="alert d-flex align-items-start p-4 rounded-3" data-aos="fade-up" data-aos-delay="300"
                         style="background: {{ $tertinggi['tingkat'] == 'Berat' ? '#FEF2F2' : ($tertinggi['tingkat'] == 'Sedang' ? '#FFFBEB' : '#F0FDF4') }}; border-left: 4px solid {{ $barClass }};">
                        <i class="bi bi-info-circle fs-5 me-2 flex-shrink-0 mt-1" style="color: {{ $barClass }};"></i>
                        <div class="text-muted">
                            @if($tertinggi['tingkat'] == 'Berat')
                                <strong>Perhatian!</strong> Anda menunjukkan tingkat <strong>{{ $tertinggi['nama_gangguan'] }}</strong> yang tinggi. Kami sangat menyarankan Anda segera berkonsultasi dengan psikiater atau psikolog klinis di The Boys Care.
                            @elseif($tertinggi['tingkat'] == 'Sedang')
                                <strong>Perlu Diwaspadai.</strong> Anda memiliki tingkat <strong>{{ $tertinggi['nama_gangguan'] }}</strong> yang sedang. Terapkan solusi yang disarankan dan pertimbangkan konsultasi dengan tenaga profesional.
                            @else
                                <strong>Hasil Ringan.</strong> Anda memiliki tingkat <strong>{{ $tertinggi['nama_gangguan'] }}</strong> yang ringan. Tetap jaga kesehatan mental Anda dengan pola hidup sehat dan rutin melakukan deteksi dini.
                            @endif
                        </div>
                    </div>

                    <div class="mt-4" data-aos="fade-up">
                        <h5 class="fw-bold" style="color: var(--rs-dark);"><i class="bi bi-info-circle" style="color: var(--rs-primary);"></i> Deskripsi</h5>
                        <p class="text-muted lh-lg">{{ $tertinggi['deskripsi'] }}</p>
                    </div>

                    @if($selfHelps->isNotEmpty())
                    <div class="mt-4" data-aos="fade-up" data-aos-delay="100">
                        <h5 class="fw-bold mb-3" style="color: var(--rs-dark);">
                            <i class="bi bi-heart-pulse" style="color: #EF4444;"></i>
                            Rekomendasi Self-Help
                        </h5>
                        <div class="row g-3">
                            @foreach($selfHelps as $sh)
                            <div class="col-md-6">
                                <div class="d-flex align-items-start p-3 rounded-3 h-100 border"
                                     style="background:rgba(11,110,79,0.03);border-color:rgba(11,110,79,0.1) !important;">
                                    <div class="me-3">
                                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                                              style="width:42px;height:42px;background:rgba(11,110,79,0.1);font-size:20px;">
                                            @php
                                                $tipeIcons = [
                                                    'tip' => 'bi-lightbulb',
                                                    'exercise' => 'bi-activity',
                                                    'video' => 'bi-play-circle',
                                                    'article' => 'bi-file-text',
                                                    'resource' => 'bi-link-45deg',
                                                ];
                                                $icon = $sh->icon ?: ($tipeIcons[$sh->tipe] ?? 'bi-heart-pulse');
                                            @endphp
                                            <i class="bi {{ $icon }}" style="color:var(--rs-primary);"></i>
                                        </span>
                                    </div>
                                    <div class="flex-grow-1 min-w-0">
                                        <h6 class="fw-bold mb-1" style="color:var(--rs-dark);font-size:0.9rem;">{{ $sh->judul }}</h6>
                                        <p class="text-muted small mb-2" style="line-height:1.4;">{{ $sh->deskripsi }}</p>
                                        @if($sh->link)
                                            <a href="{{ $sh->link }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-3" style="font-size:0.8rem;">
                                                <i class="bi bi-box-arrow-up-right"></i> Pelajari
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <div class="mt-4" data-aos="fade-up" data-aos-delay="150">
                        <h5 class="fw-bold" style="color: var(--rs-dark);"><i class="bi bi-lightbulb" style="color: #F59E0B;"></i> Solusi & Saran</h5>
                        <div class="text-muted lh-lg">{!! nl2br(e($tertinggi['solusi'])) !!}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card content-card shadow-sm mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-3 p-2 me-2" style="background: linear-gradient(135deg, var(--rs-primary), var(--rs-accent));">
                            <i class="bi bi-person-badge fs-5 text-white"></i>
                        </div>
                        <h6 class="fw-bold mb-0" style="color: var(--rs-dark);">Data Pasien</h6>
                    </div>
                    <table class="table table-sm table-borderless">
                        <tr><td class="text-muted ps-0">Nama</td><td class="fw-bold text-end" style="color: var(--rs-dark);">{{ $nama_user }}</td></tr>
                        <tr><td class="text-muted ps-0">Usia</td><td class="fw-bold text-end" style="color: var(--rs-dark);">{{ $usia }} tahun</td></tr>
                        <tr><td class="text-muted ps-0">Jenis Kelamin</td><td class="fw-bold text-end" style="color: var(--rs-dark);">{{ $jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
                        <tr><td class="text-muted ps-0">Tanggal</td><td class="fw-bold text-end" style="color: var(--rs-dark);">{{ now()->format('d/m/Y H:i') }}</td></tr>
                    </table>
                </div>
            </div>

            <div class="card content-card shadow-sm mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-3 p-2 me-2" style="background: linear-gradient(135deg, var(--rs-accent), var(--rs-primary));">
                            <i class="bi bi-bar-chart fs-5 text-white"></i>
                        </div>
                        <h6 class="fw-bold mb-0" style="color: var(--rs-dark);">Semua Hasil (CF)</h6>
                    </div>
                    @foreach($hasil as $h)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <div>
                                <span class="badge badge-rs me-1" style="background: var(--rs-primary);">{{ $h['kode_gangguan'] }}</span>
                                <small class="fw-medium" style="color: var(--rs-dark);">{{ $h['nama_gangguan'] }}</small>
                            </div>
                            <span class="badge badge-rs" style="background: {{ $h['tingkat'] == 'Berat' ? '#EF4444' : ($h['tingkat'] == 'Sedang' ? '#F59E0B' : '#10B981') }}; {{ $h['tingkat'] == 'Sedang' ? 'color:#000;' : '' }}">
                                {{ $h['persentase'] }}%
                            </span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar cf-item-bar" role="progressbar"
                                 style="width: 0%; background: {{ $h['tingkat'] == 'Berat' ? '#EF4444' : ($h['tingkat'] == 'Sedang' ? '#F59E0B' : '#10B981') }}; transition: width 1s cubic-bezier(0.22, 1, 0.36, 1);"
                                 data-target="{{ $h['persentase'] }}">
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            @if(isset($dass))
            <div class="card content-card shadow-sm mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-3 p-2 me-2" style="background: linear-gradient(135deg, #8B5CF6, #6D28D9);">
                            <i class="bi bi-graph-up fs-5 text-white"></i>
                        </div>
                        <h6 class="fw-bold mb-0" style="color: var(--rs-dark);">Grafik DASS-42</h6>
                    </div>
                    <canvas id="radarChart" height="250"></canvas>
                </div>
            </div>
            @endif

            <div class="d-grid gap-2" data-aos="fade-up" data-aos-delay="400">
                <a href="{{ route('riwayat.pdf', $diagnosa_id) }}" class="btn btn-danger btn-lg shadow" style="border-radius: 14px;">
                    <i class="bi bi-file-earmark-pdf"></i> Download PDF
                </a>
                <a href="{{ route('riwayat.show', $diagnosa_id) }}" class="btn btn-outline-primary btn-lg" style="border-radius: 14px;">
                    <i class="bi bi-eye"></i> Lihat Detail Riwayat
                </a>
                <a href="{{ route('konsultasi.index') }}" class="btn btn-primary btn-lg shadow" style="border-radius: 14px;">
                    <i class="bi bi-arrow-repeat"></i> Konsultasi Lagi
                </a>
                <a href="{{ route('home') }}" class="btn btn-outline-secondary" style="border-radius: 14px;">
                    <i class="bi bi-house"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            document.getElementById('cfProgressBar').style.width = '{{ $tertinggi["persentase"] }}%';

            document.querySelectorAll('.cf-item-bar').forEach(function(bar) {
                bar.style.width = bar.dataset.target + '%';
            });

            document.querySelectorAll('.score-animate').forEach(function(el) {
                const target = parseInt(el.dataset.target);
                const duration = 1000;
                const step = Math.max(1, Math.floor(target / 40));
                let current = 0;
                const timer = setInterval(function() {
                    current += step;
                    if (current >= target) {
                        el.textContent = target;
                        clearInterval(timer);
                    } else {
                        el.textContent = current;
                    }
                }, duration / 40);
            });
        }, 500);
    });

    @if(isset($dass))
    setTimeout(function() {
        new Chart(document.getElementById('radarChart'), {
            type: 'radar',
            data: {
                labels: ['Depresi', 'Kecemasan', 'Stres'],
                datasets: [{
                    label: 'Skor DASS-42',
                    data: [{{ $dass['depression']['score'] }}, {{ $dass['anxiety']['score'] }}, {{ $dass['stress']['score'] }}],
                    backgroundColor: 'rgba(139, 92, 246, 0.12)',
                    borderColor: '#8B5CF6',
                    borderWidth: 2,
                    pointBackgroundColor: ['#8B5CF6', '#EF4444', '#F59E0B'],
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                animation: {
                    duration: 1500,
                    easing: 'easeOutQuart'
                },
                scales: {
                    r: {
                        beginAtZero: true,
                        max: 42,
                        ticks: {
                            stepSize: 7,
                            font: { size: 10 }
                        },
                        grid: { color: 'rgba(0,0,0,0.06)' },
                        angleLines: { color: 'rgba(0,0,0,0.06)' },
                        pointLabels: { font: { size: 12, weight: 'bold' } }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }, 700);
    @endif
</script>
@endpush