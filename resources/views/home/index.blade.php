@extends('layouts.user')

@section('title', 'Beranda')

@section('content')
<div class="hero-section text-white" style="background: linear-gradient(135deg, rgba(13,59,76,0.85) 0%, rgba(11,110,79,0.75) 50%, rgba(10,143,124,0.7) 100%), url('https://images.unsplash.com/photo-1551836022-d5d88e9218df?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center 30%;">
    <div class="hero-shapes">
        <div class="hero-shape" style="background:rgba(255,255,255,0.06);"></div>
        <div class="hero-shape" style="background:rgba(255,255,255,0.04);"></div>
        <div class="hero-shape" style="background:rgba(255,255,255,0.05);"></div>
    </div>
    <div class="container text-center position-relative" style="z-index:1;">
        <div class="animate-fade-in-up" style="animation-delay:0.1s;">
            <span class="badge bg-white text-dark badge-rs mb-3 px-4 py-2 fs-6 shadow-sm" style="color: var(--rs-primary) !important; backdrop-filter: blur(10px);">
                <i class="bi bi-heart-pulse me-1"></i> The Boys Care
            </span>
        </div>
        <h1 class="display-4 fw-bold mb-3 animate-slide-up" style="animation-delay:0.2s; letter-spacing: -1px; text-shadow: 0 2px 10px rgba(0,0,0,0.15);">
            Deteksi Dini <br class="d-md-none"><span class="gradient-text" style="-webkit-text-fill-color: #fff;">Gangguan Kecemasan</span> & Stres
        </h1>
        <p class="lead mb-4 mx-auto animate-fade-in-up" style="animation-delay:0.35s; max-width: 620px; opacity: 0.9;">Sistem pakar berbasis metode <strong>Certainty Factor</strong> dan <strong>Skoring DASS-42</strong> untuk membantu Anda mengetahui kondisi kesehatan mental secara mandiri, akurat, dan nyaman.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap animate-fade-in-up" style="animation-delay:0.5s;">
            <a href="{{ route('konsultasi.index') }}" class="btn btn-light btn-lg px-5 shadow" style="border-radius: 14px;">
                <i class="bi bi-chat-dots"></i> Mulai Konsultasi
            </a>
            <a href="{{ route('informasi') }}" class="btn btn-outline-light btn-lg px-5" style="border-radius: 14px; border-width: 2px; backdrop-filter: blur(4px);">
                <i class="bi bi-info-circle"></i> Informasi Lengkap
            </a>
        </div>
    </div>
</div>

<div class="container" style="margin-top: -50px; position: relative; z-index: 2;">
    <div class="row g-4">
    <div class="col-md-4 animate-scale-in" style="animation-delay:0.15s;">
                <div class="card stat-card shadow-sm h-100 card-highlight">
                    <div class="card-body text-center p-4">
                        <div class="icon-wrap" style="background: rgba(11,110,79,0.1);">
                            <i class="bi bi-clipboard-data fs-3" style="color: var(--rs-primary);"></i>
                        </div>
                        <h5 class="fw-semibold mb-1" style="color: var(--rs-dark);">Gejala Terdaftar</h5>
                        <p class="display-5 fw-bold mb-1 counter" data-target="{{ $totalGejala }}" style="color: var(--rs-primary);">0</p>
                        <p class="text-muted small mb-0">Gejala berdasarkan standar DASS-42</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 animate-scale-in" style="animation-delay:0.3s;">
                <div class="card stat-card shadow-sm h-100 card-highlight">
                    <div class="card-body text-center p-4">
                        <div class="icon-wrap" style="background: rgba(46,196,182,0.1);">
                            <i class="bi bi-exclamation-triangle fs-3" style="color: var(--rs-accent);"></i>
                        </div>
                        <h5 class="fw-semibold mb-1" style="color: var(--rs-dark);">Kategori Gangguan</h5>
                        <p class="display-5 fw-bold mb-1 counter" data-target="{{ $totalGangguan }}" style="color: var(--rs-accent);">0</p>
                        <p class="text-muted small mb-0">Kategori yang dapat didiagnosis</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 animate-scale-in" style="animation-delay:0.45s;">
                <div class="card stat-card shadow-sm h-100 card-highlight">
                    <div class="card-body text-center p-4">
                        <div class="icon-wrap" style="background: rgba(13,59,76,0.08);">
                            <i class="bi bi-people fs-3" style="color: var(--rs-dark);"></i>
                        </div>
                        <h5 class="fw-semibold mb-1" style="color: var(--rs-dark);">Total Diagnosa</h5>
                        <p class="display-5 fw-bold mb-1 counter" data-target="{{ $totalDiagnosa }}" style="color: var(--rs-dark);">0</p>
                        <p class="text-muted small mb-0">Pasien telah berkonsultasi</p>
                    </div>
                </div>
            </div>
    </div>
</div>

<div class="container py-5 mt-3">
    <div class="row g-5 align-items-center">
        <div class="col-lg-6" data-aos="fade-right">
            <span class="badge badge-rs mb-3 px-3 py-2" style="background: rgba(11,110,79,0.1); color: var(--rs-primary);">
                <i class="bi bi-info-circle"></i> Tentang Layanan
            </span>
            <h2 class="fw-bold mb-3" style="letter-spacing: -0.5px; color: var(--rs-dark);">Layanan <span class="gradient-text">Kesehatan Mental</span> Mandiri</h2>
            <p class="text-muted lh-lg">Kecemasan (<em>anxiety</em>) adalah respons alami tubuh terhadap stres. Namun, ketika kecemasan menjadi berlebihan, muncul tanpa pemicu jelas, dan mengganggu aktivitas sehari-hari — ini bisa menjadi tanda gangguan kecemasan yang perlu ditangani secara profesional.</p>
            <p class="text-muted lh-lg">The Boys Care menghadirkan sistem pakar ini menggunakan metode <strong>Certainty Factor</strong> untuk membantu diagnosis awal tingkat kecemasan dan stres berdasarkan 42 pertanyaan dari kuesioner <strong>DASS-42</strong>.</p>
            <div class="d-flex gap-3 mt-4 flex-wrap">
                <a href="{{ route('informasi') }}" class="btn btn-primary">
                    <i class="bi bi-info-circle"></i> Informasi Lengkap
                </a>
                <a href="{{ route('konsultasi.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-right"></i> Mulai Diagnosis
                </a>
            </div>
        </div>
        <div class="col-lg-6" data-aos="fade-left">
            <div class="card content-card shadow-sm card-hover-3d">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="rounded-3 p-3 me-3" style="background: linear-gradient(135deg, var(--rs-primary), #0A8F7C);">
                            <i class="bi bi-lightbulb fs-3 text-white"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0" style="color: var(--rs-dark);">Cara Kerja Sistem</h5>
                            <p class="text-muted small mb-0">4 langkah mudah diagnosis mandiri</p>
                        </div>
                    </div>
                    <div class="steps">
                        <div class="d-flex align-items-start mb-3 p-3 rounded-3 border animate-fade-in-up" style="border-color: var(--rs-border) !important; animation-delay:0.1s;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3 fw-bold text-white flex-shrink-0 animate-scale-in" style="width: 36px; height: 36px; background: linear-gradient(135deg, var(--rs-primary), #0A8F7C); font-size: 14px; animation-delay:0.2s;">1</div>
                            <div>
                                <h6 class="fw-bold mb-1" style="color: var(--rs-dark);">Isi Data Diri</h6>
                                <p class="text-muted small mb-0">Masukkan nama, usia, dan jenis kelamin Anda</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-3 p-3 rounded-3 border animate-fade-in-up" style="border-color: var(--rs-border) !important; animation-delay:0.2s;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3 fw-bold text-white flex-shrink-0 animate-scale-in" style="width: 36px; height: 36px; background: linear-gradient(135deg, var(--rs-primary), #0A8F7C); font-size: 14px; animation-delay:0.3s;">2</div>
                            <div>
                                <h6 class="fw-bold mb-1" style="color: var(--rs-dark);">Jawab Pertanyaan</h6>
                                <p class="text-muted small mb-0">Jawab 42 pertanyaan gejala sesuai kondisi Anda</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-3 p-3 rounded-3 border animate-fade-in-up" style="border-color: var(--rs-border) !important; animation-delay:0.3s;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3 fw-bold text-white flex-shrink-0 animate-scale-in" style="width: 36px; height: 36px; background: linear-gradient(135deg, var(--rs-primary), #0A8F7C); font-size: 14px; animation-delay:0.4s;">3</div>
                            <div>
                                <h6 class="fw-bold mb-1" style="color: var(--rs-dark);">Proses Diagnosis</h6>
                                <p class="text-muted small mb-0">Metode CF + Skoring DASS-42 memproses jawaban Anda</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start p-3 rounded-3 border animate-fade-in-up" style="border-color: var(--rs-border) !important; animation-delay:0.4s;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3 fw-bold text-white flex-shrink-0 animate-scale-in" style="width: 36px; height: 36px; background: linear-gradient(135deg, var(--rs-primary), #0A8F7C); font-size: 14px; animation-delay:0.5s;">4</div>
                            <div>
                                <h6 class="fw-bold mb-1" style="color: var(--rs-dark);">Lihat Hasil & Solusi</h6>
                                <p class="text-muted small mb-0">Dapatkan hasil diagnosis lengkap dengan rekomendasi solusi</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="py-5" style="background: linear-gradient(135deg, rgba(11,110,79,0.04) 0%, rgba(46,196,182,0.04) 100%);">
    <div class="container text-center">
        <div data-aos="fade-up">
            <span class="badge badge-rs mb-3 px-3 py-2" style="background: rgba(11,110,79,0.1); color: var(--rs-primary);">
                <i class="bi bi-graph-up-arrow"></i> Metode
            </span>
            <h2 class="fw-bold mb-2" style="color: var(--rs-dark);">Dua Metode <span class="gradient-text">Diagnosis</span></h2>
            <p class="text-muted mb-5">Kombinasi Certainty Factor dan Skoring DASS-42 untuk hasil lebih akurat</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card content-card shadow-sm h-100 card-hover-3d">
                    <div class="card-body p-4 text-center">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px; background: rgba(11,110,79,0.1);">
                            <i class="bi bi-check-circle fs-2" style="color: var(--rs-primary);"></i>
                        </div>
                        <h5 class="fw-bold" style="color: var(--rs-dark);">Certainty Factor</h5>
                        <p class="text-muted small">Metode sistem pakar yang menggabungkan nilai kepastian pakar dengan jawaban Anda untuk hasil diagnosis yang terukur.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card content-card shadow-sm h-100 card-hover-3d">
                    <div class="card-body p-4 text-center">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px; background: rgba(139,92,246,0.1);">
                            <i class="bi bi-bar-chart-line fs-2" style="color: #8B5CF6;"></i>
                        </div>
                        <h5 class="fw-bold" style="color: var(--rs-dark);">Skoring DASS-42</h5>
                        <p class="text-muted small">Kuesioner terstandarisasi yang mengukur 3 subskala: Depresi, Kecemasan, dan Stres dengan ambang batas klinis yang jelas.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card content-card shadow-sm h-100 card-hover-3d">
                    <div class="card-body p-4 text-center">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px; background: rgba(13,59,76,0.08);">
                            <i class="bi bi-shield-check fs-2" style="color: var(--rs-dark);"></i>
                        </div>
                        <h5 class="fw-bold" style="color: var(--rs-dark);">Hasil Komprehensif</h5>
                        <p class="text-muted small">Dapatkan hasil dari kedua metode secara bersamaan dengan visualisasi grafik dan rekomendasi solusi yang lengkap.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="py-5" style="background: linear-gradient(135deg, #0D3B4C, #0B6E4F);">
    <div class="container text-center text-white" data-aos="fade-up">
        <h3 class="fw-bold mb-3">Siap Memulai Konsultasi?</h3>
        <p class="lead mb-4" style="opacity: 0.9;">Deteksi dini kesehatan mental Anda sekarang. Gratis, mudah, dan terpercaya.</p>
        <a href="{{ route('konsultasi.index') }}" class="btn btn-light btn-lg px-5 shadow" style="border-radius: 14px; font-weight: 700;">
            <i class="bi bi-chat-dots"></i> Mulai Konsultasi Sekarang
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const counters = document.querySelectorAll('.counter');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    const target = parseInt(el.dataset.target);
                    const duration = 1500;
                    const step = Math.max(1, Math.floor(target / 60));
                    let current = 0;
                    const timer = setInterval(() => {
                        current += step;
                        if (current >= target) {
                            el.textContent = target;
                            clearInterval(timer);
                        } else {
                            el.textContent = current;
                        }
                    }, duration / 60);
                    observer.unobserve(el);
                }
            });
        }, { threshold: 0.5 });
        counters.forEach(c => observer.observe(c));
    });
</script>
@endpush