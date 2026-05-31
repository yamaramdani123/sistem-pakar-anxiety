@extends('layouts.guest')
@section('title', 'Konfirmasi Password')

<form method="POST" action="{{ route('password.confirm') }}">
    @csrf

    <div class="alert alert-warning py-2 px-3 small rounded-3">
        <i class="bi bi-shield-exclamation me-1"></i> Ini area aman. Harap konfirmasi password Anda sebelum melanjutkan.
    </div>

    <div class="mb-4">
        <label for="password" class="form-label">Password</label>
        <input id="password" type="password" name="password" required
               class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password">
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn-auth mb-3">
        <i class="bi bi-check-lg me-1"></i> Konfirmasi
    </button>
</form>
