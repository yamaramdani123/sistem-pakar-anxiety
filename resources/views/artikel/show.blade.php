@extends('layouts.user')

@section('title', $artikel->title)

@section('content')
<div class="page-header text-white py-5">
    <div class="container position-relative" style="z-index:1;">
        <span class="badge bg-white text-dark badge-rs mb-3 px-3 py-2" style="color: var(--rs-primary) !important;">
            <i class="bi bi-book"></i> {{ $artikel->category }}
        </span>
        <h2 class="fw-bold display-5 mb-2">{{ $artikel->title }}</h2>
        <p class="mb-0" style="opacity: 0.85;">
            <i class="bi bi-person"></i> {{ $artikel->author }} &bull;
            <i class="bi bi-calendar"></i> {{ $artikel->published_at?->format('d F Y') }}
        </p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card content-card shadow-sm mb-4" data-aos="fade-up">
                @if($artikel->image_url)
                    <img src="{{ $artikel->image_url }}"
                         alt="{{ $artikel->title }}"
                         class="w-100"
                         style="height:300px;object-fit:cover;border-radius:20px 20px 0 0;">
                @endif
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-4 text-muted small">
                        <span><i class="bi bi-person"></i> {{ $artikel->author }}</span>
                        <span><i class="bi bi-calendar"></i> {{ $artikel->published_at?->format('d M Y') }}</span>
                        <span class="badge badge-rs" style="background:rgba(11,110,79,0.1);color:var(--rs-primary);">
                            {{ $artikel->category }}
                        </span>
                    </div>
                    <div class="lh-lg" style="font-size:1.05rem; color:var(--rs-text); white-space:pre-wrap; line-height:1.8;">
                        {!! nl2br(e($artikel->content)) !!}
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('artikel.index') }}" class="btn btn-outline-secondary" style="border-radius:12px;">
                    <i class="bi bi-arrow-left"></i> Semua Artikel
                </a>
                <a href="{{ route('konsultasi.index') }}" class="btn btn-primary" style="border-radius:12px;">
                    <i class="bi bi-chat-dots"></i> Mulai Konsultasi
                </a>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card content-card shadow-sm mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 d-flex align-items-center gap-2" style="color:var(--rs-dark);">
                        <i class="bi bi-pencil" style="color:var(--rs-primary);"></i> Penulis
                    </h6>
                    <div class="d-flex align-items-center gap-3">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                              style="width:48px;height:48px;background:linear-gradient(135deg,var(--rs-primary),var(--rs-accent));color:#fff;font-weight:700;font-size:18px;">
                            {{ substr($artikel->author, 0, 1) }}
                        </span>
                        <div>
                            <div class="fw-bold" style="color:var(--rs-dark);">{{ $artikel->author }}</div>
                            <small class="text-muted">Penulis Konten Edukasi</small>
                        </div>
                    </div>
                </div>
            </div>

            @if($related->count())
                <div class="card content-card shadow-sm mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3 d-flex align-items-center gap-2" style="color:var(--rs-dark);">
                            <i class="bi bi-bookmark" style="color:var(--rs-primary);"></i> Artikel Terkait
                        </h6>
                        @foreach($related as $r)
                            <a href="{{ route('artikel.show', $r->slug) }}" class="text-decoration-none">
                                <div class="d-flex gap-3 mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}" style="border-color:var(--rs-border) !important;">
                                    <img src="{{ $r->image_url }}" alt="{{ $r->title }}"
                                         style="width:70px;height:70px;object-fit:cover;border-radius:12px;flex-shrink:0;">
                                    <div>
                                        <div class="fw-semibold small" style="color:var(--rs-dark);">{{ $r->title }}</div>
                                        <small class="text-muted">{{ $r->published_at?->format('d M Y') }}</small>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="card content-card shadow-sm" data-aos="fade-up" data-aos-delay="300"
                 style="background:linear-gradient(135deg, var(--rs-dark), var(--rs-primary));">
                <div class="card-body text-center p-4 text-white">
                    <i class="bi bi-heart-pulse display-5"></i>
                    <h5 class="fw-bold mt-2">Cek Kesehatan Mental</h5>
                    <p class="small" style="opacity:0.85;">Ikuti konsultasi mandiri untuk mengetahui kondisi Anda</p>
                    <a href="{{ route('konsultasi.index') }}" class="btn btn-light px-4 shadow" style="border-radius:14px;">
                        <i class="bi bi-arrow-right"></i> Mulai Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection