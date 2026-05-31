@extends('layouts.guest')
@section('title', 'Masuk')
@section('subtitle', 'Silakan masuk untuk melanjutkan')

@section('content')
<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="form-group">
        <label for="email" class="form-label">
            <i class="bi bi-envelope-fill"></i> Email
        </label>
        <div class="input-group @error('email') is-invalid @enderror">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="Masukkan email">
        </div>
        @error('email')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="password" class="form-label">
            <i class="bi bi-lock-fill"></i> Password
        </label>
        <div class="input-group @error('password') is-invalid @enderror">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input id="password" type="password" name="password" required
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Masukkan password">
        </div>
        @error('password')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="form-check">
            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
            <label for="remember_me" class="form-check-label">Ingat saya</label>
        </div>
        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="auth-link forgot-link">
                Lupa password?
            </a>
        @endif
    </div>

    <button type="submit" class="btn-auth">
        <i class="bi bi-box-arrow-in-right"></i> Masuk
    </button>

    <div class="auth-divider">
        <span>Belum punya akun?</span>
    </div>

    <div class="text-center">
        <a href="{{ route('register') }}" class="auth-link">
            <i class="bi bi-person-plus"></i> Daftar sekarang
        </a>
    </div>
</form>
@endsection
