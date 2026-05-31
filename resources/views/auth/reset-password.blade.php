@extends('layouts.guest')
@section('title', 'Reset Password')

<form method="POST" action="{{ route('password.store') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $request->route('token') }}">

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required
               class="form-control @error('email') is-invalid @enderror" placeholder="Email">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password Baru</label>
        <input id="password" type="password" name="password" required
               class="form-control @error('password') is-invalid @enderror" placeholder="Password baru">
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required
               class="form-control" placeholder="Ulangi password baru">
    </div>

    <button type="submit" class="btn-auth mb-3">
        <i class="bi bi-shield-check me-1"></i> Reset Password
    </button>
</form>
