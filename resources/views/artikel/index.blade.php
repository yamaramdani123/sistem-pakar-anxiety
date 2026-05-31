@extends('layouts.user')

@section('title', 'Artikel Edukasi')

@section('content')
<div class="page-header text-white py-5">
    <div class="container position-relative" style="z-index:1;">
        <span class="badge bg-white text-dark badge-rs mb-3 px-3 py-2" style="color: var(--rs-primary) !important;">
            <i class="bi bi-book"></i> Edukasi
        </span>
        <h2 class="fw-bold display-5 mb-2">Artikel Kesehatan Mental</h2>
        <p class="mb-0 lead" style="opacity: 0.9;">Pelajari lebih lanjut tentang kesehatan mental, tips mengatasi kecemasan, dan informasi bermanfaat lainnya</p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="d-flex flex-wrap gap-2 mb-4">
                <a href="{{ route('artikel.index') }}"
                   class="btn btn-sm {{ !request('category') ? 'btn-primary' : 'btn-outline-secondary' }}"
                   style="border-radius:50px; font-weight:600;">
                    Semua
                </a>
                @foreach($categories as $key => $label)
                    <a href="{{ route('artikel.index', ['category' => $key]) }}"
                       class="btn btn-sm {{ request('category') == $key ? 'btn-primary' : 'btn-outline-secondary' }}"
                       style="border-radius:50px; font-weight:600;">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            @if(request('search'))
                <div class="alert alert-info alert-custom d-flex align-items-center gap-2 mb-4 rounded-3 border-0">
                    <i class="bi bi-search"></i>
                    Hasil pencarian: <strong>"{{ request('search') }}"</strong>
                    <a href="{{ route('artikel.index') }}" class="ms-auto text-decoration-none fw-bold">Reset</a>
                </div>
            @endif

            <div class="row g-4">
                @forelse($artikels as $a)
                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                        <div class="card content-card shadow-sm h-100">
                            <div class="position-relative overflow-hidden" style="height:180px;border-radius:20px 20px 0 0;">
                                <img src="{{ $a->image_url }}"
                                     alt="{{ $a->title }}"
                                     class="w-100 h-100"
                                     style="object-fit:cover; transition:transform 0.5s ease;"
                                     onmouseover="this.style.transform='scale(1.05)'"
                                     onmouseout="this.style.transform='scale(1)'">
                                <span class="position-absolute top-0 start-0 badge badge-rs m-3 px-3 py-2 shadow-sm"
                                      style="background: rgba(11,110,79,0.9); color:#fff; backdrop-filter:blur(4px); font-size:11px;">
                                    {{ $categories[$a->category] ?? $a->category }}
                                </span>
                            </div>
                            <div class="card-body d-flex flex-column p-4">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <small class="text-muted"><i class="bi bi-person"></i> {{ $a->author }}</small>
                                    <small class="text-muted">&bull;</small>
                                    <small class="text-muted">{{ $a->published_at?->format('d M Y') }}</small>
                                </div>
                                <h5 class="fw-bold mb-2" style="color:var(--rs-dark);">
                                    <a href="{{ route('artikel.show', $a->slug) }}" class="text-decoration-none" style="color:inherit;">
                                        {{ $a->title }}
                                    </a>
                                </h5>
                                <p class="text-muted small mb-3 flex-grow-1">{{ $a->excerpt }}</p>
                                <a href="{{ route('artikel.show', $a->slug) }}"
                                   class="fw-semibold text-decoration-none d-flex align-items-center gap-1"
                                   style="color:var(--rs-primary);">
                                    Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="card content-card shadow-sm">
                            <div class="card-body text-center py-5">
                                <i class="bi bi-book display-1 text-muted" style="opacity:0.3;"></i>
                                <h5 class="mt-3 fw-bold" style="color:var(--rs-dark);">Belum Ada Artikel</h5>
                                <p class="text-muted">Belum ada artikel yang tersedia saat ini.</p>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $artikels->links() }}
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card content-card shadow-sm mb-4" data-aos="fade-up">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 d-flex align-items-center gap-2" style="color:var(--rs-dark);">
                        <i class="bi bi-search" style="color:var(--rs-primary);"></i> Cari Artikel
                    </h6>
                    <form method="GET">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Cari artikel..."
                                   value="{{ request('search') }}">
                            <button class="btn btn-primary" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card content-card shadow-sm mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 d-flex align-items-center gap-2" style="color:var(--rs-dark);">
                        <i class="bi bi-tags" style="color:var(--rs-primary);"></i> Kategori
                    </h6>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($categories as $key => $label)
                            <a href="{{ route('artikel.index', ['category' => $key]) }}"
                               class="badge badge-rs text-decoration-none px-3 py-2
                                      {{ request('category') == $key ? 'btn-primary' : '' }}"
                               style="background: {{ request('category') == $key ? 'var(--rs-primary)' : 'rgba(11,110,79,0.08)' }};
                                      color: {{ request('category') == $key ? '#fff' : 'var(--rs-primary)' }};">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card content-card shadow-sm mb-4" data-aos="fade-up" data-aos-delay="200"
                 style="background:linear-gradient(135deg, var(--rs-dark), var(--rs-primary));">
                <div class="card-body text-center p-4 text-white">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                         style="width:64px;height:64px;background:rgba(255,255,255,0.1);">
                        <i class="bi bi-heart-pulse display-6"></i>
                    </div>
                    <h5 class="fw-bold mt-2">Butuh Bantuan?</h5>
                    <p class="small" style="opacity:0.85;">Deteksi dini tingkat kecemasan Anda sekarang. Gratis dan mudah!</p>
                    <a href="{{ route('konsultasi.index') }}" class="btn btn-light btn-lg px-4 mt-2 shadow" style="border-radius:14px;">
                        <i class="bi bi-chat-dots"></i> Mulai Konsultasi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection