@extends('admin.layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3" style="animation: fadeInUp 0.5s cubic-bezier(0.22,1,0.36,1) both; animation-delay:0.05s;">
        <div class="card border-0 shadow-sm bg-primary text-white stat-card">
            <div class="card-body d-flex justify-content-between align-items-center p-4">
                <div>
                    <h6 class="mb-0 fw-semibold opacity-75">Total Gejala</h6>
                    <h2 class="fw-bold mb-0 display-6">{{ $totalGejala }}</h2>
                </div>
                <i class="bi bi-clipboard-data fs-1 opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3" style="animation: fadeInUp 0.5s cubic-bezier(0.22,1,0.36,1) both; animation-delay:0.15s;">
        <div class="card border-0 shadow-sm text-white stat-card" style="background: linear-gradient(135deg, #059669, #10B981);">
            <div class="card-body d-flex justify-content-between align-items-center p-4">
                <div>
                    <h6 class="mb-0 fw-semibold opacity-75">Total Gangguan</h6>
                    <h2 class="fw-bold mb-0 display-6">{{ $totalGangguan }}</h2>
                </div>
                <i class="bi bi-exclamation-triangle fs-1 opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3" style="animation: fadeInUp 0.5s cubic-bezier(0.22,1,0.36,1) both; animation-delay:0.25s;">
        <div class="card border-0 shadow-sm text-white stat-card" style="background: linear-gradient(135deg, #D97706, #F59E0B);">
            <div class="card-body d-flex justify-content-between align-items-center p-4">
                <div>
                    <h6 class="mb-0 fw-semibold opacity-75">Basis Pengetahuan</h6>
                    <h2 class="fw-bold mb-0 display-6">{{ $totalBasisPengetahuan }}</h2>
                </div>
                <i class="bi bi-book fs-1 opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3" style="animation: fadeInUp 0.5s cubic-bezier(0.22,1,0.36,1) both; animation-delay:0.35s;">
        <div class="card border-0 shadow-sm text-white stat-card" style="background: linear-gradient(135deg, #0891B2, #06B6D4);">
            <div class="card-body d-flex justify-content-between align-items-center p-4">
                <div>
                    <h6 class="mb-0 fw-semibold opacity-75">Total Diagnosa</h6>
                    <h2 class="fw-bold mb-0 display-6">{{ $totalDiagnosa }}</h2>
                </div>
                <i class="bi bi-people fs-1 opacity-25"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header fw-bold d-flex align-items-center gap-2">
                <i class="bi bi-graph-up" style="color: var(--rs-primary);"></i>
                Statistik Diagnosa Per Bulan ({{ date('Y') }})
            </div>
            <div class="card-body">
                <canvas id="chartBulanan" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header fw-bold d-flex align-items-center gap-2">
                <i class="bi bi-pie-chart" style="color: var(--rs-primary);"></i>
                Distribusi Gangguan
            </div>
            <div class="card-body">
                <canvas id="chartGangguan" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header fw-bold d-flex align-items-center gap-2">
        <i class="bi bi-clock-history" style="color: var(--rs-primary);"></i>
        Diagnosa Terbaru
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Usia</th>
                        <th>Hasil</th>
                        <th>Nilai CF</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($diagnosaTerbaru as $d)
                    <tr>
                        <td class="fw-bold">{{ $d->nama_user }}</td>
                        <td>{{ $d->usia }} thn</td>
                        <td><span class="badge badge-rs" style="background: rgba(11,110,79,0.1); color: var(--rs-primary);">{{ $d->hasil_gangguan }}</span></td>
                        <td><span class="fw-bold" style="color: var(--rs-primary);">{{ number_format($d->nilai_cf * 100, 1) }}%</span></td>
                        <td class="text-muted small">{{ $d->created_at->diffForHumans() }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada diagnosa</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('chartBulanan'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartBulan) !!},
            datasets: [{
                label: 'Jumlah Diagnosa',
                data: {!! json_encode($chartTotal) !!},
                backgroundColor: 'rgba(11, 110, 79, 0.6)',
                borderColor: 'rgba(11, 110, 79, 1)',
                borderWidth: 2,
                borderRadius: 6,
                barPercentage: 0.6,
            }]
        },
        options: {
            responsive: true,
            animation: { duration: 1000, easing: 'easeOutQuart' },
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 11 } } },
                x: { grid: { display: false }, ticks: { font: { size: 11 } } }
            }
        }
    });

    new Chart(document.getElementById('chartGangguan'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($chartLabelGangguan) !!},
            datasets: [{
                data: {!! json_encode($chartGangguan) !!},
                backgroundColor: ['#0B6E4F', '#2EC4B6', '#F59E0B', '#EF4444', '#8B5CF6', '#0D3B4C'],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            cutout: '60%',
            animation: { animateRotate: true, duration: 1200, easing: 'easeOutQuart' },
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { boxWidth: 12, font: { size: 11 }, padding: 12 }
                }
            }
        }
    });
</script>
@endpush