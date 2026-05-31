@extends('layouts.guest')
@section('title', 'Verifikasi Email')

<div class="alert alert-success py-2 px-3 small rounded-3">
    <i class="bi bi-check-circle me-1"></i> Terima kasih telah mendaftar! Silakan verifikasi email Anda dengan mengklik tautan yang telah dikirim.
</div>

@if (session('status') == 'verification-link-sent')
    <div class="alert alert-info py-2 px-3 small rounded-3">
        <i class="bi bi-send me-1"></i> Tautan verifikasi baru telah dikirim ke email Anda.
    </div>
@endif

<div class="d-flex gap-2 mt-4">
    <form method="POST" action="{{ route('verification.send') }}" class="flex-grow-1">
        @csrf
        <button type="submit" class="btn-auth">
            <i class="bi bi-envelope me-1"></i> Kirim Ulang Email
        </button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-secondary" style="border-radius: 12px; font-weight: 600; padding: 12px 20px; height: 100%;">
            <i class="bi bi-box-arrow-right"></i>
        </button>
    </form>
</div>
