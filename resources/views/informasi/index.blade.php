@extends('layouts.user')

@section('title', 'Informasi')

@section('content')
<div class="page-header text-white py-5">
    <div class="container position-relative" style="z-index:1;">
        <span class="badge bg-white text-dark badge-rs mb-3 px-3 py-2" style="color: var(--rs-primary) !important;">
            <i class="bi bi-info-circle"></i> Informasi
        </span>
        <h2 class="fw-bold display-5 mb-2">Gangguan Kecemasan & Stres</h2>
        <p class="mb-0 lead" style="opacity: 0.9;">Pelajari lebih lanjut tentang gangguan kecemasan dan stres dari The Boys Care</p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card content-card shadow-sm mb-4" data-aos="fade-up">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-3 p-3 me-3" style="background: linear-gradient(135deg, var(--rs-primary), #0A8F7C);">
                            <i class="bi bi-shield-exclamation fs-4 text-white"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0" style="color: var(--rs-dark);">Apa itu Gangguan Kecemasan?</h4>
                            <p class="text-muted small mb-0">Anxiety Disorder</p>
                        </div>
                    </div>
                    <p class="text-muted lh-lg">Gangguan kecemasan adalah kondisi kesehatan mental yang ditandai dengan perasaan cemas, khawatir, atau takut yang berlebihan dan terus-menerus. Berbeda dengan kecemasan normal yang muncul sebagai respons terhadap stres, gangguan kecemasan dapat terjadi tanpa pemicu yang jelas dan bertahan dalam waktu lama, sehingga mengganggu aktivitas sehari-hari dan kualitas hidup seseorang.</p>
                    <div class="row g-3 mt-3">
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 h-100" style="background: rgba(11,110,79,0.06);">
                                <h6 class="fw-bold" style="color: var(--rs-primary);"><i class="bi bi-check-circle me-1"></i> Gejala Fisik</h6>
                                <ul class="small text-muted mb-0 ps-3">
                                    <li>Detak jantung meningkat atau berdebar</li>
                                    <li>Napas cepat atau sesak napas</li>
                                    <li>Berkeringat berlebihan</li>
                                    <li>Tremor atau gemetar</li>
                                    <li>Gangguan pencernaan</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 h-100" style="background: rgba(13,59,76,0.05);">
                                <h6 class="fw-bold" style="color: var(--rs-dark);"><i class="bi bi-check-circle me-1"></i> Gejala Psikologis</h6>
                                <ul class="small text-muted mb-0 ps-3">
                                    <li>Merasa gelisah atau tegang terus-menerus</li>
                                    <li>Sulit konsentrasi atau pikiran kosong</li>
                                    <li>Mudah tersinggung atau marah</li>
                                    <li>Gangguan tidur (susah tidur)</li>
                                    <li>Menghindari situasi tertentu</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card content-card shadow-sm mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-3 p-3 me-3" style="background: linear-gradient(135deg, var(--rs-accent), #0A8F7C);">
                            <i class="bi bi-emoji-frown fs-4 text-white"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0" style="color: var(--rs-dark);">Apa itu Stres?</h4>
                            <p class="text-muted small mb-0">Stress</p>
                        </div>
                    </div>
                    <p class="text-muted lh-lg">Stres adalah respons fisik, mental, dan emosional terhadap tekanan atau tuntutan dari dalam maupun luar diri. Stres dalam jumlah yang wajar dapat menjadi motivasi dan meningkatkan performa. Namun, stres yang berkepanjangan dan berlebihan dapat berdampak buruk pada kesehatan fisik dan mental, serta mengganggu produktivitas dan hubungan sosial.</p>
                    <div class="row g-3 mt-3">
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 h-100" style="background: rgba(46,196,182,0.08);">
                                <h6 class="fw-bold" style="color: var(--rs-accent);"><i class="bi bi-check-circle me-1"></i> Penyebab Stres</h6>
                                <ul class="small text-muted mb-0 ps-3">
                                    <li>Tekanan pekerjaan atau akademik</li>
                                    <li>Masalah keuangan</li>
                                    <li>Konflik hubungan interpersonal</li>
                                    <li>Perubahan hidup besar</li>
                                    <li>Beban tanggung jawab berlebih</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 h-100" style="background: rgba(11,110,79,0.06);">
                                <h6 class="fw-bold" style="color: var(--rs-primary);"><i class="bi bi-check-circle me-1"></i> Dampak Stres</h6>
                                <ul class="small text-muted mb-0 ps-3">
                                    <li>Kelelahan fisik dan mental</li>
                                    <li>Penurunan daya ingat dan konsentrasi</li>
                                    <li>Perubahan nafsu makan drastis</li>
                                    <li>Sulit tidur atau insomnia kronis</li>
                                    <li>Penurunan sistem imun tubuh</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card content-card shadow-sm mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-3 p-3 me-3" style="background: linear-gradient(135deg, var(--rs-dark), var(--rs-primary));">
                            <i class="bi bi-calculator fs-4 text-white"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0" style="color: var(--rs-dark);">Metode Certainty Factor</h4>
                            <p class="text-muted small mb-0">Certainty Factor (CF)</p>
                        </div>
                    </div>
                    <p class="text-muted lh-lg"><strong>Certainty Factor (CF)</strong> adalah metode yang digunakan dalam sistem pakar untuk mengukur tingkat kepastian terhadap suatu kesimpulan berdasarkan bukti-bukti yang ada. Metode ini menggabungkan nilai kepercayaan dari pakar (CF pakar) dengan nilai kepercayaan dari pengguna (CF user) untuk menghasilkan diagnosis yang akurat.</p>
                    <div class="row g-3 mt-3">
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 h-100 text-center border" style="border-color: var(--rs-border) !important;">
                                <code class="d-block fs-6 fw-bold mb-2" style="color: var(--rs-primary);">CF(H,E) = CF(user) × CF(pakar)</code>
                                <small class="text-muted">Rumus dasar CF</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 h-100 text-center border" style="border-color: var(--rs-border) !important;">
                                <code class="d-block fs-6 fw-bold mb-2" style="color: var(--rs-primary);">CF<sub>comb</sub> = CF<sub>old</sub> + CF<sub>new</sub> × (1 - CF<sub>old</sub>)</code>
                                <small class="text-muted">Kombinasi CF</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 h-100 text-center border" style="border-color: var(--rs-border) !important;">
                                <div class="d-flex justify-content-center gap-1 mb-2 flex-wrap">
                                    <span class="badge badge-rs" style="background: #10B981;">Ringan</span>
                                    <span class="badge badge-rs" style="background: #F59E0B; color:#000;">Sedang</span>
                                    <span class="badge badge-rs" style="background: #EF4444;">Berat</span>
                                </div>
                                <small class="text-muted">Tingkat hasil diagnosis</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card content-card shadow-sm" data-aos="fade-up" data-aos-delay="300">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-3 p-3 me-3" style="background: linear-gradient(135deg, #8B5CF6, #6D28D9);">
                            <i class="bi bi-bar-chart-line fs-4 text-white"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0" style="color: var(--rs-dark);">Skoring DASS-42</h4>
                            <p class="text-muted small mb-0">Depression Anxiety Stress Scales</p>
                        </div>
                    </div>
                    <p class="text-muted lh-lg"><strong>DASS-42</strong> adalah kuesioner terstandarisasi yang terdiri dari 42 pertanyaan yang mengukur tiga subskala: <strong>Depresi</strong>, <strong>Kecemasan (Anxiety)</strong>, dan <strong>Stres</strong>. Setiap subskala memiliki 14 pertanyaan dengan skor 0-3 per jawaban.</p>
                    <div class="row g-3 mt-3">
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 h-100 text-center" style="background: #F3E8FF;">
                                <span class="badge badge-rs mb-2" style="background: #8B5CF6;">Depresi</span>
                                <div class="small text-muted">Skor 0-42</div>
                                <div class="d-flex flex-wrap justify-content-center gap-1 mt-2">
                                    <span class="badge badge-rs" style="background: #10B981; font-size:9px;">Normal 0-9</span>
                                    <span class="badge badge-rs" style="background: #F59E0B; color:#000; font-size:9px;">Ringan 10-13</span>
                                    <span class="badge badge-rs" style="background: #F97316; font-size:9px;">Sedang 14-20</span>
                                    <span class="badge badge-rs" style="background: #EF4444; font-size:9px;">Berat 21-27</span>
                                    <span class="badge badge-rs" style="background: #DC2626; font-size:9px;">Sgt Berat 28+</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 h-100 text-center" style="background: #FEF2F2;">
                                <span class="badge badge-rs mb-2" style="background: #EF4444;">Kecemasan</span>
                                <div class="small text-muted">Skor 0-42</div>
                                <div class="d-flex flex-wrap justify-content-center gap-1 mt-2">
                                    <span class="badge badge-rs" style="background: #10B981; font-size:9px;">Normal 0-7</span>
                                    <span class="badge badge-rs" style="background: #F59E0B; color:#000; font-size:9px;">Ringan 8-9</span>
                                    <span class="badge badge-rs" style="background: #F97316; font-size:9px;">Sedang 10-14</span>
                                    <span class="badge badge-rs" style="background: #EF4444; font-size:9px;">Berat 15-19</span>
                                    <span class="badge badge-rs" style="background: #DC2626; font-size:9px;">Sgt Berat 20+</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 h-100 text-center" style="background: #FFFBEB;">
                                <span class="badge badge-rs mb-2" style="background: #F59E0B;">Stres</span>
                                <div class="small text-muted">Skor 0-42</div>
                                <div class="d-flex flex-wrap justify-content-center gap-1 mt-2">
                                    <span class="badge badge-rs" style="background: #10B981; font-size:9px;">Normal 0-14</span>
                                    <span class="badge badge-rs" style="background: #F59E0B; color:#000; font-size:9px;">Ringan 15-18</span>
                                    <span class="badge badge-rs" style="background: #F97316; font-size:9px;">Sedang 19-25</span>
                                    <span class="badge badge-rs" style="background: #EF4444; font-size:9px;">Berat 26-33</span>
                                    <span class="badge badge-rs" style="background: #DC2626; font-size:9px;">Sgt Berat 34+</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card content-card shadow-sm mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card-body p-4">
                    <span class="badge badge-rs mb-3 px-3 py-2" style="background: rgba(11,110,79,0.1); color: var(--rs-primary);">
                        <i class="bi bi-list-check"></i> Daftar Gangguan
                    </span>
                    @foreach($gangguan as $g)
                    <div class="mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}" style="border-color: var(--rs-border) !important;">
                        <div class="d-flex align-items-center mb-1">
                            <span class="badge badge-rs me-2" style="background: var(--rs-primary);">{{ $g->kode_gangguan }}</span>
                            <span class="fw-semibold small" style="color: var(--rs-dark);">{{ $g->nama_gangguan }}</span>
                        </div>
                        <p class="small text-muted mb-2 mt-1">{{ Str::limit($g->deskripsi, 80) }}</p>
                        <a href="#" class="small fw-medium text-decoration-none" style="color: var(--rs-primary);" data-bs-toggle="modal" data-bs-target="#detailModal{{ $g->id }}">
                            Selengkapnya <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="card content-card shadow-sm mb-4" data-aos="fade-up" data-aos-delay="200" style="background: linear-gradient(135deg, var(--rs-dark), var(--rs-primary));">
                <div class="card-body text-center p-4 text-white">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width:64px;height:64px;background:rgba(255,255,255,0.1);">
                        <i class="bi bi-heart-pulse display-6"></i>
                    </div>
                    <h5 class="fw-bold mt-2">Butuh Bantuan?</h5>
                    <p class="small" style="opacity: 0.85;">Deteksi dini tingkat kecemasan dan stres Anda sekarang. Gratis dan mudah!</p>
                    <a href="{{ route('konsultasi.index') }}" class="btn btn-light btn-lg px-4 mt-2 shadow" style="border-radius: 14px;">
                        <i class="bi bi-chat-dots"></i> Mulai Konsultasi
                    </a>
                </div>
            </div>

            <div class="card content-card shadow-sm mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3" style="color: var(--rs-dark);"><i class="bi bi-info-circle me-1" style="color: var(--rs-primary);"></i> Skala Jawaban</h6>
                    <div class="d-flex justify-content-between align-items-center mb-2 p-2 rounded-2" style="background: #F0FDF4;">
                        <span class="small fw-medium">Tidak Pernah</span>
                        <span class="badge badge-rs" style="background: #10B981;">0</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2 p-2 rounded-2" style="background: #FFFBEB;">
                        <span class="small fw-medium">Kadang-kadang</span>
                        <span class="badge badge-rs" style="background: #F59E0B; color: #000;">0.4</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2 p-2 rounded-2" style="background: #FEF2F2;">
                        <span class="small fw-medium">Sering</span>
                        <span class="badge badge-rs" style="background: #EF4444;">0.7</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-2 rounded-2" style="background: #F8FAFC;">
                        <span class="small fw-medium">Sangat Sering</span>
                        <span class="badge badge-rs" style="background: #1E293B;">1.0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@foreach($gangguan as $g)
<div class="modal fade" id="detailModal{{ $g->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow" style="border-radius: 20px;">
            <div class="modal-header border-0" style="background: linear-gradient(135deg, var(--rs-dark), var(--rs-primary)); border-radius: 20px 20px 0 0;">
                <h5 class="modal-title text-white fw-bold d-flex align-items-center gap-2">
                    <span class="badge bg-white badge-rs" style="color: var(--rs-primary) !important;">{{ $g->kode_gangguan }}</span>
                    {{ $g->nama_gangguan }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <h6 class="fw-bold" style="color: var(--rs-primary);"><i class="bi bi-info-circle"></i> Deskripsi</h6>
                <p class="text-muted">{{ $g->deskripsi }}</p>
                <h6 class="fw-bold mt-4" style="color: var(--rs-accent);"><i class="bi bi-lightbulb"></i> Solusi & Penanganan</h6>
                <div class="text-muted">{!! nl2br(e($g->solusi)) !!}</div>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection