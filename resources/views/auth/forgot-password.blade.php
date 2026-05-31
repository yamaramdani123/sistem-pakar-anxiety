@extends('layouts.guest')
@section('title', 'Lupa Password')

<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <div class="alert alert-info py-2 px-3 small rounded-3" style="background: rgba(11,110,79,0.06); border: none; color: var(--rs-dark);">
        <i class="bi bi-info-circle me-1"></i> Lupa password? Masukkan email Anda dan kami akan kirim tautan reset password.
    </div>

    <div class="mb-4">
        <label for="email" class="form-label">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
               class="form-control @error('email') is-invalid @enderror" placeholder="Masukkan email terdaftar">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn-auth mb-3">
        <i class="bi bi-send me-1"></i> Kirim Tautan Reset
    </button>

    <div class="text-center">
        <a href="{{ route('login') }}" class="auth-link small"><i class="bi bi-arrow-left"></i> Kembali ke Login</a>
    </div>
</form>
