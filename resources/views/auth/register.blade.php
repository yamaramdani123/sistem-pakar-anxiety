@extends('layouts.guest')
@section('title', 'Daftar')
@section('subtitle', 'Buat akun baru untuk memulai')

@section('content')
<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="form-group">
        <label for="name" class="form-label">
            <i class="bi bi-person-fill"></i> Nama Lengkap
        </label>
        <div class="input-group @error('name') is-invalid @enderror">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                   class="form-control @error('name') is-invalid @enderror"
                   placeholder="Masukkan nama lengkap">
        </div>
        @error('name')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="email" class="form-label">
            <i class="bi bi-envelope-fill"></i> Email
        </label>
        <div class="input-group @error('email') is-invalid @enderror">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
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
                   placeholder="Buat password">
        </div>
        @error('password')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="password_confirmation" class="form-label">
            <i class="bi bi-shield-check"></i> Konfirmasi Password
        </label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-shield-check"></i></span>
            <input id="password_confirmation" type="password" name="password_confirmation" required
                   class="form-control"
                   placeholder="Ulangi password">
        </div>
    </div>

    <button type="submit" class="btn-auth mb-2">
        <i class="bi bi-person-plus"></i> Daftar
    </button>

    <div class="auth-divider">
        <span>Sudah punya akun?</span>
    </div>

    <div class="text-center">
        <a href="{{ route('login') }}" class="auth-link">
            <i class="bi bi-box-arrow-in-right"></i> Masuk di sini
        </a>
    </div>
</form>
@endsection
