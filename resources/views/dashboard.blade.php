@extends('layouts.user')
@section('title', 'Dashboard')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            @if(auth()->user()->isAdmin())
            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-body p-5">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div>
                            <h4 class="fw-bold" style="color: var(--rs-dark);">Selamat datang, {{ auth()->user()->name }}!</h4>
                            <p class="text-muted mb-0">Anda login sebagai <strong>Administrator</strong></p>
                        </div>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary px-4 py-2 rounded-3" style="background: var(--rs-primary); border: none;">
                            <i class="bi bi-speedometer2 me-1"></i> Admin Panel
                        </a>
                    </div>
                </div>
            </div>
            @else
            <div class="card shadow-sm border-0 rounded-4 mb-4" data-aos="fade-up">
                <div class="card-body p-5">
                    <div class="d-flex align-items-center gap-4 flex-wrap">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                              style="width:72px;height:72px;background:linear-gradient(135deg,var(--rs-primary),var(--rs-accent));color:#fff;font-size:28px;font-weight:700;">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </span>
                        <div class="flex-grow-1">
                            <h4 class="fw-bold mb-1" style="color: var(--rs-dark);">Selamat datang, {{ auth()->user()->name }}!</h4>
                            <p class="text-muted mb-0">Pantau perkembangan kesehatan mental Anda di sini</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('konsultasi.index') }}" class="btn btn-primary btn-lg rounded-3 shadow-sm">
                                <i class="bi bi-chat-dots me-1"></i> Konsultasi
                            </a>
                            <a href="{{ route('riwayat.index') }}" class="btn btn-lg rounded-3" style="background:#F1F5F9;color:var(--rs-dark);">
                                <i class="bi bi-clock-history me-1"></i> Riwayat
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            @if($riwayat->count() > 0)
            @if($selfHelps->isNotEmpty())
            <div class="card shadow-sm border-0 rounded-4 mb-4" data-aos="fade-up">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="rounded-3 p-2 d-flex align-items-center justify-content-center" style="background:rgba(239,68,68,0.1);width:40px;height:40px;">
                            <i class="bi bi-heart-pulse" style="color:#EF4444;"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0" style="color:var(--rs-dark);">Rekomendasi Self-Help</h5>
                            <p class="text-muted small mb-0">Berdasarkan diagnosa terakhir: {{ $riwayat->last()->hasil_gangguan }}</p>
                        </div>
                    </div>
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
            </div>
            @endif

            <div class="card shadow-sm border-0 rounded-4 mb-4" data-aos="fade-up">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-4">
                        <div class="rounded-3 p-2 d-flex align-items-center justify-content-center" style="background:rgba(11,110,79,0.1);width:40px;height:40px;">
                            <i class="bi bi-graph-up" style="color:var(--rs-primary);"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0" style="color:var(--rs-dark);">Grafik Perkembangan</h5>
                            <p class="text-muted small mb-0">Perubahan tingkat keyakinan (CF) dari waktu ke waktu</p>
                        </div>
                    </div>
                    <canvas id="progressChart" height="100"></canvas>
                </div>
            </div>

            <div class="card shadow-sm border-0 rounded-4 mb-4" data-aos="fade-up">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-4">
                        <div class="rounded-3 p-2 d-flex align-items-center justify-content-center" style="background:rgba(139,92,246,0.1);width:40px;height:40px;">
                            <i class="bi bi-bar-chart-line" style="color:#8B5CF6;"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0" style="color:var(--rs-dark);">Skor DASS-42</h5>
                            <p class="text-muted small mb-0">Perubahan skor Depresi, Kecemasan, dan Stres</p>
                        </div>
                    </div>
                    <canvas id="dassChart" height="100"></canvas>
                </div>
            </div>

            <div class="card shadow-sm border-0 rounded-4" data-aos="fade-up">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="rounded-3 p-2 d-flex align-items-center justify-content-center" style="background:rgba(46,196,182,0.1);width:40px;height:40px;">
                            <i class="bi bi-clock-history" style="color:var(--rs-accent);"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0" style="color:var(--rs-dark);">Riwayat Diagnosa</h5>
                            <p class="text-muted small mb-0">{{ $riwayat->count() }} kali konsultasi</p>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Hasil</th>
                                    <th>CF</th>
                                    <th>Depresi</th>
                                    <th>Kecemasan</th>
                                    <th>Stres</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($riwayat->reverse() as $r)
                                <tr>
                                    <td class="text-muted small">{{ $r->created_at->format('d/m/Y') }}</td>
                                    <td><span class="badge badge-rs" style="background:rgba(11,110,79,0.1);color:var(--rs-primary);">{{ $r->hasil_gangguan }}</span></td>
                                    <td><span class="fw-bold" style="color:var(--rs-primary);">{{ round($r->nilai_cf * 100, 1) }}%</span></td>
                                    <td><span class="badge badge-rs" style="background:#8B5CF6;">{{ $r->dass_depression_score ?? '-' }}</span></td>
                                    <td><span class="badge badge-rs" style="background:#EF4444;">{{ $r->dass_anxiety_score ?? '-' }}</span></td>
                                    <td><span class="badge badge-rs" style="background:#F59E0B;color:#000;">{{ $r->dass_stress_score ?? '-' }}</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @else
            <div class="card shadow-sm border-0 rounded-4" data-aos="fade-up">
                <div class="card-body p-5 text-center">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width:80px;height:80px;background:rgba(11,110,79,0.08);">
                        <i class="bi bi-activity display-5" style="color:var(--rs-primary);opacity:0.5;"></i>
                    </div>
                    <h4 class="fw-bold mb-2" style="color:var(--rs-dark);">Belum Ada Data Konsultasi</h4>
                    <p class="text-muted mb-4">Mulai konsultasi untuk melihat grafik perkembangan kesehatan mental Anda.</p>
                    <a href="{{ route('konsultasi.index') }}" class="btn btn-primary btn-lg px-5 shadow-sm" style="border-radius:14px;">
                        <i class="bi bi-chat-dots me-1"></i> Mulai Konsultasi
                    </a>
                </div>
            </div>
            @endif
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    @if($riwayat->count() > 0)
    new Chart(document.getElementById('progressChart'), {
        type: 'line',
        data: {
            labels: {!! $chartLabels !!},
            datasets: [{
                label: 'Tingkat Keyakinan (CF)',
                data: {!! $chartCf !!},
                borderColor: '#0B6E4F',
                backgroundColor: 'rgba(11,110,79,0.08)',
                borderWidth: 3,
                pointBackgroundColor: '#0B6E4F',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 8,
                tension: 0.35,
                fill: true,
            }]
        },
        options: {
            responsive: true,
            animation: { duration: 1000, easing: 'easeOutQuart' },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(ctx) { return ctx.parsed.y + '%'; }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: { callback: function(v) { return v + '%'; }, font: { size: 11 } },
                    grid: { color: 'rgba(0,0,0,0.04)' }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 10 } }
                }
            }
        }
    });

    new Chart(document.getElementById('dassChart'), {
        type: 'line',
        data: {
            labels: {!! $chartLabels !!},
            datasets: [
                {
                    label: 'Depresi',
                    data: {!! $chartDepression !!},
                    borderColor: '#8B5CF6',
                    backgroundColor: 'rgba(139,92,246,0.06)',
                    borderWidth: 2,
                    pointBackgroundColor: '#8B5CF6',
                    pointRadius: 4,
                    tension: 0.35,
                    fill: true,
                },
                {
                    label: 'Kecemasan',
                    data: {!! $chartAnxiety !!},
                    borderColor: '#EF4444',
                    backgroundColor: 'rgba(239,68,68,0.06)',
                    borderWidth: 2,
                    pointBackgroundColor: '#EF4444',
                    pointRadius: 4,
                    tension: 0.35,
                    fill: true,
                },
                {
                    label: 'Stres',
                    data: {!! $chartStress !!},
                    borderColor: '#F59E0B',
                    backgroundColor: 'rgba(245,158,11,0.06)',
                    borderWidth: 2,
                    pointBackgroundColor: '#F59E0B',
                    pointRadius: 4,
                    tension: 0.35,
                    fill: true,
                }
            ]
        },
        options: {
            responsive: true,
            animation: { duration: 1000, easing: 'easeOutQuart' },
            plugins: {
                legend: {
                    position: 'top',
                    labels: { boxWidth: 12, font: { size: 11 }, padding: 12 }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 42,
                    ticks: { stepSize: 7, font: { size: 11 } },
                    grid: { color: 'rgba(0,0,0,0.04)' }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 10 } }
                }
            }
        }
    });
    @endif
});
</script>
@endpush